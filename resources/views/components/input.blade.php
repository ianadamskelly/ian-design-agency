@props(['label' => null, 'name', 'type' => 'text'])

@php
    $id = $attributes->get('id', $name);
    $errorId = $id.'-error';
    $hasError = $errors->has($name);
    $fieldAttributes = $attributes->except('id');
@endphp

@if ($label)
    <label for="{{ $id }}" class="grid gap-2 text-sm font-semibold text-agency-dark">
        <span>{{ $label }}</span>
        <input
            id="{{ $id }}"
            type="{{ $type }}"
            name="{{ $name }}"
            aria-invalid="{{ $hasError ? 'true' : 'false' }}"
            @if ($hasError) aria-describedby="{{ $errorId }}" @endif
            {{ $fieldAttributes->merge(['class' => 'rounded-xl border bg-white px-4 py-3 text-sm outline-none transition focus:border-agency-primary focus:ring-2 focus:ring-agency-primary/20 '.($hasError ? 'border-red-500' : 'border-agency-border')]) }}
        >
        @error($name)
            <span id="{{ $errorId }}" class="text-xs font-semibold text-red-700">{{ $message }}</span>
        @enderror
    </label>
@else
    <input
        id="{{ $id }}"
        type="{{ $type }}"
        name="{{ $name }}"
        aria-invalid="{{ $hasError ? 'true' : 'false' }}"
        @if ($hasError) aria-describedby="{{ $errorId }}" @endif
        {{ $fieldAttributes->merge(['class' => 'rounded-xl border bg-white px-4 py-3 text-sm outline-none transition focus:border-agency-primary focus:ring-2 focus:ring-agency-primary/20 '.($hasError ? 'border-red-500' : 'border-agency-border')]) }}
    >
    @error($name)
        <span id="{{ $errorId }}" class="text-xs font-semibold text-red-700">{{ $message }}</span>
    @enderror
@endif
