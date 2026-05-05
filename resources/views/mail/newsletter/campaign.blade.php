<x-mail::message>
@if ($campaign->preview_text)
{{ $campaign->preview_text }}

@endif
# {{ $campaign->title }}

{!! $campaign->body !!}

@if ($campaign->cta_label && $campaign->cta_url)
<x-mail::button :url="$campaign->cta_url">
{{ $campaign->cta_label }}
</x-mail::button>
@endif

Thanks,<br>
{{ config('mail.from.name') }}

---

You are receiving this email because you subscribed to updates from {{ config('mail.from.name') }}.
No longer want these emails? [Unsubscribe]({{ $unsubscribeUrl }}).
</x-mail::message>
