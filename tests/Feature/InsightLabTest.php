<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\Role;
use App\Models\TestLabTest as TestModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InsightLabTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_can_view_insightlab_dashboard(): void
    {
        $response = $this->actingAs($this->teacher())->get(route('insightlab.dashboard'));

        $response
            ->assertOk()
            ->assertSee('InsightLab')
            ->assertSee('Performance Trends');
    }

    public function test_teacher_can_manage_tests_from_insightlab(): void
    {
        $teacher = $this->teacher();

        $response = $this->actingAs($teacher)->post(route('insightlab.tests.store'), [
            'title' => 'Arrays diagnostic',
            'description' => 'Array mavzusi',
            'topic' => 'Arrays',
            'duration_minutes' => 20,
            'retry_allowed' => '1',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('tests', [
            'title' => 'Arrays diagnostic',
            'topic' => 'Arrays',
        ]);
    }

    public function test_teacher_can_view_question_bank(): void
    {
        $teacher = $this->teacher();
        $test = TestModel::query()->create([
            'title' => 'Loops diagnostic',
            'topic' => 'Loops',
            'duration_minutes' => 20,
            'retry_allowed' => true,
            'is_active' => true,
        ]);
        $test->questions()->create([
            'type' => Question::SINGLE_CHOICE,
            'topic' => 'Loops',
            'question_text' => 'for loop nima qiladi?',
            'points' => 1,
            'position' => 1,
        ]);

        $response = $this->actingAs($teacher)->get(route('insightlab.question-bank'));

        $response
            ->assertOk()
            ->assertSee('Question Bank')
            ->assertSee('for loop nima qiladi?');
    }

    private function teacher(): User
    {
        $role = Role::query()->create([
            'name' => Role::TEACHER,
            'label' => 'Teacher',
        ]);

        $user = User::factory()->create();
        $user->roles()->attach($role);

        return $user;
    }
}
