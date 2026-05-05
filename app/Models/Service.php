<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'short_description',
        'hero_headline',
        'hero_subheadline',
        'problem_statement',
        'solution_statement',
        'body',
        'icon',
        'featured_image',
        'sort_order',
        'is_featured',
        'is_published',
        'seo_title',
        'seo_description',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function deliverables()
    {
        return $this->hasMany(ServiceDeliverable::class)->orderBy('sort_order');
    }

    public function packages()
    {
        return $this->belongsToMany(Package::class);
    }

    public function caseStudies()
    {
        return $this->belongsToMany(CaseStudy::class);
    }

    public function testimonials()
    {
        return $this->hasMany(Testimonial::class);
    }

    public function faqs()
    {
        return $this->morphMany(Faq::class, 'faqable')->orderBy('sort_order');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
