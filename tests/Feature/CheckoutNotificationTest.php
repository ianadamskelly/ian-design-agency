<?php

namespace Tests\Feature;

use App\Mail\AdminOrderCreated;
use App\Mail\CustomerOrderPending;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CheckoutNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_creates_pending_order_and_sends_notifications(): void
    {
        Mail::fake();

        $product = Product::create([
            'title' => 'Template Pack',
            'slug' => 'template-pack',
            'short_description' => 'Useful templates.',
            'price' => 10,
            'currency' => 'USD',
            'is_published' => true,
        ]);

        $response = $this->post(route('checkout.store', $product), [
            'name' => 'Template Buyer',
            'email' => 'buyer@example.test',
            'phone' => '123456',
            'organization_name' => 'Buyer Studio',
            'payment_method' => 'manual',
        ]);

        $order = Order::query()->whereHas('customer', function ($query): void {
            $query->where('email', 'buyer@example.test');
        })->firstOrFail();

        $response->assertRedirect(route('checkout.thank-you', $order));

        $this->assertSame('pending', $order->payment_status);

        Mail::assertQueued(AdminOrderCreated::class);
        Mail::assertQueued(CustomerOrderPending::class, function (CustomerOrderPending $mail): bool {
            return $mail->order->customer?->email === 'buyer@example.test';
        });
    }
}
