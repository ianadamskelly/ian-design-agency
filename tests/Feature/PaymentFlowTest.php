<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_thank_you_page_uses_backend_payment_instructions(): void
    {
        Setting::create([
            'key' => 'payments.manual_instructions',
            'value' => 'Pay via till 123456 and upload your receipt.',
            'group' => 'payments',
        ]);

        $order = $this->createPendingOrder();

        $this->get(route('checkout.thank-you', $order))
            ->assertOk()
            ->assertSee('Pay via till 123456 and upload your receipt.');
    }

    public function test_customer_can_upload_payment_proof(): void
    {
        Storage::fake('public');

        $order = $this->createPendingOrder();

        $this->post(route('checkout.payment-proof', $order), [
            'payment_reference' => 'MPESA123',
            'payment_proof' => UploadedFile::fake()->image('receipt.jpg'),
        ])->assertRedirect();

        $order->refresh();

        $this->assertSame('MPESA123', $order->payment_reference);
        $this->assertNotNull($order->payment_submitted_at);
        Storage::disk('public')->assertExists($order->payment_proof_path);
    }

    public function test_pending_thank_you_page_polls_until_payment_is_cleared(): void
    {
        $order = $this->createPendingOrder();

        $this->get(route('checkout.thank-you', $order))
            ->assertOk()
            ->assertSee(route('checkout.status', $order), false)
            ->assertSee('Once payment is confirmed, this page will refresh with your download links.');

        $this->getJson(route('checkout.status', $order))
            ->assertOk()
            ->assertJson([
                'is_paid' => false,
                'has_downloads' => false,
                'redirect_url' => route('checkout.thank-you', $order),
            ]);
    }

    public function test_paid_thank_you_page_shows_tracked_download_links(): void
    {
        Mail::fake();

        $order = $this->createDownloadablePendingOrder();

        app(\App\Actions\MarkOrderAsPaidAction::class)->execute($order);
        $order->refresh();

        $download = $order->downloads()->firstOrFail();

        $this->get(route('checkout.thank-you', $order))
            ->assertOk()
            ->assertSee('Your order is ready to download.')
            ->assertSee(route('downloads.show', $download->token), false)
            ->assertSee('template.zip');

        $this->getJson(route('checkout.status', $order))
            ->assertOk()
            ->assertJson([
                'is_paid' => true,
                'has_downloads' => true,
                'redirect_url' => route('checkout.thank-you', $order),
            ]);
    }

    public function test_paid_order_gets_download_links_when_product_files_are_attached_later(): void
    {
        Mail::fake();
        Storage::fake('local');
        Storage::disk('local')->put('products/files/late-template.zip', 'Late file');

        $order = $this->createPendingOrder();

        app(\App\Actions\MarkOrderAsPaidAction::class)->execute($order);

        $this->assertSame(0, $order->refresh()->downloads()->count());

        $product = $order->items()->firstOrFail()->product;
        $product->files()->create([
            'file_name' => 'late-template.zip',
            'file_path' => 'products/files/late-template.zip',
            'download_limit' => 3,
        ]);

        $this->get(route('checkout.thank-you', $order))
            ->assertOk()
            ->assertSee('late-template.zip')
            ->assertDontSee('The product files are not attached yet');

        $this->getJson(route('checkout.status', $order))
            ->assertOk()
            ->assertJson([
                'is_paid' => true,
                'has_downloads' => true,
            ]);
    }

    public function test_manual_payment_reference_and_proof_are_visible_in_admin_orders(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $order = $this->createPendingOrder();

        $this->post(route('checkout.payment-proof', $order), [
            'payment_reference' => 'MPESA123',
            'payment_proof' => UploadedFile::fake()->image('receipt.jpg'),
        ]);

        $this->actingAs($admin)
            ->get('/admin/orders')
            ->assertOk()
            ->assertSee('MPESA123')
            ->assertSee('receipt.jpg');
    }

    public function test_sifalopay_checkout_stores_credentials_and_redirects(): void
    {
        config([
            'services.sifalopay.username' => 'user',
            'services.sifalopay.password' => 'secret',
        ]);

        Http::fake([
            'api.sifalopay.com/gateway/' => Http::response([
                'key' => 'checkout-key',
                'token' => 'checkout-token',
            ]),
        ]);

        $order = $this->createPendingOrder();

        $this->post(route('checkout.sifalopay.start', $order))
            ->assertRedirect('https://pay.sifalo.com/checkout/?key=checkout-key&token=checkout-token');

        $this->assertDatabaseHas(Order::class, [
            'id' => $order->id,
            'payment_method' => 'sifalopay',
            'sifalopay_key' => 'checkout-key',
            'sifalopay_token' => 'checkout-token',
            'sifalopay_status' => 'initiated',
        ]);
    }

    public function test_checkout_can_start_sifalopay_without_manual_pending_step(): void
    {
        Mail::fake();
        $longToken = str_repeat('long-sifalopay-token-fragment-', 20);

        config([
            'services.sifalopay.username' => 'user',
            'services.sifalopay.password' => 'secret',
        ]);

        Http::fake([
            'api.sifalopay.com/gateway/' => Http::response([
                'key' => 'checkout-key',
                'token' => $longToken,
            ]),
        ]);

        $product = Product::create([
            'title' => 'Sifalopay Template Pack',
            'slug' => 'sifalopay-template-pack',
            'short_description' => 'Useful templates.',
            'price' => 10,
            'currency' => 'USD',
            'is_published' => true,
        ]);

        $this->post(route('checkout.store', $product), [
            'name' => 'Sifalopay Buyer',
            'email' => 'sifalopay-buyer@example.test',
            'phone' => '123456',
            'payment_method' => 'sifalopay',
        ])->assertRedirect('https://pay.sifalo.com/checkout/?key=checkout-key&token='.$longToken);

        $this->assertDatabaseHas(Order::class, [
            'payment_method' => 'sifalopay',
            'sifalopay_token' => $longToken,
            'sifalopay_status' => 'initiated',
        ]);

        Mail::assertNotQueued(\App\Mail\CustomerOrderPending::class);
    }

    public function test_sifalopay_return_success_verification_marks_order_paid(): void
    {
        Mail::fake();

        config([
            'services.sifalopay.username' => 'user',
            'services.sifalopay.password' => 'secret',
        ]);

        $order = $this->createSifalopayOrder();

        Http::fake([
            'api.sifalopay.com/gateway/verify.php' => Http::response([
                'sid' => 'ABC123',
                'account' => '650000000',
                'payment_type' => 'EDAHAB',
                'amount' => '10',
                'status' => 'success',
                'code' => 601,
            ]),
        ]);

        $this->get(route('checkout.sifalopay.return', [
            'order_id' => $order->order_number,
            'sid' => 'ABC123',
        ]))->assertRedirect(route('checkout.thank-you', $order));

        $order->refresh();

        $this->assertSame('paid', $order->payment_status);
        $this->assertSame('fulfilled', $order->fulfillment_status);
        $this->assertSame('success', $order->sifalopay_status);
        $this->assertSame('ABC123', $order->sifalopay_sid);
    }

    public function test_sifalopay_return_does_not_mark_paid_when_amount_is_short(): void
    {
        Mail::fake();

        config([
            'services.sifalopay.username' => 'user',
            'services.sifalopay.password' => 'secret',
        ]);

        $order = $this->createSifalopayOrder();

        Http::fake([
            'api.sifalopay.com/gateway/verify.php' => Http::response([
                'sid' => 'ABC123',
                'amount' => '1',
                'status' => 'success',
                'code' => 601,
            ]),
        ]);

        $this->get(route('checkout.sifalopay.return', [
            'order_id' => $order->order_number,
            'sid' => 'ABC123',
        ]))->assertRedirect(route('checkout.thank-you', $order));

        $this->assertSame('pending', $order->refresh()->payment_status);
    }

    public function test_sifalopay_pending_orders_can_be_verified_without_customer_return(): void
    {
        Mail::fake();

        config([
            'services.sifalopay.username' => 'user',
            'services.sifalopay.password' => 'secret',
        ]);

        $order = $this->createSifalopayOrder();

        Http::fake([
            'api.sifalopay.com/gateway/verify.php' => Http::response([
                'sid' => 'SERVER123',
                'amount' => '10',
                'status' => 'success',
                'code' => 601,
            ]),
        ]);

        $this->artisan('payments:verify-sifalopay')
            ->expectsOutput('Verified 1 Sifalopay order(s). Marked 1 paid.')
            ->assertExitCode(0);

        $order->refresh();

        $this->assertSame('paid', $order->payment_status);
        $this->assertSame('SERVER123', $order->sifalopay_sid);

        Http::assertSent(fn ($request): bool => $request->url() === 'https://api.sifalopay.com/gateway/verify.php'
            && $request['order_id'] === $order->order_number);
    }

    private function createPendingOrder(): Order
    {
        $product = Product::create([
            'title' => 'Template Pack',
            'slug' => 'template-pack',
            'short_description' => 'Useful templates.',
            'price' => 10,
            'currency' => 'USD',
            'is_published' => true,
        ]);

        $this->post(route('checkout.store', $product), [
            'name' => 'Template Buyer',
            'email' => 'buyer@example.test',
            'phone' => '123456',
            'payment_method' => 'manual',
        ]);

        return Order::firstOrFail();
    }

    private function createDownloadablePendingOrder(): Order
    {
        $product = Product::create([
            'title' => 'Downloadable Template Pack',
            'slug' => 'downloadable-template-pack',
            'short_description' => 'Useful templates.',
            'price' => 10,
            'currency' => 'USD',
            'is_published' => true,
        ]);

        $product->files()->create([
            'file_name' => 'template.zip',
            'file_path' => 'products/files/template.zip',
            'download_limit' => 3,
        ]);

        $this->post(route('checkout.store', $product), [
            'name' => 'Template Buyer',
            'email' => 'buyer@example.test',
            'phone' => '123456',
            'payment_method' => 'manual',
        ]);

        return Order::firstOrFail();
    }

    private function createSifalopayOrder(): Order
    {
        $product = Product::create([
            'title' => 'Sifalopay Product',
            'slug' => 'sifalopay-product',
            'short_description' => 'Useful templates.',
            'price' => 10,
            'currency' => 'USD',
            'is_published' => true,
        ]);

        $product->files()->create([
            'file_name' => 'template.zip',
            'file_path' => 'products/files/template.zip',
            'download_limit' => 3,
        ]);

        Http::fake([
            'api.sifalopay.com/gateway/' => Http::response([
                'key' => 'checkout-key',
                'token' => 'checkout-token',
            ]),
        ]);

        $this->post(route('checkout.store', $product), [
            'name' => 'Sifalopay Buyer',
            'email' => 'sifalopay-buyer@example.test',
            'phone' => '123456',
            'payment_method' => 'sifalopay',
        ]);

        return Order::firstOrFail();
    }
}
