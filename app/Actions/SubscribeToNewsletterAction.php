<?php

namespace App\Actions;

use App\Models\NewsletterSubscription;
use Illuminate\Support\Str;

class SubscribeToNewsletterAction
{
    public function execute(array $data, string $source): NewsletterSubscription
    {
        return NewsletterSubscription::updateOrCreate(
            ['email' => $data['email']],
            [
                'name' => $data['name'] ?? null,
                'phone' => $data['phone'] ?? null,
                'source' => $source,
                'status' => 'subscribed',
                'unsubscribe_token' => Str::random(48),
                'subscribed_at' => now(),
                'unsubscribed_at' => null,
            ],
        );
    }
}
