<x-layout
    title="Template Library | Ian Design Agency"
    description="Browse public, member-only, and purchased templates from Ian Design Agency."
>
    <section class="bg-agency-dark py-16 text-white sm:py-20">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
            <p class="mb-4 text-sm font-bold uppercase tracking-[0.16em] text-agency-primary">Template Library</p>
            <h1 class="max-w-3xl text-4xl font-black leading-tight sm:text-5xl">
                Practical templates for launches, campaigns, content, and client workflows.
            </h1>
            <p class="mt-5 max-w-3xl text-lg leading-8 text-white/70">
                Start with public templates, unlock purchased files, and use member-only resources as the library grows.
            </p>
        </div>
    </section>

    <section class="bg-agency-cream py-8">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('templates.index') }}" class="grid gap-4 rounded-2xl border border-agency-border bg-white p-4 shadow-agency-soft sm:grid-cols-[1fr_1fr_auto]">
                <label class="grid gap-2 text-sm font-bold text-agency-dark">
                    Category
                    <select name="category" class="rounded-xl border border-agency-border bg-white px-4 py-3 text-sm outline-none focus:border-agency-primary focus:ring-2 focus:ring-agency-primary/20">
                        <option value="">All categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" @selected($selectedCategory === $category->slug)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="grid gap-2 text-sm font-bold text-agency-dark">
                    Access
                    <select name="access" class="rounded-xl border border-agency-border bg-white px-4 py-3 text-sm outline-none focus:border-agency-primary focus:ring-2 focus:ring-agency-primary/20">
                        <option value="">All access types</option>
                        <option value="public" @selected($selectedAccess === 'public')>Public</option>
                        <option value="member" @selected($selectedAccess === 'member')>Member only</option>
                        <option value="purchased" @selected($selectedAccess === 'purchased')>Purchased product</option>
                    </select>
                </label>

                <div class="flex items-end">
                    <x-button type="submit" class="w-full">Filter</x-button>
                </div>
            </form>
        </div>
    </section>

    <section class="bg-white py-12 sm:py-16">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($templates as $template)
                    @php
                        $image = \App\Support\PublicAsset::url($template->preview_image);
                        $canDownload = \App\Support\TemplateAccess::canDownload(auth()->user(), $template);
                    @endphp

                    <x-card class="flex h-full flex-col overflow-hidden p-0">
                        @if ($image)
                            <img src="{{ $image }}" alt="{{ $template->title }}" class="h-48 w-full object-cover" loading="lazy">
                        @endif

                        <div class="flex flex-1 flex-col p-6">
                            <div class="flex flex-wrap gap-2">
                                <span class="rounded-full bg-agency-cream px-3 py-1 text-xs font-black uppercase text-agency-dark">
                                    {{ $template->category?->name ?: 'Template' }}
                                </span>
                                <span class="rounded-full px-3 py-1 text-xs font-black uppercase {{ $canDownload ? 'bg-green-100 text-green-800' : 'bg-agency-dark text-white' }}">
                                    {{ \App\Support\TemplateAccess::labelFor(auth()->user(), $template) }}
                                </span>
                            </div>

                            <h2 class="mt-4 text-xl font-black text-agency-dark">{{ $template->title }}</h2>
                            <p class="mt-3 flex-1 text-sm leading-6 text-agency-gray">{{ $template->short_description }}</p>

                            <x-button :href="route('templates.show', $template)" class="mt-5 w-full">View template</x-button>
                        </div>
                    </x-card>
                @empty
                    <div class="rounded-2xl border border-agency-border bg-agency-cream p-8 md:col-span-2 lg:col-span-3">
                        <h2 class="text-2xl font-black text-agency-dark">No templates found</h2>
                        <p class="mt-3 text-agency-gray">Try another filter or check back as the library grows.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-10">
                {{ $templates->links() }}
            </div>
        </div>
    </section>
</x-layout>
