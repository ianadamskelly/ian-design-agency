<?php

namespace App\Http\Controllers;

use App\Models\TemplateCategory;
use App\Models\TemplateItem;
use App\Support\TemplateAccess;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TemplateLibraryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = TemplateCategory::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $templates = TemplateItem::query()
            ->with(['category', 'relatedProduct'])
            ->published()
            ->when($request->string('category')->isNotEmpty(), function ($query) use ($request) {
                $query->whereHas('category', fn ($categoryQuery) => $categoryQuery->where('slug', $request->string('category')));
            })
            ->when($request->string('access')->isNotEmpty(), fn ($query) => $query->where('access_type', $request->string('access')))
            ->orderByDesc('is_featured')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('templates.index', [
            'categories' => $categories,
            'templates' => $templates,
            'selectedCategory' => $request->string('category')->toString(),
            'selectedAccess' => $request->string('access')->toString(),
        ]);
    }

    public function show(TemplateItem $template): View|RedirectResponse
    {
        abort_unless($template->is_published, 404);

        $template->load(['category', 'relatedProduct']);

        if (
            auth()->check()
            && $template->access_type === 'purchased'
            && ! TemplateAccess::canDownload(auth()->user(), $template)
            && $template->relatedProduct?->is_published
        ) {
            return redirect()->route('checkout.show', $template->relatedProduct);
        }

        return view('templates.show', [
            'template' => $template,
            'canDownload' => TemplateAccess::canDownload(auth()->user(), $template),
            'accessLabel' => TemplateAccess::labelFor(auth()->user(), $template),
        ]);
    }

    public function download(TemplateItem $template)
    {
        abort_unless(TemplateAccess::canDownload(auth()->user(), $template), 403);
        abort_unless($template->file_path && Storage::disk('local')->exists($template->file_path), 404, 'The template file is not available.');

        $template->increment('download_count');

        return Storage::disk('local')->download($template->file_path, $template->file_name ?: basename($template->file_path));
    }
}
