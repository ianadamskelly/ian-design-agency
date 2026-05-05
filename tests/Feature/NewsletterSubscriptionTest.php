<?php

namespace Tests\Feature;

use App\Mail\AdminLeadReceived;
use App\Mail\ResourceDownloadRequested;
use App\Models\FreeResource;
use App\Models\NewsletterSubscription;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class NewsletterSubscriptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_resource_download_opt_in_creates_newsletter_subscription(): void
    {
        Mail::fake();

        $resource = FreeResource::create([
            'title' => 'Brand Checklist',
            'slug' => 'brand-checklist',
            'description' => 'Useful checklist.',
            'resource_type' => 'checklist',
            'is_published' => true,
        ]);

        $this->post(route('resources.download', $resource), [
            'name' => 'Resource Reader',
            'email' => 'reader@example.test',
            'phone' => '123456',
            'newsletter_opt_in' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas(NewsletterSubscription::class, [
            'email' => 'reader@example.test',
            'source' => 'resource_download',
            'status' => 'subscribed',
        ]);

        Mail::assertQueued(AdminLeadReceived::class);
        Mail::assertQueued(ResourceDownloadRequested::class);
    }

    public function test_checkout_opt_in_creates_newsletter_subscription(): void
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

        $this->post(route('checkout.store', $product), [
            'name' => 'Template Buyer',
            'email' => 'buyer@example.test',
            'phone' => '123456',
            'payment_method' => 'manual',
            'newsletter_opt_in' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas(NewsletterSubscription::class, [
            'email' => 'buyer@example.test',
            'source' => 'checkout',
            'status' => 'subscribed',
        ]);
    }
}
