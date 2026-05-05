<?php

namespace Tests\Feature;

use App\Actions\CreateOrderAction;
use App\Actions\MarkOrderAsPaidAction;
use App\Mail\CustomerDownloadLinksReady;
use App\Models\Download;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class ProductDownloadTest extends TestCase
{
    use RefreshDatabase;

    public function test_pending_order_download_is_blocked_and_paid_order_download_succeeds(): void
    {
        Mail::fake();
        Storage::fake('local');
        Storage::disk('local')->put('products/files/test-file.txt', 'Private product file');

        $product = Product::create([
            'title' => 'Download Product',
            'slug' => 'download-product',
            'short_description' => 'Downloadable product.',
            'price' => 10,
            'currency' => 'USD',
            'is_published' => true,
        ]);

        $file = $product->files()->create([
            'file_name' => 'test-file.txt',
            'file_path' => 'products/files/test-file.txt',
            'download_limit' => 3,
        ]);

        $order = app(CreateOrderAction::class)->execute($product, [
            'name' => 'Download Buyer',
            'email' => 'download-buyer@example.com',
            'phone' => '123',
            'source_url' => 'https://example.test/shop/download-product',
        ]);

        $download = Download::create([
            'order_id' => $order->id,
            'product_file_id' => $file->id,
            'customer_id' => $order->customer_id,
            'token' => Str::random(64),
            'expires_at' => now()->addDays(14),
        ]);

        $this->get(route('downloads.show', $download->token))->assertForbidden();

        app(MarkOrderAsPaidAction::class)->execute($order);

        Mail::assertQueued(CustomerDownloadLinksReady::class);

        $this->get(route('downloads.show', $download->token))->assertOk();

        $download->refresh();

        $this->assertSame(1, $download->download_count);
        $this->assertNotNull($download->last_downloaded_at);
    }

    public function test_missing_product_file_does_not_increment_download_count(): void
    {
        Storage::fake('local');

        $product = Product::create([
            'title' => 'Missing File Product',
            'slug' => 'missing-file-product',
            'short_description' => 'Downloadable product.',
            'price' => 10,
            'currency' => 'USD',
            'is_published' => true,
        ]);

        $file = $product->files()->create([
            'file_name' => 'missing.zip',
            'file_path' => 'products/files/missing.zip',
            'download_limit' => 3,
        ]);

        $order = app(CreateOrderAction::class)->execute($product, [
            'name' => 'Download Buyer',
            'email' => 'download-buyer@example.com',
            'phone' => '123',
            'source_url' => 'https://example.test/shop/missing-file-product',
        ]);

        $order->update(['payment_status' => 'paid', 'paid_at' => now()]);

        $download = Download::create([
            'order_id' => $order->id,
            'product_file_id' => $file->id,
            'customer_id' => $order->customer_id,
            'token' => Str::random(64),
            'expires_at' => now()->addDays(14),
        ]);

        $this->get(route('downloads.show', $download->token))->assertNotFound();

        $download->refresh();

        $this->assertSame(0, $download->download_count);
        $this->assertNull($download->last_downloaded_at);
    }
}
