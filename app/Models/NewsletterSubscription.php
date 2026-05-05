<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class NewsletterSubscription extends Model
{
    public const STATUSES = [
        'subscribed' => 'Subscribed',
        'unsubscribed' => 'Unsubscribed',
    ];

    protected $fillable = [
        'email',
        'name',
        'phone',
        'source',
        'status',
        'unsubscribe_token',
        'subscribed_at',
        'unsubscribed_at',
    ];

    protected function casts(): array
    {
        return [
            'subscribed_at' => 'datetime',
            'unsubscribed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (NewsletterSubscription $subscription): void {
            $subscription->unsubscribe_token ??= Str::random(48);
            $subscription->subscribed_at ??= now();
        });
    }

    public function campaignSends()
    {
        return $this->hasMany(NewsletterCampaignSend::class);
    }

    public function scopeSubscribed($query)
    {
        return $query->where('status', 'subscribed');
    }
}
