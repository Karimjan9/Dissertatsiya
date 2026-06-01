<?php

namespace App\Http\Controllers;

use App\Models\CodeSession;
use App\Models\Submission;
use App\Models\Task;
use App\Domain\Core\JudgeEngine;
use App\Services\Judge0CodeExecutionService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class CodeLabController extends Controller
{
    public function codeLab(): View
    {
        return $this->editorView('general', 'CodeLab');
    }

    public function editor(?string $lesson = null): View
    {
        $lessonKey = $lesson ? "lesson:{$lesson}" : 'general';

        return $this->editorView(
            $lessonKey,
            $lesson ? "Kod editor: dars #{$lesson}" : 'Kod editor',
        );
    }

    public function solveTask(string $task_id): View
    {
        $task = Task::query()
            ->where('is_active', true)
            ->findOrFail($task_id);

        return $this->editorView(
            "task:{$task_id}",
            "Masala #{$task_id} yechish",
            $task,
        );
    }

    public function showTask(Task $task): View
    {
        abort_unless($task->is_active, 404);

        $task->load(['lesson.course', 'testCases' => fn ($query) => $query->where('is_hidden', false)]);

        return view('codelab.tasks.show', [
            'task' => $task,
            'solved' => Auth::user()
                ->submissions()
                ->where('task_id', $task->id)
                ->where('status', 'Accepted')
                ->exists(),
            'attempts' => Auth::user()
                ->submissions()
                ->where('task_id', $task->id)
                ->latest()
                ->take(8)
                ->get(),
        ]);
    }

    public function taskEditor(Task $task): View
    {
        abort_unless($task->is_active, 404);

        return $this->editorView(
            "task:{$task->id}",
            $task->title,
            $task,
        );
    }

    public function submissions(): View
    {
        return view('codelab.submissions', [
            'submissions' => Auth::user()
                ->submissions()
                ->with('task.lesson.course')
                ->latest('created_at')
                ->paginate(15),
            'stats' => $this->studentCodingStats(Auth::user()),
        ]);
    }

    public function tasks(Request $request): View
    {
        $topic = $request->string('topic')->toString();
        $difficulty = $request->string('difficulty')->toString();

        return view('codelab.tasks.index', [
            'tasks' => Task::query()
                ->with(['lesson.course'])
                ->withCount(['testCases', 'acceptedSubmissions as accepted_count'])
                ->where('is_active', true)
                ->when($topic !== '', fn (Builder $query) => $query->where('topic', $topic))
                ->when($difficulty !== '', fn (Builder $query) => $query->where('difficulty', $difficulty))
                ->latest()
                ->paginate(15),
            'topics' => Task::query()->where('is_active', true)->whereNotNull('topic')->distinct()->orderBy('topic')->pluck('topic'),
            'currentTopic' => $topic,
            'currentDifficulty' => $difficulty,
            'solvedTaskIds' => Auth::user()
                ->submissions()
                ->where('status', 'Accepted')
                ->whereNotNull('task_id')
                ->distinct()
                ->pluck('task_id')
                ->all(),
        ]);
    }

    public function leaderboard(): View
    {
        $rows = DB::table('submissions')
            ->join('users', 'users.id', '=', 'submissions.user_id')
            ->select(
                'users.id',
                'users.name',
                'users.login',
                DB::raw('count(distinct case when submissions.status = "Accepted" then submissions.task_id end) as solved_tasks'),
                DB::raw('sum(case when submissions.status = "Accepted" then submissions.score else 0 end) as score'),
                DB::raw('max(submissions.created_at) as last_submission_at'),
            )
            ->whereNotNull('submissions.task_id')
            ->groupBy('users.id', 'users.name', 'users.login')
            ->orderByDesc('solved_tasks')
            ->orderByDesc('score')
            ->limit(50)
            ->get()
            ->values()
            ->map(function ($row, int $index): array {
                return [
                    'rank' => $index + 1,
                    'user' => $row,
                    'solved_tasks' => (int) $row->solved_tasks,
                    'score' => (float) $row->score,
                    'badges' => $this->badgesFor((int) $row->solved_tasks, $index + 1, $row->last_submission_at),
                ];
            });

        return view('codelab.leaderboard', [
            'rows' => $rows,
            'myStats' => $this->studentCodingStats(Auth::user()),
        ]);
    }

    public function topics(): View
    {
        $topics = Task::query()
            ->where('is_active', true)
            ->select('topic', DB::raw('count(*) as tasks_count'))
            ->whereNotNull('topic')
            ->groupBy('topic')
            ->orderBy('topic')
            ->get()
            ->map(function ($topic): array {
                $accepted = Submission::query()
                    ->whereHas('task', fn ($query) => $query->where('topic', $topic->topic))
                    ->where('status', 'Accepted')
                    ->distinct('task_id')
                    ->count('task_id');

                return [
                    'name' => $topic->topic,
                    'tasks_count' => (int) $topic->tasks_count,
                    'accepted_count' => $accepted,
                ];
            });

        return view('codelab.topics', [
            'topics' => $topics,
        ]);
    }

    public function save(Request $request): JsonResponse
    {
        $data = $this->validatedCodePayload($request);
        $session = $this->storeSession($data);

        return response()->json([
            'message' => 'Kod saqlandi.',
            'session' => $session,
        ]);
    }

    public function run(Request $request, Judge0CodeExecutionService $execution): JsonResponse
    {
        $data = $this->validatedCodePayload($request);

        try {
            $result = $execution->run($data['language'], $data['source_code'], $data['stdin'] ?? null);
        } catch (RuntimeException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 422);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => "Judge0 servisi bilan aloqa qilib bo'lmadi. Judge0 ishga tushganini yoki API sozlamalarini tekshiring.",
            ], 502);
        }

        $session = $this->storeSession([
            ...$data,
            'stdout' => $result['stdout'],
            'stderr' => $result['stderr'],
            'compile_output' => $result['compile_output'] ?? $result['message'],
            'status' => $result['status'],
            'time' => $result['time'],
            'memory' => $result['memory'],
            'executed_at' => now(),
        ]);
        $submission = $this->storeSubmission($data, $result);

        return response()->json([
            'message' => 'Kod ishga tushirildi.',
            'result' => $result,
            'session' => $session,
            'submission' => $submission,
        ]);
    }

    public function submitTask(Request $request, string $task_id, JudgeEngine $judgeEngine): JsonResponse
    {
        $task = Task::query()
            ->where('is_active', true)
            ->findOrFail($task_id);

        $data = $this->validatedCodePayload($request);

        try {
            $submission = $judgeEngine->grade(
                $request->user(),
                $task,
                $data['language'],
                $data['source_code'],
            );
        } catch (RuntimeException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 422);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => "Judge0 servisi bilan aloqa qilib bo'lmadi. Judge0 ishga tushganini yoki API sozlamalarini tekshiring.",
            ], 502);
        }

        $this->storeSession([
            ...$data,
            'status' => $submission->status,
            'executed_at' => now(),
        ]);

        return response()->json([
            'message' => "Kod test case bo'yicha tekshirildi.",
            'submission' => [
                'id' => $submission->id,
                'status' => $submission->status,
                'score' => (float) $submission->score,
                'max_score' => (float) $submission->max_score,
                'passed_tests' => $submission->passed_tests,
                'total_tests' => $submission->total_tests,
                'attempt_number' => $submission->attempt_number,
                'time' => $submission->time,
                'memory' => $submission->memory,
            ],
            'results' => $submission->testResults->map(fn ($result): array => [
                'status' => $result->status,
                'score' => (float) $result->score,
                'max_score' => (float) $result->max_score,
                'input_data' => $result->input_data,
                'expected_output' => $result->expected_output,
                'actual_output' => $result->actual_output,
                'is_hidden' => $result->is_hidden,
                'time' => $result->time,
                'memory' => $result->memory,
            ])->values(),
        ]);
    }

    private function editorView(string $lessonKey, string $title, ?Task $task = null): View
    {
        $session = Auth::user()
            ->codeSessions()
            ->where('lesson_key', $lessonKey)
            ->first();

        return view('codelab.editor', [
            'title' => $title,
            'task' => $task,
            'editorConfig' => [
                'lessonKey' => $lessonKey,
                'language' => $session?->language ?? 'javascript',
                'sourceCode' => $session?->source_code ?? $this->starterCode('javascript'),
                'stdin' => $session?->stdin ?? '',
                'stdout' => $session?->stdout ?? '',
                'stderr' => $session?->stderr ?? '',
                'compileOutput' => $session?->compile_output ?? '',
                'status' => $session?->status ?? 'Ready',
                'saveUrl' => request()->routeIs('teacher.*')
                    ? route('teacher.codelab.save')
                    : (request()->routeIs('learnlab.*') ? route('learnlab.save') : (request()->routeIs('codelab.*') ? route('codelab.save') : route('student.codelab.save'))),
                'runUrl' => request()->routeIs('teacher.*')
                    ? route('teacher.codelab.run')
                    : (request()->routeIs('learnlab.*') ? route('learnlab.run') : (request()->routeIs('codelab.*') ? route('codelab.run') : route('student.codelab.run'))),
                'submitUrl' => $task
                    ? (request()->routeIs('learnlab.*') ? route('learnlab.practice.submit', $task) : (request()->routeIs('codelab.*') ? route('codelab.tasks.submit', $task) : route('student.tasks.submit', $task)))
                    : null,
            ],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedCodePayload(Request $request): array
    {
        return $request->validate([
            'lesson_key' => ['required', 'string', 'max:120'],
            'language' => ['required', 'string', Rule::in(array_keys(config('services.judge0.languages')))],
            'source_code' => ['required', 'string', 'max:'.config('codelab.max_source_code_length', 20000)],
            'stdin' => ['nullable', 'string', 'max:'.config('codelab.max_stdin_length', 10000)],
        ]);
    }

    /**
     * @param array<string, mixed> $data
     */
    private function storeSession(array $data): CodeSession
    {
        return Auth::user()->codeSessions()->updateOrCreate(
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
    private function storeSubmission(array $data, array $result): Submission
    {
        $submission = Auth::user()->submissions()->create([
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

    private function starterCode(string $language): string
    {
        return match ($language) {
            'python' => "print('Salom, DasturLab!')\n",
            'php' => "<?php\n\necho 'Salom, DasturLab!';\n",
            'cpp' => "#include <iostream>\n\nint main() {\n    std::cout << \"Salom, DasturLab!\";\n    return 0;\n}\n",
            default => "console.log('Salom, DasturLab!');\n",
        };
    }

    /**
     * @return array<string, mixed>
     */
    private function studentCodingStats($user): array
    {
        $accepted = $user->submissions()
            ->where('status', 'Accepted')
            ->whereNotNull('task_id')
            ->get(['task_id', 'created_at']);

        $solvedTasks = $accepted->pluck('task_id')->unique()->count();
        $streak = $this->streakDays($accepted);

        return [
            'solved_tasks' => $solvedTasks,
            'streak' => $streak,
            'badges' => $this->badgesFor($solvedTasks, null, $accepted->max('created_at')),
        ];
    }

    private function streakDays(Collection $accepted): int
    {
        $days = $accepted
            ->pluck('created_at')
            ->filter()
            ->map(fn ($date) => $date->toDateString())
            ->unique()
            ->flip();

        $streak = 0;
        $cursor = now();

        while ($days->has($cursor->toDateString())) {
            $streak++;
            $cursor = $cursor->subDay();
        }

        return $streak;
    }

    /**
     * @return array<int, string>
     */
    private function badgesFor(int $solvedTasks, ?int $rank = null, mixed $lastAcceptedAt = null): array
    {
        return collect([
            $solvedTasks >= 1 ? 'First Accepted' : null,
            $lastAcceptedAt && Carbon::parse($lastAcceptedAt)->gte(now()->subDays(7)) && $solvedTasks >= 7 ? '7 day streak' : null,
            $rank !== null && $rank <= 10 ? 'Top 10' : null,
        ])->filter()->values()->all();
    }
}
