<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    use HasFactory;

    protected $table = 'service_requests';

    protected $fillable = [
        'short_id',
        'request_kind',
        'sent_at',
        'brand',
        'type',
        'model_number',
        'serial_number',
        'problem_desc',
        'warranty_under',
        'warranty_until',
        'name',
        'address',
        'apartment',
        'city',
        'province',
        'postal_code',
        'phone',
        'email',
        'media_path',
        'dispatch',
        'payment_state',
        'billed',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'warranty_under' => 'boolean',
        'warranty_until' => 'date',
        'billed' => 'boolean',
    ];

    public function getRequestCodePrefixAttribute(): string
    {
        return $this->request_kind === 'commercial' ? 'PSRC' : 'PSR';
    }

    public function getFormattedRequestIdAttribute(): string
    {
        return $this->request_code_prefix . '-' . $this->short_id;
    }

    public function getMediaPathsAttribute()
    {
        if (empty($this->media_path)) {
            return [];
        }

        $decoded = json_decode($this->media_path, true);

        return is_array($decoded) ? array_values($decoded) : [$this->media_path];
    }

    public static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->sent_at)) {
                $model->sent_at = now();
            }

            if (empty($model->request_kind)) {
                $model->request_kind = 'residential';
            }

            // Ensure a temporary short_id is present so the DB (non-nullable column)
            // accepts the insert. It will be replaced after create with the
            // zero-padded sequential value.
            if (empty($model->short_id)) {
                // Use a short random temporary token (fits the 5-char column)
                // to avoid inserting a duplicate placeholder like '000'. This
                // value will be replaced in the `created` hook with the
                // sequential zero-padded id.
                $model->short_id = Str::upper(Str::random(5));
            }
        });

        // After create, assign a sequential, zero-padded short id (e.g. 001, 002)
        static::created(function ($model) {
            // If the temporary placeholder '000' was used (to satisfy a
            // non-nullable DB column) or the current value isn't a 3-digit
            // code, replace it with a zero-padded sequential code based on
            // the auto-increment `id` (e.g. 001, 002).
            if ($model->short_id === '000' || !preg_match('/^\d{3}$/', $model->short_id)) {
                $code = str_pad((string) $model->id, 3, '0', STR_PAD_LEFT);
                $model->short_id = $code;
                $model->saveQuietly();
            }
        });
    }
}
