<?php

namespace App\Actions;

use App\Models\Customer;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Str;

class CreateOrderAction
{
    public function execute(Product $product, array $data): Order
    {
        $referralProfile = $data['referral_profile'] ?? null;

        $customer = Customer::updateOrCreate(
            ['email' => $data['email'] ?? null],
            [
                'name' => $data['name'],
                'phone' => $data['phone'] ?? null,
                'organization_name' => $data['organization_name'] ?? null,
            ],
        );

        if ($referralProfile && ! $customer->referred_by_referral_profile_id && $referralProfile->customer_id !== $customer->id) {
            $customer->update(['referred_by_referral_profile_id' => $referralProfile->id]);
        }

        $lead = Lead::create([
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'organization_name' => $data['organization_name'] ?? null,
            'service_interest' => $product->relatedService?->title ?: 'Digital product',
            'message' => $data['notes'] ?? null,
            'source' => 'shop',
            'source_url' => $data['source_url'] ?? null,
            'status' => 'product_buyer',
            'referral_profile_id' => $referralProfile?->id,
        ]);

        $price = $product->active_price;

        $order = Order::create([
            'order_number' => $this->orderNumber(),
            'customer_id' => $customer->id,
            'lead_id' => $lead->id,
            'referral_profile_id' => $referralProfile && $referralProfile->customer_id !== $customer->id ? $referralProfile->id : null,
            'subtotal' => $price,
            'discount_total' => 0,
            'total' => $price,
            'currency' => $product->currency,
            'payment_method' => $data['payment_method'] ?? 'manual',
            'payment_status' => 'pending',
            'fulfillment_status' => 'pending',
            'notes' => $data['notes'] ?? null,
        ]);

        if ($referralProfile && $referralProfile->customer_id !== $customer->id) {
            $referralProfile->events()->create([
                'lead_id' => $lead->id,
                'order_id' => $order->id,
                'referred_customer_id' => $customer->id,
                'event_type' => 'order_created',
            ]);
        }

        $order->items()->create([
            'product_id' => $product->id,
            'title' => $product->title,
            'quantity' => 1,
            'unit_price' => $price,
            'total' => $price,
        ]);

        return $order->load(['customer', 'items.product']);
    }

    private function orderNumber(): string
    {
        do {
            $number = 'IDA-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}
