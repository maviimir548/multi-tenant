<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'external_location_id',
        'timezone',
        'address_line_1',
        'address_line_2',
        'city',
        'state',
        'postal_code',
        'country',
    ];

    public function reviewProfiles(): HasMany
    {
        return $this->hasMany(ReviewProfile::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
