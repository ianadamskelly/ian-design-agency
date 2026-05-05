<x-layout
    title="Packages"
    description="Compare service packages for branding, websites, school admissions campaigns, monthly design support, and AI business systems."
>
    <section class="bg-agency-dark py-20 text-white sm:py-24">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
            <p class="mb-4 text-sm font-bold uppercase tracking-normal text-agency-primary">Packages</p>
            <h1 class="max-w-4xl text-4xl font-extrabold leading-tight sm:text-5xl">Choose a clear package for the stage you are in.</h1>
            <p class="mt-5 max-w-3xl text-lg leading-8 text-white/75">Each package gives you a practical path from scattered ideas to organized assets, campaigns, websites, or workflows.</p>
        </div>
    </section>

    <x-section title="Available packages" intro="Start with a focused package, then add support as your needs grow.">
        @if ($packages->isNotEmpty())
            <div class="grid gap-5 lg:grid-cols-3">
                @foreach ($packages as $package)
                    <x-package-card :package="$package" />
                @endforeach
            </div>
        @else
            <x-card>
                <p class="text-sm font-bold uppercase tracking-normal text-agency-primary">Packages coming soon</p>
                <h2 class="mt-2 font-heading text-2xl font-extrabold">No published packages are available yet.</h2>
                <p class="mt-3 max-w-3xl leading-7 text-agency-gray">Packages will appear here after pricing language, scope, and deliverables are ready.</p>
                <x-button href="{{ route('book-call.create') }}" class="mt-6">Book a Call</x-button>
            </x-card>
        @endif
    </x-section>

    <x-section tone="cream" eyebrow="Package logic" title="Built for outcomes, not vague deliverables.">
        <div class="grid gap-5 md:grid-cols-3">
            <x-card><h2 class="font-heading text-xl font-extrabold">Clear fit</h2><p class="mt-3 text-sm leading-6 text-agency-gray">Each package says who it is best for and what business problem it solves.</p></x-card>
            <x-card><h2 class="font-heading text-xl font-extrabold">Clear deliverables</h2><p class="mt-3 text-sm leading-6 text-agency-gray">You know what is being created before the work begins.</p></x-card>
            <x-card><h2 class="font-heading text-xl font-extrabold">Clear next step</h2><p class="mt-3 text-sm leading-6 text-agency-gray">If a package is not the right fit, the first call helps narrow the scope.</p></x-card>
        </div>
    </x-section>

    <x-cta-section
        title="Need help choosing a package?"
        text="Tell us your goal, timeline, and current challenge. We will point you to the best fit."
    />
</x-layout>
