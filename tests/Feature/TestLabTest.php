<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\Role;
use App\Models\TestLabTest as TestModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TestLabTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_view_tests_page(): void
    {
        $student = $this->student();
        $test = $this->testWithQuestions();

        $response = $this->actingAs($student)->get('/student/tests');

        $response
            ->assertOk()
            ->assertSee($test->title);
    }

    public function test_student_can_submit_test_and_get_diagnostics(): void
    {
        $student = $this->student();
        $test = $this->testWithQuestions();
        $questions = $test->questions()->with('answers')->get();

        $first = $questions[0];
        $second = $questions[1];
        $third = $questions[2];

        $response = $this->actingAs($student)->post(route('student.tests.submit', $test), [
            'answers' => [
                $first->id => $first->answers->where('is_correct', true)->first()->id,
                $second->id => [
                    $second->answers->where('is_correct', true)->first()->id,
                    $second->answers->where('is_correct', false)->first()->id,
                ],
                $third->id => 'wrong',
            ],
        ]);

        $response->assertRedirect(route('student.test-results'));

        $this->assertDatabaseHas('student_test_attempts', [
            'user_id' => $student->id,
            'test_id' => $test->id,
            'score' => 1,
            'max_score' => 3,
            'correct_questions' => 1,
            'total_questions' => 3,
        ]);
        $this->assertDatabaseCount('student_answers', 3);

        $attempt = $student->testAttempts()->first();
        $this->assertNotEmpty($attempt->diagnostic_summary['weak_topics']);
    }

    public function test_teacher_can_create_test(): void
    {
        $teacher = $this->teacher();

        $response = $this->actingAs($teacher)->post(route('teacher.tests.store'), [
            'title' => 'PHP asoslari',
            'description' => "PHP sintaksisi bo'yicha test",
            'topic' => 'PHP',
            'duration_minutes' => 25,
            'retry_allowed' => '1',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('tests', [
            'title' => 'PHP asoslari',
            'topic' => 'PHP',
            'duration_minutes' => 25,
            'retry_allowed' => true,
        ]);
    }

    public function test_teacher_can_create_question_with_answers(): void
    {
        $teacher = $this->teacher();
        $test = TestModel::query()->create([
            'title' => 'PHP asoslari',
            'topic' => 'PHP',
            'duration_minutes' => 20,
            'retry_allowed' => true,
            'is_active' => true,
        ]);

        $response = $this->actingAs($teacher)->post(route('teacher.questions.store'), [
            'test_id' => $test->id,
            'type' => Question::SINGLE_CHOICE,
            'topic' => 'PHP',
            'question_text' => "PHP o'zgaruvchisi qaysi belgi bilan boshlanadi?",
            'points' => 1,
            'answers' => [
                '$',
                '#',
                '@',
                '&',
            ],
            'correct' => ['0'],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('questions', [
            'test_id' => $test->id,
            'type' => Question::SINGLE_CHOICE,
            'question_text' => "PHP o'zgaruvchisi qaysi belgi bilan boshlanadi?",
        ]);
        $this->assertDatabaseHas('answers', [
            'answer_text' => '$',
            'is_correct' => true,
        ]);
    }

    private function student(): User
    {
        return $this->userWithRole(Role::STUDENT);
    }

    private function teacher(): User
    {
        return $this->userWithRole(Role::TEACHER);
    }

    private function userWithRole(string $roleName): User
    {
        $role = Role::query()->create([
            'name' => $roleName,
            'label' => str($roleName)->headline()->toString(),
        ]);

        $user = User::factory()->create();
        $user->roles()->attach($role);

        return $user;
    }

    private function testWithQuestions(): TestModel
    {
        $test = TestModel::query()->create([
            'title' => 'Dasturlash asoslari',
            'description' => 'Diagnostik test',
            'topic' => 'Asoslar',
            'duration_minutes' => 20,
            'retry_allowed' => true,
            'is_active' => true,
        ]);

        $single = $test->questions()->create([
            'type' => Question::SINGLE_CHOICE,
            'topic' => "O'zgaruvchilar",
            'question_text' => "O'zgaruvchi nima?",
            'points' => 1,
            'position' => 1,
        ]);
        $single->answers()->createMany([
            ['answer_text' => 'Qiymat saqlash joyi', 'is_correct' => true, 'position' => 1],
            ['answer_text' => 'Faqat matn', 'is_correct' => false, 'position' => 2],
        ]);

        $multiple = $test->questions()->create([
            'type' => Question::MULTIPLE_CHOICE,
            'topic' => 'Operatorlar',
            'question_text' => "Qaysilar arifmetik operator?",
            'points' => 1,
            'position' => 2,
        ]);
        $multiple->answers()->createMany([
            ['answer_text' => '+', 'is_correct' => true, 'position' => 1],
            ['answer_text' => '-', 'is_correct' => true, 'position' => 2],
            ['answer_text' => 'echo', 'is_correct' => false, 'position' => 3],
        ]);

        $fill = $test->questions()->create([
            'type' => Question::FILL_BLANK,
            'topic' => 'PHP sintaksisi',
            'question_text' => 'PHP fayli qaysi teg bilan boshlanadi?',
            'points' => 1,
            'position' => 3,
        ]);
        $fill->answers()->create([
            'answer_text' => '<?php',
            'is_correct' => true,
            'position' => 1,
        ]);

        return $test;
    }
}
