<?php

namespace App\Http\Controllers\EduLab;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Group;
use App\Models\LessonProgress;
use App\Models\Role;
use App\Models\StudentTestAttempt;
use App\Models\Submission;
use App\Models\User;
use App\Services\EduLab\ProgressService;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function teacherIndex(Request $request): View
    {
        return view('edulab.teacher.courses.index', [
            'courses' => Course::query()
                ->with(['teacher', 'modules.lessons'])
                ->withCount(['students', 'modules', 'lessons'])
                ->when(! $request->user()->hasRole(Role::SUPER_ADMIN), fn ($query) => $query->where('teacher_id', $request->user()->id))
                ->latest()
                ->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('edulab.teacher.courses.create', [
            'teachers' => $this->teachers(),
            'course' => new Course(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $course = Course::query()->create($this->validatedCourse($request));

        return redirect()
            ->route('edulab.teacher.courses.show', $course)
            ->with('status', 'Kurs yaratildi. Endi modul va darslar qo\'shing.');
    }

    public function show(Course $course): View
    {
        $course->load(['teacher', 'modules.lessons.tests', 'modules.lessons.tasks', 'students.groups']);

        return view('edulab.teacher.courses.show', [
            'course' => $course,
        ]);
    }

    public function edit(Course $course): View
    {
        return view('edulab.teacher.courses.edit', [
            'course' => $course,
            'teachers' => $this->teachers(),
        ]);
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $course->update($this->validatedCourse($request, $course));

        return redirect()
            ->route('edulab.teacher.courses.show', $course)
            ->with('status', 'Kurs yangilandi.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $course->delete();

        return redirect()
            ->route('edulab.teacher.courses.index')
            ->with('status', 'Kurs o\'chirildi.');
    }

    public function studentIndex(Request $request): View
    {
        return view('edulab.student.courses.index', [
            'courses' => Course::query()
                ->with(['teacher', 'modules.lessons'])
                ->where('status', 'published')
                ->latest()
            ->paginate(12),
            'enrolledCourses' => $request->user()->courses()->with(['teacher', 'modules.lessons'])->get(),
            'enrolledCourseIds' => $request->user()->courses()->pluck('courses.id')->all(),
        ]);
    }

    public function enroll(Request $request, Course $course, ProgressService $progress): RedirectResponse
    {
        abort_unless($course->status === 'published', 404);

        $progress->enroll($request->user(), $course);

        return redirect()
            ->route('edulab.student.courses.show', $course)
            ->with('status', 'Kursga yozildingiz.');
    }

    public function studentShow(Request $request, Course $course, ProgressService $progress): View
    {
        abort_unless($course->status === 'published' || $request->user()->hasAnyRole([Role::TEACHER, Role::SUPER_ADMIN]), 404);

        $progress->enroll($request->user(), $course);
        $course->load([
            'teacher',
            'modules.lessons.progress' => fn ($query) => $query->where('user_id', $request->user()->id),
            'modules.lessons.tests',
            'modules.lessons.tasks',
        ]);

        return view('edulab.student.courses.show', [
            'course' => $course,
            'progressPercent' => $progress->courseProgressPercent($request->user(), $course),
        ]);
    }

    public function enrollment(Course $course): View
    {
        $course->load(['teacher', 'students.groups']);

        return view('edulab.teacher.courses.enrollment', [
            'course' => $course,
            'students' => $this->students(),
            'groups' => Group::query()->with('students')->orderBy('name')->get(),
            'teachers' => $this->teachers(),
        ]);
    }

    public function enrollStudents(Request $request, Course $course, ProgressService $progress): RedirectResponse
    {
        $data = $request->validate([
            'student_ids' => ['array'],
            'student_ids.*' => ['integer', Rule::exists('users', 'id')],
            'teacher_id' => ['nullable', 'integer', Rule::exists('users', 'id')],
        ]);

        if (array_key_exists('teacher_id', $data)) {
            $course->update(['teacher_id' => $data['teacher_id'] ?: null]);
        }

        User::query()
            ->whereIn('id', $data['student_ids'] ?? [])
            ->get()
            ->each(fn (User $student) => $progress->enroll($student, $course));

        return back()->with('status', 'Kurs biriktirish yangilandi.');
    }

    public function enrollGroup(Request $request, Course $course, ProgressService $progress): RedirectResponse
    {
        $data = $request->validate([
            'group_id' => ['required', 'integer', Rule::exists('groups', 'id')],
        ]);

        $group = Group::query()->with('students')->findOrFail($data['group_id']);
        $group->students->each(fn (User $student) => $progress->enroll($student, $course));

        return back()->with('status', "{$group->name} guruhi kursga biriktirildi.");
    }

    public function progress(Request $request): View
    {
        $courses = Course::query()
            ->with(['teacher'])
            ->withCount(['lessons', 'students'])
            ->when($request->user()->hasRole(Role::TEACHER), fn ($query) => $query->where('teacher_id', $request->user()->id))
            ->latest()
            ->get();

        return view('edulab.progress', [
            'courses' => $courses,
            'lessonProgress' => LessonProgress::query()->with(['user', 'lesson.course'])->latest('updated_at')->take(25)->get(),
            'testAttempts' => StudentTestAttempt::query()->with(['user', 'test.course', 'test.lesson'])->latest('updated_at')->take(25)->get(),
            'submissions' => Submission::query()->with(['user', 'task.course', 'task.lesson'])->latest('updated_at')->take(25)->get(),
        ]);
    }

    public function analytics(Request $request): View
    {
        $teacherCourseFilter = fn ($query) => $request->user()->hasRole(Role::TEACHER)
            ? $query->where('teacher_id', $request->user()->id)
            : $query;

        $courses = Course::query()
            ->with(['students', 'lessons.progress', 'teacher'])
            ->when($request->user()->hasRole(Role::TEACHER), fn ($query) => $query->where('teacher_id', $request->user()->id))
            ->get();

        $behindStudents = User::query()
            ->whereHas('courses', fn ($query) => $query->where('course_user.progress_percent', '<', 50))
            ->with(['courses' => fn ($query) => $teacherCourseFilter($query)->withPivot('progress_percent', 'updated_at'), 'groups'])
            ->take(20)
            ->get();

        $hardLessons = DB::table('student_test_attempts')
            ->join('tests', 'tests.id', '=', 'student_test_attempts.test_id')
            ->join('lessons', 'lessons.id', '=', 'tests.lesson_id')
            ->select('lessons.id', 'lessons.title', DB::raw('count(*) as attempts'), DB::raw('avg(student_test_attempts.score / nullif(student_test_attempts.max_score, 0) * 100) as average_percent'))
            ->whereNotNull('tests.lesson_id')
            ->groupBy('lessons.id', 'lessons.title')
            ->havingRaw('avg(student_test_attempts.score / nullif(student_test_attempts.max_score, 0) * 100) < 60')
            ->orderBy('average_percent')
            ->take(10)
            ->get();

        return view('edulab.analytics', [
            'courses' => $courses,
            'behindStudents' => $behindStudents,
            'hardLessons' => $hardLessons,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedCourse(Request $request, ?Course $course = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255', Rule::unique('courses', 'title')->ignore($course?->id)],
            'description' => ['nullable', 'string'],
            'teacher_id' => ['nullable', 'integer', Rule::exists('users', 'id')],
            'status' => ['required', Rule::in(['draft', 'published', 'archived'])],
        ]);
    }

    private function teachers()
    {
        return User::query()
            ->whereHas('roles', fn ($query) => $query->whereIn('name', [Role::TEACHER, Role::SUPER_ADMIN]))
            ->orWhereHas('primaryRole', fn ($query) => $query->whereIn('name', [Role::TEACHER, Role::SUPER_ADMIN]))
            ->orderBy('name')
            ->get();
    }

    private function students()
    {
        return User::query()
            ->whereHas('roles', fn ($query) => $query->where('name', Role::STUDENT))
            ->orWhereHas('primaryRole', fn ($query) => $query->where('name', Role::STUDENT))
            ->orderBy('name')
            ->get();
    }
}
