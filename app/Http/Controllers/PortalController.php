<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Support\ReferralTracker;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function dashboard(Request $request): View
    {
        $customer = $this->customerFor($request);
        $referralProfile = app(ReferralTracker::class)->profileFor($customer);

        $orders = $customer->orders()
            ->with(['items.product'])
            ->latest()
            ->limit(6)
            ->get();

        $orderCount = $customer->orders()->count();

        $downloads = $customer->downloads()
            ->with(['order', 'productFile.product'])
            ->whereHas('order', fn ($query) => $query->where('payment_status', 'paid'))
            ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->latest()
            ->limit(8)
            ->get();

        $downloadCount = $customer->downloads()
            ->whereHas('order', fn ($query) => $query->where('payment_status', 'paid'))
            ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->count();

        $resourceDownloads = \App\Models\ResourceDownload::query()
            ->with('freeResource')
            ->where('email', $customer->email)
            ->latest()
            ->limit(6)
            ->get();

        $projects = $customer->projects()
            ->latest('due_at')
            ->latest()
            ->limit(6)
            ->get();

        $projectCount = $customer->projects()->count();

        $memberships = $customer->memberships()
            ->with('plan')
            ->latest()
            ->get();

        $testimonials = $customer->testimonials()
            ->with(['project', 'product'])
            ->visible()
            ->latest()
            ->limit(6)
            ->get();

        $courseEnrollments = $customer->courseEnrollments()
            ->with('course')
            ->latest()
            ->limit(6)
            ->get();

        $referralRewards = $customer->referralRewards()
            ->with('sourceOrder')
            ->latest()
            ->limit(6)
            ->get();

        $recentActivities = $this->recentActivities($customer, $resourceDownloads);

        return view('portal.dashboard', [
            'customer' => $customer,
            'referralProfile' => $referralProfile,
            'orders' => $orders,
            'orderCount' => $orderCount,
            'downloads' => $downloads,
            'downloadCount' => $downloadCount,
            'resourceDownloads' => $resourceDownloads,
            'projects' => $projects,
            'projectCount' => $projectCount,
            'memberships' => $memberships,
            'testimonials' => $testimonials,
            'courseEnrollments' => $courseEnrollments,
            'referralRewards' => $referralRewards,
            'recentActivities' => $recentActivities,
        ]);
    }

    private function recentActivities(Customer $customer, $resourceDownloads)
    {
        $activities = collect();

        $customer->projects()
            ->latest()
            ->limit(10)
            ->get()
            ->each(fn ($project) => $activities->push([
                'type' => 'Project',
                'title' => $project->title,
                'description' => 'Project '.$this->headline($project->status),
                'timestamp' => $project->starts_at ?: $project->created_at,
                'url' => $project->delivery_link,
                'external' => filled($project->delivery_link),
            ]));

        $customer->orders()
            ->with('items')
            ->latest()
            ->limit(10)
            ->get()
            ->each(fn ($order) => $activities->push([
                'type' => 'Order',
                'title' => $order->order_number,
                'description' => ($order->items->pluck('title')->filter()->join(', ') ?: 'Digital product order').' · '.$this->headline($order->payment_status),
                'timestamp' => $order->created_at,
                'url' => route('checkout.thank-you', $order),
                'external' => false,
            ]));

        $customer->downloads()
            ->with(['productFile.product'])
            ->whereNotNull('last_downloaded_at')
            ->latest('last_downloaded_at')
            ->limit(10)
            ->get()
            ->each(fn ($download) => $activities->push([
                'type' => 'Download',
                'title' => $download->productFile?->product?->title ?: $download->productFile?->file_name ?: 'Product file',
                'description' => 'Downloaded '.$download->download_count.' time'.($download->download_count === 1 ? '' : 's'),
                'timestamp' => $download->last_downloaded_at,
                'url' => route('downloads.show', $download->token),
                'external' => false,
            ]));

        $resourceDownloads->each(fn ($download) => $activities->push([
            'type' => $download->downloaded_at ? 'Resource Download' : 'Resource Request',
            'title' => $download->freeResource?->title ?: 'Free resource',
            'description' => $download->downloaded_at ? 'Downloaded free resource' : 'Download link requested and emailed',
            'timestamp' => $download->downloaded_at ?: $download->created_at,
            'url' => route('resources.delivery', $download),
            'external' => false,
        ]));

        $customer->courseEnrollments()
            ->with('course')
            ->latest()
            ->limit(10)
            ->get()
            ->each(fn ($enrollment) => $activities->push([
                'type' => 'Course',
                'title' => $enrollment->course?->title ?: 'Course',
                'description' => 'Course '.$this->headline($enrollment->status),
                'timestamp' => $enrollment->created_at,
                'url' => $enrollment->course ? route('courses.show', $enrollment->course) : null,
                'external' => false,
            ]));

        $customer->lessonProgress()
            ->with('lesson.module.course')
            ->where('is_completed', true)
            ->latest('completed_at')
            ->limit(10)
            ->get()
            ->each(fn ($progress) => $activities->push([
                'type' => 'Lesson',
                'title' => $progress->lesson?->title ?: 'Lesson',
                'description' => 'Completed lesson',
                'timestamp' => $progress->completed_at ?: $progress->updated_at,
                'url' => $progress->lesson?->module?->course ? route('courses.lessons.show', [$progress->lesson->module->course, $progress->lesson]) : null,
                'external' => false,
            ]));

        $customer->aiToolRuns()
            ->with('tool')
            ->latest()
            ->limit(10)
            ->get()
            ->each(fn ($run) => $activities->push([
                'type' => 'AI Tool',
                'title' => $run->tool?->name ?: 'AI tool',
                'description' => 'Generated and saved output',
                'timestamp' => $run->created_at,
                'url' => $run->tool ? route('ai-tools.show', $run->tool) : route('ai-tools.index'),
                'external' => false,
            ]));

        $customer->testimonials()
            ->latest()
            ->limit(10)
            ->get()
            ->each(fn ($testimonial) => $activities->push([
                'type' => 'Feedback',
                'title' => $testimonial->rating ? $testimonial->rating.'/5 rating submitted' : 'Feedback submitted',
                'description' => str($testimonial->quote)->limit(90),
                'timestamp' => $testimonial->created_at,
                'url' => route('portal.dashboard'),
                'external' => false,
            ]));

        return $activities
            ->filter(fn (array $activity): bool => filled($activity['timestamp']))
            ->sortByDesc('timestamp')
            ->values()
            ->take(12);
    }

    private function headline(?string $value): string
    {
        return str($value ?: 'updated')->headline()->toString();
    }

    private function customerFor(Request $request): Customer
    {
        $user = $request->user();

        return $user->customer()->firstOrCreate(
            ['user_id' => $user->id],
            [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
        );
    }
}
