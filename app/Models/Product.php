<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class Product extends Model
{
    protected $fillable = [
        'product_category_id',
        'title',
        'slug',
        'short_description',
        'description',
        'price',
        'sale_price',
        'currency',
        'preview_image',
        'gallery',
        'included_files',
        'instructions',
        'related_service_id',
        'related_package_id',
        'is_featured',
        'is_published',
        'seo_title',
        'seo_description',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'gallery' => 'array',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    protected function includedFiles(): Attribute
    {
        return Attribute::make(
            get: fn ($value): array => $this->normalizeIncludedFiles($value),
            set: fn ($value): string => json_encode($this->normalizeIncludedFiles($value)),
        );
    }

    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function files()
    {
        return $this->hasMany(ProductFile::class);
    }

    public function relatedService()
    {
        return $this->belongsTo(Service::class, 'related_service_id');
    }

    public function relatedPackage()
    {
        return $this->belongsTo(Package::class, 'related_package_id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function testimonials()
    {
        return $this->hasMany(Testimonial::class);
    }

    public function getActivePriceAttribute(): string
    {
        return $this->sale_price ?? $this->price;
    }

    public function getIncludedFilesListAttribute(): array
    {
        return $this->included_files;
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    private function normalizeIncludedFiles(mixed $files): array
    {
        if (is_string($files)) {
            $decoded = json_decode($files, true);

            $files = json_last_error() === JSON_ERROR_NONE ? $decoded : $files;
        }

        return collect(Arr::wrap($files))
            ->filter(fn ($file): bool => filled($file))
            ->values()
            ->all();
    }
}
