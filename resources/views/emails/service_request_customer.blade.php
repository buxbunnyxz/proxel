<div style="font-family: Arial, Helvetica, sans-serif; font-size: 14px; color: #333;">
    <h2>{{ __('service.email.customer_heading') }}</h2>

    <p>{!! nl2br(e(__('service.success_message'))) !!}</p>

    <p>
        <strong>{{ __('service.email.request_id_label') }}:</strong> #{{ e($request->formatted_request_id) }}
    </p>

    <div style="text-align:center;margin-top:30px;">
        <img src="{{ asset('assets/images/logo.png') }}" alt="Proxel Service" style="max-width:160px;height:auto;">
    </div>
</div>
