<?php

namespace App\Http\Controllers;

use App\Domain\Insight\AnalyticsService;
use App\Models\Question;
use App\Models\StudentTestAttempt;
use App\Models\TestLabTest;
use Illuminate\View\View;

class InsightLabController extends Controller
{
    public function dashboard(AnalyticsService $analytics): View
    {
        return view('insightlab.dashboard', $analytics->dashboard());
    }

    public function tests(): View
    {
        return view('insightlab.tests', [
            'tests' => TestLabTest::query()
                ->withCount(['questions', 'attempts'])
                ->latest()
                ->paginate(15),
        ]);
    }

    public function questionBank(): View
    {
        return view('insightlab.question-bank', [
            'questions' => Question::query()
                ->with('test')
                ->latest()
                ->paginate(20),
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

    public function studentAnalytics(AnalyticsService $analytics): View
    {
        return view('insightlab.student-analytics', $analytics->studentAnalytics() + [
            'attempts' => StudentTestAttempt::query()
                ->with(['user', 'test'])
                ->latest('submitted_at')
                ->take(30)
                ->get(),
        ]);
    }

    public function groupAnalytics(AnalyticsService $analytics): View
    {
        return view('insightlab.group-analytics', $analytics->groupAnalytics());
    }

    public function predictions(AnalyticsService $analytics): View
    {
        return view('insightlab.predictions', $analytics->predictions());
    }
}
