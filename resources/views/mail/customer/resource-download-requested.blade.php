<x-mail::message>
# Your resource request was received

Thanks {{ $lead->name }}. We received your request for **{{ $resource->title }}**.

Your download link is ready below. We will also use the details you shared to follow up with related guidance.

<x-mail::button :url="route('resources.delivery', $download)">
Open Download Page
</x-mail::button>
</x-mail::message>
