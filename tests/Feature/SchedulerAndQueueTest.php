<?php

namespace Tests\Feature;

use App\Mail\AdminLeadReceived;
use App\Mail\AdminOrderCreated;
use App\Mail\CustomerDownloadLinksReady;
use App\Mail\CustomerOrderPending;
use App\Mail\ResourceDownloadRequested;
use App\Mail\NewsletterCampaignMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchedulerAndQueueTest extends TestCase
{
    use RefreshDatabase;

    public function test_operational_mailables_are_queued(): void
    {
        foreach ([
            AdminLeadReceived::class,
            AdminOrderCreated::class,
            CustomerDownloadLinksReady::class,
            CustomerOrderPending::class,
            ResourceDownloadRequested::class,
            NewsletterCampaignMail::class,
        ] as $mailableClass) {
            $this->assertContains(
                ShouldQueue::class,
                class_implements($mailableClass),
                "{$mailableClass} should implement ShouldQueue.",
            );
        }
    }

    public function test_required_operations_are_scheduled(): void
    {
        $this->artisan('schedule:list')
            ->expectsOutputToContain('payments:verify-sifalopay')
            ->expectsOutputToContain('crm:send-due-call-notifications --minutes=60')
            ->expectsOutputToContain('crm:send-follow-up-reminders')
            ->expectsOutputToContain('newsletter:send-due-campaigns')
            ->assertExitCode(0);
    }
}
