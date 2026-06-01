<?php

namespace App\Services\EduLab;

use App\Domain\Insight\AnalyticsEventRecorder;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\User;

class ProgressService
{
    public function __construct(
        private readonly AnalyticsEventRecorder $events,
    ) {}

    public function enroll(User $student, Course $course): void
    {
        $student->courses()->syncWithoutDetaching([
            $course->id => [
                'status' => 'active',
                'progress_percent' => $this->courseProgressPercent($student, $course),
                'enrolled_at' => now(),
            ],
        ]);
    }

    public function markLessonRead(User $student, Lesson $lesson): LessonProgress
    {
        $progress = LessonProgress::query()->updateOrCreate(
            ['user_id' => $student->id, 'lesson_id' => $lesson->id],
            ['status' => 'completed', 'progress_percent' => 100, 'read_at' => now()],
        );

        $this->syncCourseProgress($student, $lesson->course);

        $this->events->record(
            user: $student,
            actionType: 'lesson_completed',
            value: [
                'platform' => 'LearnLab',
                'source' => 'lesson_flow',
                'progress_percent' => 100,
            ],
            courseId: $lesson->course_id,
            lessonId: $lesson->id,
        );

        return $progress;
    }

    public function syncCourseProgress(User $student, Course $course): void
    {
        $student->courses()->syncWithoutDetaching([
            $course->id => [
                'status' => 'active',
                'progress_percent' => $this->courseProgressPercent($student, $course),
                'enrolled_at' => $student->courses()->whereKey($course->id)->first()?->pivot?->enrolled_at ?? now(),
                'completed_at' => $this->courseProgressPercent($student, $course) >= 100 ? now() : null,
            ],
        ]);
    }

    public function courseProgressPercent(User $student, Course $course): int
    {
        $lessonIds = $course->lessons()->pluck('id');

        if ($lessonIds->isEmpty()) {
            return 0;
        }

        $completed = LessonProgress::query()
            ->where('user_id', $student->id)
            ->whereIn('lesson_id', $lessonIds)
            ->where('status', 'completed')
            ->count();

        return (int) round(($completed / $lessonIds->count()) * 100);
    }
}
