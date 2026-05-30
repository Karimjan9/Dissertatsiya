<?php

namespace App\Http\Controllers\EduLab;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseModule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ModuleController extends Controller
{
    public function create(Course $course): View
    {
        return view('edulab.teacher.modules.create', [
            'course' => $course,
            'module' => new CourseModule(),
        ]);
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        $course->modules()->create($this->validatedModule($request, $course));

        return redirect()
            ->route('edulab.teacher.courses.show', $course)
            ->with('status', 'Modul qo\'shildi.');
    }

    public function edit(Course $course, CourseModule $module): View
    {
        return view('edulab.teacher.modules.edit', [
            'course' => $course,
            'module' => $module,
        ]);
    }

    public function update(Request $request, Course $course, CourseModule $module): RedirectResponse
    {
        $module->update($this->validatedModule($request, $course));

        return redirect()
            ->route('edulab.teacher.courses.show', $course)
            ->with('status', 'Modul yangilandi.');
    }

    public function destroy(Course $course, CourseModule $module): RedirectResponse
    {
        $module->delete();

        return redirect()
            ->route('edulab.teacher.courses.show', $course)
            ->with('status', 'Modul o\'chirildi.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedModule(Request $request, Course $course): array
    {
        $nextOrder = $course->modules()->max('order_number') + 1;

        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'order_number' => ['nullable', 'integer', 'min:1'],
            'status' => ['required', 'string', 'in:active,inactive'],
        ]) + ['order_number' => $request->integer('order_number') ?: $nextOrder];
    }
}
