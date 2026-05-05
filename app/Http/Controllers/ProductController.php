<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::query()
            ->with(['category', 'relatedService', 'relatedPackage'])
            ->published()
            ->when($request->filled('category'), function ($query) use ($request): void {
                $query->whereHas('category', fn ($categoryQuery) => $categoryQuery->where('slug', $request->string('category')));
            })
            ->orderByDesc('is_featured')
            ->latest()
            ->get();

        return view('products.index', [
            'products' => $products,
            'categories' => ProductCategory::query()->published()->orderBy('sort_order')->get(),
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_published, 404);

        $product->load([
            'category',
            'files',
            'relatedService',
            'relatedPackage',
            'testimonials' => fn ($query) => $query->visible()->latest(),
        ]);

        return view('products.show', ['product' => $product]);
    }
}
