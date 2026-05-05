<?php

namespace Tests\Feature;

use App\Actions\CreateOrderAction;
use App\Actions\MarkOrderAsPaidAction;
use App\Actions\MarkOrderAsRefundedAction;
use App\Actions\ResendDownloadLinksAction;
use App\Mail\CustomerDownloadLinksReady;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OrderAdminActionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_paid_order_can_be_marked_refunded(): void
    {
        Mail::fake();

        $order = $this->paidOrder();

        app(MarkOrderAsRefundedAction::class)->execute($order);

        $order->refresh();

        $this->assertSame('refunded', $order->payment_status);
        $this->assertSame('fulfilled', $order->fulfillment_status);
    }

    public function test_download_links_can_be_resent_for_paid_order(): void
    {
        Mail::fake();

        $order = $this->paidOrder();

        Mail::assertQueued(CustomerDownloadLinksReady::class, 1);

        app(ResendDownloadLinksAction::class)->execute($order);

        Mail::assertQueued(CustomerDownloadLinksReady::class, 2);
    }

    public function test_download_links_are_not_resent_for_pending_order(): void
    {
        Mail::fake();

        $order = $this->pendingOrder();

        app(ResendDownloadLinksAction::class)->execute($order);

        Mail::assertNothingQueued();
    }

    private function paidOrder(): Order
    {
        $order = $this->pendingOrder();

        return app(MarkOrderAsPaidAction::class)->execute($order);
    }

    private function pendingOrder(): Order
    {
        $product = Product::create([
            'title' => 'Admin Action Product',
            'slug' => 'admin-action-product',
            'short_description' => 'Downloadable product.',
            'price' => 10,
            'currency' => 'USD',
            'is_published' => true,
        ]);

        $product->files()->create([
            'file_name' => 'admin-action.txt',
            'file_path' => 'products/files/admin-action.txt',
            'download_limit' => 3,
        ]);

        return app(CreateOrderAction::class)->execute($product, [
            'name' => 'Order Buyer',
            'email' => 'order-buyer@example.test',
            'source_url' => 'https://example.test/shop/admin-action-product',
        ]);
    }
}
