<?php

namespace App\Domain\Insight;

use App\Models\Course;
use App\Models\Group;
use App\Models\LessonProgress;
use App\Models\Question;
use App\Models\StudentTestAttempt;
use App\Models\Submission;
use App\Models\Task;
use App\Models\TestLabTest;
use App\Models\User;
use App\Models\UserActivityLog;
use App\Models\UserRiskScore;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    /**
     * @return array<string, mixed>
     */
    public function dashboard(): array
    {
        $attempts = StudentTestAttempt::query();
        $avgScore = (clone $attempts)
            ->where('max_score', '>', 0)
            ->selectRaw('avg(score / max_score * 100) as average')
            ->value('average');

        return [
            'stats' => [
                ['label' => 'Active tests', 'value' => TestLabTest::query()->where('is_active', true)->count(), 'tone' => 'indigo'],
                ['label' => 'Questions', 'value' => Question::query()->count(), 'tone' => 'cyan'],
                ['label' => 'Attempts', 'value' => StudentTestAttempt::query()->count(), 'tone' => 'emerald'],
                ['label' => 'Average score', 'value' => round((float) $avgScore, 1).'%', 'tone' => 'amber'],
            ],
            'performanceTrend' => $this->performanceTrend(),
            'weakTopics' => $this->weakTopics(),
            'engagement' => $this->engagementSeries(),
            'recommendations' => $this->recommendations(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function studentAnalytics(): array
    {
        return [
            'students' => User::query()
                ->with(['groups', 'testAttempts.test', 'submissions.task', 'lessonProgress.lesson', 'latestRiskScore'])
                ->whereHas('roles', fn ($query) => $query->where('name', 'student'))
                ->orWhereHas('primaryRole', fn ($query) => $query->where('name', 'student'))
                ->orderBy('name')
                ->paginate(20),
            'weakTopics' => $this->weakTopics(12),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function groupAnalytics(): array
    {
        $groups = Group::query()
            ->with(['teacher', 'students.testAttempts', 'students.courses'])
            ->withCount('students')
            ->orderBy('name')
            ->get()
            ->map(function (Group $group): array {
                $attempts = $group->students->flatMap->testAttempts;
                $avgScore = $this->averageAttemptPercent($attempts);
                $avgProgress = (int) round($group->students->flatMap->courses->avg('pivot.progress_percent') ?? 0);

                return [
                    'name' => $group->name,
                    'teacher' => $group->teacher?->name ?? '-',
                    'students' => $group->students_count,
                    'average_score' => $avgScore,
                    'average_progress' => $avgProgress,
                    'risk_level' => $avgScore < 50 || $avgProgress < 45 ? 'High' : ($avgScore < 70 ? 'Medium' : 'Normal'),
                ];
            });

        return ['groups' => $groups];
    }

    /**
     * @return array<string, mixed>
     */
    public function predictions(): array
    {
        $inactiveUsers = User::query()
            ->with('latestRiskScore')
            ->whereHas('latestRiskScore', fn ($query) => $query->whereIn('level', ['medium', 'high']))
            ->take(12)
            ->get();

        return [
            'predictions' => collect()
                ->merge($this->recommendations())
                ->merge($inactiveUsers->map(fn (User $user): array => [
                    'type' => 'inactive_warning',
                    'title' => "{$user->name} uchun inactive warning",
                    'signal' => $user->latestRiskScore?->score.' risk score',
                    'action' => "Teacherga ogohlantirish yuborish",
                    'confidence' => $user->latestRiskScore?->level === 'high' ? 88 : 72,
                ]))
                ->values(),
        ];
    }

    /**
     * @return Collection<int, array{label: string, value: int}>
     */
    private function performanceTrend(): Collection
    {
        return collect(range(5, 0))->map(function (int $monthsBack): array {
            $date = now()->subMonths($monthsBack);
            $average = StudentTestAttempt::query()
                ->whereYear('submitted_at', $date->year)
                ->whereMonth('submitted_at', $date->month)
                ->where('max_score', '>', 0)
                ->selectRaw('avg(score / max_score * 100) as average')
                ->value('average');

            return [
                'label' => $date->format('M'),
                'value' => (int) round((float) $average),
            ];
        });
    }

    /**
     * @return Collection<int, array{name: string, average: int, attempts: int, suggested_task: string|null}>
     */
    private function weakTopics(int $limit = 8): Collection
    {
        return DB::table('student_answers')
            ->join('questions', 'questions.id', '=', 'student_answers.question_id')
            ->leftJoin('tasks', 'tasks.topic', '=', 'questions.topic')
            ->select(
                DB::raw("coalesce(questions.topic, 'General') as topic"),
                DB::raw('count(student_answers.id) as attempts'),
                DB::raw('avg(student_answers.is_correct) * 100 as average_percent'),
                DB::raw('min(tasks.title) as suggested_task')
            )
            ->groupBy(DB::raw("coalesce(questions.topic, 'General')"))
            ->orderBy('average_percent')
            ->limit($limit)
            ->get()
            ->map(fn ($row): array => [
                'name' => $row->topic,
                'average' => (int) round((float) $row->average_percent),
                'attempts' => (int) $row->attempts,
                'suggested_task' => $row->suggested_task,
            ]);
    }

    /**
     * @return Collection<int, array{label: string, lessons: int, tests: int, code: int}>
     */
    private function engagementSeries(): Collection
    {
        return collect(range(6, 0))->map(function (int $daysBack): array {
            $date = now()->subDays($daysBack);

            return [
                'label' => $date->format('D'),
                'lessons' => LessonProgress::query()->whereDate('updated_at', $date)->count(),
                'tests' => StudentTestAttempt::query()->whereDate('submitted_at', $date)->count(),
                'code' => Submission::query()->whereDate('created_at', $date)->count(),
            ];
        });
    }

    /**
     * @return Collection<int, array{type: string, title: string, signal: string, action: string, confidence: int}>
     */
    private function recommendations(): Collection
    {
        return $this->weakTopics(5)->map(function (array $topic): array {
            return [
                'type' => 'weak_topic',
                'title' => "{$topic['name']} mavzusida zaiflik",
                'signal' => "{$topic['average']}% average, {$topic['attempts']} attempts",
                'action' => $topic['suggested_task']
                    ? "LearnLab’da '{$topic['suggested_task']}' taskini tavsiya qilish"
                    : 'Mos CodeLab practice task biriktirish',
                'confidence' => max(55, 95 - $topic['average']),
            ];
        });
    }

    /**
     * @param Collection<int, StudentTestAttempt> $attempts
     */
    private function averageAttemptPercent(Collection $attempts): int
    {
        $values = $attempts
            ->filter(fn (StudentTestAttempt $attempt): bool => (float) $attempt->max_score > 0)
            ->map(fn (StudentTestAttempt $attempt): float => ((float) $attempt->score / (float) $attempt->max_score) * 100);

        return (int) round($values->avg() ?? 0);
    }
}
