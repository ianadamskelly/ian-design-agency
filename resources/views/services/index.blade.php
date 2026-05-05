<x-layout
    title="Services"
    description="Explore practical branding, website, school marketing, social media, AI systems, and visual content services for growing organizations."
>
    <section class="bg-agency-dark py-20 text-white sm:py-24">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
            <p class="mb-4 text-sm font-bold uppercase tracking-normal text-agency-primary">Services</p>
            <h1 class="max-w-4xl text-4xl font-extrabold leading-tight sm:text-5xl">Build the systems that make your brand easier to trust.</h1>
            <p class="mt-5 max-w-3xl text-lg leading-8 text-white/75">Choose one focused service or combine several into a complete brand, website, campaign, and workflow system.</p>
        </div>
    </section>

    <x-section
        title="Service systems"
        intro="Each service is shaped around a practical outcome: clearer communication, stronger presentation, more consistent marketing, and better follow-up."
    >
        @if ($services->isNotEmpty())
            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($services as $service)
                    <x-service-card :service="$service" />
                @endforeach
            </div>
        @else
            <x-card>
                <p class="text-sm font-bold uppercase tracking-normal text-agency-primary">Services coming soon</p>
                <h2 class="mt-2 font-heading text-2xl font-extrabold">No published services are available yet.</h2>
                <p class="mt-3 max-w-3xl leading-7 text-agency-gray">Service pages will appear here after the final offer copy and deliverables are published.</p>
                <x-button href="{{ route('book-call.create') }}" class="mt-6">Book a Call</x-button>
            </x-card>
        @endif
    </x-section>

    <x-section
        tone="cream"
        eyebrow="How to choose"
        title="Start where trust is leaking most."
    >
        <div class="grid gap-5 md:grid-cols-3">
            <x-card>
                <h2 class="font-heading text-xl font-extrabold">If people do not understand you</h2>
                <p class="mt-3 text-sm leading-6 text-agency-gray">Start with brand identity, messaging, or website structure.</p>
            </x-card>
            <x-card>
                <h2 class="font-heading text-xl font-extrabold">If campaigns feel scattered</h2>
                <p class="mt-3 text-sm leading-6 text-agency-gray">Start with school marketing, social media systems, or campaign assets.</p>
            </x-card>
            <x-card>
                <h2 class="font-heading text-xl font-extrabold">If follow-up feels manual</h2>
                <p class="mt-3 text-sm leading-6 text-agency-gray">Start with AI business systems and simple enquiry workflows.</p>
            </x-card>
        </div>
    </x-section>

    <x-cta-section
        title="Not sure which service fits?"
        text="Share your current challenge and we will recommend the simplest path forward."
    />
</x-layout>
