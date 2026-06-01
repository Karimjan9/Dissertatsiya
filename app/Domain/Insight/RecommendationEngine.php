<?php

namespace App\Domain\Insight;

use App\Models\Lesson;
use App\Models\Task;

class RecommendationEngine
{
    /**
     * @param array<int, array<string, mixed>> $weakTopics
     * @return array<int, array<string, mixed>>
     */
    public function practiceForWeakTopics(array $weakTopics): array
    {
        return collect($weakTopics)
            ->map(function (array $topic): array {
                $topicName = (string) ($topic['topic'] ?? $topic['name'] ?? 'General');
                $task = Task::query()
                    ->where('is_active', true)
                    ->where('topic', $topicName)
                    ->orderBy('difficulty')
                    ->first();
                $lesson = Lesson::query()
                    ->where(function ($query) use ($topicName) {
                        $query
                            ->where('title', 'like', "%{$topicName}%")
                            ->orWhere('content', 'like', "%{$topicName}%");
                    })
                    ->orderBy('order_number')
                    ->first();

                return [
                    'topic' => $topicName,
                    'reason' => $topic['mistakes'] ?? $topic['signal'] ?? 'Weak topic detected',
                    'lesson_id' => $lesson?->id,
                    'lesson_title' => $lesson?->title,
                    'task_id' => $task?->id,
                    'task_title' => $task?->title,
                    'action' => match (true) {
                        (bool) $lesson && (bool) $task => "LearnLab'da '{$lesson->title}' darsini qayta ko'rish va '{$task->title}' practice taskini yechish",
                        (bool) $lesson => "LearnLab'da '{$lesson->title}' darsini qayta ko'rish",
                        (bool) $task => "LearnLab'da '{$task->title}' practice taskini yechish",
                        default => 'Mos LearnLab dars yoki practice task yaratish yoki biriktirish',
                    },
                ];
            })
            ->values()
            ->all();
    }
}
