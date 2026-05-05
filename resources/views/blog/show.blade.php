<x-layout
    :title="$post->seo_title ?: $post->title"
    :description="$post->seo_description ?: $post->excerpt"
>
    @php
        $featuredUrl = \App\Support\PublicAsset::url($post->featured_image);
    @endphp

    <article>
        <section class="bg-agency-dark py-20 text-white sm:py-24">
            <div class="mx-auto max-w-[900px] px-4 sm:px-6 lg:px-8">
                <p class="mb-4 text-sm font-bold uppercase tracking-normal text-agency-primary">{{ $post->category?->name ?: 'Article' }}</p>
                <h1 class="text-4xl font-extrabold leading-tight sm:text-5xl">{{ $post->title }}</h1>
                @if ($post->excerpt)
                    <p class="mt-5 text-lg leading-8 text-white/75">{{ $post->excerpt }}</p>
                @endif
                <div class="mt-6 flex flex-wrap gap-3 text-sm text-white/60">
                    @if ($post->author)
                        <span>{{ $post->author->name }}</span>
                    @endif
                    @if ($post->published_at)
                        <span>{{ $post->published_at->format('M j, Y') }}</span>
                    @endif
                </div>
            </div>
        </section>

        @if ($featuredUrl)
            <section class="bg-white pt-10">
                <div class="mx-auto max-w-[1000px] px-4 sm:px-6 lg:px-8">
                    <img src="{{ $featuredUrl }}" alt="{{ $post->title }} featured image" class="aspect-video w-full rounded-[20px] object-cover shadow-agency-soft" loading="eager" decoding="async" fetchpriority="high">
                </div>
            </section>
        @endif

        <x-section>
            <div class="mx-auto max-w-[760px]">
                <div class="prose max-w-none">
                    {!! $post->body !!}
                </div>

                @if ($post->tags->isNotEmpty())
                    <div class="mt-10 flex flex-wrap gap-2 border-t border-agency-border pt-6">
                        @foreach ($post->tags as $tag)
                            <span class="rounded-full bg-agency-cream px-3 py-1 text-xs font-bold text-agency-gray">{{ $tag->name }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
        </x-section>
    </article>

    @if ($relatedPosts->isNotEmpty())
        <x-section tone="cream" title="Related articles">
            <div class="grid gap-5 md:grid-cols-3">
                @foreach ($relatedPosts as $relatedPost)
                    <x-blog-card :post="$relatedPost" />
                @endforeach
            </div>
        </x-section>
    @endif

    <x-cta-section
        title="Want to turn this into a practical system?"
        text="Tell us what you are trying to improve and we will recommend the next step."
    />
</x-layout>
