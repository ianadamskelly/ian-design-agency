<?php

namespace App\Support;

use App\Models\CallBooking;
use App\Models\Lead;
use App\Models\Order;
use App\Models\User;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Collection;

class AdminNotifier
{
    public function newLead(Lead $lead): void
    {
        $this->notify(
            Notification::make()
                ->title('New lead received')
                ->body($this->leadSummary($lead))
                ->info(),
        );
    }

    public function paymentProofSubmitted(Order $order): void
    {
        $this->notify(
            Notification::make()
                ->title('Manual payment proof submitted')
                ->body("Order {$order->order_number} needs review. Reference: ".($order->payment_reference ?: 'not provided').'.')
                ->warning(),
        );
    }

    public function dueCall(CallBooking $booking): void
    {
        $booking->loadMissing('lead');

        $this->notify(
            Notification::make()
                ->title('Strategy call due soon')
                ->body(($booking->lead?->name ?: 'A client').' is booked for '.$booking->scheduled_at->format('M j, Y g:i A').'.')
                ->info(),
        );
    }

    public function failedSifaloPayCheck(Order $order): void
    {
        $this->notify(
            Notification::make()
                ->title('Sifalopay verification needs attention')
                ->body("Order {$order->order_number} returned status ".($order->sifalopay_status ?: 'unknown').'. Review before releasing downloads.')
                ->danger(),
        );
    }

    private function notify(Notification $notification): void
    {
        $recipients = $this->recipients();

        if ($recipients->isEmpty()) {
            return;
        }

        $notification->sendToDatabase($recipients);
    }

    /**
     * @return Collection<int, User>
     */
    private function recipients(): Collection
    {
        return User::query()
            ->where('is_active', true)
            ->whereIn('role', ['super_admin', 'admin', 'sales'])
            ->get();
    }

    private function leadSummary(Lead $lead): string
    {
        $parts = array_filter([
            $lead->name,
            $lead->organization_name,
            $lead->service_interest,
            $lead->source ? 'Source: '.$lead->source : null,
        ]);

        return implode(' | ', $parts) ?: 'A new enquiry is ready for review.';
    }
}
