<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Download extends Model
{
    protected $fillable = [
        'order_id',
        'product_file_id',
        'customer_id',
        'token',
        'download_count',
        'expires_at',
        'last_downloaded_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'last_downloaded_at' => 'datetime',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function productFile()
    {
        return $this->belongsTo(ProductFile::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
