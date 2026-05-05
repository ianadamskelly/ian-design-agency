<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_page_handles_single_string_included_files(): void
    {
        Product::create([
            'title' => 'Primary School Landing Page',
            'slug' => 'primary-school-landing-page',
            'short_description' => 'Landing page for schools.',
            'description' => '<p>Landing page.</p>',
            'price' => 15,
            'sale_price' => 12,
            'currency' => 'USD',
            'included_files' => 'Primary School Landing Page',
            'is_published' => true,
        ]);

        $this->get('/shop/primary-school-landing-page')
            ->assertOk()
            ->assertSee('Primary School Landing Page');
    }

    public function test_product_pages_hide_missing_uploaded_images_and_show_current_payment_copy(): void
    {
        Product::create([
            'title' => 'Missing Preview Product',
            'slug' => 'missing-preview-product',
            'short_description' => 'A product with a missing uploaded preview.',
            'description' => '<p>Product detail.</p>',
            'price' => 15,
            'currency' => 'USD',
            'preview_image' => 'products/previews/missing.png',
            'gallery' => ['products/gallery/missing.png'],
            'is_published' => true,
        ]);

        $this->get('/shop')
            ->assertOk()
            ->assertDontSee('storage/products/previews/missing.png', false)
            ->assertSee('Pay manually with proof upload or continue through Sifalopay checkout where available.');

        $this->get('/shop/missing-preview-product')
            ->assertOk()
            ->assertDontSee('storage/products/previews/missing.png', false)
            ->assertDontSee('storage/products/gallery/missing.png', false)
            ->assertSee('Pay manually with proof upload or use Sifalopay checkout.');
    }
}
