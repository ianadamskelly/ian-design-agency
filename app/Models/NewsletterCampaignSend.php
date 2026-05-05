<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsletterCampaignSend extends Model
{
    protected $fillable = [
        'newsletter_campaign_id',
        'newsletter_subscription_id',
        'email',
        'queued_at',
        'sent_at',
    ];

    protected function casts(): array
    {
        return [
            'queued_at' => 'datetime',
            'sent_at' => 'datetime',
        ];
    }

    public function campaign()
    {
        return $this->belongsTo(NewsletterCampaign::class, 'newsletter_campaign_id');
    }

    public function subscription()
    {
        return $this->belongsTo(NewsletterSubscription::class, 'newsletter_subscription_id');
    }
}
