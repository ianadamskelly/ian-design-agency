<?php

namespace App\Http\Controllers;

use App\Mail\AdminLeadReceived;
use App\Models\CallBooking;
use App\Models\FormSubmission;
use App\Models\Lead;
use App\Models\Setting;
use App\Support\CallSlotGenerator;
use App\Support\AdminNotifier;
use App\Support\Honeypot;
use App\Support\ReferralTracker;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('pages.contact');
    }

    public function store(Request $request): RedirectResponse
    {
        if (Honeypot::triggered($request)) {
            return Honeypot::redirect();
        }

        $data = $this->validateLead($request);

        $this->createLeadAndSubmission($request, $data, 'contact', 'contact');

        return redirect()->route('thank-you')->with('status', 'Thanks. Your enquiry has been received.');
    }

    public function bookCall(CallSlotGenerator $slotGenerator): View
    {
        return view('pages.book-call', [
            'slotsByDate' => $slotGenerator->upcoming()->groupBy('date_label'),
        ]);
    }

    public function storeBookCall(Request $request): RedirectResponse
    {
        if (Honeypot::triggered($request)) {
            return Honeypot::redirect();
        }

        $data = $this->validateLead($request, requireBudgetAndTimeline: true);

        $lead = $this->createLeadAndSubmission($request, $data, 'book_call', 'book_call');

        if (filled($data['scheduled_at'] ?? null)) {
            $this->createCallBooking($lead, $data['scheduled_at']);
        }

        return redirect()->route('thank-you')->with('status', 'Thanks. Your call request has been received.');
    }

    private function validateLead(Request $request, bool $requireBudgetAndTimeline = false): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'organization_name' => ['nullable', 'string', 'max:255'],
            'organization_type' => ['nullable', 'string', 'max:255'],
            'service_interest' => ['nullable', 'string', 'max:255'],
            'budget_range' => [$requireBudgetAndTimeline ? 'required' : 'nullable', 'string', 'max:255'],
            'timeline' => [$requireBudgetAndTimeline ? 'required' : 'nullable', 'string', 'max:255'],
            'message' => ['nullable', 'string', 'max:5000'],
            'scheduled_at' => ['nullable', 'date'],
        ]);
    }

    private function createLeadAndSubmission(Request $request, array $data, string $source, string $formName): Lead
    {
        $referralProfile = app(ReferralTracker::class)->current($request);
        $leadData = collect($data)->except('scheduled_at')->all();
        $payload = array_merge($data, [
            'source' => $source,
            'source_url' => $request->headers->get('referer') ?: $request->fullUrl(),
        ]);

        $lead = Lead::create([
            ...$leadData,
            'source' => $source,
            'source_url' => $payload['source_url'],
            'status' => 'new',
            'referral_profile_id' => $referralProfile?->id,
        ]);

        if ($referralProfile) {
            $referralProfile->events()->create([
                'lead_id' => $lead->id,
                'event_type' => 'lead_created',
            ]);
        }

        FormSubmission::create([
            'form_name' => $formName,
            'name' => $data['name'] ?? null,
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'payload' => $payload,
            'source_url' => $payload['source_url'],
            'status' => 'new',
        ]);

        Mail::to($this->adminEmail())->queue(new AdminLeadReceived($lead, $formName));
        app(AdminNotifier::class)->newLead($lead);

        return $lead;
    }

    private function createCallBooking(Lead $lead, string $scheduledAt): void
    {
        $slot = CarbonImmutable::parse($scheduledAt)->startOfMinute();
        $availableSlots = app(CallSlotGenerator::class)->upcoming()->pluck('value')->all();

        if (! in_array($slot->format('Y-m-d H:i:s'), $availableSlots, true)) {
            throw ValidationException::withMessages([
                'scheduled_at' => 'Please choose one of the available call times.',
            ]);
        }

        if (
            CallBooking::query()
                ->where('scheduled_at', $slot)
                ->where('status', 'scheduled')
                ->exists()
        ) {
            throw ValidationException::withMessages([
                'scheduled_at' => 'That call time was just booked. Please choose another available time.',
            ]);
        }

        $lead->callBookings()->create([
            'scheduled_at' => $slot,
            'duration_minutes' => 30,
            'timezone' => config('app.timezone', 'Africa/Nairobi'),
            'status' => 'scheduled',
        ]);
    }

    private function adminEmail(): string
    {
        return Setting::string('site.email', config('mail.from.address'));
    }
}
