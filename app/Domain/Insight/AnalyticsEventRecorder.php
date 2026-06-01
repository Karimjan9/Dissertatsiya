<?php

namespace App\Domain\Insight;

use App\Models\AnalyticsLog;
use App\Models\User;

class AnalyticsEventRecorder
{
    /**
     * @param array<string, mixed> $value
     */
    public function record(
        ?User $user,
        string $actionType,
        array $value = [],
        ?int $courseId = null,
        ?int $lessonId = null,
        ?int $taskId = null,
        ?int $testId = null,
    ): AnalyticsLog {
        return AnalyticsLog::query()->create([
            'user_id' => $user?->id,
            'action_type' => $actionType,
            'course_id' => $courseId,
            'lesson_id' => $lessonId,
            'task_id' => $taskId,
            'test_id' => $testId,
            'value' => $value,
        ]);
    }
}
