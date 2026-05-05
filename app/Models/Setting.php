<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'type',
        'group',
    ];

    public static function string(string $key, ?string $fallback = null): ?string
    {
        return static::query()->where('key', $key)->value('value') ?: $fallback;
    }
}
