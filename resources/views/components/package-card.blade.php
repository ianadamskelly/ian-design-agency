@props(['package'])

@php
    $featuredUrl = \App\Support\PublicAsset::url($package->featured_image);
@endphp

<x-card class="flex h-full flex-col overflow-hidden p-0">
    @if ($featuredUrl)
        <img src="{{ $featuredUrl }}" alt="{{ $package->title }} package visual" class="aspect-[4/3] w-full object-cover" loading="lazy" decoding="async">
    @else
        <div class="grid aspect-[4/3] place-items-center bg-agency-dark px-6 text-center text-white">
            <span class="font-heading text-2xl font-extrabold">{{ $package->title }}</span>
        </div>
    @endif

    <div class="flex flex-1 flex-col p-6">
        @if ($package->is_featured)
            <span class="mb-4 w-fit rounded-full bg-agency-primary px-3 py-1 text-xs font-bold text-white">Featured</span>
        @endif
        <h3 class="text-2xl font-extrabold">{{ $package->title }}</h3>
        <p class="mt-3 text-sm leading-6 text-agency-gray">{{ $package->short_description }}</p>

        @if ($package->best_for)
            <p class="mt-5 text-sm"><strong>Best for:</strong> <span class="text-agency-gray">{{ $package->best_for }}</span></p>
        @endif

        @if ($package->relationLoaded('items') && $package->items->isNotEmpty())
            <ul class="mt-5 grid gap-2 text-sm text-agency-gray">
                @foreach ($package->items->take(5) as $item)
                    <li class="flex gap-2"><span class="text-agency-primary">&bull;</span>{{ $item->title }}</li>
                @endforeach
            </ul>
        @endif

        <div class="mt-auto pt-7">
            <p class="mb-4 font-heading text-xl font-extrabold">
                @if ($package->starting_price)
                    {{ $package->currency }} {{ number_format($package->starting_price) }}
                @else
                    {{ $package->pricing_label ?: 'Custom quote' }}
                @endif
            </p>
            <x-button :href="$package->slug ? route('packages.show', $package) : route('packages.index')" class="w-full">{{ $package->cta_text ?: 'Request a Quote' }}</x-button>
        </div>
    </div>
</x-card>
