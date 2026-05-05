<?php

namespace App\Actions;

use App\Mail\NewsletterCampaignMail;
use App\Models\NewsletterCampaign;
use App\Models\NewsletterSubscription;
use Illuminate\Support\Facades\Mail;

class SendNewsletterCampaignAction
{
    public function execute(NewsletterCampaign $campaign): NewsletterCampaign
    {
        if ($campaign->status === 'sent') {
            return $campaign;
        }

        $campaign->update(['status' => 'sending']);

        $query = NewsletterSubscription::query()
            ->subscribed()
            ->whereNotNull('unsubscribe_token');

        if (filled($campaign->segment_source)) {
            $query->where('source', $campaign->segment_source);
        }

        $recipientCount = 0;

        $query
            ->orderBy('id')
            ->chunkById(100, function ($subscriptions) use ($campaign, &$recipientCount): void {
                foreach ($subscriptions as $subscription) {
                    $send = $campaign->sends()->firstOrCreate(
                        ['newsletter_subscription_id' => $subscription->id],
                        [
                            'email' => $subscription->email,
                            'queued_at' => now(),
                        ],
                    );

                    if ($send->wasRecentlyCreated) {
                        Mail::to($subscription->email)
                            ->queue(new NewsletterCampaignMail($campaign, $subscription, $send));
                    }

                    $recipientCount++;
                }
            });

        $campaign->update([
            'status' => 'sent',
            'recipient_count' => $recipientCount,
            'sent_count' => $campaign->sends()->count(),
            'sent_at' => now(),
        ]);

        return $campaign->refresh();
    }
}
