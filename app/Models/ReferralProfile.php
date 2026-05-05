<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ReferralProfile extends Model
{
    protected $fillable = [
        'customer_id',
        'code',
        'status',
        'reward_percent',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function events()
    {
        return $this->hasMany(ReferralEvent::class);
    }

    public function rewards()
    {
        return $this->hasMany(ReferralReward::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }
}
