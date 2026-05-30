<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JudgeLabTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_can_create_task(): void
    {
        $teacher = $this->teacher();

        $response = $this->actingAs($teacher)->post(route('teacher.judgelab.tasks.store'), [
            'title' => "Ikki son yig'indisi",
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
        ]);

        $task = Task::query()->first();

        $response->assertRedirect(route('teacher.judgelab.tasks.test-cases.create', $task));
        $this->assertDatabaseHas('tasks', [
            'title' => "Ikki son yig'indisi",
            'difficulty' => 'easy',
        ]);
    }

    public function test_teacher_can_add_test_case_to_task(): void
    {
        $teacher = $this->teacher();
        $task = Task::query()->create([
            'title' => 'A+B',
            'slug' => 'a-b',
            'statement' => 'A+B',
            'difficulty' => 'easy',
            'time_limit_ms' => 2000,
            'memory_limit_kb' => 128000,
        ]);

        $response = $this->actingAs($teacher)->post(route('teacher.judgelab.tasks.test-cases.store', $task), [
            'input_data' => '2 3',
            'expected_output' => '5',
            'is_hidden' => '1',
            'score' => 2,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('test_cases', [
            'task_id' => $task->id,
            'input_data' => '2 3',
            'expected_output' => '5',
            'is_hidden' => true,
            'score' => 2,
        ]);
    }

    private function teacher(): User
    {
        $role = Role::query()->create([
            'name' => Role::TEACHER,
            'label' => "O'qituvchi",
        ]);

        $user = User::factory()->create();
        $user->roles()->attach($role);

        return $user;
    }
}
