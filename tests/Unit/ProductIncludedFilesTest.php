<?php

namespace Tests\Unit;

use App\Models\Product;
use PHPUnit\Framework\TestCase;

class ProductIncludedFilesTest extends TestCase
{
    public function test_it_normalizes_a_json_string_into_a_list(): void
    {
        $product = new Product;
        $product->setRawAttributes([
            'included_files' => '"Primary School Landing Page"',
        ]);

        $this->assertSame(['Primary School Landing Page'], $product->included_files);
        $this->assertSame(['Primary School Landing Page'], $product->included_files_list);
    }

    public function test_it_normalizes_a_json_array_into_a_list(): void
    {
        $product = new Product;
        $product->setRawAttributes([
            'included_files' => '["HTML files","CSS files"]',
        ]);

        $this->assertSame(['HTML files', 'CSS files'], $product->included_files);
    }

    public function test_it_normalizes_a_plain_string_into_a_list(): void
    {
        $product = new Product;
        $product->setRawAttributes([
            'included_files' => 'Setup guide',
        ]);

        $this->assertSame(['Setup guide'], $product->included_files);
    }
}
