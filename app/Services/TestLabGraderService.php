<?php

namespace App\Services;

use App\Domain\Insight\AnalyticsEventRecorder;
use App\Domain\Insight\RecommendationEngine;
use App\Models\Question;
use App\Models\StudentTestAttempt;
use App\Models\TestLabTest;
use App\Models\User;
use Illuminate\Support\Collection;
use RuntimeException;

class TestLabGraderService
{
    public function __construct(
        private readonly AnalyticsEventRecorder $events,
        private readonly RecommendationEngine $recommendations,
    ) {}

    /**
     * @param array<string, mixed> $answers
     */
    public function grade(User $user, TestLabTest $test, array $answers): StudentTestAttempt
    {
        $test->load('questions.answers');

        if ($test->questions->isEmpty()) {
            throw new RuntimeException("Bu testga hali savol qo'shilmagan.");
        }

        if (! $test->retry_allowed && $this->hasSubmittedAttempt($user, $test)) {
            throw new RuntimeException('Bu testni qayta topshirish mumkin emas.');
        }

        $attemptNumber = $user->testAttempts()
            ->where('test_id', $test->id)
            ->count() + 1;

        $gradedAnswers = [];
        $score = 0.0;
        $maxScore = 0.0;
        $correctQuestions = 0;
        $topicStats = [];

        foreach ($test->questions as $question) {
            $result = $this->gradeQuestion($question, $answers[$question->id] ?? null);
            $gradedAnswers[] = $result;

            $score += $result['points_awarded'];
            $maxScore += $result['max_points'];

            if ($result['is_correct']) {
                $correctQuestions++;
            }

            $topic = $question->topic ?: $test->topic ?: 'Umumiy';
            $topicStats[$topic] ??= [
                'topic' => $topic,
                'correct' => 0,
                'total' => 0,
                'score' => 0,
                'max_score' => 0,
                'mistakes' => 0,
            ];
            $topicStats[$topic]['total']++;
            $topicStats[$topic]['correct'] += $result['is_correct'] ? 1 : 0;
            $topicStats[$topic]['score'] += $result['points_awarded'];
            $topicStats[$topic]['max_score'] += $result['max_points'];
            $topicStats[$topic]['mistakes'] += $result['is_correct'] ? 0 : 1;
        }

        $diagnosticSummary = $this->diagnosticSummary(collect($topicStats));
        $diagnosticSummary['recommendations'] = $this->recommendations->practiceForWeakTopics($diagnosticSummary['weak_topics'] ?? []);

        $attempt = $user->testAttempts()->create([
            'test_id' => $test->id,
            'score' => $score,
            'max_score' => $maxScore,
            'correct_questions' => $correctQuestions,
            'total_questions' => $test->questions->count(),
            'attempt_number' => $attemptNumber,
            'status' => 'submitted',
            'started_at' => now(),
            'submitted_at' => now(),
            'duration_seconds' => null,
            'topic_breakdown' => array_values($topicStats),
            'diagnostic_summary' => $diagnosticSummary,
        ]);

        $attempt->answers()->createMany($gradedAnswers);
        $percent = $maxScore > 0 ? (int) round(($score / $maxScore) * 100) : 0;

        $this->events->record(
            user: $user,
            actionType: $percent >= 60 ? 'test_passed' : 'test_failed',
            value: [
                'platform' => 'LearnLab',
                'target' => 'InsightLab',
                'score' => $score,
                'max_score' => $maxScore,
                'percent' => $percent,
                'weak_topics' => $attempt->diagnostic_summary['weak_topics'] ?? [],
                'recommendations' => $this->recommendations->practiceForWeakTopics($attempt->diagnostic_summary['weak_topics'] ?? []),
            ],
            courseId: $test->course_id,
            lessonId: $test->lesson_id,
            testId: $test->id,
        );

        return $attempt->load('test', 'answers.question');
    }

    private function hasSubmittedAttempt(User $user, TestLabTest $test): bool
    {
        return $user->testAttempts()
            ->where('test_id', $test->id)
            ->where('status', 'submitted')
            ->exists();
    }

    /**
     * @return array<string, mixed>
     */
    private function gradeQuestion(Question $question, mixed $given): array
    {
        return match ($question->type) {
            Question::MULTIPLE_CHOICE => $this->gradeChoiceQuestion($question, $given, true),
            Question::FILL_BLANK => $this->gradeTextQuestion($question, $given),
            default => $this->gradeChoiceQuestion($question, $given, false),
        };
    }

    /**
     * @return array<string, mixed>
     */
    private function gradeChoiceQuestion(Question $question, mixed $given, bool $multiple): array
    {
        $selected = collect($multiple ? (array) $given : [$given])
            ->filter(fn ($value): bool => $value !== null && $value !== '')
            ->map(fn ($value): int => (int) $value)
            ->sort()
            ->values()
            ->all();

        $correct = $question->answers()
            ->where('is_correct', true)
            ->pluck('id')
            ->map(fn ($value): int => (int) $value)
            ->sort()
            ->values()
            ->all();

        $isCorrect = $selected === $correct;

        return [
            'question_id' => $question->id,
            'selected_answer_ids' => $selected,
            'answer_text' => null,
            'is_correct' => $isCorrect,
            'points_awarded' => $isCorrect ? (float) $question->points : 0,
            'max_points' => (float) $question->points,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function gradeTextQuestion(Question $question, mixed $given): array
    {
        $givenText = trim((string) $given);
        $accepted = $question->answers
            ->where('is_correct', true)
            ->pluck('answer_text')
            ->map(fn (string $answer): string => $this->normalizeTextAnswer($answer))
            ->contains($this->normalizeTextAnswer($givenText));

        return [
            'question_id' => $question->id,
            'selected_answer_ids' => null,
            'answer_text' => $givenText,
            'is_correct' => $accepted,
            'points_awarded' => $accepted ? (float) $question->points : 0,
            'max_points' => (float) $question->points,
        ];
    }

    private function normalizeTextAnswer(string $answer): string
    {
        return mb_strtolower(trim(preg_replace('/\s+/', ' ', $answer) ?? $answer));
    }

    /**
     * @param Collection<string, array<string, mixed>> $topicStats
     * @return array<string, mixed>
     */
    private function diagnosticSummary(Collection $topicStats): array
    {
        $weakTopics = $topicStats
            ->filter(fn (array $topic): bool => $topic['mistakes'] > 0)
            ->sortByDesc('mistakes')
            ->values()
            ->map(fn (array $topic): array => [
                'topic' => $topic['topic'],
                'mistakes' => $topic['mistakes'],
                'total' => $topic['total'],
            ])
            ->all();

        return [
            'weak_topics' => $weakTopics,
            'recommendation' => $weakTopics === []
                ? "Barcha mavzular yaxshi o'zlashtirilgan."
                : "Xato qilingan mavzularni qayta ko'rib chiqing.",
        ];
    }
}
