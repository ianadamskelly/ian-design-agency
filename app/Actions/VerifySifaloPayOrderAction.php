<?php

namespace App\Actions;

use App\Models\Order;
use App\Services\SifaloPayClient;
use App\Support\AdminNotifier;

class VerifySifaloPayOrderAction
{
    public function __construct(
        private readonly SifaloPayClient $client,
        private readonly MarkOrderAsPaidAction $markPaid,
        private readonly AdminNotifier $adminNotifier,
    ) {}

    public function execute(Order $order, ?string $sid = null): Order
    {
        $verification = $this->client->verify($sid ?: $order->sifalopay_sid, $order->order_number);
        $status = $verification['status'] ?? null;

        $order->update([
            'payment_method' => 'sifalopay',
            'sifalopay_sid' => $verification['sid'] ?? $sid ?? $order->sifalopay_sid,
            'sifalopay_status' => $status ?: ($verification['code'] ?? null),
            'sifalopay_response' => $verification,
            'sifalopay_verified_at' => now(),
        ]);

        $order->refresh();

        if ($order->payment_status !== 'paid' && $this->verificationIsSuccessful($order, $verification)) {
            return $this->markPaid->execute($order);
        }

        if ($this->verificationHasFailed($verification) && blank($order->sifalopay_failure_notified_at)) {
            $order->update(['sifalopay_failure_notified_at' => now()]);
            $this->adminNotifier->failedSifaloPayCheck($order->refresh());
        }

        return $order;
    }

    public function verificationIsSuccessful(Order $order, array $verification): bool
    {
        $status = strtolower((string) ($verification['status'] ?? ''));
        $code = (string) ($verification['code'] ?? '');

        if ($status !== 'success' && $code !== '601') {
            return false;
        }

        if (! isset($verification['amount'])) {
            return true;
        }

        return (float) $verification['amount'] >= (float) $order->total;
    }

    private function verificationHasFailed(array $verification): bool
    {
        $status = strtolower((string) ($verification['status'] ?? ''));
        $code = (string) ($verification['code'] ?? '');

        return $status === 'failure' || in_array($code, ['600', '604'], true);
    }
}
