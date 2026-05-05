<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PublicAsset
{
    public static function url(?string $path): ?string
    {
        if (! filled($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        if (Str::startsWith($path, ['images/', 'build/'])) {
            return file_exists(public_path($path)) ? asset($path) : null;
        }

        return Storage::disk('public')->exists($path) ? asset('storage/'.$path) : null;
    }
}
