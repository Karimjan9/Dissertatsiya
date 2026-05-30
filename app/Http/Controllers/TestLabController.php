<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\TestLabTest;
use App\Services\TestLabGraderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class TestLabController extends Controller
{
    public function studentTests(): View
    {
        return view('testlab.student.tests', [
            'tests' => TestLabTest::query()
                ->where('is_active', true)
                ->withCount('questions')
                ->latest()
                ->paginate(15),
        ]);
    }

    public function showStudentTest(string $test_id): View
    {
        $test = TestLabTest::query()
            ->where('is_active', true)
            ->with('questions.answers')
            ->findOrFail($test_id);

        return view('testlab.student.show', [
            'test' => $test,
        ]);
    }

    public function submitStudentTest(Request $request, string $test_id, TestLabGraderService $grader): RedirectResponse
    {
        $test = TestLabTest::query()
            ->where('is_active', true)
            ->findOrFail($test_id);

        try {
            $attempt = $grader->grade(
                $request->user(),
                $test,
                $request->input('answers', []),
            );
        } catch (RuntimeException $exception) {
            return back()
                ->withInput()
                ->withErrors(['test' => $exception->getMessage()]);
        }

        return redirect()
            ->route('student.test-results')
            ->with('status', "Test yakunlandi: {$attempt->score}/{$attempt->max_score} ball.");
    }

    public function studentResults(Request $request): View
    {
        return view('testlab.student.results', [
            'attempts' => $request->user()
                ->testAttempts()
                ->with('test')
                ->latest('submitted_at')
                ->paginate(15),
        ]);
    }

    public function teacherTests(): View
    {
        return view('testlab.teacher.tests', [
            'tests' => TestLabTest::query()
                ->withCount('questions')
                ->latest()
                ->paginate(15),
        ]);
    }

    public function storeTeacherTest(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'topic' => ['nullable', 'string', 'max:120'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:300'],
            'retry_allowed' => ['nullable', 'boolean'],
        ]);

        TestLabTest::query()->create([
            ...$data,
            'duration' => $data['duration_minutes'],
            'retry_allowed' => $request->boolean('retry_allowed'),
            'is_active' => true,
        ]);

        return back()->with('status', 'Test yaratildi.');
    }

    public function createQuestion(): View
    {
        return view('testlab.teacher.question-create', [
            'tests' => TestLabTest::query()
                ->where('is_active', true)
                ->orderBy('title')
                ->get(),
            'types' => [
                Question::SINGLE_CHOICE => 'Single choice',
                Question::MULTIPLE_CHOICE => 'Multiple choice',
                Question::TRUE_FALSE => 'True/False',
                Question::FILL_BLANK => 'Fill in the blank',
                Question::CODE_OUTPUT => 'Code output prediction',
                Question::CODE_ERROR => 'Code error finding',
            ],
        ]);
    }

    public function storeQuestion(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'test_id' => ['required', 'integer', 'exists:tests,id'],
            'type' => ['required', 'string', Rule::in([
                Question::SINGLE_CHOICE,
                Question::MULTIPLE_CHOICE,
                Question::TRUE_FALSE,
                Question::FILL_BLANK,
                Question::CODE_OUTPUT,
                Question::CODE_ERROR,
            ])],
            'topic' => ['nullable', 'string', 'max:120'],
            'question_text' => ['required', 'string'],
            'code_snippet' => ['nullable', 'string'],
            'points' => ['required', 'numeric', 'min:0.01', 'max:100'],
            'answers' => ['required', 'array', 'min:1'],
            'answers.*' => ['nullable', 'string'],
            'correct' => ['required', 'array', 'min:1'],
        ]);

        $test = TestLabTest::query()->findOrFail($data['test_id']);
        $position = $test->questions()->count() + 1;

        $question = $test->questions()->create([
            'type' => $data['type'],
            'topic' => $data['topic'] ?? $test->topic,
            'question_text' => $data['question_text'],
            'code_snippet' => $data['code_snippet'] ?? null,
            'points' => $data['points'],
            'position' => $position,
        ]);

        foreach ($data['answers'] as $index => $answerText) {
            if ($answerText === null || trim($answerText) === '') {
                continue;
            }

            $question->answers()->create([
                'answer_text' => $answerText,
                'is_correct' => in_array((string) $index, $data['correct'], true),
                'position' => (int) $index + 1,
            ]);
        }

        $test->update([
            'total_score' => $test->questions()->sum('points'),
        ]);

        return back()->with('status', "Savol qo'shildi.");
    }
}
