<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use App\Models\FreeResource;
use App\Models\Package;
use App\Models\Post;
use App\Models\Product;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Support\Collection;

class HomeController extends Controller
{
    public function __invoke()
    {
        return view('pages.home', [
            'services' => $this->services(),
            'packages' => $this->packages(),
            'caseStudies' => $this->caseStudies(),
            'testimonials' => $this->testimonials(),
            'posts' => $this->posts(),
            'resources' => $this->resources(),
            'products' => $this->products(),
        ]);
    }

    private function services(): Collection
    {
        $services = Service::query()
            ->with('deliverables')
            ->published()
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        if ($services->isNotEmpty()) {
            return $services;
        }

        return collect();
    }

    private function packages(): Collection
    {
        $packages = Package::query()
            ->with('items')
            ->published()
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        if ($packages->isNotEmpty()) {
            return $packages;
        }

        return collect();
    }

    private function caseStudies(): Collection
    {
        $caseStudies = CaseStudy::query()
            ->published()
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        return $caseStudies;
    }

    private function testimonials(): Collection
    {
        return Testimonial::query()
            ->published()
            ->orderByDesc('is_featured')
            ->take(3)
            ->get();
    }

    private function posts(): Collection
    {
        $posts = Post::query()
            ->with('category')
            ->published()
            ->latest('published_at')
            ->take(3)
            ->get();

        return $posts;
    }

    private function resources(): Collection
    {
        return FreeResource::query()
            ->published()
            ->latest()
            ->take(3)
            ->get();
    }

    private function products(): Collection
    {
        return Product::query()
            ->with('category')
            ->published()
            ->orderByDesc('is_featured')
            ->latest()
            ->take(3)
            ->get();
    }
}
