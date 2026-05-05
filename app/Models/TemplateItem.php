<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class TemplateItem extends Model
{
    public const ACCESS_TYPES = [
        'public' => 'Public',
        'member' => 'Member only',
        'purchased' => 'Purchased product',
    ];

    protected $fillable = [
        'template_category_id',
        'related_product_id',
        'title',
        'slug',
        'short_description',
        'description',
        'access_type',
        'preview_image',
        'file_path',
        'file_name',
        'is_featured',
        'is_published',
        'download_count',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function category()
    {
        return $this->belongsTo(TemplateCategory::class, 'template_category_id');
    }

    public function relatedProduct()
    {
        return $this->belongsTo(Product::class, 'related_product_id');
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
