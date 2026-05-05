<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResourceDownload extends Model
{
    protected $fillable = [
        'free_resource_id',
        'lead_id',
        'token',
        'name',
        'email',
        'phone',
        'ip_address',
        'user_agent',
        'download_count',
        'downloaded_at',
    ];

    protected function casts(): array
    {
        return [
            'downloaded_at' => 'datetime',
        ];
    }

    public function freeResource()
    {
        return $this->belongsTo(FreeResource::class);
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function getRouteKeyName(): string
    {
        return 'token';
    }
}
