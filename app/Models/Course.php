<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    public const ACCESS_TYPES = [
        'public' => 'Public',
        'member' => 'Member only',
        'purchased' => 'Purchased product',
    ];

    protected $fillable = [
        'related_product_id',
        'title',
        'slug',
        'short_description',
        'description',
        'access_type',
        'featured_image',
        'is_featured',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function relatedProduct()
    {
        return $this->belongsTo(Product::class, 'related_product_id');
    }

    public function modules()
    {
        return $this->hasMany(CourseModule::class);
    }

    public function lessons()
    {
        return $this->hasManyThrough(CourseLesson::class, CourseModule::class);
    }

    public function enrollments()
    {
        return $this->hasMany(CourseEnrollment::class);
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
