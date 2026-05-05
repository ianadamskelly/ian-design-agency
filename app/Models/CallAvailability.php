<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CallAvailability extends Model
{
    public const WEEKDAYS = [
        0 => 'Sunday',
        1 => 'Monday',
        2 => 'Tuesday',
        3 => 'Wednesday',
        4 => 'Thursday',
        5 => 'Friday',
        6 => 'Saturday',
    ];

    protected $fillable = [
        'weekday',
        'starts_at',
        'ends_at',
        'slot_minutes',
        'buffer_minutes',
        'is_active',
        'label',
    ];

    protected function casts(): array
    {
        return [
            'weekday' => 'integer',
            'slot_minutes' => 'integer',
            'buffer_minutes' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
