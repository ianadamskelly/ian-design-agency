<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageItem extends Model
{
    protected $fillable = [
        'package_id',
        'title',
        'description',
        'sort_order',
    ];

    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}
