<?php

use App\Http\Controllers\Admin\ApplianceTypeController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CommercialRequestController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ZipcodeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\ServiceRequestController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
/*
|--------------------------------------------------------------------------
| Root Redirect
|--------------------------------------------------------------------------
| Visiting / with no locale prefix redirects to /fr (or session/browser pref).
*/
use Illuminate\Validation\Rule;

Route::get('/', function () {
    $locale = session('locale', 'fr');

    return redirect('/' . $locale);
});

/*
|--------------------------------------------------------------------------
| Language Switch API (no locale prefix needed)
|--------------------------------------------------------------------------
*/
Route::post('/api/language/switch', [LanguageController::class, 'switch'])
    ->name('language.switch');

Route::get('/storage/{path}', function (string $path) {
    abort_if(str_contains($path, '..') || str_starts_with($path, '/'), 404);
    abort_unless(Storage::disk('public')->exists($path), 404);

    return response()->file(Storage::disk('public')->path($path));
})->where('path', '.*')->name('storage.public');

Route::get('/admin', function () {
    $baseRequestQuery = \App\Models\ServiceRequest::query();

    $stats = [
        'total_requests' => (clone $baseRequestQuery)->count(),
        'today_requests' => (clone $baseRequestQuery)->whereDate('sent_at', today())->count(),
        'residential_requests' => (clone $baseRequestQuery)->where('request_kind', 'residential')->count(),
        'commercial_requests' => (clone $baseRequestQuery)->where('request_kind', 'commercial')->count(),
        'dispatched_requests' => (clone $baseRequestQuery)->whereNotNull('dispatch')->where('dispatch', '!=', '')->count(),
        'unassigned_requests' => (clone $baseRequestQuery)->where(function ($query) {
            $query->whereNull('dispatch')->orWhere('dispatch', '');
        })->count(),
        'paid_requests' => (clone $baseRequestQuery)->where('payment_state', '1')->count(),
        'unpaid_requests' => (clone $baseRequestQuery)->where(function ($query) {
            $query->whereNull('payment_state')->orWhere('payment_state', '!=', '1');
        })->count(),
        'admin_users' => \App\Models\User::count(),
    ];

    $recentRequests = \App\Models\ServiceRequest::query()
        ->latest('sent_at')
        ->latest('created_at')
        ->limit(6)
        ->get();

    return view('admin.dashboard', compact('stats', 'recentRequests'));
})->name('admin.dashboard')->middleware('auth');
Route::redirect('/admin/home', '/admin')->name('admin.home')->middleware('auth');
Route::view('/admin/profile', 'admin.profile')->name('admin.profile')->middleware('auth');
Route::put('/admin/profile/password', [AuthController::class, 'updatePassword'])->name('admin.profile.password')->middleware('auth');
Route::put('/admin/profile/name', [AuthController::class, 'updateName'])->name('admin.profile.name')->middleware('auth');

foreach (
    [
        'blank',
        'settings',
        'activity',
        'alerts',
        'messages',
        'buttons',
        'cards',
        'forms',
        'charts',
        'tables',
        'login',
        'register',
        'forgot-password',
        '404',
        'utilities',
        'utilities-color',
        'utilities-border',
        'utilities-animation',
        'utilities-other',
    ] as $adminPage
) {
    Route::redirect('/admin/' . $adminPage, '/admin')
        ->name('admin.' . str_replace('-', '.', $adminPage))
        ->middleware('auth');
}

Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout')->middleware('auth');

Route::resource('/admin/users', UserController::class)
    ->except('show')
    ->names('admin.users')
    ->middleware(['auth', 'rank:2']);

Route::post('/admin/zipcodes/bulk-status', [ZipcodeController::class, 'bulkStatus'])
    ->name('admin.zipcodes.bulk-status')
    ->middleware('auth');

Route::resource('/admin/zipcodes', ZipcodeController::class)
    ->except('show')
    ->names('admin.zipcodes')
    ->middleware('auth');

Route::resource('/admin/brands', BrandController::class)
    ->except('show')
    ->names('admin.brands')
    ->middleware('auth');

Route::post('/admin/appliance-types/bulk-delete', [ApplianceTypeController::class, 'bulkDestroy'])
    ->name('admin.appliance_types.bulk_destroy')
    ->middleware('auth');

Route::resource('/admin/appliance-types', ApplianceTypeController::class)
    ->except('show')
    ->parameters(['appliance-types' => 'applianceType'])
    ->names('admin.appliance_types')
    ->middleware('auth');

foreach (
    [
        'forgot-password',
        'utilities-color',
        'utilities-border',
        'utilities-animation',
        'utilities-other',
        'service-requests',
        'commercial-requests',
    ] as $adminRouteAlias
) {
    Route::redirect('/admin/route-alias/' . $adminRouteAlias, '/admin')
        ->name('admin.' . $adminRouteAlias)
        ->middleware('auth');
}

// Admin: list service requests (auth protected)
Route::get('/admin/service-requests', function () {
    $kind = request('kind');
    $date = request('date');
    $dispatch = request('dispatch');
    $payment = request('payment');

    // Date range (YYYY-MM-DD); ignore anything that is not a valid date.
    $parseDate = function ($value) {
        return is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) && strtotime($value) !== false ? $value : null;
    };
    $from = $parseDate(request('from'));
    $to = $parseDate(request('to'));
    if ($from && $to && $from > $to) {
        [$from, $to] = [$to, $from];
    }

    $requests = \App\Models\ServiceRequest::query()
        ->when(in_array($kind, ['residential', 'commercial'], true), fn($query) => $query->where('request_kind', $kind))
        ->when($date === 'today', fn($query) => $query->whereDate('sent_at', today()))
        ->when($from, fn($query) => $query->whereDate('sent_at', '>=', $from))
        ->when($to, fn($query) => $query->whereDate('sent_at', '<=', $to))
        ->when($dispatch === 'assigned', fn($query) => $query->whereNotNull('dispatch')->where('dispatch', '!=', ''))
        ->when($dispatch === 'unassigned', function ($query) {
            $query->where(function ($query) {
                $query->whereNull('dispatch')->orWhere('dispatch', '');
            });
        })
        ->when($payment === 'paid', fn($query) => $query->where('payment_state', '1'))
        ->when($payment === 'unpaid', function ($query) {
            $query->where(function ($query) {
                $query->whereNull('payment_state')->orWhere('payment_state', '!=', '1');
            });
        })
        ->latest()
        ->get();
    $dispatchUsers = \App\Models\User::query()
        ->whereIn('user_rank', [1, 2])
        ->orderBy('name')
        ->get()
        ->keyBy('id');

    return view('admin.service_requests', compact('requests', 'kind', 'date', 'dispatch', 'payment', 'from', 'to', 'dispatchUsers'));
})->name('admin.service_requests')->middleware('auth');

Route::get('/admin/commercial-requests', [CommercialRequestController::class, 'index'])
    ->name('admin.commercial_requests')
    ->middleware('auth');

Route::get('/admin/commercial-requests/{commercialRequest}', [CommercialRequestController::class, 'show'])
    ->name('admin.commercial_request.show')
    ->middleware('auth');

// Admin: show single service request details (auth protected)
Route::get('/admin/service-requests/{id}', function ($id) {
    $r = \App\Models\ServiceRequest::findOrFail($id);
    $dispatchUsers = \App\Models\User::query()
        ->whereIn('user_rank', [1, 2])
        ->orderBy('name')
        ->get();

    return view('admin.service_request_detail', [
        'request' => $r,
        'dispatchUsers' => $dispatchUsers,
    ]);
})->name('admin.service_request.show')->middleware('auth');

Route::patch('/admin/service-requests/{id}', function (Request $request, int $id): \Illuminate\Http\RedirectResponse {
    $serviceRequest = \App\Models\ServiceRequest::findOrFail($id);

    $data = $request->validate([
        'dispatch' => [
            'nullable',
            'integer',
            Rule::exists('users', 'id')->whereIn('user_rank', [1, 2]),
        ],
        'payment_state' => ['required', 'integer', 'in:0,1'],
        'billed' => ['required', 'integer', 'in:0,1'],
    ]);

    $serviceRequest->update([
        'dispatch' => $data['dispatch'] === '' ? null : $data['dispatch'],
        'payment_state' => (string) $data['payment_state'],
        'billed' => (bool) $data['billed'],
    ]);

    return back()->with('success', 'Service request updated.');
})->name('admin.service_request.update')->middleware('auth');

Route::delete('/admin/service-requests/{id}', function (Request $request, int $id) {
    $serviceRequest = \App\Models\ServiceRequest::findOrFail($id);
    $serviceRequest->delete();

    if ($request->wantsJson()) {
        return response()->json(['success' => true]);
    }

    return back()->with('success', 'Service request deleted.');
})->name('admin.service_request.destroy')->middleware('auth');

// Temporary test route to verify mail sending (remove in production)
Route::get('/mail-test', function () {
    try {
        \Illuminate\Support\Facades\Mail::raw('Test email from application at ' . now(), function ($message) {
            $message->to('imerdjaouicad@gmail.com')
                ->subject('Test email from app');
        });

        return response('Mail sent (no exception). Check inbox/spam.', 200);
    } catch (\Throwable $e) {
        // try fallback to TLS/587
        try {
            config([
                'mail.mailers.smtp.encryption' => 'tls',
                'mail.mailers.smtp.port' => 587,
            ]);

            \Illuminate\Support\Facades\Mail::raw('Test email (fallback) from application at ' . now(), function ($message) {
                $message->to('imerdjaouicad@gmail.com')
                    ->subject('Test email from app (fallback)');
            });

            return response('Mail sent using fallback (TLS/587). Check inbox/spam.', 200);
        } catch (\Throwable $e2) {
            return response('Mail failed: ' . $e->getMessage() . ' | Fallback failed: ' . $e2->getMessage(), 500);
        }
    }
})->name('mail.test');

/*
|--------------------------------------------------------------------------
| Localized Routes
|--------------------------------------------------------------------------
| All routes are grouped under /{locale} and pass through the SetLocale
| middleware which validates the locale, sets it, and persists it.
*/
Route::prefix('{locale}')
    ->where(['locale' => 'en|fr'])
    ->middleware('locale')
    ->group(function () {
        Route::get('/', function () {
            $testimonials = \App\Models\Testimonial::latest()->get();
            $sliderDirectory = public_path('assets/images/Slider');
            $heroSlides = [];

            if (is_dir($sliderDirectory)) {
                $heroSlides = collect(scandir($sliderDirectory) ?: [])
                    ->filter(function ($file) use ($sliderDirectory) {
                        return is_file($sliderDirectory . DIRECTORY_SEPARATOR . $file)
                            && in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp', 'gif'], true);
                    })
                    ->sort()
                    ->map(fn($file) => 'assets/images/Slider/' . $file)
                    ->values()
                    ->all();
            }

            $zipcodeStatuses = \App\Models\Zipcode::pluck('status', 'zip');

            return view('home', compact('testimonials', 'heroSlides', 'zipcodeStatuses'));
        })->name('home');

        Route::get('/service', function () {
            $brandsByType = \App\Models\Brand::query()
                ->where('status', true)
                ->orderBy('name')
                ->get()
                ->groupBy('type')
                ->map(fn($brands) => $brands->pluck('name')->values());

            $applianceTypes = \App\Models\ApplianceType::query()
                ->where('status', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->map(fn($type) => $type->nameFor(app()->getLocale()))
                ->values();

            return view('service', [
                'applianceTypes' => $applianceTypes,
                'residentialBrands' => $brandsByType->get('residential', collect())->values(),
                'commercialBrands' => $brandsByType->get('commercial', collect())->values(),
            ]);
        })->name('service');

        // Service request submission from the wizard
        Route::post('/service-request', [ServiceRequestController::class, 'store'])->name('service.request.store');

        // Commercial service request submission uses the same unified service_requests table.
        Route::post('/service-commercial-request', [ServiceRequestController::class, 'store'])->name('commercial.request.store');

        Route::get('/empty', function () {
            return view('empty');
        })->name('empty');
    });

// Auth routes (simple)
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.post');
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
