<?php

namespace App\Actions;

use App\Models\Download;
use App\Models\Order;
use Illuminate\Support\Str;

class EnsureOrderDownloadsAction
{
    public function execute(Order $order): Order
    {
        if ($order->payment_status !== 'paid') {
            return $order;
        }

        $order->loadMissing(['items.product.files']);

        foreach ($order->items as $item) {
            if (! $item->product) {
                continue;
            }

            foreach ($item->product->files as $file) {
                Download::firstOrCreate(
                    [
                        'order_id' => $order->id,
                        'product_file_id' => $file->id,
                    ],
                    [
                        'customer_id' => $order->customer_id,
                        'token' => Str::random(64),
                        'expires_at' => now()->addDays(14),
                    ],
                );
            }
        }

        return $order->refresh();
    }
}
