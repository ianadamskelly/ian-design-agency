<?php

namespace App\Actions;

use App\Mail\CustomerDownloadLinksReady;
use App\Models\Order;
use App\Support\ReferralTracker;
use Illuminate\Support\Facades\Mail;

class MarkOrderAsPaidAction
{
    public function __construct(
        private readonly EnsureOrderDownloadsAction $ensureDownloads,
    ) {}

    public function execute(Order $order): Order
    {
        $order->update([
            'payment_status' => 'paid',
            'fulfillment_status' => 'fulfilled',
            'paid_at' => now(),
        ]);

        $order = $this->ensureDownloads->execute($order)->load(['customer', 'downloads.productFile']);

        if ($order->customer?->email) {
            Mail::to($order->customer->email)->queue(new CustomerDownloadLinksReady($order));
        }

        app(ReferralTracker::class)->recordPaidOrder($order);

        return $order;
    }
}
