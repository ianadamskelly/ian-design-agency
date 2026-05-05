<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CustomerOrderPending extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public string $paymentInstructions;

    public function __construct(public Order $order)
    {
        $this->paymentInstructions = Setting::string(
            'payments.manual_instructions',
            'Send payment using the agreed manual method, then share your order number for confirmation.',
        );
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Payment instructions for {$this->order->order_number}",
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.customer.order-pending',
        );
    }
}
