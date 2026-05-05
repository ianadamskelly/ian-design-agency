<?php

namespace App\Http\Controllers;

use App\Models\Service;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::query()
            ->with(['deliverables', 'packages' => fn ($query) => $query->published()->orderBy('sort_order')])
            ->published()
            ->orderBy('sort_order')
            ->get();

        return view('services.index', [
            'services' => $services,
        ]);
    }

    public function show(Service $service)
    {
        abort_unless($service->is_published, 404);

        $service->load([
            'deliverables',
            'packages' => fn ($query) => $query->published()->orderBy('sort_order'),
            'caseStudies' => fn ($query) => $query->published()->orderByDesc('is_featured')->take(3),
            'testimonials' => fn ($query) => $query->published()->orderByDesc('is_featured')->take(3),
            'faqs' => fn ($query) => $query->published()->orderBy('sort_order'),
        ]);

        return view('services.show', [
            'service' => $service,
        ]);
    }
}
