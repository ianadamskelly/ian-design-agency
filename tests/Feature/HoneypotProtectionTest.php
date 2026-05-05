<?php

namespace Tests\Feature;

use App\Mail\AdminLeadReceived;
use App\Mail\AdminOrderCreated;
use App\Mail\ResourceDownloadRequested;
use App\Models\FreeResource;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class HoneypotProtectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_honeypot_blocks_lead_creation(): void
    {
        Mail::fake();

        $this->post(route('contact.store'), [
            'name' => 'Spam Lead',
            'email' => 'spam@example.test',
            'message' => 'This should not become a lead.',
            'website_url' => 'https://spam.example',
        ])->assertRedirect(route('thank-you'));

        $this->assertDatabaseCount('leads', 0);
        $this->assertDatabaseCount('form_submissions', 0);
        Mail::assertNotQueued(AdminLeadReceived::class);
    }

    public function test_checkout_honeypot_blocks_order_creation(): void
    {
        Mail::fake();

        $product = Product::create([
            'title' => 'Spam Guard Product',
            'slug' => 'spam-guard-product',
            'short_description' => 'Useful templates.',
            'price' => 10,
            'currency' => 'USD',
            'is_published' => true,
        ]);

        $this->post(route('checkout.store', $product), [
            'name' => 'Spam Buyer',
            'email' => 'spam-buyer@example.test',
            'website_url' => 'https://spam.example',
        ])->assertRedirect(route('thank-you'));

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('customers', 0);
        Mail::assertNotQueued(AdminOrderCreated::class);
    }

    public function test_resource_honeypot_blocks_download_record_creation(): void
    {
        Mail::fake();

        $resource = FreeResource::create([
            'title' => 'Spam Guard Resource',
            'slug' => 'spam-guard-resource',
            'description' => 'Useful checklist.',
            'resource_type' => 'checklist',
            'is_published' => true,
        ]);

        $this->post(route('resources.download', $resource), [
            'name' => 'Spam Resource Lead',
            'email' => 'spam-resource@example.test',
            'website_url' => 'https://spam.example',
        ])->assertRedirect(route('thank-you'));

        $this->assertDatabaseCount('resource_downloads', 0);
        $this->assertDatabaseCount('leads', 0);
        Mail::assertNotQueued(ResourceDownloadRequested::class);
    }
}
