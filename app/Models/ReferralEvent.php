<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferralEvent extends Model
{
    protected $fillable = [
        'referral_profile_id',
        'lead_id',
        'order_id',
        'referred_customer_id',
        'event_type',
    ];

    public function referralProfile()
    {
        return $this->belongsTo(ReferralProfile::class);
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function referredCustomer()
    {
        return $this->belongsTo(Customer::class, 'referred_customer_id');
    }
}
