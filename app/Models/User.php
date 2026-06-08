<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function guideProfile()
    {
        return $this->hasOne(GuideProfile::class);
    }

    public function calendars()
    {
        return $this->hasMany(Calendar::class, 'guide_id');
    }

    public function bookingsAsTraveler()
    {
        return $this->hasMany(Booking::class, 'traveler_id');
    }

    public function bookingsAsGuide()
    {
        return $this->hasMany(Booking::class, 'guide_id');
    }

    public function agreementsAsAgent()
    {
        return $this->hasMany(CommissionAgreement::class, 'agent_id');
    }

    public function agreementsAsGuide()
    {
        return $this->hasMany(CommissionAgreement::class, 'guide_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'guide_id');
    }

    // Role checkers
    public function isTraveler() { return $this->role === 'traveler'; }
    public function isGuide() { return $this->role === 'guide'; }
    public function isAgent() { return $this->role === 'agent'; }
}
