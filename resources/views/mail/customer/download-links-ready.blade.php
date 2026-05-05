<x-mail::message>
# Your downloads are ready

Payment has been confirmed for **{{ $order->order_number }}**.

@foreach ($order->downloads as $download)
<x-mail::button :url="route('downloads.show', $download->token)">
Download {{ $download->productFile?->file_name ?: 'File' }}
</x-mail::button>
@endforeach

Download links may expire or reach their download limit, so keep a local backup after downloading.
</x-mail::message>
