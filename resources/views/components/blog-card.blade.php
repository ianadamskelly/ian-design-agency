@props(['post'])

@php
    $featuredUrl = \App\Support\PublicAsset::url($post->featured_image);
@endphp

<x-card class="overflow-hidden p-0">
    @if ($featuredUrl)
        <img src="{{ $featuredUrl }}" alt="{{ $post->title }} featured image" class="aspect-video w-full object-cover" loading="lazy" decoding="async">
    @endif

    <div class="p-6">
        <p class="text-xs font-bold uppercase tracking-normal text-agency-primary">{{ $post->category?->name ?: 'Article' }}</p>
        <h3 class="mt-2 text-xl font-extrabold">{{ $post->title }}</h3>
        <p class="mt-3 text-sm leading-6 text-agency-gray">{{ $post->excerpt ?: str($post->body)->stripTags()->limit(140) }}</p>
        <x-button :href="$post->slug ? route('blog.show', $post) : route('blog.index')" variant="ghost" class="mt-5 px-0 py-0">Read Article</x-button>
    </div>
</x-card>
