@props(['product' => null, 'title' => null, 'description' => null, 'price' => null])

@php
    $previewImage = $product?->preview_image;
    $previewUrl = App\Support\PublicAsset::url($previewImage);
@endphp

<x-card class="overflow-hidden p-0">
    @if ($previewUrl)
        <img src="{{ $previewUrl }}" alt="{{ $product?->title ?: $title ?: 'Digital product' }} preview" class="aspect-[4/3] w-full object-cover" loading="lazy" decoding="async">
    @else
        <div class="aspect-[4/3] bg-agency-dark text-white">
            <div class="grid size-full place-items-center px-6 text-center">
                <span class="font-heading text-2xl font-extrabold">{{ $title ?: $product?->title ?: 'Digital Kit' }}</span>
            </div>
        </div>
    @endif

    <div class="p-6">
        <p class="text-xs font-bold uppercase tracking-normal text-agency-primary">{{ $product?->category?->name ?: 'Template resource' }}</p>
        <h3 class="mt-2 text-xl font-extrabold">{{ $title ?: $product?->title ?: 'School Admissions Campaign Kit' }}</h3>
        <p class="mt-3 text-sm leading-6 text-agency-gray">{{ $description ?: $product?->short_description ?: 'Ready-to-edit assets that help you launch faster and look professional.' }}</p>
        <p class="mt-5 font-heading text-xl font-extrabold">
            @if ($price)
                {{ $price }}
            @elseif ($product)
                {{ $product->currency }} {{ number_format((float) $product->active_price, 2) }}
            @else
                Coming soon
            @endif
        </p>
        <x-button :href="$product?->slug ? route('products.show', $product) : route('products.index')" event="product_view" :label="$product?->title ? str($product->title)->slug('_') : 'product_preview'" class="mt-5 w-full">Preview the Pack</x-button>
    </div>
</x-card>
