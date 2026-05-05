<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class FreeResource extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'resource_type',
        'file_path',
        'preview_image',
        'related_service_id',
        'related_package_id',
        'is_published',
        'seo_title',
        'seo_description',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    public function downloads()
    {
        return $this->hasMany(ResourceDownload::class);
    }

    public function relatedService()
    {
        return $this->belongsTo(Service::class, 'related_service_id');
    }

    public function relatedPackage()
    {
        return $this->belongsTo(Package::class, 'related_package_id');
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
