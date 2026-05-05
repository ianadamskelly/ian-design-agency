<x-mail::message>
# New product order

**Order:** {{ $order->order_number }}

**Customer:** {{ $order->customer?->name }}

**Email:** {{ $order->customer?->email }}

**Total:** {{ $order->currency }} {{ number_format((float) $order->total, 2) }}

**Payment status:** {{ ucfirst($order->payment_status) }}

<x-mail::button :url="url('/admin/orders/'.$order->id.'/edit')">
Review Order
</x-mail::button>
</x-mail::message>
