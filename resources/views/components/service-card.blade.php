@props(['service'])

@php
    $featuredUrl = \App\Support\PublicAsset::url($service->featured_image);
@endphp

<x-card class="flex h-full flex-col overflow-hidden p-0">
    @if ($featuredUrl)
        <img src="{{ $featuredUrl }}" alt="{{ $service->title }} service visual" class="aspect-[4/3] w-full object-cover" loading="lazy" decoding="async">
    @else
        <div class="grid aspect-[4/3] place-items-center bg-agency-dark px-6 text-center text-white">
            <span class="font-heading text-2xl font-extrabold">{{ $service->title }}</span>
        </div>
    @endif

    <div class="flex flex-1 flex-col p-6">
        <div class="mb-5 grid size-12 place-items-center rounded-2xl bg-agency-primary/10 text-lg font-extrabold text-agency-primary">
            {{ $service->icon ?: strtoupper(substr($service->title ?? 'S', 0, 1)) }}
        </div>
        <h3 class="text-xl font-extrabold">{{ $service->title }}</h3>
        <p class="mt-3 text-sm leading-6 text-agency-gray">{{ $service->short_description }}</p>

        @if ($service->relationLoaded('deliverables') && $service->deliverables->isNotEmpty())
            <ul class="mt-5 grid gap-2 text-sm text-agency-gray">
                @foreach ($service->deliverables->take(4) as $deliverable)
                    <li class="flex gap-2"><span class="text-agency-primary">&bull;</span>{{ $deliverable->title }}</li>
                @endforeach
            </ul>
        @endif

        <div class="mt-auto pt-6">
            <x-button :href="$service->slug ? route('services.show', $service) : route('services.index')" variant="ghost" class="px-0 py-0">Explore Service</x-button>
        </div>
    </div>
</x-card>
