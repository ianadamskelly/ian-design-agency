<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    public const STATUSES = [
        'planned' => 'Planned',
        'in_progress' => 'In Progress',
        'waiting_on_client' => 'Waiting on Client',
        'delivered' => 'Delivered',
        'completed' => 'Completed',
        'paused' => 'Paused',
        'cancelled' => 'Cancelled',
    ];

    protected $fillable = [
        'lead_id',
        'customer_id',
        'title',
        'project_type',
        'status',
        'budget_range',
        'starts_at',
        'due_at',
        'completed_at',
        'delivery_link',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'date',
            'due_at' => 'date',
            'completed_at' => 'date',
        ];
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function testimonials()
    {
        return $this->hasMany(Testimonial::class);
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereNotIn('status', ['completed', 'cancelled']);
    }
}
