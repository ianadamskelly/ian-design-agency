<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use App\Models\FreeResource;
use App\Models\Package;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = collect([
            ['loc' => route('home'), 'lastmod' => now()],
            ['loc' => route('services.index'), 'lastmod' => now()],
            ['loc' => route('packages.index'), 'lastmod' => now()],
            ['loc' => route('case-studies.index'), 'lastmod' => now()],
            ['loc' => route('blog.index'), 'lastmod' => now()],
            ['loc' => route('resources.index'), 'lastmod' => now()],
            ['loc' => route('products.index'), 'lastmod' => now()],
            ['loc' => route('contact.create'), 'lastmod' => now()],
            ['loc' => route('book-call.create'), 'lastmod' => now()],
        ])
            ->merge($this->modelUrls(Service::published()->get(), 'services.show'))
            ->merge($this->modelUrls(Package::published()->get(), 'packages.show'))
            ->merge($this->modelUrls(CaseStudy::published()->get(), 'case-studies.show'))
            ->merge($this->modelUrls(Post::published()->get(), 'blog.show'))
            ->merge($this->modelUrls(FreeResource::published()->get(), 'resources.show'))
            ->merge($this->modelUrls(Product::published()->get(), 'products.show'))
            ->merge($this->pageUrls());

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml');
    }

    private function modelUrls(Collection $models, string $route): Collection
    {
        return $models->map(fn ($model): array => [
            'loc' => route($route, $model),
            'lastmod' => $model->updated_at ?: $model->created_at ?: now(),
        ]);
    }

    private function pageUrls(): Collection
    {
        return Page::published()
            ->get()
            ->map(fn (Page $page): array => [
                'loc' => route('pages.show', $page),
                'lastmod' => $page->updated_at ?: $page->created_at ?: now(),
            ]);
    }
}
