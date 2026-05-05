<?php

namespace Tests\Feature;

use App\Models\FreeResource;
use App\Models\Package;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_core_public_pages_load(): void
    {
        Service::create([
            'title' => 'Brand Identity System',
            'slug' => 'brand-identity-system',
            'short_description' => 'Brand system.',
            'is_published' => true,
        ]);

        Package::create([
            'title' => 'Website Launch Kit',
            'slug' => 'website-launch-kit',
            'short_description' => 'Website package.',
            'currency' => 'USD',
            'is_published' => true,
        ]);

        FreeResource::create([
            'title' => 'Brand Audit Checklist',
            'slug' => 'brand-audit-checklist',
            'description' => 'Audit your brand.',
            'resource_type' => 'checklist',
            'is_published' => true,
        ]);

        Product::create([
            'title' => 'Template Pack',
            'slug' => 'template-pack',
            'short_description' => 'Useful templates.',
            'price' => 10,
            'currency' => 'USD',
            'is_published' => true,
        ]);

        foreach (['/', '/services', '/packages', '/resources', '/shop', '/sitemap.xml', '/robots.txt'] as $path) {
            $this->get($path)->assertOk();
        }
    }
}
