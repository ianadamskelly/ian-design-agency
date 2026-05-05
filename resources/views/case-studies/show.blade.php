<x-layout
    :title="$caseStudy->seo_title ?: $caseStudy->title"
    :description="$caseStudy->seo_description ?: ($caseStudy->result ?: $caseStudy->solution)"
>
    <section class="bg-agency-dark py-20 text-white sm:py-24">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
            <p class="mb-4 text-sm font-bold uppercase tracking-normal text-agency-primary">{{ $caseStudy->client_type ?: 'Case study' }}</p>
            <h1 class="max-w-4xl text-4xl font-extrabold leading-tight sm:text-5xl">{{ $caseStudy->title }}</h1>
            <p class="mt-5 max-w-3xl text-lg leading-8 text-white/75">{{ $caseStudy->result ?: 'A practical project focused on clearer communication and stronger trust.' }}</p>
        </div>
    </section>

    <x-section tone="cream">
        <div class="grid gap-5 lg:grid-cols-3">
            <x-card><p class="text-sm font-bold text-agency-primary">Client type</p><p class="mt-2 text-lg font-bold">{{ $caseStudy->client_type ?: 'Client' }}</p></x-card>
            <x-card><p class="text-sm font-bold text-agency-primary">Industry</p><p class="mt-2 text-lg font-bold">{{ $caseStudy->industry ?: 'General' }}</p></x-card>
            <x-card><p class="text-sm font-bold text-agency-primary">Focus</p><p class="mt-2 text-lg font-bold">{{ $caseStudy->services->pluck('title')->join(', ') ?: 'Brand and communication' }}</p></x-card>
        </div>
    </x-section>

    <x-section title="Project story">
        <div class="grid gap-5 lg:grid-cols-2">
            <x-card><h2 class="font-heading text-2xl font-extrabold">Problem</h2><p class="mt-4 leading-7 text-agency-gray">{{ $caseStudy->problem ?: 'The brand or campaign needed clearer structure and stronger presentation.' }}</p></x-card>
            <x-card><h2 class="font-heading text-2xl font-extrabold">Solution</h2><p class="mt-4 leading-7 text-agency-gray">{{ $caseStudy->solution ?: 'We created a practical system for clearer communication and more consistent execution.' }}</p></x-card>
            <x-card><h2 class="font-heading text-2xl font-extrabold">Deliverables</h2><p class="mt-4 leading-7 text-agency-gray">{{ $caseStudy->deliverables ?: 'Strategy, design assets, communication structure, and launch support.' }}</p></x-card>
            <x-card><h2 class="font-heading text-2xl font-extrabold">Result</h2><p class="mt-4 leading-7 text-agency-gray">{{ $caseStudy->result ?: 'A more professional and organized presentation.' }}</p></x-card>
        </div>
    </x-section>

    @if ($caseStudy->lesson)
        <x-section tone="cream" title="Lesson">
            <x-card>
                <p class="text-lg leading-8 text-agency-gray">{{ $caseStudy->lesson }}</p>
            </x-card>
        </x-section>
    @endif

    @if ($caseStudy->testimonials->isNotEmpty())
        <x-section title="Client voice">
            <div class="grid gap-5 md:grid-cols-3">
                @foreach ($caseStudy->testimonials as $testimonial)
                    <x-testimonial-card :testimonial="$testimonial" />
                @endforeach
            </div>
        </x-section>
    @endif

    @if ($caseStudy->faqs->isNotEmpty())
        <x-section tone="cream" title="Questions">
            <div class="grid gap-4">
                @foreach ($caseStudy->faqs as $faq)
                    <x-faq :faq="$faq" />
                @endforeach
            </div>
        </x-section>
    @endif

    <x-cta-section title="Need a system like this for your brand or campaign?" />
</x-layout>
