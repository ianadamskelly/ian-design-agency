<?php

namespace Tests\Feature;

use App\Actions\SendNewsletterCampaignAction;
use App\Mail\NewsletterCampaignMail;
use App\Models\NewsletterCampaign;
use App\Models\NewsletterSubscription;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class NewsletterCampaignWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_campaign_sends_only_to_subscribed_segment_with_unsubscribe_links(): void
    {
        Mail::fake();

        $resourceSubscriber = NewsletterSubscription::create([
            'email' => 'resource@example.test',
            'name' => 'Resource Reader',
            'source' => 'resource_download',
            'status' => 'subscribed',
        ]);

        NewsletterSubscription::create([
            'email' => 'checkout@example.test',
            'name' => 'Checkout Buyer',
            'source' => 'checkout',
            'status' => 'subscribed',
        ]);

        NewsletterSubscription::create([
            'email' => 'old@example.test',
            'name' => 'Old Subscriber',
            'source' => 'resource_download',
            'status' => 'unsubscribed',
            'unsubscribed_at' => now(),
        ]);

        $campaign = NewsletterCampaign::create([
            'title' => 'Useful school marketing ideas',
            'subject' => 'A practical campaign idea',
            'body' => '<p>Try this practical idea this week.</p>',
            'cta_label' => 'Read more',
            'cta_url' => 'https://example.test/read',
            'segment_source' => 'resource_download',
            'status' => 'draft',
        ]);

        app(SendNewsletterCampaignAction::class)->execute($campaign);

        $campaign->refresh();

        $this->assertSame('sent', $campaign->status);
        $this->assertSame(1, $campaign->recipient_count);
        $this->assertSame(1, $campaign->sent_count);

        Mail::assertQueued(NewsletterCampaignMail::class, function (NewsletterCampaignMail $mail) use ($resourceSubscriber): bool {
            return $mail->subscription->is($resourceSubscriber)
                && $mail->unsubscribeUrl() === route('newsletter.unsubscribe', $resourceSubscriber->unsubscribe_token);
        });
    }

    public function test_unsubscribe_link_marks_subscriber_unsubscribed(): void
    {
        $subscription = NewsletterSubscription::create([
            'email' => 'reader@example.test',
            'name' => 'Reader',
            'source' => 'checkout',
            'status' => 'subscribed',
        ]);

        $this->get(route('newsletter.unsubscribe', $subscription->unsubscribe_token))
            ->assertOk()
            ->assertSee('You are unsubscribed.');

        $subscription->refresh();

        $this->assertSame('unsubscribed', $subscription->status);
        $this->assertNotNull($subscription->unsubscribed_at);
    }

    public function test_due_newsletter_campaign_command_sends_scheduled_campaigns(): void
    {
        Mail::fake();

        NewsletterSubscription::create([
            'email' => 'reader@example.test',
            'name' => 'Reader',
            'source' => 'checkout',
            'status' => 'subscribed',
        ]);

        NewsletterCampaign::create([
            'title' => 'Due Campaign',
            'subject' => 'Ready to send',
            'body' => '<p>Hello.</p>',
            'status' => 'scheduled',
            'scheduled_at' => now()->subMinute(),
        ]);

        $this->artisan('newsletter:send-due-campaigns')
            ->expectsOutput('Queued 1 newsletter campaign(s).')
            ->assertExitCode(0);

        Mail::assertQueued(NewsletterCampaignMail::class);
    }
}
