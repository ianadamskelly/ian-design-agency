<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'customer_id',
        'lead_id',
        'referral_profile_id',
        'subtotal',
        'discount_total',
        'total',
        'currency',
        'payment_method',
        'payment_status',
        'fulfillment_status',
        'notes',
        'payment_proof_path',
        'payment_proof_original_name',
        'payment_reference',
        'payment_submitted_at',
        'sifalopay_key',
        'sifalopay_token',
        'sifalopay_sid',
        'sifalopay_status',
        'sifalopay_response',
        'sifalopay_verified_at',
        'sifalopay_failure_notified_at',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'discount_total' => 'decimal:2',
            'total' => 'decimal:2',
            'paid_at' => 'datetime',
            'payment_submitted_at' => 'datetime',
            'sifalopay_response' => 'array',
            'sifalopay_verified_at' => 'datetime',
            'sifalopay_failure_notified_at' => 'datetime',
        ];
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function referralProfile()
    {
        return $this->belongsTo(ReferralProfile::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function downloads()
    {
        return $this->hasMany(Download::class);
    }

    public function activities()
    {
        return $this->hasMany(OrderActivity::class);
    }

    public function getRouteKeyName(): string
    {
        return 'order_number';
    }
}
