<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommercialServiceRequest extends Model
{
    use HasFactory;

    protected $table = 'commercial_service_requests';

    protected $fillable = [
        'project_phase',
        'address',
        'unit_number',
        'contract_number',
        'request_date',

        'merchant_name',
        'merchant_contact',
        'merchant_phone',
        'merchant_email',

        'problem_description',
        'brand',
        'device_type',
        'model',
        'serial_number',

        'onsite_contact_name',
        'onsite_contact_phone',
        'onsite_contact_email',

        'media_path',
    ];

    protected $casts = [
        'request_date' => 'date',
    ];

    public function getMediaPathsAttribute()
    {
        if (empty($this->media_path)) {
            return [];
        }

        $decoded = json_decode($this->media_path, true);

        return is_array($decoded) ? array_values($decoded) : [$this->media_path];
    }
}
