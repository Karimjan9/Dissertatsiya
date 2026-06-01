<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\Role;
use App\Models\TestLabTest as TestModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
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
        $this->assertDatabaseHas('analytics_logs', [
            'user_id' => $student->id,
            'test_id' => $test->id,
            'action_type' => 'test_failed',
        ]);

        $attempt = $student->testAttempts()->first();
        $this->assertNotEmpty($attempt->diagnostic_summary['weak_topics']);
        $this->assertNotEmpty($attempt->diagnostic_summary['recommendations']);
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

    public function test_teacher_can_generate_ai_test_draft_and_approve_it(): void
    {
        config()->set('services.openai.api_key', 'test-key');
        config()->set('services.openai.model', 'gpt-4o-mini');

        Http::fake([
            'api.openai.com/v1/responses' => Http::response([
                'id' => 'resp_test_123',
                'model' => 'gpt-4o-mini',
                'output_text' => json_encode($this->aiTestResponse()),
                'usage' => [
                    'input_tokens' => 120,
                    'output_tokens' => 340,
                    'total_tokens' => 460,
                    'input_tokens_details' => ['cached_tokens' => 25],
                ],
            ]),
        ]);

        $teacher = $this->teacher();

        $response = $this->actingAs($teacher)->post(route('insightlab.ai-test-generator.store'), [
            'topic' => 'Laravel Middleware',
            'level' => 'junior',
            'language' => 'uzbek',
            'question_count' => 10,
            'question_type' => Question::SINGLE_CHOICE,
            'difficulty_balance' => '70% easy, 20% medium, 10% hard',
        ]);

        $generation = \App\Models\AiTestGeneration::query()->firstOrFail();

        $response->assertRedirect(route('insightlab.ai-test-generator.show', $generation));
        $this->assertDatabaseHas('ai_test_generations', [
            'teacher_id' => $teacher->id,
            'topic' => 'Laravel Middleware',
            'status' => 'draft',
            'model' => 'gpt-4o-mini',
            'response_id' => 'resp_test_123',
            'total_tokens' => 460,
            'moderation_status' => 'human_review_required',
        ]);
        $this->assertDatabaseHas('tests', [
            'source' => 'ai',
            'status' => 'draft',
            'is_active' => false,
        ]);
        $this->assertDatabaseCount('questions', 10);
        $this->assertDatabaseHas('questions', [
            'question_text' => 'Laravel middleware nima qiladi?',
            'ai_generated' => true,
            'difficulty' => 'easy',
        ]);

        $approve = $this->actingAs($teacher)
            ->post(route('insightlab.ai-test-generator.approve', $generation));

        $approve->assertRedirect(route('insightlab.tests.index'));
        $this->assertDatabaseHas('tests', [
            'id' => $generation->test_id,
            'status' => 'approved',
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('ai_test_generations', [
            'id' => $generation->id,
            'status' => 'approved',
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

    private function aiTestResponse(): array
    {
        return [
            'title' => 'Laravel Middleware Junior Test',
            'description' => 'Laravel middleware asoslari bo\'yicha AI draft.',
            'questions' => collect(range(1, 10))->map(fn (int $number) => [
                'question_text' => $number === 1
                    ? 'Laravel middleware nima qiladi?'
                    : "Laravel middleware savoli {$number}?",
                'type' => Question::SINGLE_CHOICE,
                'topic' => 'Laravel Middleware',
                'difficulty' => $number <= 7 ? 'easy' : ($number <= 9 ? 'medium' : 'hard'),
                'code_snippet' => '',
                'explanation' => 'Middleware requestni filter qiladi.',
                'quality_score' => 86,
                'bloom_taxonomy' => 'understand',
                'answers' => [
                    ['answer_text' => 'Requestni filter qiladi', 'is_correct' => true],
                    ['answer_text' => 'Faqat migration yaratadi', 'is_correct' => false],
                    ['answer_text' => 'Blade faylni kompilyatsiya qiladi', 'is_correct' => false],
                    ['answer_text' => 'Composer paket o\'rnatadi', 'is_correct' => false],
                ],
            ])->all(),
        ];
    }
}
