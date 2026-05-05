<x-layout
    :title="($template->title.' | Template Library')"
    :description="$template->short_description"
    :image="\App\Support\PublicAsset::url($template->preview_image)"
>
    @php
        $image = \App\Support\PublicAsset::url($template->preview_image);
    @endphp

    <section class="bg-agency-cream py-12 sm:py-16">
        <div class="mx-auto grid max-w-[1200px] gap-8 px-4 sm:px-6 lg:grid-cols-[1fr_0.85fr] lg:px-8">
            <div>
                <p class="mb-4 text-sm font-bold uppercase tracking-[0.16em] text-agency-primary">Template Library</p>
                <h1 class="text-4xl font-black leading-tight text-agency-dark sm:text-5xl">{{ $template->title }}</h1>
                <p class="mt-5 max-w-3xl text-lg leading-8 text-agency-gray">{{ $template->short_description }}</p>

                <div class="mt-6 flex flex-wrap gap-2">
                    <span class="rounded-full bg-white px-3 py-1 text-xs font-black uppercase text-agency-dark">
                        {{ $template->category?->name ?: 'Template' }}
                    </span>
                    <span class="rounded-full px-3 py-1 text-xs font-black uppercase {{ $canDownload ? 'bg-green-100 text-green-800' : 'bg-agency-dark text-white' }}">
                        {{ $accessLabel }}
                    </span>
                </div>
            </div>

            @if ($image)
                <img src="{{ $image }}" alt="{{ $template->title }}" class="aspect-[4/3] w-full rounded-2xl object-cover shadow-agency-card" loading="eager">
            @endif
        </div>
    </section>

    <section class="bg-white py-12 sm:py-16">
        <div class="mx-auto grid max-w-[1200px] gap-8 px-4 sm:px-6 lg:grid-cols-[1fr_360px] lg:px-8">
            <article class="prose prose-neutral max-w-none">
                {!! $template->description ?: '<p>This template is being prepared. Use the download panel when access is available.</p>' !!}
            </article>

            <aside>
                <x-card class="sticky top-28">
                    <h2 class="text-2xl font-black text-agency-dark">Access</h2>
                    <p class="mt-3 text-sm leading-6 text-agency-gray">
                        @if ($canDownload)
                            This template is unlocked for your current account.
                        @elseif ($template->access_type === 'member')
                            This template is available to active members.
                        @elseif ($template->access_type === 'purchased')
                            This template unlocks after purchasing the related product.
                        @else
                            This template is not currently available.
                        @endif
                    </p>

                    @if ($canDownload)
                        <x-button :href="route('templates.download', $template)" class="mt-5 w-full" label="template_download">Download template</x-button>
                    @elseif ($template->access_type === 'member')
                        <x-button :href="auth()->check() ? route('portal.dashboard') : route('portal.login')" class="mt-5 w-full">Go to portal</x-button>
                    @elseif ($template->access_type === 'purchased' && $template->relatedProduct)
                        <x-button :href="route('products.show', $template->relatedProduct)" class="mt-5 w-full">View product</x-button>
                    @else
                        <x-button :href="route('contact.create')" class="mt-5 w-full">Ask about access</x-button>
                    @endif
                </x-card>
            </aside>
        </div>
    </section>
</x-layout>
