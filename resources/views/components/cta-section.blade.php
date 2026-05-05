@props([
    'title' => 'Ready to build a more trusted digital presence?',
    'text' => 'Tell us what you are trying to launch, improve, or organize. We will recommend the clearest next step.',
])

<section class="bg-agency-dark py-16 text-white sm:py-20">
    <div class="mx-auto grid max-w-[1200px] items-center gap-8 px-4 sm:px-6 lg:grid-cols-[1fr_auto] lg:px-8">
        <div class="max-w-3xl">
            <h2 class="text-3xl font-extrabold leading-tight sm:text-4xl">{{ $title }}</h2>
            <p class="mt-4 text-base leading-7 text-white/75">{{ $text }}</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <x-button href="#contact">Book a Free Strategy Call</x-button>
            <x-button href="#services" variant="secondary">Explore Services</x-button>
        </div>
    </div>
</section>
