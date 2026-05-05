<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductFile extends Model
{
    protected $fillable = [
        'product_id',
        'file_name',
        'file_path',
        'file_size',
        'mime_type',
        'download_limit',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function downloads()
    {
        return $this->hasMany(Download::class);
    }
}
