<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TestimonialSubmissionController extends Controller
{
    public function storePortal(Request $request): RedirectResponse
    {
        $customer = $request->user()->portalCustomer();

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'quote' => ['required', 'string', 'min:10', 'max:2000'],
            'project_id' => ['nullable', 'integer'],
        ]);

        $project = null;

        if (! empty($data['project_id'])) {
            $project = Project::query()
                ->where('customer_id', $customer->id)
                ->findOrFail($data['project_id']);
        }

        $customer->testimonials()->create([
            'name' => $customer->name,
            'organization' => $customer->organization_name,
            'quote' => $data['quote'],
            'rating' => $data['rating'],
            'project_id' => $project?->id,
            'source_type' => 'portal',
            'status' => 'visible',
            'submitted_at' => now(),
        ]);

        return back()->with('testimonial_status', 'Thank you. Your feedback has been submitted.');
    }

    public function storeProduct(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->is_published, 404);

        $customer = $request->user()->portalCustomer();

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'quote' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        $customer->testimonials()->create([
            'name' => $customer->name,
            'organization' => $customer->organization_name,
            'quote' => $data['quote'],
            'rating' => $data['rating'],
            'product_id' => $product->id,
            'source_type' => 'product',
            'status' => 'visible',
            'submitted_at' => now(),
        ]);

        return back()->with('testimonial_status', 'Thank you. Your product review has been submitted.');
    }
}
