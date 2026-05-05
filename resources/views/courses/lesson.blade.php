<x-layout
    :title="($lesson->title.' | '.$course->title)"
    :description="$lesson->summary"
>
    <section class="bg-agency-dark py-12 text-white sm:py-16">
        <div class="mx-auto max-w-[1000px] px-4 sm:px-6 lg:px-8">
            <a href="{{ route('courses.show', $course) }}" class="text-sm font-bold text-agency-primary hover:text-white">Back to course</a>
            <h1 class="mt-4 text-4xl font-black leading-tight sm:text-5xl">{{ $lesson->title }}</h1>
            @if ($lesson->summary)
                <p class="mt-5 max-w-3xl text-lg leading-8 text-white/70">{{ $lesson->summary }}</p>
            @endif
        </div>
    </section>

    <section class="bg-white py-12 sm:py-16">
        <div class="mx-auto grid max-w-[1000px] gap-8 px-4 sm:px-6 lg:grid-cols-[1fr_280px] lg:px-8">
            <article class="prose prose-neutral max-w-none">
                @if ($lesson->video_url)
                    <div class="not-prose mb-8 overflow-hidden rounded-2xl border border-agency-border bg-agency-dark">
                        <iframe src="{{ $lesson->video_url }}" title="{{ $lesson->title }}" class="aspect-video w-full" allowfullscreen></iframe>
                    </div>
                @endif

                {!! $lesson->content ?: '<p>This lesson content is being prepared.</p>' !!}
            </article>

            <aside class="space-y-4">
                <x-card>
                    <h2 class="text-xl font-black text-agency-dark">Progress</h2>
                    @if (session('course_status'))
                        <p class="mt-4 rounded-2xl bg-green-100 p-4 text-sm font-bold text-green-800">{{ session('course_status') }}</p>
                    @endif

                    @auth
                        @if ($progress?->is_completed)
                            <p class="mt-4 rounded-2xl bg-green-100 p-4 text-sm font-bold text-green-800">Completed</p>
                        @else
                            <form method="POST" action="{{ route('courses.lessons.complete', [$course, $lesson]) }}" class="mt-4">
                                @csrf
                                <x-button type="submit" class="w-full">Mark complete</x-button>
                            </form>
                        @endif
                    @else
                        <x-button :href="route('portal.login')" class="mt-4 w-full">Log in for progress</x-button>
                    @endauth
                </x-card>

                @if ($lesson->file_path)
                    <x-card>
                        <h2 class="text-xl font-black text-agency-dark">Lesson file</h2>
                        <x-button :href="route('courses.lessons.file', [$course, $lesson])" class="mt-4 w-full">Download file</x-button>
                    </x-card>
                @endif
            </aside>
        </div>
    </section>
</x-layout>
