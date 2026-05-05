<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseLesson;
use App\Support\CourseAccess;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(): View
    {
        $courses = Course::query()
            ->with('relatedProduct')
            ->published()
            ->orderByDesc('is_featured')
            ->latest()
            ->paginate(12);

        return view('courses.index', ['courses' => $courses]);
    }

    public function show(Course $course): View|RedirectResponse
    {
        abort_unless($course->is_published, 404);

        $course->load([
            'relatedProduct',
            'modules' => fn ($query) => $query->published()->orderBy('sort_order'),
            'modules.lessons' => fn ($query) => $query->published()->orderBy('sort_order'),
        ]);

        $customer = auth()->user()?->portalCustomer();
        $completedLessonIds = $customer
            ? $customer->lessonProgress()->where('is_completed', true)->pluck('course_lesson_id')->all()
            : [];

        if (
            auth()->check()
            && $course->access_type === 'purchased'
            && ! CourseAccess::canView(auth()->user(), $course)
            && $course->relatedProduct?->is_published
        ) {
            return redirect()->route('checkout.show', $course->relatedProduct);
        }

        return view('courses.show', [
            'course' => $course,
            'canView' => CourseAccess::canView(auth()->user(), $course),
            'accessLabel' => CourseAccess::labelFor(auth()->user(), $course),
            'completedLessonIds' => $completedLessonIds,
        ]);
    }

    public function lesson(Course $course, CourseLesson $lesson): View|RedirectResponse
    {
        abort_unless($course->is_published, 404);

        $course->loadMissing('relatedProduct');
        $lesson->load('module.course');

        abort_unless($lesson->module && $lesson->module->course_id === $course->id, 404);

        if (! CourseAccess::canViewLesson(auth()->user(), $lesson)) {
            if (
                auth()->check()
                && $course->access_type === 'purchased'
                && $course->relatedProduct?->is_published
            ) {
                return redirect()->route('checkout.show', $course->relatedProduct);
            }

            abort(403);
        }

        $customer = auth()->user()?->portalCustomer();
        $progress = $customer
            ? $customer->lessonProgress()->where('course_lesson_id', $lesson->id)->first()
            : null;

        return view('courses.lesson', [
            'course' => $course,
            'lesson' => $lesson,
            'progress' => $progress,
        ]);
    }

    public function complete(Request $request, Course $course, CourseLesson $lesson): RedirectResponse
    {
        $customer = $request->user()->portalCustomer();

        $lesson->load('module.course');

        abort_unless($lesson->module && $lesson->module->course_id === $course->id, 404);
        abort_unless(CourseAccess::canViewLesson($request->user(), $lesson), 403);

        $customer->lessonProgress()->updateOrCreate(
            ['course_lesson_id' => $lesson->id],
            [
                'is_completed' => true,
                'completed_at' => now(),
            ],
        );

        $customer->courseEnrollments()->updateOrCreate(
            ['course_id' => $course->id],
            [
                'status' => 'active',
                'started_at' => now(),
            ],
        );

        return back()->with('course_status', 'Lesson marked complete.');
    }

    public function file(Course $course, CourseLesson $lesson)
    {
        $lesson->load('module.course');

        abort_unless($lesson->module && $lesson->module->course_id === $course->id, 404);
        abort_unless(CourseAccess::canViewLesson(auth()->user(), $lesson), 403);
        abort_unless($lesson->file_path && Storage::disk('local')->exists($lesson->file_path), 404, 'The lesson file is not available.');

        return Storage::disk('local')->download($lesson->file_path, $lesson->file_name ?: basename($lesson->file_path));
    }
}
