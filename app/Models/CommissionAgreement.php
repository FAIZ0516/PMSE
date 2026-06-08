<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommissionAgreement extends Model
{
    protected $fillable = [
        'agent_id',
        'guide_id',
        'package_split_percentage',
        'retail_commission_percentage',
        'status',
        'notes',
    ];

    protected $casts = [
        'package_split_percentage' => 'decimal:2',
        'retail_commission_percentage' => 'decimal:2',
    ];

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function guide()
    {
        return $this->belongsTo(User::class, 'guide_id');
    }
}
