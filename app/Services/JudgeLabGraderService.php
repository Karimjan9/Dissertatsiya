<?php

namespace App\Services;

use App\Domain\Insight\AnalyticsEventRecorder;
use App\Models\Submission;
use App\Models\Task;
use App\Models\TaskTestCase;
use App\Models\User;
use App\Services\EduLab\ProgressService;
use RuntimeException;

class JudgeLabGraderService
{
    public function __construct(
        private readonly Judge0CodeExecutionService $execution,
        private readonly ProgressService $progress,
        private readonly AnalyticsEventRecorder $events,
    ) {}

    public function grade(User $user, Task $task, string $language, string $sourceCode): Submission
    {
        $testCases = $task->testCases()->orderBy('id')->get();

        if ($testCases->isEmpty()) {
            throw new RuntimeException("Bu masalaga hali test case qo'shilmagan.");
        }

        $results = [];
        $score = 0.0;
        $maxScore = 0.0;
        $passedTests = 0;

        foreach ($testCases as $testCase) {
            $result = $this->runTestCase($task, $language, $sourceCode, $testCase);
            $results[] = $result;

            $score += $result['score'];
            $maxScore += $result['max_score'];

            if ($result['status'] === 'Accepted') {
                $passedTests++;
            }
        }

        $status = $this->overallStatus($results, $passedTests, $testCases->count());
        $attemptNumber = $user->submissions()
            ->where('task_id', $task->id)
            ->count() + 1;

        $submission = $user->submissions()->create([
            'lesson_key' => "task:{$task->id}",
            'task_id' => $task->id,
            'language' => $language,
            'source_code' => $sourceCode,
            'code' => $sourceCode,
            'stdin' => null,
            'stdout' => null,
            'stderr' => null,
            'compile_output' => null,
            'status' => $status,
            'time' => $this->maxValue($results, 'time'),
            'execution_time' => $this->maxValue($results, 'time'),
            'memory' => $this->maxValue($results, 'memory'),
            'memory_used' => $this->maxValue($results, 'memory'),
            'score' => $score,
            'max_score' => $maxScore,
            'passed_tests' => $passedTests,
            'total_tests' => $testCases->count(),
            'attempt_number' => $attemptNumber,
            'execution_driver' => config('codelab.execution_driver', 'judge0'),
            'executed_at' => now(),
        ]);

        $submission->testResults()->createMany($results);
        $submission->result()->create([
            'status' => $submission->status,
            'score' => $submission->score,
            'max_score' => $submission->max_score,
            'passed_tests' => $submission->passed_tests,
            'total_tests' => $submission->total_tests,
            'details' => [
                'test_results' => $results,
            ],
        ]);

        if ($submission->status === 'Accepted' && $task->lesson) {
            $this->progress->enroll($user, $task->lesson->course);
            $this->progress->markLessonRead($user, $task->lesson);
        }

        $this->events->record(
            user: $user,
            actionType: $submission->status === 'Accepted' ? 'coding_passed' : 'coding_failed',
            value: [
                'platform' => 'LearnLab',
                'engine' => 'CoreLab Judge Engine',
                'status' => $submission->status,
                'score' => $submission->score,
                'max_score' => $submission->max_score,
                'passed_tests' => $submission->passed_tests,
                'total_tests' => $submission->total_tests,
            ],
            courseId: $task->course_id,
            lessonId: $task->lesson_id,
            taskId: $task->id,
        );

        return $submission->load('testResults');
    }

    /**
     * @return array<string, mixed>
     */
    private function runTestCase(Task $task, string $language, string $sourceCode, TaskTestCase $testCase): array
    {
        $execution = $this->execution->run(
            $language,
            $sourceCode,
            $testCase->input_data,
            $task->time_limit_ms,
            $task->memory_limit_kb,
        );

        $status = $this->normalizeStatus($execution['status']);
        $actualOutput = $execution['stdout'] ?? '';

        if ($status === 'Accepted' && ! $this->outputMatches($actualOutput, $testCase->expected_output)) {
            $status = 'Wrong Answer';
        }

        $accepted = $status === 'Accepted';

        return [
            'test_case_id' => $testCase->id,
            'status' => $status,
            'input_data' => $testCase->is_hidden ? null : $testCase->input_data,
            'expected_output' => $testCase->is_hidden ? null : $testCase->expected_output,
            'actual_output' => $testCase->is_hidden ? null : $actualOutput,
            'stderr' => $execution['stderr'],
            'compile_output' => $execution['compile_output'] ?? $execution['message'],
            'score' => $accepted ? (float) $testCase->score : 0,
            'max_score' => (float) $testCase->score,
            'time' => $execution['time'],
            'memory' => $execution['memory'],
            'is_hidden' => $testCase->is_hidden,
        ];
    }

    private function normalizeStatus(?string $status): string
    {
        return match (true) {
            $status === 'Accepted' => 'Accepted',
            str_contains((string) $status, 'Wrong Answer') => 'Wrong Answer',
            str_contains((string) $status, 'Compilation Error') => 'Compilation Error',
            str_contains((string) $status, 'Syntax') => 'Syntax Error',
            str_contains((string) $status, 'Runtime Error') => 'Runtime Error',
            str_contains((string) $status, 'Time Limit') => 'Time Limit Exceeded',
            str_contains((string) $status, 'Memory Limit') => 'Memory Limit Exceeded',
            default => $status ?: 'Runtime Error',
        };
    }

    private function outputMatches(?string $actual, string $expected): bool
    {
        return $this->normalizeOutput($actual ?? '') === $this->normalizeOutput($expected);
    }

    private function normalizeOutput(string $output): string
    {
        $lines = preg_split("/\r\n|\n|\r/", trim($output));
        $lines = array_map(static fn (string $line): string => rtrim($line), $lines ?: []);

        return implode("\n", $lines);
    }

    /**
     * @param array<int, array<string, mixed>> $results
     */
    private function overallStatus(array $results, int $passedTests, int $totalTests): string
    {
        if ($passedTests === $totalTests) {
            return 'Accepted';
        }

        foreach ($results as $result) {
            if ($result['status'] !== 'Accepted') {
                return $result['status'];
            }
        }

        return 'Wrong Answer';
    }

    /**
     * @param array<int, array<string, mixed>> $results
     */
    private function maxValue(array $results, string $key): mixed
    {
        $values = array_filter(array_column($results, $key), static fn ($value): bool => $value !== null);

        return $values === [] ? null : max($values);
    }
}
