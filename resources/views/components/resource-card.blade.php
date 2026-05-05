@props(['resource'])

@php
    $previewUrl = \App\Support\PublicAsset::url($resource->preview_image);
@endphp

<x-card class="flex h-full flex-col overflow-hidden p-0">
    @if ($previewUrl)
        <img src="{{ $previewUrl }}" alt="{{ $resource->title }} preview" class="aspect-[4/3] w-full object-cover" loading="lazy" decoding="async">
    @else
        <div class="grid aspect-[4/3] place-items-center bg-agency-dark px-6 text-center text-white">
            <span class="font-heading text-2xl font-extrabold">{{ $resource->title }}</span>
        </div>
    @endif

    <div class="flex flex-1 flex-col p-6">
        <span class="mb-4 w-fit rounded-full bg-agency-cream px-3 py-1 text-xs font-bold uppercase tracking-normal text-agency-primary">{{ $resource->resource_type }}</span>
        <h3 class="text-xl font-extrabold">{{ $resource->title }}</h3>
        <p class="mt-3 text-sm leading-6 text-agency-gray">{{ $resource->description }}</p>
        <div class="mt-auto pt-6">
            <x-button :href="$resource->slug ? route('resources.show', $resource) : route('resources.index')" class="w-full">Download Resource</x-button>
        </div>
    </div>
</x-card>
