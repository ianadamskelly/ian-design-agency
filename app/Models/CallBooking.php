<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CallBooking extends Model
{
    public const STATUSES = [
        'scheduled' => 'Scheduled',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
        'no_show' => 'No Show',
    ];

    protected $fillable = [
        'lead_id',
        'scheduled_at',
        'duration_minutes',
        'timezone',
        'status',
        'admin_notes',
        'cancelled_at',
        'call_reminder_notified_at',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'call_reminder_notified_at' => 'datetime',
            'duration_minutes' => 'integer',
        ];
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }
}
