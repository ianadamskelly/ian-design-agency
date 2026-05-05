<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class SifaloPayClient
{
    public function checkout(Order $order, string $returnUrl): array
    {
        $response = $this->request()
            ->post($this->gatewayUrl(), [
                'amount' => (string) $order->total,
                'gateway' => 'checkout',
                'currency' => $order->currency,
                'return_url' => $returnUrl,
            ])
            ->throw()
            ->json();

        if (blank($response['key'] ?? null) || blank($response['token'] ?? null)) {
            throw new RuntimeException('Sifalopay did not return checkout credentials.');
        }

        return $response;
    }

    public function verify(?string $sid = null, ?string $orderId = null): array
    {
        $payload = filled($sid) ? ['sid' => $sid] : ['order_id' => $orderId];

        return $this->request()
            ->post($this->verifyUrl(), $payload)
            ->throw()
            ->json();
    }

    public function checkoutRedirectUrl(string $key, string $token): string
    {
        return rtrim(config('services.sifalopay.checkout_url'), '/').'/?'.http_build_query([
            'key' => $key,
            'token' => $token,
        ]);
    }

    public function configured(): bool
    {
        return filled(config('services.sifalopay.username')) && filled(config('services.sifalopay.password'));
    }

    private function request(): PendingRequest
    {
        if (! $this->configured()) {
            throw new RuntimeException('Sifalopay credentials are not configured.');
        }

        return Http::withBasicAuth(
            config('services.sifalopay.username'),
            config('services.sifalopay.password'),
        )->acceptJson();
    }

    private function gatewayUrl(): string
    {
        return config('services.sifalopay.gateway_url');
    }

    private function verifyUrl(): string
    {
        return config('services.sifalopay.verify_url');
    }
}
