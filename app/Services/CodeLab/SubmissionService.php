<?php

namespace App\Services\CodeLab;

use App\Models\CodeSession;
use App\Models\Submission;
use App\Models\User;

class SubmissionService
{
    /**
     * @param array<string, mixed> $data
     */
    public function storeSession(User $user, array $data): CodeSession
    {
        return $user->codeSessions()->updateOrCreate(
            ['lesson_key' => $data['lesson_key']],
            [
                'language' => $data['language'],
                'source_code' => $data['source_code'],
                'stdin' => $data['stdin'] ?? null,
                'stdout' => $data['stdout'] ?? null,
                'stderr' => $data['stderr'] ?? null,
                'compile_output' => $data['compile_output'] ?? null,
                'status' => $data['status'] ?? 'Saved',
                'time' => $data['time'] ?? null,
                'memory' => $data['memory'] ?? null,
                'executed_at' => $data['executed_at'] ?? null,
            ],
        );
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $result
     */
    public function storeRunSubmission(User $user, array $data, array $result): Submission
    {
        $submission = $user->submissions()->create([
            'lesson_key' => $data['lesson_key'],
            'task_id' => $this->taskIdFromLessonKey($data['lesson_key']),
            'language' => $data['language'],
            'source_code' => $data['source_code'],
            'code' => $data['source_code'],
            'stdin' => $data['stdin'] ?? null,
            'stdout' => $result['stdout'],
            'stderr' => $result['stderr'],
            'compile_output' => $result['compile_output'] ?? $result['message'],
            'status' => $result['status'],
            'time' => $result['time'],
            'execution_time' => $result['time'],
            'memory' => $result['memory'],
            'memory_used' => $result['memory'],
            'execution_driver' => config('codelab.execution_driver', 'judge0'),
            'executed_at' => now(),
        ]);

        $submission->result()->create([
            'status' => $submission->status,
            'score' => $submission->score ?? 0,
            'max_score' => $submission->max_score ?? 0,
            'passed_tests' => $submission->passed_tests ?? 0,
            'total_tests' => $submission->total_tests ?? 0,
            'details' => [
                'stdout' => $submission->stdout,
                'stderr' => $submission->stderr,
                'compile_output' => $submission->compile_output,
            ],
        ]);

        return $submission;
    }

    private function taskIdFromLessonKey(string $lessonKey): ?int
    {
        if (! str_starts_with($lessonKey, 'task:')) {
            return null;
        }

        $taskId = substr($lessonKey, 5);

        return ctype_digit($taskId) ? (int) $taskId : null;
    }
}
