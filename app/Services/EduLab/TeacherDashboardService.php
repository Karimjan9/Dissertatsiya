<?php

namespace App\Services\EduLab;

use App\Models\Course;
use App\Models\Group;
use App\Models\User;

class TeacherDashboardService
{
    /**
     * @return array<string, mixed>
     */
    public function data(User $teacher): array
    {
        $courses = $teacher->teachingCourses()
            ->with(['students.groups', 'lessons.progress', 'modules'])
            ->withCount(['modules', 'lessons', 'students'])
            ->latest()
            ->get();

        $groupRows = Group::query()
            ->where('teacher_id', $teacher->id)
            ->with(['students.courses' => fn ($query) => $query->whereIn('courses.id', $courses->pluck('id'))->withPivot('progress_percent', 'updated_at')])
            ->orderBy('name')
            ->get()
            ->map(function (Group $group) use ($courses): array {
                $studentCount = $group->students->count();
                $progressValues = $group->students
                    ->flatMap(fn (User $student) => $student->courses->pluck('pivot.progress_percent'))
                    ->filter(fn ($value) => $value !== null)
                    ->values();

                return [
                    'group' => $group,
                    'students_count' => $studentCount,
                    'average_progress' => $progressValues->isEmpty() ? 0 : (int) round($progressValues->avg()),
                    'behind_count' => $group->students->filter(function (User $student): bool {
                        $average = $student->courses->pluck('pivot.progress_percent')->filter()->avg();

                        return $average !== null && $average < 50;
                    })->count(),
                    'courses_count' => $courses->filter(fn (Course $course) => $group->students->pluck('id')->intersect($course->students->pluck('id'))->isNotEmpty())->count(),
                    'last_activity' => $group->students
                        ->flatMap(fn (User $student) => $student->courses->pluck('pivot.updated_at'))
                        ->filter()
                        ->max(),
                ];
            });

        return [
            'courses' => $courses,
            'groupRows' => $groupRows,
            'stats' => [
                'courses' => $courses->count(),
                'groups' => $groupRows->count(),
                'students' => $groupRows->sum('students_count'),
                'average_progress' => $groupRows->isEmpty() ? 0 : (int) round($groupRows->avg('average_progress')),
            ],
            'links' => [
                ['label' => 'Kurslar', 'url' => route('edulab.teacher.courses.index')],
                ['label' => 'Yangi kurs', 'url' => route('edulab.teacher.courses.create')],
                ['label' => 'CodeLab masalalari', 'url' => route('teacher.tasks.index')],
                ['label' => 'Testlar', 'url' => route('teacher.tests.index')],
            ],
        ];
    }
}
