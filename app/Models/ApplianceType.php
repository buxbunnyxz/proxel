<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplianceType extends Model
{
    protected $fillable = [
        'name_fr',
        'name_en',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function nameFor(string $locale): string
    {
        return $locale === 'en' ? $this->name_en : $this->name_fr;
    }
}
