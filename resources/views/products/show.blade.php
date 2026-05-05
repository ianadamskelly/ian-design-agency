<x-layout
    :title="$product->seo_title ?: $product->title"
    :description="$product->seo_description ?: $product->short_description"
>
    @php
        $previewUrl = App\Support\PublicAsset::url($product->preview_image);

        $galleryUrls = collect($product->gallery ?? [])
            ->filter()
            ->map(fn (string $image): ?string => App\Support\PublicAsset::url($image))
            ->filter()
            ->values();
    @endphp

    <section class="bg-agency-dark py-20 text-white sm:py-24">
        <div class="mx-auto grid max-w-[1200px] items-center gap-10 px-4 sm:px-6 lg:grid-cols-[1fr_0.8fr] lg:px-8">
            <div>
                <p class="mb-4 text-sm font-bold uppercase tracking-normal text-agency-primary">{{ $product->category?->name ?: 'Digital product' }}</p>
                <h1 class="text-4xl font-extrabold leading-tight sm:text-5xl">{{ $product->title }}</h1>
                <p class="mt-5 text-lg leading-8 text-white/75">{{ $product->short_description }}</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <x-button href="{{ route('checkout.show', $product) }}" event="checkout_start" :label="str($product->title)->slug('_')">Buy Template</x-button>
                    <x-button href="{{ route('products.index') }}" variant="secondary">Browse Shop</x-button>
                </div>
            </div>
            <div class="overflow-hidden rounded-[28px] border border-white/10 bg-white text-agency-dark shadow-agency-card">
                @if ($previewUrl)
                    <img src="{{ $previewUrl }}" alt="{{ $product->title }} preview" class="aspect-[4/3] w-full object-cover" loading="eager" decoding="async" fetchpriority="high">
                @endif
                <div class="p-6">
                    <p class="text-sm font-bold uppercase tracking-normal text-agency-primary">Price</p>
                    <p class="mt-3 font-heading text-4xl font-extrabold">{{ $product->currency }} {{ number_format((float) $product->active_price, 2) }}</p>
                    @if ($product->sale_price)
                        <p class="mt-2 text-sm text-agency-gray">Regular price: {{ $product->currency }} {{ number_format((float) $product->price, 2) }}</p>
                    @endif
                    <p class="mt-5 text-sm leading-6 text-agency-gray">Pay manually with proof upload or use Sifalopay checkout. Download links are released after payment is confirmed.</p>
                </div>
            </div>
        </div>
    </section>

    @if ($galleryUrls->isNotEmpty())
        <x-section title="Preview gallery" intro="A quick look at the kind of editable assets included in this product.">
            <div class="grid gap-5 md:grid-cols-2">
                @foreach ($galleryUrls as $galleryUrl)
                    <img src="{{ $galleryUrl }}" alt="{{ $product->title }} gallery preview {{ $loop->iteration }}" class="aspect-video w-full rounded-[20px] object-cover shadow-agency-soft" loading="lazy" decoding="async">
                @endforeach
            </div>
        </x-section>
    @endif

    @if ($product->description)
        <x-section title="Product details">
            <div class="prose max-w-3xl">{!! $product->description !!}</div>
        </x-section>
    @endif

    <x-section tone="cream" title="What is included">
        <div class="grid gap-5 md:grid-cols-3">
            @forelse ($product->included_files_list as $file)
                <x-card><p class="font-bold">{{ is_array($file) ? ($file['name'] ?? 'Included file') : $file }}</p></x-card>
            @empty
                <x-card><p class="font-bold">Editable templates or files</p><p class="mt-2 text-sm text-agency-gray">The exact files are confirmed in the product file section.</p></x-card>
                <x-card><p class="font-bold">Usage instructions</p><p class="mt-2 text-sm text-agency-gray">Guidance for applying the resource to your brand or campaign.</p></x-card>
                <x-card><p class="font-bold">Upgrade path</p><p class="mt-2 text-sm text-agency-gray">Option to request customization or done-for-you support.</p></x-card>
            @endforelse
        </div>
    </x-section>

    @if ($product->relatedService || $product->relatedPackage)
        <x-section title="Need help customizing it?">
            <div class="grid gap-5 md:grid-cols-2">
                @if ($product->relatedService)
                    <x-service-card :service="$product->relatedService" />
                @endif
                @if ($product->relatedPackage)
                    <x-package-card :package="$product->relatedPackage" />
                @endif
            </div>
        </x-section>
    @endif

    <x-section tone="cream" title="Product reviews" intro="Feedback submitted by buyers and portal users appears here unless it is hidden by admin.">
        <div class="grid gap-6 lg:grid-cols-[1fr_0.85fr]">
            <div class="grid gap-5 md:grid-cols-2">
                @forelse ($product->testimonials as $testimonial)
                    <x-card>
                        <p class="text-sm font-black text-agency-primary">{{ $testimonial->rating }}/5</p>
                        <p class="mt-3 text-sm leading-6 text-agency-gray">"{{ $testimonial->quote }}"</p>
                        <div class="mt-5 border-t border-agency-border pt-4">
                            <p class="font-bold text-agency-dark">{{ $testimonial->name }}</p>
                            <p class="text-sm text-agency-gray">{{ $testimonial->organization }}</p>
                        </div>
                    </x-card>
                @empty
                    <x-card class="md:col-span-2">
                        <p class="font-bold text-agency-dark">No reviews yet</p>
                        <p class="mt-2 text-sm text-agency-gray">Product reviews will appear here after customers submit them.</p>
                    </x-card>
                @endforelse
            </div>

            <x-card>
                <h2 class="text-2xl font-black text-agency-dark">Rate this product</h2>
                <p class="mt-2 text-sm leading-6 text-agency-gray">Your review appears on this product page immediately. Admin can hide abusive or irrelevant feedback.</p>

                @if (session('testimonial_status'))
                    <p class="mt-5 rounded-2xl bg-green-100 p-4 text-sm font-bold text-green-800">{{ session('testimonial_status') }}</p>
                @endif

                @auth
                    <form method="POST" action="{{ route('products.reviews.store', $product) }}" class="mt-6 grid gap-5">
                        @csrf

                        <label class="grid gap-2 text-sm font-bold text-agency-dark">
                            Rating
                            <select name="rating" required class="rounded-xl border border-agency-border bg-white px-4 py-3 text-sm outline-none focus:border-agency-primary focus:ring-2 focus:ring-agency-primary/20">
                                <option value="">Choose rating</option>
                                @for ($rating = 5; $rating >= 1; $rating--)
                                    <option value="{{ $rating }}" @selected(old('rating') == $rating)>{{ $rating }} / 5</option>
                                @endfor
                            </select>
                            @error('rating')
                                <span class="text-xs font-semibold text-red-700">{{ $message }}</span>
                            @enderror
                        </label>

                        <label class="grid gap-2 text-sm font-bold text-agency-dark">
                            Review
                            <textarea name="quote" rows="5" required class="rounded-xl border border-agency-border bg-white px-4 py-3 text-sm outline-none focus:border-agency-primary focus:ring-2 focus:ring-agency-primary/20">{{ old('quote') }}</textarea>
                            @error('quote')
                                <span class="text-xs font-semibold text-red-700">{{ $message }}</span>
                            @enderror
                        </label>

                        <x-button type="submit">Submit review</x-button>
                    </form>
                @else
                    <x-button :href="route('portal.login')" class="mt-6 w-full">Log in to review</x-button>
                @endauth
            </x-card>
        </div>
    </x-section>
</x-layout>
