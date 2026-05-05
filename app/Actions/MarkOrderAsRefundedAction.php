<?php

namespace App\Actions;

use App\Models\Order;

class MarkOrderAsRefundedAction
{
    public function execute(Order $order): Order
    {
        $order->update([
            'payment_status' => 'refunded',
            'fulfillment_status' => 'fulfilled',
        ]);

        return $order->refresh();
    }
}
