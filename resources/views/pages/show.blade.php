<x-layout
    :title="$page->seo_title ?: $page->title"
    :description="$page->seo_description"
>
    <section class="bg-agency-dark py-20 text-white sm:py-24">
        <div class="mx-auto max-w-[900px] px-4 sm:px-6 lg:px-8">
            <p class="mb-4 text-sm font-bold uppercase tracking-normal text-agency-primary">Page</p>
            <h1 class="text-4xl font-extrabold leading-tight sm:text-5xl">{{ $page->title }}</h1>
        </div>
    </section>

    <x-section>
        <div class="prose mx-auto max-w-[760px]">
            {!! $page->body !!}
        </div>
    </x-section>
</x-layout>
