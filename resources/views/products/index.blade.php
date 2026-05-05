<x-layout
    title="Shop"
    description="Browse digital templates, kits, calendars, and prompt packs for schools, small businesses, and growing teams."
>
    <section class="bg-agency-dark py-20 text-white sm:py-24">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
            <p class="mb-4 text-sm font-bold uppercase tracking-normal text-agency-primary">Shop</p>
            <h1 class="max-w-4xl text-4xl font-extrabold leading-tight sm:text-5xl">Digital kits for teams that want to move faster.</h1>
            <p class="mt-5 max-w-3xl text-lg leading-8 text-white/75">Buy templates, campaign kits, calendars, and prompt packs. Pay manually with proof upload or continue through Sifalopay checkout where available.</p>
        </div>
    </section>

    <x-section title="Digital products">
        @if ($categories->isNotEmpty())
            <div class="mb-8 flex flex-wrap gap-3">
                <x-button href="{{ route('products.index') }}" variant="secondary">All</x-button>
                @foreach ($categories as $category)
                    <x-button href="{{ route('products.index', ['category' => $category->slug]) }}" variant="secondary">{{ $category->name }}</x-button>
                @endforeach
            </div>
        @endif

        @if ($products->isNotEmpty())
            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        @else
            <x-card>
                <p class="text-sm font-bold uppercase tracking-normal text-agency-primary">Products coming soon</p>
                <h2 class="mt-2 font-heading text-2xl font-extrabold">No published digital products are available yet.</h2>
                <p class="mt-3 max-w-3xl leading-7 text-agency-gray">Products will appear here after the final files, previews, and payment delivery details are ready.</p>
                <x-button href="{{ route('book-call.create') }}" class="mt-6">Book a Call</x-button>
            </x-card>
        @endif
    </x-section>
</x-layout>
