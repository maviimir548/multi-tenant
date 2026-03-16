<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IntegrationSetting extends Model
{
    protected $fillable = [
        'provider',
        'client_id',
        'client_secret',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];
}
