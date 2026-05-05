<x-layout
    title="Course Area | Ian Design Agency"
    description="Browse practical courses for branding, marketing, templates, and AI workflows."
>
    <section class="bg-agency-dark py-16 text-white sm:py-20">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
            <p class="mb-4 text-sm font-bold uppercase tracking-[0.16em] text-agency-primary">Course Area</p>
            <h1 class="max-w-3xl text-4xl font-black leading-tight sm:text-5xl">
                Practical lessons for using your brand, templates, content, and systems better.
            </h1>
            <p class="mt-5 max-w-3xl text-lg leading-8 text-white/70">
                Courses can be free, member-only, or unlocked by buying a related product.
            </p>
        </div>
    </section>

    <section class="bg-white py-12 sm:py-16">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($courses as $course)
                    @php
                        $image = \App\Support\PublicAsset::url($course->featured_image);
                        $canView = \App\Support\CourseAccess::canView(auth()->user(), $course);
                    @endphp

                    <x-card class="flex h-full flex-col overflow-hidden p-0">
                        @if ($image)
                            <img src="{{ $image }}" alt="{{ $course->title }}" class="h-48 w-full object-cover" loading="lazy">
                        @endif

                        <div class="flex flex-1 flex-col p-6">
                            <div class="flex flex-wrap gap-2">
                                <span class="rounded-full bg-agency-cream px-3 py-1 text-xs font-black uppercase text-agency-dark">
                                    {{ str($course->access_type)->headline() }}
                                </span>
                                <span class="rounded-full px-3 py-1 text-xs font-black uppercase {{ $canView ? 'bg-green-100 text-green-800' : 'bg-agency-dark text-white' }}">
                                    {{ \App\Support\CourseAccess::labelFor(auth()->user(), $course) }}
                                </span>
                            </div>

                            <h2 class="mt-4 text-xl font-black text-agency-dark">{{ $course->title }}</h2>
                            <p class="mt-3 flex-1 text-sm leading-6 text-agency-gray">{{ $course->short_description }}</p>

                            <x-button :href="route('courses.show', $course)" class="mt-5 w-full">View course</x-button>
                        </div>
                    </x-card>
                @empty
                    <div class="rounded-2xl border border-agency-border bg-agency-cream p-8 md:col-span-2 lg:col-span-3">
                        <h2 class="text-2xl font-black text-agency-dark">No courses yet</h2>
                        <p class="mt-3 text-agency-gray">Courses will appear here after they are published.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-10">
                {{ $courses->links() }}
            </div>
        </div>
    </section>
</x-layout>
