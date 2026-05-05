<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadNote extends Model
{
    public const TYPES = [
        'note' => 'Note',
        'call' => 'Call',
        'email' => 'Email',
        'whatsapp' => 'WhatsApp',
        'meeting' => 'Meeting',
        'status_change' => 'Status Change',
        'reminder' => 'Reminder',
    ];

    protected $fillable = [
        'lead_id',
        'user_id',
        'type',
        'note',
        'outcome',
        'remind_at',
    ];

    protected function casts(): array
    {
        return [
            'remind_at' => 'datetime',
        ];
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
