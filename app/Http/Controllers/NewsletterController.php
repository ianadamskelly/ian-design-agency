<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscription;
use Illuminate\View\View;

class NewsletterController extends Controller
{
    public function unsubscribe(string $token): View
    {
        $subscription = NewsletterSubscription::query()
            ->where('unsubscribe_token', $token)
            ->firstOrFail();

        if ($subscription->status !== 'unsubscribed') {
            $subscription->update([
                'status' => 'unsubscribed',
                'unsubscribed_at' => now(),
            ]);
        }

        return view('newsletter.unsubscribed', [
            'subscription' => $subscription->refresh(),
        ]);
    }
}
