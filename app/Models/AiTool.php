<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AiTool extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'tool_type',
        'prompt_template',
        'input_schema',
        'daily_limit',
        'requires_membership',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'input_schema' => 'array',
            'requires_membership' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function runs()
    {
        return $this->hasMany(AiToolRun::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
