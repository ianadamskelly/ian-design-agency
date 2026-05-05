<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    public const STATUSES = [
        'visible' => 'Visible in context',
        'hidden' => 'Hidden',
        'needs_review' => 'Needs review',
    ];

    public const SOURCE_TYPES = [
        'admin' => 'Admin entered',
        'portal' => 'Client portal',
        'product' => 'Product review',
    ];

    protected $fillable = [
        'name',
        'role',
        'organization',
        'quote',
        'rating',
        'image',
        'customer_id',
        'service_id',
        'case_study_id',
        'product_id',
        'project_id',
        'source_type',
        'status',
        'moderation_notes',
        'submitted_at',
        'is_featured',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'submitted_at' => 'datetime',
        ];
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function caseStudy()
    {
        return $this->belongsTo(CaseStudy::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('status', 'visible');
    }
}
