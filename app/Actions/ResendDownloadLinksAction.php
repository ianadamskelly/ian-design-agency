<?php

namespace App\Actions;

use App\Mail\CustomerDownloadLinksReady;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;

class ResendDownloadLinksAction
{
    public function execute(Order $order): Order
    {
        $order->loadMissing(['customer', 'downloads.productFile']);

        if ($order->payment_status !== 'paid' || $order->downloads->isEmpty() || ! $order->customer?->email) {
            return $order;
        }

        Mail::to($order->customer->email)->queue(new CustomerDownloadLinksReady($order));

        return $order;
    }
}
