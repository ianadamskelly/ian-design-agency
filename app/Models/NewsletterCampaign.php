<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class NewsletterCampaign extends Model
{
    public const STATUSES = [
        'draft' => 'Draft',
        'scheduled' => 'Scheduled',
        'sending' => 'Sending',
        'sent' => 'Sent',
    ];

    protected $fillable = [
        'title',
        'subject',
        'preview_text',
        'body',
        'cta_label',
        'cta_url',
        'segment_source',
        'status',
        'recipient_count',
        'sent_count',
        'scheduled_at',
        'sent_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'sent_at' => 'datetime',
        ];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function sends()
    {
        return $this->hasMany(NewsletterCampaignSend::class);
    }

    public function scopeReadyToSend(Builder $query): Builder
    {
        return $query
            ->whereIn('status', ['draft', 'scheduled'])
            ->where(function (Builder $query): void {
                $query
                    ->whereNull('scheduled_at')
                    ->orWhere('scheduled_at', '<=', now());
            });
    }
}
