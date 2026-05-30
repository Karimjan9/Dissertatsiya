<?php

namespace App\Http\Controllers\EduLab;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Task;
use App\Models\TestLabTest;
use App\Services\EduLab\ProgressService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LessonController extends Controller
{
    public function create(Course $course): View
    {
        return view('edulab.teacher.lessons.create', [
            'course' => $course->load('modules'),
            'lesson' => new Lesson(),
            'tests' => TestLabTest::query()->whereNull('lesson_id')->orWhere('course_id', $course->id)->orderBy('title')->get(),
            'tasks' => Task::query()->whereNull('lesson_id')->orWhere('course_id', $course->id)->orderBy('title')->get(),
        ]);
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        $data = $this->validatedLesson($request, $course);
        $testIds = $data['test_ids'] ?? [];
        $taskIds = $data['task_ids'] ?? [];
        unset($data['test_ids'], $data['task_ids']);

        $lesson = $course->lessons()->create($data);
        $this->attachActivities($lesson, $testIds, $taskIds);

        return redirect()
            ->route('edulab.teacher.courses.show', $course)
            ->with('status', 'Dars qo\'shildi.');
    }

    public function edit(Course $course, Lesson $lesson): View
    {
        return view('edulab.teacher.lessons.edit', [
            'course' => $course->load('modules'),
            'lesson' => $lesson->load(['tests', 'tasks']),
            'tests' => TestLabTest::query()->whereNull('lesson_id')->orWhere('course_id', $course->id)->orderBy('title')->get(),
            'tasks' => Task::query()->whereNull('lesson_id')->orWhere('course_id', $course->id)->orderBy('title')->get(),
        ]);
    }

    public function update(Request $request, Course $course, Lesson $lesson): RedirectResponse
    {
        $data = $this->validatedLesson($request, $course);
        $testIds = $data['test_ids'] ?? [];
        $taskIds = $data['task_ids'] ?? [];
        unset($data['test_ids'], $data['task_ids']);

        $lesson->update($data);
        $this->attachActivities($lesson, $testIds, $taskIds);

        return redirect()
            ->route('edulab.teacher.courses.show', $course)
            ->with('status', 'Dars yangilandi.');
    }

    public function destroy(Course $course, Lesson $lesson): RedirectResponse
    {
        $lesson->delete();

        return redirect()
            ->route('edulab.teacher.courses.show', $course)
            ->with('status', 'Dars o\'chirildi.');
    }

    public function studentShow(Request $request, Lesson $lesson, ProgressService $progress): View
    {
        $lesson->load([
            'course.modules.lessons.progress' => fn ($query) => $query->where('user_id', $request->user()->id),
            'module',
            'course.teacher',
            'tests',
            'tasks',
        ]);

        $progress->enroll($request->user(), $lesson->course);

        return view('edulab.student.lessons.show', [
            'lesson' => $lesson,
            'progress' => $lesson->progress()->where('user_id', $request->user()->id)->first(),
            'courseProgressPercent' => $progress->courseProgressPercent($request->user(), $lesson->course),
        ]);
    }

    public function complete(Request $request, Lesson $lesson, ProgressService $progress): RedirectResponse
    {
        $progress->enroll($request->user(), $lesson->course);
        $progress->markLessonRead($request->user(), $lesson);

        return back()->with('status', 'Dars yakunlandi.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedLesson(Request $request, Course $course): array
    {
        $nextOrder = $course->lessons()->max('order_number') + 1;

        return $request->validate([
            'module_id' => ['nullable', 'integer', 'exists:modules,id'],
            'title' => ['required', 'string', 'max:255'],
            'lesson_type' => ['required', 'string', 'in:text,video,file'],
            'content' => ['nullable', 'string'],
            'video_url' => ['nullable', 'url', 'max:255'],
            'file_url' => ['nullable', 'url', 'max:255'],
            'file_name' => ['nullable', 'string', 'max:255'],
            'test_ids' => ['array'],
            'test_ids.*' => ['integer', 'exists:tests,id'],
            'task_ids' => ['array'],
            'task_ids.*' => ['integer', 'exists:tasks,id'],
            'order_number' => ['nullable', 'integer', 'min:1'],
        ]) + ['order_number' => $request->integer('order_number') ?: $nextOrder];
    }

    /**
     * @param array<int, int> $testIds
     * @param array<int, int> $taskIds
     */
    private function attachActivities(Lesson $lesson, array $testIds, array $taskIds): void
    {
        if ($testIds !== []) {
            TestLabTest::query()->whereIn('id', $testIds)->update([
                'course_id' => $lesson->course_id,
                'lesson_id' => $lesson->id,
            ]);
        }

        if ($taskIds !== []) {
            Task::query()->whereIn('id', $taskIds)->update([
                'course_id' => $lesson->course_id,
                'lesson_id' => $lesson->id,
            ]);
        }
    }
}
