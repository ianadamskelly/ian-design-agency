<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'short_description',
        'best_for',
        'outcome',
        'starting_price',
        'currency',
        'pricing_label',
        'timeline',
        'cta_text',
        'cta_url',
        'featured_image',
        'is_featured',
        'is_published',
        'sort_order',
        'seo_title',
        'seo_description',
    ];

    protected function casts(): array
    {
        return [
            'starting_price' => 'decimal:2',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function items()
    {
        return $this->hasMany(PackageItem::class)->orderBy('sort_order');
    }

    public function services()
    {
        return $this->belongsToMany(Service::class);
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
