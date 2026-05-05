<x-layout
    :title="$service->seo_title ?: $service->title"
    :description="$service->seo_description ?: $service->short_description"
>
    @php
        $featuredUrl = \App\Support\PublicAsset::url($service->featured_image);
    @endphp

    <section class="bg-agency-dark py-20 text-white sm:py-24">
        <div class="mx-auto grid max-w-[1200px] items-center gap-10 px-4 sm:px-6 lg:grid-cols-[1fr_0.8fr] lg:px-8">
            <div>
                <p class="mb-4 text-sm font-bold uppercase tracking-normal text-agency-primary">Service</p>
                <h1 class="text-4xl font-extrabold leading-tight sm:text-5xl">{{ $service->hero_headline ?: $service->title }}</h1>
                <p class="mt-5 text-lg leading-8 text-white/75">{{ $service->hero_subheadline ?: $service->short_description }}</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <x-button href="{{ route('home') }}#contact">{{ $service->cta_text ?? 'Start Your Project' }}</x-button>
                    <x-button href="{{ route('packages.index') }}" variant="secondary">Explore Packages</x-button>
                </div>
            </div>
            <div class="overflow-hidden rounded-[28px] border border-white/10 bg-white text-agency-dark shadow-agency-card">
                @if ($featuredUrl)
                    <img src="{{ $featuredUrl }}" alt="{{ $service->title }} service visual" class="aspect-[4/3] w-full object-cover" loading="eager" decoding="async" fetchpriority="high">
                @endif
                <div class="p-5">
                    <p class="text-sm font-bold uppercase tracking-normal text-agency-primary">Outcome focus</p>
                    <p class="mt-4 text-2xl font-extrabold leading-tight">{{ $service->solution_statement ?: 'A clearer system for presenting your value and generating trust.' }}</p>
                </div>
            </div>
        </div>
    </section>

    <x-section tone="cream" title="The problem this solves">
        <div class="grid gap-5 lg:grid-cols-2">
            <x-card>
                <h2 class="font-heading text-2xl font-extrabold">Before</h2>
                <p class="mt-4 leading-7 text-agency-gray">{{ $service->problem_statement ?: 'The offer, visuals, website, or content system does not communicate value clearly enough for people to act with confidence.' }}</p>
            </x-card>
            <x-card>
                <h2 class="font-heading text-2xl font-extrabold">After</h2>
                <p class="mt-4 leading-7 text-agency-gray">{{ $service->solution_statement ?: 'A practical system that helps your audience understand what you do, why it matters, and what step to take next.' }}</p>
            </x-card>
        </div>
    </x-section>

    @if ($service->body)
        <x-section title="Service details">
            <div class="prose max-w-3xl">
                {!! $service->body !!}
            </div>
        </x-section>
    @endif

    <x-section title="Deliverables" intro="Clear pieces of work that help turn the strategy into something usable.">
        @if ($service->deliverables->isNotEmpty())
            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($service->deliverables as $deliverable)
                    <x-card>
                        <h2 class="font-heading text-xl font-extrabold">{{ $deliverable->title }}</h2>
                        @if ($deliverable->description)
                            <p class="mt-3 text-sm leading-6 text-agency-gray">{{ $deliverable->description }}</p>
                        @endif
                    </x-card>
                @endforeach
            </div>
        @else
            <x-card>
                <p class="text-agency-gray">Deliverables can be customized around your goals, timeline, and current stage.</p>
            </x-card>
        @endif
    </x-section>

    @if ($service->packages->isNotEmpty())
        <x-section id="packages" tone="cream" title="Related packages">
            <div class="grid gap-5 lg:grid-cols-3">
                @foreach ($service->packages as $package)
                    <x-package-card :package="$package" />
                @endforeach
            </div>
        </x-section>
    @endif

    @if ($service->caseStudies->isNotEmpty())
        <x-section title="Related work">
            <div class="grid gap-5 md:grid-cols-2">
                @foreach ($service->caseStudies as $caseStudy)
                    <x-case-study-card :case-study="$caseStudy" />
                @endforeach
            </div>
        </x-section>
    @endif

    @if ($service->faqs->isNotEmpty())
        <x-section tone="cream" title="Questions">
            <div class="grid gap-4">
                @foreach ($service->faqs as $faq)
                    <x-faq :faq="$faq" />
                @endforeach
            </div>
        </x-section>
    @endif

    <x-cta-section
        title="Ready to discuss {{ strtolower($service->title) }}?"
        text="Share your goals and we will recommend the clearest next step."
    />
</x-layout>
