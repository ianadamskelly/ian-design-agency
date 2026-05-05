<?php

namespace App\Http\Controllers;

use App\Mail\AdminLeadReceived;
use App\Mail\ResourceDownloadRequested;
use App\Actions\SubscribeToNewsletterAction;
use App\Models\FormSubmission;
use App\Models\FreeResource;
use App\Models\Lead;
use App\Models\ResourceDownload;
use App\Models\Setting;
use App\Support\AdminNotifier;
use App\Support\Honeypot;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ResourceController extends Controller
{
    public function index(): View
    {
        $resources = FreeResource::query()
            ->with(['relatedService', 'relatedPackage'])
            ->published()
            ->latest()
            ->get();

        return view('resources.index', [
            'resources' => $resources,
        ]);
    }

    public function show(FreeResource $freeResource): View|RedirectResponse
    {
        abort_unless($freeResource->is_published, 404);

        $freeResource->load(['relatedService', 'relatedPackage']);

        if (auth()->check()) {
            return $this->redirectLoggedInCustomerToResource($freeResource, request());
        }

        return view('resources.show', [
            'resource' => $freeResource,
            'portalCustomer' => auth()->user()?->portalCustomer(),
        ]);
    }

    public function download(Request $request, FreeResource $freeResource, SubscribeToNewsletterAction $subscribeToNewsletter): RedirectResponse
    {
        abort_unless($freeResource->is_published, 404);

        if (Honeypot::triggered($request)) {
            return Honeypot::redirect();
        }

        $user = $request->user();
        $portalCustomer = $user?->portalCustomer();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'newsletter_opt_in' => ['nullable', 'boolean'],
        ]);

        if ($portalCustomer) {
            $data['name'] = $data['name'] ?: $portalCustomer->name;
            $data['email'] = $data['email'] ?: $portalCustomer->email;
            $data['phone'] = $data['phone'] ?: $portalCustomer->phone;
        }

        $lead = $this->leadForResource($freeResource, $data, $request);

        $download = ResourceDownload::create([
            'free_resource_id' => $freeResource->id,
            'lead_id' => $lead->id,
            'token' => Str::random(64),
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $this->recordResourceFormSubmission($freeResource, $data, $request);

        $this->sendResourceNotifications($freeResource, $lead, $download);

        if ($request->boolean('newsletter_opt_in')) {
            $subscribeToNewsletter->execute($data, 'resource_download');
        }

        return redirect()->route('resources.delivery', $download)
            ->with('status', "Thanks. Your request for {$freeResource->title} has been recorded.");
    }

    private function redirectLoggedInCustomerToResource(FreeResource $freeResource, Request $request): RedirectResponse
    {
        $customer = $request->user()->portalCustomer();
        $data = [
            'name' => $customer->name ?: $request->user()->name,
            'email' => $customer->email ?: $request->user()->email,
            'phone' => $customer->phone ?: $request->user()->phone,
        ];

        $lead = $this->leadForResource($freeResource, $data, $request);

        $download = ResourceDownload::firstOrCreate(
            [
                'free_resource_id' => $freeResource->id,
                'email' => $data['email'],
            ],
            [
                'lead_id' => $lead->id,
                'token' => Str::random(64),
                'name' => $data['name'],
                'phone' => $data['phone'],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ],
        );

        if ($download->wasRecentlyCreated) {
            $this->recordResourceFormSubmission($freeResource, $data, $request);
            $this->sendResourceNotifications($freeResource, $lead, $download);
        }

        return redirect()->route('resources.delivery', $download)
            ->with('status', "Your {$freeResource->title} download page is ready.");
    }

    private function leadForResource(FreeResource $freeResource, array $data, Request $request): Lead
    {
        return Lead::updateOrCreate(
            ['email' => $data['email']],
            [
                'name' => $data['name'],
                'phone' => $data['phone'] ?? null,
                'service_interest' => $freeResource->relatedService?->title,
                'source' => 'resource',
                'source_url' => $request->headers->get('referer') ?: $request->fullUrl(),
                'status' => 'new',
            ],
        );
    }

    private function recordResourceFormSubmission(FreeResource $freeResource, array $data, Request $request): void
    {
        FormSubmission::create([
            'form_name' => 'resource_download',
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'payload' => [
                ...$data,
                'resource' => $freeResource->title,
                'resource_id' => $freeResource->id,
            ],
            'source_url' => $request->headers->get('referer') ?: $request->fullUrl(),
            'status' => 'converted',
        ]);
    }

    private function sendResourceNotifications(FreeResource $freeResource, Lead $lead, ResourceDownload $download): void
    {
        Mail::to(Setting::string('site.email', config('mail.from.address')))
            ->queue(new AdminLeadReceived($lead, 'resource_download'));
        app(AdminNotifier::class)->newLead($lead);

        Mail::to($lead->email)->queue(new ResourceDownloadRequested($freeResource, $lead, $download));
    }

    public function delivery(ResourceDownload $resourceDownload): View
    {
        $resourceDownload->load(['freeResource.relatedService', 'freeResource.relatedPackage']);

        abort_unless($resourceDownload->freeResource?->is_published, 404);

        return view('resources.thank-you', [
            'download' => $resourceDownload,
            'resource' => $resourceDownload->freeResource,
            'fileAvailable' => filled($this->resolvedResourceFilePath($resourceDownload->freeResource)),
        ]);
    }

    public function file(ResourceDownload $resourceDownload)
    {
        $resourceDownload->load('freeResource');

        abort_unless($resourceDownload->freeResource?->is_published, 404);

        $path = $this->resolvedResourceFilePath($resourceDownload->freeResource);

        abort_unless($path, 404, 'The resource file is not available yet.');

        $resourceDownload->increment('download_count');
        $resourceDownload->update(['downloaded_at' => now()]);

        return Storage::disk('local')->download($path);
    }

    private function resolvedResourceFilePath(FreeResource $resource): ?string
    {
        $path = $resource->file_path;

        if (! filled($path)) {
            return null;
        }

        if (Storage::disk('local')->exists($path)) {
            return $path;
        }

        $legacyPath = Str::after($path, 'private/');

        if ($legacyPath !== $path && Storage::disk('local')->exists($legacyPath)) {
            return $legacyPath;
        }

        return null;
    }
}
