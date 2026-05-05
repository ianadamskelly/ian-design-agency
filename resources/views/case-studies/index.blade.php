<x-layout
    title="Case Studies"
    description="Explore practical branding, website, campaign, and content system case studies focused on trust, clarity, and growth."
>
    <section class="bg-agency-dark py-20 text-white sm:py-24">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
            <p class="mb-4 text-sm font-bold uppercase tracking-normal text-agency-primary">Case studies</p>
            <h1 class="max-w-4xl text-4xl font-extrabold leading-tight sm:text-5xl">Practical work that makes communication clearer.</h1>
            <p class="mt-5 max-w-3xl text-lg leading-8 text-white/75">Good case studies show the business problem, the system created, and the trust-building result.</p>
        </div>
    </section>

    <x-section title="Selected work" intro="These examples focus on clearer presentation, stronger campaigns, faster rollout, and more professional communication.">
        @if ($caseStudies->isNotEmpty())
            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($caseStudies as $caseStudy)
                    <x-case-study-card :case-study="$caseStudy" />
                @endforeach
            </div>
        @else
            <x-card>
                <p class="text-sm font-bold uppercase tracking-normal text-agency-primary">Proof coming soon</p>
                <h2 class="mt-2 font-heading text-2xl font-extrabold">Case studies will be published after real project details are approved.</h2>
                <p class="mt-3 max-w-3xl leading-7 text-agency-gray">We do not publish invented client stories, fake numbers, or unapproved project results. Until real case studies are ready, the best next step is to review services, packages, or start a project conversation.</p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <x-button href="{{ route('services.index') }}">Explore Services</x-button>
                    <x-button href="{{ route('book-call.create') }}" variant="secondary">Book a Call</x-button>
                </div>
            </x-card>
        @endif
    </x-section>

    <x-section tone="cream" eyebrow="What we look for" title="Every project should become a reusable lesson.">
        <div class="grid gap-5 md:grid-cols-3">
            <x-card><h2 class="font-heading text-xl font-extrabold">Problem</h2><p class="mt-3 text-sm leading-6 text-agency-gray">What was unclear, inconsistent, or slowing down trust?</p></x-card>
            <x-card><h2 class="font-heading text-xl font-extrabold">System</h2><p class="mt-3 text-sm leading-6 text-agency-gray">What did we create to make the message and visuals easier to use?</p></x-card>
            <x-card><h2 class="font-heading text-xl font-extrabold">Result</h2><p class="mt-3 text-sm leading-6 text-agency-gray">What became clearer, faster, more professional, or easier to manage?</p></x-card>
        </div>
    </x-section>

    <x-cta-section title="Want your project to become the next case study?" />
</x-layout>
