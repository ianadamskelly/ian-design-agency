<x-layout
    title="Blog"
    description="Practical articles on branding, school marketing, web design, social media, AI systems, and content strategy."
>
    <section class="bg-agency-dark py-20 text-white sm:py-24">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
            <p class="mb-4 text-sm font-bold uppercase tracking-normal text-agency-primary">Blog</p>
            <h1 class="max-w-4xl text-4xl font-extrabold leading-tight sm:text-5xl">Practical thinking for clearer brands and better growth systems.</h1>
            <p class="mt-5 max-w-3xl text-lg leading-8 text-white/75">Read guides on trust, visibility, content, websites, campaigns, and AI-supported workflows.</p>
        </div>
    </section>

    <x-section title="Latest articles">
        @if ($categories->isNotEmpty())
            <div class="mb-8 flex flex-wrap gap-3">
                <x-button href="{{ route('blog.index') }}" variant="secondary">All</x-button>
                @foreach ($categories as $category)
                    <x-button href="{{ route('blog.index', ['category' => $category->slug]) }}" variant="secondary">{{ $category->name }}</x-button>
                @endforeach
            </div>
        @endif

        @if ($posts->isNotEmpty())
            <div class="grid gap-5 md:grid-cols-3">
                @foreach ($posts as $post)
                    <x-blog-card :post="$post" />
                @endforeach
            </div>
        @else
            <x-card>
                <p class="text-sm font-bold uppercase tracking-normal text-agency-primary">Articles coming soon</p>
                <h2 class="mt-2 font-heading text-2xl font-extrabold">No published articles are available yet.</h2>
                <p class="mt-3 max-w-3xl leading-7 text-agency-gray">New practical articles will appear here after they are reviewed and published.</p>
                <x-button href="{{ route('resources.index') }}" class="mt-6">Explore Resources</x-button>
            </x-card>
        @endif
    </x-section>

    <x-section tone="cream" eyebrow="Content strategy" title="Articles should lead somewhere useful.">
        <div class="grid gap-5 md:grid-cols-3">
            <x-card><h2 class="font-heading text-xl font-extrabold">Awareness</h2><p class="mt-3 text-sm leading-6 text-agency-gray">Help people understand the problem behind weak trust, unclear content, or low enquiries.</p></x-card>
            <x-card><h2 class="font-heading text-xl font-extrabold">Consideration</h2><p class="mt-3 text-sm leading-6 text-agency-gray">Show practical ways to improve brand, website, campaigns, or workflows.</p></x-card>
            <x-card><h2 class="font-heading text-xl font-extrabold">Decision</h2><p class="mt-3 text-sm leading-6 text-agency-gray">Point readers toward packages, resources, or a strategy call when they are ready.</p></x-card>
        </div>
    </x-section>
</x-layout>
