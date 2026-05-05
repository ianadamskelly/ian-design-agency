<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MediaItem extends Model
{
    protected $fillable = [
        'uploaded_by',
        'disk',
        'file_path',
        'file_name',
        'mime_type',
        'file_size',
        'alt_text',
        'caption',
        'category',
    ];

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
