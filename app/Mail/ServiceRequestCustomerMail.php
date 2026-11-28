<?php

namespace App\Mail;

use App\Models\ServiceRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ServiceRequestCustomerMail extends Mailable
{
    use Queueable, SerializesModels;

    public ServiceRequest $requestModel;

    public function __construct(ServiceRequest $requestModel)
    {
        $this->requestModel = $requestModel;
    }

    public function build(): self
    {
        $locale = app()->getLocale();

        return $this->from(config('mail.from.address', 'forms@proxel.ca'), config('mail.from.name', 'Proxel Service'))
            ->locale($locale)
            ->subject(__('service.email.customer_subject', ['id' => $this->requestModel->formatted_request_id]))
            ->view('emails.service_request_customer')
            ->with(['request' => $this->requestModel]);
    }
}
