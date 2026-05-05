<?php

namespace App\Observers;

use App\Models\Order;

class OrderObserver
{
    public function updated(Order $order): void
    {
        foreach (['payment_status', 'fulfillment_status', 'payment_method', 'payment_reference', 'sifalopay_status'] as $field) {
            if (! $order->wasChanged($field)) {
                continue;
            }

            $order->activities()->create([
                'user_id' => auth()->id(),
                'event' => 'order_updated',
                'field' => $field,
                'old_value' => $order->getOriginal($field),
                'new_value' => $order->{$field},
            ]);
        }

        if ($order->wasChanged('payment_proof_path')) {
            $order->activities()->create([
                'user_id' => auth()->id(),
                'event' => 'payment_proof_uploaded',
                'field' => 'payment_proof_path',
                'old_value' => $order->getOriginal('payment_proof_original_name'),
                'new_value' => $order->payment_proof_original_name,
            ]);
        }
    }
}
