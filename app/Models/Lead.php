<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    public const STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'qualified' => 'Qualified',
        'proposal_sent' => 'Proposal Sent',
        'won' => 'Won',
        'lost' => 'Lost',
        'follow_up_later' => 'Follow Up Later',
        'product_buyer' => 'Product Buyer',
        'retainer_client' => 'Retainer Client',
    ];

    public const PRIORITIES = [
        'low' => 'Low',
        'normal' => 'Normal',
        'high' => 'High',
        'urgent' => 'Urgent',
    ];

    public const FOLLOW_UP_CHANNELS = [
        'whatsapp' => 'WhatsApp',
        'email' => 'Email',
        'phone' => 'Phone Call',
        'meeting' => 'Meeting',
    ];

    protected $fillable = [
        'name',
        'email',
        'phone',
        'organization_name',
        'organization_type',
        'service_interest',
        'budget_range',
        'timeline',
        'message',
        'source',
        'source_url',
        'status',
        'assigned_to',
        'referral_profile_id',
        'priority',
        'follow_up_at',
        'follow_up_channel',
        'follow_up_reason',
        'follow_up_completed_at',
        'follow_up_reminder_sent_at',
        'last_contacted_at',
        'converted_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'follow_up_at' => 'datetime',
            'follow_up_completed_at' => 'datetime',
            'follow_up_reminder_sent_at' => 'datetime',
            'last_contacted_at' => 'datetime',
            'converted_at' => 'datetime',
        ];
    }

    public function scopeDueForFollowUp(Builder $query): Builder
    {
        return $query
            ->whereNotNull('follow_up_at')
            ->whereNull('follow_up_completed_at')
            ->where('follow_up_at', '<=', now())
            ->whereNotIn('status', ['won', 'lost']);
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereNotIn('status', ['won', 'lost']);
    }

    public function notes()
    {
        return $this->hasMany(LeadNote::class);
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function referralProfile()
    {
        return $this->belongsTo(ReferralProfile::class);
    }

    public function resourceDownloads()
    {
        return $this->hasMany(ResourceDownload::class);
    }

    public function callBookings()
    {
        return $this->hasMany(CallBooking::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function scopeStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }
}
