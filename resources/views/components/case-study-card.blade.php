@props(['caseStudy'])

@php
    $featuredUrl = \App\Support\PublicAsset::url($caseStudy->featured_image);
@endphp

<x-card class="overflow-hidden p-0">
    <div class="aspect-[16/10] bg-agency-cream">
        @if ($featuredUrl)
            <img src="{{ $featuredUrl }}" alt="{{ $caseStudy->title }}" class="size-full object-cover" loading="lazy" decoding="async">
        @else
            <div class="grid size-full place-items-center px-6 text-center text-sm font-bold text-agency-gray">Project preview</div>
        @endif
    </div>
    <div class="p-6">
        <p class="text-xs font-bold uppercase tracking-normal text-agency-primary">{{ $caseStudy->client_type ?: 'Client story' }}</p>
        <h3 class="mt-2 text-xl font-extrabold">{{ $caseStudy->title }}</h3>
        <p class="mt-3 text-sm leading-6 text-agency-gray">{{ $caseStudy->result ?: $caseStudy->solution ?: 'A practical project focused on clearer communication and stronger trust.' }}</p>
        <x-button :href="$caseStudy->slug ? route('case-studies.show', $caseStudy) : route('case-studies.index')" variant="ghost" class="mt-5 px-0 py-0">View Case Study</x-button>
    </div>
</x-card>
