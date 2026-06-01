<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CodeLabTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_code_lab_page_can_be_rendered(): void
    {
        $user = $this->student();

        $response = $this->actingAs($user)->get('/student/code-lab');

        $response
            ->assertOk()
            ->assertSee('CodeLab');
    }

    public function test_student_task_solve_page_can_be_rendered(): void
    {
        $user = $this->student();
        $task = $this->taskWithCases();

        $response = $this->actingAs($user)->get("/student/tasks/{$task->id}/solve");

        $response
            ->assertOk()
            ->assertSee("Masala #{$task->id} yechish")
            ->assertSee($task->title);
    }

    public function test_student_submissions_page_can_be_rendered(): void
    {
        $user = $this->student();

        $user->submissions()->create([
            'lesson_key' => 'task:15',
            'task_id' => 15,
            'language' => 'javascript',
            'source_code' => "console.log('ok');",
            'status' => 'Accepted',
            'execution_driver' => 'judge0',
            'executed_at' => now(),
        ]);

        $response = $this->actingAs($user)->get('/student/submissions');

        $response
            ->assertOk()
            ->assertSee('Submissionlar')
            ->assertSee('task:15')
            ->assertSee('Accepted');
    }

    public function test_student_can_save_code_session(): void
    {
        $user = $this->student();

        $response = $this->actingAs($user)->postJson(route('student.codelab.save'), [
            'lesson_key' => 'general',
            'language' => 'javascript',
            'source_code' => "console.log('ok');",
            'stdin' => '',
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('code_sessions', [
            'user_id' => $user->id,
            'lesson_key' => 'general',
            'language' => 'javascript',
        ]);
    }

    public function test_student_can_run_code_through_judge0_service(): void
    {
        Http::fake([
            '*' => Http::response([
                'stdout' => "ok\n",
                'stderr' => null,
                'compile_output' => null,
                'time' => '0.01',
                'memory' => 1024,
                'status' => [
                    'description' => 'Accepted',
                ],
            ]),
        ]);

        $user = $this->student();

        $response = $this->actingAs($user)->postJson(route('student.codelab.run'), [
            'lesson_key' => 'general',
            'language' => 'javascript',
            'source_code' => "console.log('ok');",
            'stdin' => '',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('result.status', 'Accepted')
            ->assertJsonPath('result.stdout', "ok\n")
            ->assertJsonPath('submission.status', 'Accepted');

        $this->assertDatabaseHas('code_sessions', [
            'user_id' => $user->id,
            'status' => 'Accepted',
            'stdout' => "ok\n",
        ]);
        $this->assertDatabaseHas('submissions', [
            'user_id' => $user->id,
            'lesson_key' => 'general',
            'status' => 'Accepted',
            'stdout' => "ok\n",
        ]);
    }

    public function test_run_code_stores_task_submission_with_task_id(): void
    {
        Http::fake([
            '*' => Http::response([
                'stdout' => "done\n",
                'stderr' => null,
                'compile_output' => null,
                'time' => '0.02',
                'memory' => 2048,
                'status' => [
                    'description' => 'Accepted',
                ],
            ]),
        ]);

        $user = $this->student();

        $response = $this->actingAs($user)->postJson(route('student.codelab.run'), [
            'lesson_key' => 'task:15',
            'language' => 'javascript',
            'source_code' => "console.log('done');",
            'stdin' => '',
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('submissions', [
            'user_id' => $user->id,
            'lesson_key' => 'task:15',
            'task_id' => 15,
            'status' => 'Accepted',
        ]);
    }

    public function test_student_can_submit_task_for_automatic_grading(): void
    {
        Http::fake([
            '*' => Http::sequence()
                ->push([
                    'stdout' => "5\n",
                    'stderr' => null,
                    'compile_output' => null,
                    'time' => '0.01',
                    'memory' => 1024,
                    'status' => ['description' => 'Accepted'],
                ])
                ->push([
                    'stdout' => "6\n",
                    'stderr' => null,
                    'compile_output' => null,
                    'time' => '0.02',
                    'memory' => 2048,
                    'status' => ['description' => 'Accepted'],
                ]),
        ]);

        $user = $this->student();
        $task = $this->taskWithCases();

        $response = $this->actingAs($user)->postJson(route('student.tasks.submit', $task), [
            'lesson_key' => "task:{$task->id}",
            'language' => 'javascript',
            'source_code' => "console.log('ok');",
            'stdin' => '',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('submission.status', 'Accepted')
            ->assertJsonPath('submission.score', 2)
            ->assertJsonPath('submission.max_score', 2)
            ->assertJsonPath('submission.passed_tests', 2)
            ->assertJsonCount(2, 'results');

        $this->assertDatabaseHas('submissions', [
            'user_id' => $user->id,
            'task_id' => $task->id,
            'status' => 'Accepted',
            'score' => 2,
            'max_score' => 2,
            'passed_tests' => 2,
            'total_tests' => 2,
            'attempt_number' => 1,
        ]);
        $this->assertDatabaseHas('analytics_logs', [
            'user_id' => $user->id,
            'task_id' => $task->id,
            'action_type' => 'coding_passed',
        ]);
        $this->assertDatabaseCount('submission_test_results', 2);
    }

    public function test_automatic_grading_detects_wrong_answer(): void
    {
        Http::fake([
            '*' => Http::sequence()
                ->push([
                    'stdout' => "999\n",
                    'stderr' => null,
                    'compile_output' => null,
                    'time' => '0.01',
                    'memory' => 1024,
                    'status' => ['description' => 'Accepted'],
                ])
                ->push([
                    'stdout' => "6\n",
                    'stderr' => null,
                    'compile_output' => null,
                    'time' => '0.02',
                    'memory' => 2048,
                    'status' => ['description' => 'Accepted'],
                ]),
        ]);

        $user = $this->student();
        $task = $this->taskWithCases();

        $response = $this->actingAs($user)->postJson(route('student.tasks.submit', $task), [
            'lesson_key' => "task:{$task->id}",
            'language' => 'javascript',
            'source_code' => "console.log('bad');",
            'stdin' => '',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('submission.status', 'Wrong Answer')
            ->assertJsonPath('submission.score', 1)
            ->assertJsonPath('submission.passed_tests', 1);

        $this->assertDatabaseHas('analytics_logs', [
            'user_id' => $user->id,
            'task_id' => $task->id,
            'action_type' => 'coding_failed',
        ]);
    }

    private function student(): User
    {
        $role = Role::query()->create([
            'name' => Role::STUDENT,
            'label' => 'Talaba',
        ]);

        $user = User::factory()->create();
        $user->roles()->attach($role);

        return $user;
    }

    private function taskWithCases(): Task
    {
        $task = Task::query()->create([
            'title' => "Ikki son yig'indisi",
            'slug' => 'ikki-son-yigindisi-'.str()->random(8),
            'statement' => "Ikki son yig'indisini toping.",
            'input_format' => 'a b',
            'output_format' => 'a + b',
            'sample_input' => '2 3',
            'sample_output' => '5',
            'constraints' => '-100 <= a, b <= 100',
            'difficulty' => 'easy',
            'topic' => 'Kirish',
            'time_limit_ms' => 2000,
            'memory_limit_kb' => 128000,
            'is_active' => true,
        ]);

        $task->testCases()->create([
            'input_data' => '2 3',
            'expected_output' => '5',
            'is_hidden' => false,
            'score' => 1,
        ]);

        $task->testCases()->create([
            'input_data' => '-4 10',
            'expected_output' => '6',
            'is_hidden' => true,
            'score' => 1,
        ]);

        return $task;
    }
}
