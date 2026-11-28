<div style="font-family: Arial, Helvetica, sans-serif; font-size: 14px; color: #333;">
    @php
        $safe = fn($v) => is_array($v) ? implode(', ', $v) : $v;
    @endphp
    <h2>Proxel Service - New service request - #{{ e($safe($request->formatted_request_id)) }}</h2>

    <h3>Customer information:</h3>
    <p>
        <strong>Request type:</strong> {{ e(ucfirst($safe($request->request_kind ?? 'residential'))) }}<br>
        <strong>{{ ($request->request_kind ?? 'residential') === 'commercial' ? 'Business name' : 'Name' }}:</strong>
        {{ e($safe($request->name)) }}<br>
        <strong>Address:</strong> {!! nl2br(e($safe($request->address))) !!}<br>
        <strong>Apartment:</strong> {{ e($safe($request->apartment)) }}<br>
        <strong>City:</strong> {{ e($safe($request->city)) }}<br>
        <strong>Province:</strong> {{ e($safe($request->province)) }}<br>
        <strong>Postal code:</strong> {{ e($safe($request->postal_code)) }}<br>
        <strong>Phone:</strong> {{ e($safe($request->phone)) }}<br>
        <strong>E-mail:</strong> {{ e($safe($request->email)) }}<br>
    </p>

    <h3>Device information:</h3>
    <p>
        <strong>Device brand:</strong> {{ e($safe($request->brand)) }}<br>
        <strong>Appliance kind:</strong> {{ e($safe($request->type)) }}<br>
        <strong>Model number:</strong> {{ e($safe($request->model_number)) }}<br>
        <strong>Serial number (if known):</strong> {{ e($safe($request->serial_number)) }}<br>
        <strong>Under warranty:</strong> {{ $request->warranty_under ? 'Yes' : 'No' }}<br>
        @if ($request->warranty_under)
            <strong>Warranty until:</strong> {{ optional($request->warranty_until)->toDateString() ?? '-' }}
        @endif
    </p>

    <h3>Description of the problem:</h3>
    <p>{!! nl2br(e($safe($request->problem_desc))) !!}</p>

    @if ($request->media_paths)
        <h3>Attached media</h3>
        @foreach ($request->media_paths as $mediaPath)
            @php
                $ext = strtolower(pathinfo($mediaPath, PATHINFO_EXTENSION));
                $url = asset('storage/' . $mediaPath);
            @endphp

            @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif']))
                <a href="{{ $url }}" target="_blank" style="display:inline-block;margin:6px;">
                    <img src="{{ $url }}" alt="Attached image"
                        style="width:150px;height:110px;object-fit:cover;border:1px solid #ddd;padding:4px;border-radius:4px;">
                </a>
            @elseif(in_array($ext, ['mp4', 'webm', 'avi', 'mov']))
                <p>
                    <video controls style="max-width:100%">
                        <source src="{{ $url }}" type="video/{{ $ext }}">
                        Your browser does not support the video tag.
                    </video>
                </p>
            @else
                <p>Media attached: <a href="{{ $url }}">Download</a></p>
            @endif
        @endforeach
    @endif

    <div style="text-align:center;margin-top:30px;">
        <img src="{{ asset('assets/images/logo.png') }}" alt="Proxel Service" style="max-width:160px;height:auto;">
    </div>
</div>
