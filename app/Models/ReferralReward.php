<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferralReward extends Model
{
    public const STATUSES = [
        'pending' => 'Pending',
        'approved' => 'Approved',
        'redeemed' => 'Redeemed',
        'void' => 'Void',
    ];

    protected $fillable = [
        'referral_profile_id',
        'beneficiary_customer_id',
        'source_order_id',
        'beneficiary_type',
        'discount_percent',
        'status',
        'redeemed_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'redeemed_at' => 'datetime',
        ];
    }

    public function referralProfile()
    {
        return $this->belongsTo(ReferralProfile::class);
    }

    public function beneficiary()
    {
        return $this->belongsTo(Customer::class, 'beneficiary_customer_id');
    }

    public function sourceOrder()
    {
        return $this->belongsTo(Order::class, 'source_order_id');
    }
}
