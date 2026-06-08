<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuideProfile extends Model
{
    protected $fillable = [
        'user_id',
        'bio',
        'license_number',
        'motac_verified',
        'verified_badge',
        'languages',
        'niches',
        'base_daily_rate',
        'hourly_overtime_rate',
        'location',
        'profile_photo'
    ];

    protected $casts = [
        'languages' => 'array',
        'niches' => 'array',
        'motac_verified' => 'boolean',
        'verified_badge' => 'boolean',
        'base_daily_rate' => 'decimal:2',
        'hourly_overtime_rate' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
