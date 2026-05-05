<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;

class CaseStudyController extends Controller
{
    public function index()
    {
        $caseStudies = CaseStudy::query()
            ->with('services')
            ->published()
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->latest()
            ->get();

        return view('case-studies.index', [
            'caseStudies' => $caseStudies,
        ]);
    }

    public function show(CaseStudy $caseStudy)
    {
        abort_unless($caseStudy->is_published, 404);

        $caseStudy->load([
            'services' => fn ($query) => $query->published()->orderBy('sort_order'),
            'testimonials' => fn ($query) => $query->published()->orderByDesc('is_featured')->take(3),
            'faqs' => fn ($query) => $query->published()->orderBy('sort_order'),
        ]);

        return view('case-studies.show', [
            'caseStudy' => $caseStudy,
        ]);
    }
}
