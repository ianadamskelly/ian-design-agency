<x-layout title="Thank You">
    <section class="bg-agency-dark py-24 text-white">
        <div class="mx-auto max-w-[900px] px-4 text-center sm:px-6 lg:px-8">
            <p class="mb-4 text-sm font-bold uppercase tracking-normal text-agency-primary">Received</p>
            <h1 class="text-4xl font-extrabold leading-tight sm:text-5xl">Thanks. We have your message.</h1>
            <p class="mx-auto mt-5 max-w-2xl text-lg leading-8 text-white/75">{{ session('status') ?: 'We will review your details and respond with the clearest next step.' }}</p>
            <div class="mt-8 flex justify-center gap-3">
                <x-button href="{{ route('home') }}">Back Home</x-button>
                <x-button href="{{ route('services.index') }}" variant="secondary">Explore Services</x-button>
            </div>
        </div>
    </section>
</x-layout>
