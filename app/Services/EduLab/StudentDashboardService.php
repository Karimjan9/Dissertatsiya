<?php

namespace App\Services\EduLab;

use App\Models\User;

class StudentDashboardService
{
    /**
     * @return array<string, mixed>
     */
    public function data(User $student): array
    {
        $courses = $student->courses()
            ->with(['teacher', 'modules.lessons.progress' => fn ($query) => $query->where('user_id', $student->id)])
            ->latest('course_user.updated_at')
            ->get();

        $lessons = $courses->flatMap(fn ($course) => $course->modules->flatMap(fn ($module) => $module->lessons));
        $completedLessons = $lessons->filter(fn ($lesson) => $lesson->progress->first()?->status === 'completed');
        $continueLesson = $lessons->first(fn ($lesson) => $lesson->progress->first()?->status !== 'completed');

        return [
            'courses' => $courses,
            'continueLesson' => $continueLesson,
            'stats' => [
                'courses' => $courses->count(),
                'in_progress_lessons' => max($lessons->count() - $completedLessons->count(), 0),
                'completed_lessons' => $completedLessons->count(),
                'overall_progress' => $courses->isEmpty() ? 0 : (int) round($courses->avg('pivot.progress_percent')),
                'last_activity' => $courses->max('pivot.updated_at'),
            ],
            'links' => [
                ['label' => 'Kurslar', 'url' => route('learnlab.courses.index')],
                ['label' => 'Practice', 'url' => route('learnlab.tasks.index')],
                ['label' => 'Submissionlar', 'url' => route('learnlab.submissions.index')],
                ['label' => 'Testlar', 'url' => route('student.tests.index')],
            ],
        ];
    }
}
