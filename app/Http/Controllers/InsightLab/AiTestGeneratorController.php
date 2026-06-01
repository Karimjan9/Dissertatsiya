<?php

namespace App\Http\Controllers\InsightLab;

use App\Http\Controllers\Controller;
use App\Models\AiTestGeneration;
use App\Models\Question;
use App\Services\InsightLab\AiTestGeneratorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class AiTestGeneratorController extends Controller
{
    public function index(Request $request): View
    {
        return view('insightlab.ai-test-generator.index', [
            'generations' => AiTestGeneration::query()
                ->with([
                    'teacher',
                    'test' => fn ($query) => $query->withCount('questions'),
                ])
                ->latest()
                ->paginate(10),
            'levels' => ['junior' => 'Junior', 'middle' => 'Middle', 'senior' => 'Senior'],
            'languages' => ['uzbek' => 'Uzbek', 'russian' => 'Russian', 'english' => 'English'],
            'questionTypes' => $this->questionTypes(),
        ]);
    }

    public function store(Request $request, AiTestGeneratorService $generator): RedirectResponse
    {
        $data = $request->validate([
            'topic' => ['required', 'string', 'max:160'],
            'level' => ['required', Rule::in(['junior', 'middle', 'senior'])],
            'language' => ['required', Rule::in(['uzbek', 'russian', 'english'])],
            'question_count' => ['required', 'integer', Rule::in([10, 20, 30])],
            'question_type' => ['required', Rule::in([
                Question::SINGLE_CHOICE,
                Question::MULTIPLE_CHOICE,
                Question::TRUE_FALSE,
            ])],
            'difficulty_balance' => ['required', Rule::in([
                '70% easy, 20% medium, 10% hard',
                '50% easy, 35% medium, 15% hard',
                '30% easy, 45% medium, 25% hard',
            ])],
        ]);

        try {
            $generation = $generator->generate($request->user(), $data);
        } catch (RuntimeException $exception) {
            return back()
                ->withInput()
                ->withErrors(['openai' => $exception->getMessage()]);
        }

        return redirect()
            ->route('insightlab.ai-test-generator.show', $generation)
            ->with('status', 'AI test draft holatda yaratildi.');
    }

    public function show(AiTestGeneration $generation): View
    {
        $generation->load(['teacher', 'test.questions.answers']);

        return view('insightlab.ai-test-generator.show', [
            'generation' => $generation,
            'questionTypes' => $this->questionTypes(),
        ]);
    }

    public function updateQuestion(Request $request, AiTestGeneration $generation, Question $question): RedirectResponse
    {
        $this->ensureGenerationQuestion($generation, $question);

        $data = $request->validate([
            'question_text' => ['required', 'string'],
            'difficulty' => ['required', Rule::in(['easy', 'medium', 'hard'])],
            'explanation' => ['nullable', 'string'],
            'quality_score' => ['nullable', 'integer', 'min:1', 'max:100'],
            'bloom_taxonomy' => ['nullable', Rule::in(['remember', 'understand', 'apply', 'analyze'])],
            'points' => ['required', 'numeric', 'min:0.01', 'max:100'],
            'answers' => ['required', 'array', 'min:1'],
            'answers.*' => ['required', 'string'],
            'correct' => ['required', 'array', 'min:1'],
        ]);

        $question->update([
            'question_text' => $data['question_text'],
            'difficulty' => $data['difficulty'],
            'explanation' => $data['explanation'] ?? null,
            'quality_score' => $data['quality_score'] ?? null,
            'bloom_taxonomy' => $data['bloom_taxonomy'] ?? null,
            'points' => $data['points'],
        ]);

        $question->answers()->delete();

        foreach ($data['answers'] as $index => $answerText) {
            $question->answers()->create([
                'answer_text' => $answerText,
                'is_correct' => in_array((string) $index, $data['correct'], true),
                'position' => (int) $index + 1,
            ]);
        }

        $this->markReviewed($generation);

        return back()->with('status', 'Savol yangilandi.');
    }

    public function regenerateQuestion(
        AiTestGeneration $generation,
        Question $question,
        AiTestGeneratorService $generator,
    ): RedirectResponse {
        $this->ensureGenerationQuestion($generation, $question);

        try {
            $generator->regenerateQuestion($generation, $question);
        } catch (RuntimeException $exception) {
            return back()->withErrors(['openai' => $exception->getMessage()]);
        }

        return back()->with('status', 'Savol qayta generatsiya qilindi.');
    }

    public function deleteQuestion(AiTestGeneration $generation, Question $question): RedirectResponse
    {
        $this->ensureGenerationQuestion($generation, $question);

        $test = $generation->test;
        $question->delete();

        $test?->questions()
            ->orderBy('position')
            ->get()
            ->each(fn (Question $item, int $index) => $item->update(['position' => $index + 1]));

        $test?->update([
            'total_score' => $test->questions()->sum('points'),
        ]);

        $this->markReviewed($generation);

        return back()->with('status', 'Savol o\'chirildi.');
    }

    public function approve(AiTestGeneration $generation, AiTestGeneratorService $generator): RedirectResponse
    {
        abort_unless($generation->test && $generation->test->questions()->exists(), 422);

        $generator->approve($generation);

        return redirect()
            ->route('insightlab.tests.index')
            ->with('status', 'AI test approve qilindi va studentlarga ochildi.');
    }

    private function ensureGenerationQuestion(AiTestGeneration $generation, Question $question): void
    {
        abort_unless($generation->test_id === $question->test_id, 404);
    }

    private function markReviewed(AiTestGeneration $generation): void
    {
        $generation->test?->update([
            'status' => 'reviewed',
            'total_score' => $generation->test->questions()->sum('points'),
        ]);

        $generation->update([
            'status' => AiTestGeneration::STATUS_REVIEWED,
        ]);
    }

    /**
     * @return array<string, string>
     */
    private function questionTypes(): array
    {
        return [
            Question::SINGLE_CHOICE => 'Single choice',
            Question::MULTIPLE_CHOICE => 'Multiple choice',
            Question::TRUE_FALSE => 'True/False',
        ];
    }
}
