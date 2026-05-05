<?php

namespace App\Http\Controllers;

use App\Models\Package;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::query()
            ->with(['items', 'services' => fn ($query) => $query->published()->orderBy('sort_order')])
            ->published()
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->get();

        return view('packages.index', [
            'packages' => $packages,
        ]);
    }

    public function show(Package $package)
    {
        abort_unless($package->is_published, 404);

        $package->load([
            'items',
            'services' => fn ($query) => $query->published()->orderBy('sort_order'),
            'faqs' => fn ($query) => $query->published()->orderBy('sort_order'),
        ]);

        return view('packages.show', [
            'package' => $package,
        ]);
    }
}
