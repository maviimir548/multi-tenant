<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReviewProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'location_id',
        'platform',
        'external_id',
        'access_token',
        'refresh_token',
        'token_expires_at',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'token_expires_at' => 'datetime',
            'meta' => 'array',
        ];
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
