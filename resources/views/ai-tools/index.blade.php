<x-layout title="AI Tools Dashboard | Ian Design Agency" description="Run practical AI-assisted tools and save outputs in your portal.">
    <section class="bg-agency-dark py-12 text-white sm:py-16">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
            <p class="mb-4 text-sm font-bold uppercase tracking-[0.16em] text-agency-primary">AI Tools</p>
            <h1 class="text-4xl font-black leading-tight sm:text-5xl">Draft practical brand, content, and campaign ideas.</h1>
            <p class="mt-5 max-w-3xl text-lg leading-8 text-white/70">Outputs are drafts for review and refinement. Use them to think faster, then edit for accuracy and context.</p>
        </div>
    </section>

    <section class="bg-white py-12 sm:py-16">
        <div class="mx-auto grid max-w-[1200px] gap-8 px-4 sm:px-6 lg:grid-cols-[1fr_0.85fr] lg:px-8">
            <div class="grid gap-5 md:grid-cols-2">
                @forelse ($tools as $tool)
                    <x-card>
                        <h2 class="text-2xl font-black text-agency-dark">{{ $tool->name }}</h2>
                        <p class="mt-3 text-sm leading-6 text-agency-gray">{{ $tool->description }}</p>
                        <p class="mt-4 text-xs font-black uppercase text-agency-gray">
                            {{ $tool->requires_membership ? 'Member tool' : 'Portal tool' }} · {{ $tool->daily_limit }} runs/day
                        </p>
                        <x-button :href="route('ai-tools.show', $tool)" class="mt-5 w-full">Open tool</x-button>
                    </x-card>
                @empty
                    <x-card class="md:col-span-2">
                        <h2 class="text-2xl font-black text-agency-dark">No active tools yet</h2>
                        <p class="mt-3 text-agency-gray">AI tools will appear here after admin activates them.</p>
                    </x-card>
                @endforelse
            </div>

            <aside>
                <x-card>
                    <h2 class="text-2xl font-black text-agency-dark">Recent outputs</h2>
                    <div class="mt-6 space-y-4">
                        @forelse ($runs as $run)
                            <div class="rounded-2xl border border-agency-border p-4">
                                <p class="font-black text-agency-dark">{{ $run->tool?->name ?: 'AI tool' }}</p>
                                <p class="mt-1 text-sm text-agency-gray">{{ $run->created_at->format('M j, Y g:i A') }}</p>
                            </div>
                        @empty
                            <p class="rounded-2xl bg-agency-cream p-5 text-sm font-semibold text-agency-gray">Your saved outputs will appear here.</p>
                        @endforelse
                    </div>
                </x-card>
            </aside>
        </div>
    </section>
</x-layout>
