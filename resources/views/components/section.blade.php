@props([
    'eyebrow' => null,
    'title' => null,
    'intro' => null,
    'tone' => 'white',
])

@php
    $tones = [
        'white' => 'bg-white',
        'cream' => 'bg-agency-cream',
        'light' => 'bg-[#f8f8f8]',
        'dark' => 'bg-agency-dark text-white',
    ];
@endphp

<section {{ $attributes->merge(['class' => ($tones[$tone] ?? $tones['white']) . ' py-16 sm:py-20 lg:py-24']) }}>
    <div class="mx-auto w-full max-w-[1200px] px-4 sm:px-6 lg:px-8">
        @if ($eyebrow || $title || $intro)
            <div class="mb-10 max-w-3xl">
                @if ($eyebrow)
                    <p class="mb-3 text-sm font-bold uppercase tracking-normal text-agency-primary">{{ $eyebrow }}</p>
                @endif

                @if ($title)
                    <h2 class="text-3xl font-extrabold leading-tight sm:text-4xl lg:text-5xl">{{ $title }}</h2>
                @endif

                @if ($intro)
                    <p class="mt-4 text-base leading-7 text-agency-gray {{ $tone === 'dark' ? 'text-white/75' : '' }}">{{ $intro }}</p>
                @endif
            </div>
        @endif

        {{ $slot }}
    </div>
</section>
