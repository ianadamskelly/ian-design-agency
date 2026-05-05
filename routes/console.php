<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('crm:send-follow-up-reminders', function () {
    $leads = \App\Models\Lead::query()
        ->with('assignedUser')
        ->dueForFollowUp()
        ->where(function ($query): void {
            $query
                ->whereNull('follow_up_reminder_sent_at')
                ->orWhere('follow_up_reminder_sent_at', '<', now()->subDay());
        })
        ->orderByDesc('priority')
        ->orderBy('follow_up_at')
        ->get();

    if ($leads->isEmpty()) {
        $this->info('No due follow-ups.');

        return 0;
    }

    $leads
        ->groupBy(fn (\App\Models\Lead $lead): string => $lead->assignedUser?->email ?: \App\Models\Setting::string('site.email', config('mail.from.address')))
        ->each(fn ($group, string $email) => Mail::to($email)->queue(new \App\Mail\DueFollowUpDigest($group->values())));

    \App\Models\Lead::query()
        ->whereIn('id', $leads->pluck('id'))
        ->update(['follow_up_reminder_sent_at' => now()]);

    $this->info("Queued {$leads->count()} follow-up reminder(s).");

    return 0;
})->purpose('Send CRM follow-up reminder digests to assigned users');

Artisan::command('mail:test {email?}', function () {
    $email = $this->argument('email') ?: config('mail.from.address');

    Mail::to($email)->send(new \App\Mail\MailConfigurationTest());

    $this->info("Sent test email to {$email}.");

    return 0;
})->purpose('Send a test email using the configured mailer');

Artisan::command('payments:verify-sifalopay {--limit=25}', function () {
    if (! app(\App\Services\SifaloPayClient::class)->configured()) {
        $this->warn('Sifalopay credentials are not configured.');

        return 1;
    }

    $orders = \App\Models\Order::query()
        ->where('payment_method', 'sifalopay')
        ->where('payment_status', 'pending')
        ->whereNotNull('sifalopay_key')
        ->where('created_at', '>=', now()->subDays(7))
        ->orderBy('sifalopay_verified_at')
        ->orderBy('created_at')
        ->limit((int) $this->option('limit'))
        ->get();

    if ($orders->isEmpty()) {
        $this->info('No pending Sifalopay orders need verification.');

        return 0;
    }

    $verified = 0;
    $paid = 0;

    foreach ($orders as $order) {
        try {
            $wasPaid = $order->payment_status === 'paid';
            $order = app(\App\Actions\VerifySifaloPayOrderAction::class)->execute($order);
            $verified++;

            if (! $wasPaid && $order->payment_status === 'paid') {
                $paid++;
            }
        } catch (\Throwable $exception) {
            report($exception);
            $this->warn("Could not verify {$order->order_number}: {$exception->getMessage()}");
        }
    }

    $this->info("Verified {$verified} Sifalopay order(s). Marked {$paid} paid.");

    return 0;
})->purpose('Verify pending Sifalopay orders by order_id when the buyer does not return from checkout');

Artisan::command('crm:send-due-call-notifications {--minutes=60}', function () {
    $windowEndsAt = now()->addMinutes((int) $this->option('minutes'));

    $bookings = \App\Models\CallBooking::query()
        ->with('lead')
        ->where('status', 'scheduled')
        ->whereNull('call_reminder_notified_at')
        ->whereBetween('scheduled_at', [now(), $windowEndsAt])
        ->orderBy('scheduled_at')
        ->get();

    if ($bookings->isEmpty()) {
        $this->info('No due calls need notifications.');

        return 0;
    }

    $notifier = app(\App\Support\AdminNotifier::class);

    foreach ($bookings as $booking) {
        $notifier->dueCall($booking);
        $booking->update(['call_reminder_notified_at' => now()]);
    }

    $this->info("Sent {$bookings->count()} due call notification(s).");

    return 0;
})->purpose('Send Filament notifications for strategy calls due soon');

Artisan::command('newsletter:send-due-campaigns {--limit=10}', function () {
    $campaigns = \App\Models\NewsletterCampaign::query()
        ->readyToSend()
        ->orderBy('scheduled_at')
        ->orderBy('created_at')
        ->limit((int) $this->option('limit'))
        ->get();

    if ($campaigns->isEmpty()) {
        $this->info('No newsletter campaigns are due.');

        return 0;
    }

    foreach ($campaigns as $campaign) {
        app(\App\Actions\SendNewsletterCampaignAction::class)->execute($campaign);
    }

    $this->info("Queued {$campaigns->count()} newsletter campaign(s).");

    return 0;
})->purpose('Send scheduled newsletter campaigns to subscribed segments');
