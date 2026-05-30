<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class JudgeLabController extends Controller
{
    public function tasks(): View
    {
        return view('judgelab.tasks.index', [
            'tasks' => Task::query()
                ->with(['course', 'lesson'])
                ->withCount('testCases')
                ->latest()
                ->paginate(15),
        ]);
    }

    public function createTask(): View
    {
        return view('judgelab.tasks.create', [
            'courses' => Course::query()->with('lessons')->orderBy('title')->get(),
            'lessons' => Lesson::query()->with('course')->orderBy('title')->get(),
        ]);
    }

    public function storeTask(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'course_id' => ['nullable', 'integer', 'exists:courses,id'],
            'lesson_id' => ['nullable', 'integer', 'exists:lessons,id'],
            'statement' => ['required', 'string'],
            'input_format' => ['nullable', 'string'],
            'output_format' => ['nullable', 'string'],
            'sample_input' => ['nullable', 'string'],
            'sample_output' => ['nullable', 'string'],
            'constraints' => ['nullable', 'string'],
            'difficulty' => ['required', 'string', 'max:40'],
            'topic' => ['nullable', 'string', 'max:120'],
            'time_limit_ms' => ['required', 'integer', 'min:500', 'max:30000'],
            'memory_limit_kb' => ['required', 'integer', 'min:16000', 'max:1048576'],
        ]);

        $data['description'] = $data['statement'];
        if (! empty($data['lesson_id']) && empty($data['course_id'])) {
            $data['course_id'] = Lesson::query()->find($data['lesson_id'])?->course_id;
        }

        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['time_limit'] = $data['time_limit_ms'];
        $data['memory_limit'] = $data['memory_limit_kb'];
        $data['is_active'] = true;

        $task = Task::query()->create($data);

        return redirect()
            ->route($request->routeIs('codelab.*') ? 'teacher.judgelab.tasks.test-cases.create' : 'teacher.judgelab.tasks.test-cases.create', $task)
            ->with('status', "Masala yaratildi. Endi test case qo'shing.");
    }

    public function createTestCase(Task $task): View
    {
        $task->load('testCases');

        return view('judgelab.test-cases.create', [
            'task' => $task,
        ]);
    }

    public function storeTestCase(Request $request, Task $task): RedirectResponse
    {
        $data = $request->validate([
            'input_data' => ['required', 'string'],
            'expected_output' => ['required', 'string'],
            'is_hidden' => ['nullable', 'boolean'],
            'score' => ['required', 'numeric', 'min:0', 'max:1000'],
        ]);

        $task->testCases()->create([
            ...$data,
            'is_hidden' => $request->boolean('is_hidden'),
        ]);

        return back()->with('status', "Test case qo'shildi.");
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'task';
        $slug = $base;
        $index = 2;

        while (Task::query()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$index}";
            $index++;
        }

        return $slug;
    }
}
