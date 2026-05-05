@props([
    'href' => null,
    'variant' => 'primary',
    'type' => 'button',
    'event' => null,
    'label' => null,
])

@php
    $base = 'inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-bold transition focus:outline-none focus:ring-2 focus:ring-agency-primary focus:ring-offset-2';
    $styles = [
        'primary' => 'bg-agency-primary text-white shadow-agency-soft hover:bg-[#e45500]',
        'secondary' => 'border border-agency-border bg-white text-agency-dark hover:bg-agency-cream',
        'dark' => 'bg-agency-dark text-white hover:bg-agency-soft-black',
        'ghost' => 'text-agency-dark hover:text-agency-primary',
        'whatsapp' => 'bg-[#166534] text-white hover:bg-[#14532d]',
    ][$variant] ?? 'bg-agency-primary text-white hover:bg-[#e45500]';
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => "{$base} {$styles}", 'data-event' => $event ?: 'cta_click', 'data-label' => $label ?: str($slot)->stripTags()->slug('_')]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => "{$base} {$styles}", 'data-event' => $event ?: 'cta_click', 'data-label' => $label ?: str($slot)->stripTags()->slug('_')]) }}>
        {{ $slot }}
    </button>
@endif
