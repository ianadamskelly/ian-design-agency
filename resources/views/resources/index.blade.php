<x-layout
    title="Free Resources"
    description="Download practical checklists, guides, templates, and calendars for branding, websites, school marketing, and AI business systems."
>
    <section class="bg-agency-dark py-20 text-white sm:py-24">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
            <p class="mb-4 text-sm font-bold uppercase tracking-normal text-agency-primary">Free resources</p>
            <h1 class="max-w-4xl text-4xl font-extrabold leading-tight sm:text-5xl">Useful tools for clearer marketing and better systems.</h1>
            <p class="mt-5 max-w-3xl text-lg leading-8 text-white/75">Start with a checklist, guide, template, or calendar. Use it to clarify your next step before investing in a full project.</p>
        </div>
    </section>

    <x-section title="Resource library">
        @if ($resources->isNotEmpty())
            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($resources as $resource)
                    <x-resource-card :resource="$resource" />
                @endforeach
            </div>
        @else
            <x-card>
                <p class="text-sm font-bold uppercase tracking-normal text-agency-primary">Resources coming soon</p>
                <h2 class="mt-2 font-heading text-2xl font-extrabold">No published free resources are available yet.</h2>
                <p class="mt-3 max-w-3xl leading-7 text-agency-gray">Checklists and guides will appear here after the final download files are ready.</p>
                <x-button href="{{ route('book-call.create') }}" class="mt-6">Book a Call</x-button>
            </x-card>
        @endif
    </x-section>

    <x-cta-section title="Need help applying one of these resources?" />
</x-layout>
