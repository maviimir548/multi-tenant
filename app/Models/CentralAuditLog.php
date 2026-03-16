<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class CentralAuditLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'payload',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'payload' => 'array',
    ];

    public static function record(Request $request, string $action, array $payload = []): void
    {
        self::query()->create([
            'user_id' => $request->user()?->id,
            'action' => $action,
            'payload' => $payload,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }
}
