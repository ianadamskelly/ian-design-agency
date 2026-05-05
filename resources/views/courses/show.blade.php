<x-layout
    :title="($course->title.' | Course Area')"
    :description="$course->short_description"
    :image="\App\Support\PublicAsset::url($course->featured_image)"
>
    @php
        $image = \App\Support\PublicAsset::url($course->featured_image);
    @endphp

    <section class="bg-agency-cream py-12 sm:py-16">
        <div class="mx-auto grid max-w-[1200px] gap-8 px-4 sm:px-6 lg:grid-cols-[1fr_0.8fr] lg:px-8">
            <div>
                <p class="mb-4 text-sm font-bold uppercase tracking-[0.16em] text-agency-primary">Course Area</p>
                <h1 class="text-4xl font-black leading-tight text-agency-dark sm:text-5xl">{{ $course->title }}</h1>
                <p class="mt-5 max-w-3xl text-lg leading-8 text-agency-gray">{{ $course->short_description }}</p>
                <div class="mt-6 flex flex-wrap gap-2">
                    <span class="rounded-full bg-white px-3 py-1 text-xs font-black uppercase text-agency-dark">{{ str($course->access_type)->headline() }}</span>
                    <span class="rounded-full px-3 py-1 text-xs font-black uppercase {{ $canView ? 'bg-green-100 text-green-800' : 'bg-agency-dark text-white' }}">{{ $accessLabel }}</span>
                </div>
            </div>

            @if ($image)
                <img src="{{ $image }}" alt="{{ $course->title }}" class="aspect-[4/3] w-full rounded-2xl object-cover shadow-agency-card" loading="eager">
            @endif
        </div>
    </section>

    <section class="bg-white py-12 sm:py-16">
        <div class="mx-auto grid max-w-[1200px] gap-8 px-4 sm:px-6 lg:grid-cols-[1fr_360px] lg:px-8">
            <div class="space-y-8">
                @if ($course->description)
                    <article class="prose prose-neutral max-w-none">
                        {!! $course->description !!}
                    </article>
                @endif

                @forelse ($course->modules as $module)
                    <x-card>
                        <h2 class="text-2xl font-black text-agency-dark">{{ $module->title }}</h2>
                        @if ($module->description)
                            <p class="mt-2 text-sm leading-6 text-agency-gray">{{ $module->description }}</p>
                        @endif

                        <div class="mt-6 divide-y divide-agency-border">
                            @foreach ($module->lessons as $lesson)
                                @php
                                    $lessonUnlocked = \App\Support\CourseAccess::canViewLesson(auth()->user(), $lesson);
                                    $isComplete = in_array($lesson->id, $completedLessonIds, true);
                                @endphp
                                <div class="flex flex-col gap-3 py-4 first:pt-0 last:pb-0 sm:flex-row sm:items-center sm:justify-between">
                                    <div>
                                        <p class="font-black text-agency-dark">{{ $lesson->title }}</p>
                                        <p class="mt-1 text-sm text-agency-gray">
                                            {{ $lesson->summary ?: ($lesson->is_preview ? 'Preview lesson' : 'Course lesson') }}
                                        </p>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2">
                                        @if ($isComplete)
                                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-black uppercase text-green-800">Complete</span>
                                        @endif
                                        @if ($lessonUnlocked)
                                            <x-button :href="route('courses.lessons.show', [$course, $lesson])">Open</x-button>
                                        @else
                                            <span class="rounded-full bg-agency-dark px-3 py-1 text-xs font-black uppercase text-white">Locked</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </x-card>
                @empty
                    <x-card>
                        <h2 class="text-2xl font-black text-agency-dark">No lessons yet</h2>
                        <p class="mt-2 text-agency-gray">Lessons will appear here after modules are published.</p>
                    </x-card>
                @endforelse
            </div>

            <aside>
                <x-card class="sticky top-28">
                    <h2 class="text-2xl font-black text-agency-dark">Access</h2>
                    <p class="mt-3 text-sm leading-6 text-agency-gray">
                        @if ($canView)
                            This course is available to your current account.
                        @elseif ($course->access_type === 'member')
                            This course is available to active members.
                        @elseif ($course->access_type === 'purchased')
                            This course unlocks after buying the related product.
                        @else
                            This course is not currently available.
                        @endif
                    </p>

                    @if (! $canView && $course->access_type === 'purchased' && $course->relatedProduct)
                        <x-button :href="route('products.show', $course->relatedProduct)" class="mt-5 w-full">View product</x-button>
                    @elseif (! $canView)
                        <x-button :href="auth()->check() ? route('portal.dashboard') : route('portal.login')" class="mt-5 w-full">Go to portal</x-button>
                    @else
                        <x-button :href="route('portal.dashboard')" class="mt-5 w-full">View portal</x-button>
                    @endif
                </x-card>
            </aside>
        </div>
    </section>
</x-layout>
