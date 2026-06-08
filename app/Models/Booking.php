<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'traveler_id',
        'guide_id',
        'agreement_id',
        'tour_date',
        'hours',
        'party_size',
        'destination',
        'status',
        'base_price',
        'overtime_price',
        'cross_border_surcharge',
        'total_price',
        'deposit_paid',
        'cancellation_payout',
        'payment_status',
        'cancellation_reason',
    ];

    protected $casts = [
        'tour_date' => 'date',
        'base_price' => 'decimal:2',
        'overtime_price' => 'decimal:2',
        'cross_border_surcharge' => 'decimal:2',
        'total_price' => 'decimal:2',
        'deposit_paid' => 'decimal:2',
        'cancellation_payout' => 'decimal:2',
    ];

    public function traveler()
    {
        return $this->belongsTo(User::class, 'traveler_id');
    }

    public function guide()
    {
        return $this->belongsTo(User::class, 'guide_id');
    }

    public function agreement()
    {
        return $this->belongsTo(CommissionAgreement::class, 'agreement_id');
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }
}
