<x-layout :title="($tool->name.' | AI Tools')" :description="$tool->description">
    <section class="bg-agency-cream py-12 sm:py-16">
        <div class="mx-auto max-w-[1000px] px-4 sm:px-6 lg:px-8">
            <a href="{{ route('ai-tools.index') }}" class="text-sm font-bold text-agency-primary hover:text-agency-dark">Back to AI tools</a>
            <h1 class="mt-4 text-4xl font-black leading-tight text-agency-dark sm:text-5xl">{{ $tool->name }}</h1>
            <p class="mt-5 max-w-3xl text-lg leading-8 text-agency-gray">{{ $tool->description }}</p>
            <p class="mt-4 text-sm font-bold text-agency-dark">{{ $runsToday }} / {{ $tool->daily_limit }} runs used today</p>
        </div>
    </section>

    <section class="bg-white py-12 sm:py-16">
        <div class="mx-auto grid max-w-[1000px] gap-8 px-4 sm:px-6 lg:grid-cols-[0.85fr_1fr] lg:px-8">
            <x-card>
                <h2 class="text-2xl font-black text-agency-dark">Generate draft</h2>
                @if (session('ai_status'))
                    <p class="mt-5 rounded-2xl bg-green-100 p-4 text-sm font-bold text-green-800">{{ session('ai_status') }}</p>
                @endif

                <form method="POST" action="{{ route('ai-tools.run', $tool) }}" class="mt-6 grid gap-5">
                    @csrf
                    <x-input label="Business or project name" name="business_name" value="{{ old('business_name') }}" required />
                    <x-input label="Audience" name="audience" value="{{ old('audience') }}" required />
                    <x-input label="Main offer" name="offer" value="{{ old('offer') }}" required />
                    <x-input label="Primary goal" name="goal" value="{{ old('goal') }}" />
                    <x-input label="Tone" name="tone" value="{{ old('tone') }}" />
                    <x-button type="submit">Generate and save</x-button>
                </form>
            </x-card>

            <div class="space-y-5">
                @forelse ($runs as $run)
                    <x-card>
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                            <h2 class="text-xl font-black text-agency-dark">{{ $run->created_at->format('M j, Y g:i A') }}</h2>
                            <span class="rounded-full bg-agency-cream px-3 py-1 text-xs font-black uppercase text-agency-dark">{{ $run->provider }}</span>
                        </div>
                        <pre class="mt-5 whitespace-pre-wrap rounded-2xl bg-agency-cream p-4 text-sm leading-6 text-agency-dark">{{ $run->output }}</pre>
                    </x-card>
                @empty
                    <x-card>
                        <h2 class="text-2xl font-black text-agency-dark">No saved outputs yet</h2>
                        <p class="mt-3 text-agency-gray">Run the tool to save your first draft.</p>
                    </x-card>
                @endforelse
            </div>
        </div>
    </section>
</x-layout>
