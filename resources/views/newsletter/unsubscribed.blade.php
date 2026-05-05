<x-layout title="Unsubscribed">
    <section class="bg-agency-dark py-20 text-white sm:py-24">
        <div class="mx-auto max-w-[900px] px-4 sm:px-6 lg:px-8">
            <p class="mb-4 text-sm font-bold uppercase tracking-normal text-agency-primary">Newsletter</p>
            <h1 class="text-4xl font-extrabold leading-tight sm:text-5xl">You are unsubscribed.</h1>
            <p class="mt-5 text-lg leading-8 text-white/75">{{ $subscription->email }} will no longer receive newsletter campaigns.</p>
        </div>
    </section>

    <x-section tone="cream">
        <x-card>
            <h2 class="font-heading text-2xl font-extrabold">All set</h2>
            <p class="mt-3 leading-7 text-agency-gray">Transactional emails related to orders, resources, or direct enquiries may still be sent when needed.</p>
            <x-button href="{{ route('home') }}" class="mt-6">Back Home</x-button>
        </x-card>
    </x-section>
</x-layout>
