<x-layout
    :title="$package->seo_title ?: $package->title"
    :description="$package->seo_description ?: $package->short_description"
>
    @php
        $featuredUrl = \App\Support\PublicAsset::url($package->featured_image);
    @endphp

    <section class="bg-agency-dark py-20 text-white sm:py-24">
        <div class="mx-auto grid max-w-[1200px] items-center gap-10 px-4 sm:px-6 lg:grid-cols-[1fr_0.8fr] lg:px-8">
            <div>
                @if ($package->is_featured)
                    <p class="mb-4 w-fit rounded-full bg-agency-primary px-3 py-1 text-xs font-bold text-white">Featured package</p>
                @else
                    <p class="mb-4 text-sm font-bold uppercase tracking-normal text-agency-primary">Package</p>
                @endif
                <h1 class="text-4xl font-extrabold leading-tight sm:text-5xl">{{ $package->title }}</h1>
                <p class="mt-5 text-lg leading-8 text-white/75">{{ $package->short_description }}</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <x-button href="{{ route('home') }}#contact">{{ $package->cta_text ?: 'Request a Quote' }}</x-button>
                    <x-button href="{{ route('services.index') }}" variant="secondary">Explore Services</x-button>
                </div>
            </div>
            <div class="overflow-hidden rounded-[28px] border border-white/10 bg-white text-agency-dark shadow-agency-card">
                @if ($featuredUrl)
                    <img src="{{ $featuredUrl }}" alt="{{ $package->title }} package visual" class="aspect-[4/3] w-full object-cover" loading="eager" decoding="async" fetchpriority="high">
                @endif
                <div class="p-6">
                    <p class="text-sm font-bold uppercase tracking-normal text-agency-primary">Investment</p>
                    <p class="mt-3 font-heading text-3xl font-extrabold">
                        @if ($package->starting_price)
                            {{ $package->currency }} {{ number_format($package->starting_price) }}
                        @else
                            {{ $package->pricing_label ?: 'Custom quote' }}
                        @endif
                    </p>
                    @if ($package->timeline)
                        <p class="mt-4 text-sm text-agency-gray"><strong>Timeline:</strong> {{ $package->timeline }}</p>
                    @endif
                    @if ($package->best_for)
                        <p class="mt-4 text-sm leading-6 text-agency-gray"><strong class="text-agency-dark">Best for:</strong> {{ $package->best_for }}</p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <x-section tone="cream" title="Outcome">
        <x-card>
            <p class="text-lg leading-8 text-agency-gray">{{ $package->outcome ?: 'A clearer, more professional system that helps your audience understand your value and take the next step.' }}</p>
        </x-card>
    </x-section>

    <x-section title="What is included">
        @if ($package->items->isNotEmpty())
            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($package->items as $item)
                    <x-card>
                        <h2 class="font-heading text-xl font-extrabold">{{ $item->title }}</h2>
                        @if ($item->description)
                            <p class="mt-3 text-sm leading-6 text-agency-gray">{{ $item->description }}</p>
                        @endif
                    </x-card>
                @endforeach
            </div>
        @else
            <x-card>
                <p class="text-agency-gray">Package deliverables are confirmed during the first project discussion so the scope matches your stage and goals.</p>
            </x-card>
        @endif
    </x-section>

    @if ($package->services->isNotEmpty())
        <x-section tone="cream" title="Related services">
            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($package->services as $service)
                    <x-service-card :service="$service" />
                @endforeach
            </div>
        </x-section>
    @endif

    @if ($package->faqs->isNotEmpty())
        <x-section title="Questions">
            <div class="grid gap-4">
                @foreach ($package->faqs as $faq)
                    <x-faq :faq="$faq" />
                @endforeach
            </div>
        </x-section>
    @endif

    <x-cta-section
        title="Want to start with {{ $package->title }}?"
        text="Send a short project note and we will confirm the best scope, timeline, and next step."
    />
</x-layout>
