<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use App\Mail\ServiceRequestCustomerMail;
use App\Mail\ServiceRequestMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ServiceRequestController extends Controller
{
    private const PROVINCES = [
        'Alberta',
        'British Columbia',
        'Manitoba',
        'New Brunswick',
        'Newfoundland and Labrador',
        'Northwest Territories',
        'Nova Scotia',
        'Nunavut',
        'Ontario',
        'Prince Edward Island',
        'Quebec',
        'Saskatchewan',
        'Yukon',
    ];

    /**
     * Store a new service request from the wizard.
     */
    public function store(Request $request)
    {
        $rules = [
            'request_kind' => 'nullable|string|in:residential,commercial',
            'brand' => 'required|string|max:191',
            'brand_other' => 'nullable|required_if:brand,Other|string|max:191',
            'type' => 'required|string|max:191',
            'type_other' => 'nullable|required_if:type,Other|string|max:191',
            'model_number' => 'required|string|max:191',
            'serial_number' => 'nullable|string|max:191',
            'problem_desc' => 'required|string',
            'warranty_under' => 'nullable|boolean',
            'warranty_until' => 'nullable|required_if:warranty_under,1|date',

            'name' => 'required|string|max:191',
            'address' => 'required|string',
            'apartment' => 'nullable|string|max:50',
            'city' => 'required|string|max:100',
            'province' => 'required|string|in:' . implode(',', self::PROVINCES),
            'postal_code' => 'required|string|max:20',
            'phone' => 'required|string|max:50',
            'email' => 'required|email|max:191',

            'media' => 'nullable|array',
            'media.*' => 'file|mimes:jpg,jpeg,png,gif,mp4,webm,avi,mov|max:10240',
            // Temporarily disabled anti-spam verification.
            // 'cf-turnstile-response' => 'required|string',
        ];

        $messages = [
            'brand_other.required_if' => __('service.validation.brand_other_required'),
            'type_other.required_if' => __('service.validation.type_other_required'),
            'warranty_until.required_if' => __('service.validation.warranty_until_required'),
            'media.*.mimes' => 'Allowed file types: jpg, jpeg, png, gif, mp4, webm, avi, mov.',
            'media.*.max' => 'Uploaded file is too large. Maximum size is 10MB.',
            // 'cf-turnstile-response.required' => __('service.validation.turnstile_required'),
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Temporarily disabled anti-spam verification.
        // if (! $this->verifyTurnstileToken((string) $request->input('cf-turnstile-response'), $request->ip())) {
        //     return redirect()->back()
        //         ->withErrors(['cf-turnstile-response' => __('service.validation.turnstile_failed')])
        //         ->withInput();
        // }

        $data = $validator->validated();
        $requestKind = $data['request_kind'] ?? 'residential';

        $brand = $data['brand'] === 'Other' ? $data['brand_other'] : $data['brand'];
        $type = $data['type'] === 'Other' ? $data['type_other'] : $data['type'];
        $isUnderWarranty = (bool) ($data['warranty_under'] ?? false);

        $mediaPaths = [];
        if ($request->hasFile('media')) {
            $files = $request->file('media');
            $files = is_array($files) ? $files : [$files];

            foreach ($files as $file) {
                $filename = 'req_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
                $mediaPaths[] = $file->storeAs('requests', $filename, 'public');
            }
        }

        $serviceRequest = ServiceRequest::create([
            'request_kind' => $requestKind,
            'brand' => $brand,
            'type' => $type,
            'model_number' => $data['model_number'],
            'serial_number' => $data['serial_number'] ?? null,
            'problem_desc' => $data['problem_desc'],
            'warranty_under' => $isUnderWarranty,
            'warranty_until' => $isUnderWarranty ? ($data['warranty_until'] ?? null) : null,

            'name' => $data['name'],
            'address' => $data['address'],
            'apartment' => $data['apartment'] ?? null,
            'city' => $data['city'],
            'province' => $data['province'],
            'postal_code' => $data['postal_code'],
            'phone' => $data['phone'],
            'email' => $data['email'],

            'media_path' => $mediaPaths ? json_encode($mediaPaths) : null,
        ]);

        $this->sendMailWithFallback(
            'service@proxel.ca',
            new ServiceRequestMail($serviceRequest),
            'service request admin email'
        );

        $this->sendMailWithFallback(
            $serviceRequest->email,
            new ServiceRequestCustomerMail($serviceRequest),
            'service request customer confirmation email'
        );

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'request' => $serviceRequest
            ], 201);
        }

        if ($requestKind === 'commercial') {
            return redirect()->back()->with('submitted', true);
        }

        // ✅ FIXED MESSAGE (HTML-ready)
        return redirect()->back()->with('submitted', true)->with('status', __('service.success_message'));
    }

    private function verifyTurnstileToken(string $token, ?string $remoteIp = null): bool
    {
        $secret = (string) config('services.turnstile.secret_key');
        if ($secret === '' || $token === '') {
            return false;
        }

        try {
            $response = Http::asForm()->timeout(10)->post(
                'https://challenges.cloudflare.com/turnstile/v0/siteverify',
                [
                    'secret' => $secret,
                    'response' => $token,
                    'remoteip' => $remoteIp,
                ]
            );

            if (! $response->ok()) {
                return false;
            }

            return (bool) data_get($response->json(), 'success', false);
        } catch (\Throwable $e) {
            Log::warning('Turnstile verification failed: ' . $e->getMessage());
            return false;
        }
    }

    private function sendMailWithFallback(string $recipient, $mailable, string $description): void
    {
        try {
            Mail::to($recipient)->send($mailable);
        } catch (\Throwable $e) {
            Log::warning("Primary {$description} send failed; attempting TLS/587 fallback. Error: " . $e->getMessage());

            try {
                config([
                    'mail.mailers.smtp.encryption' => 'tls',
                    'mail.mailers.smtp.port' => 587,
                ]);

                Mail::to($recipient)->send($mailable);

                Log::info(ucfirst($description) . ' sent using fallback TLS/587.');
            } catch (\Throwable $e2) {
                Log::error("Failed to send {$description} (fallback): " . $e2->getMessage());
            }
        }
    }
}
