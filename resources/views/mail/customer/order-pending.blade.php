<x-mail::message>
# Your order has been received

Thanks {{ $order->customer?->name }}. Your order is pending manual payment confirmation.

**Order:** {{ $order->order_number }}

**Total:** {{ $order->currency }} {{ number_format((float) $order->total, 2) }}

## Payment Instructions

{{ $paymentInstructions }}

Once payment is confirmed, your download links will be activated and sent to this email address.

<x-mail::button :url="route('checkout.thank-you', $order)">
View Order
</x-mail::button>
</x-mail::message>
