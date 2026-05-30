<?php

namespace App\Http\Controllers\EduLab;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Services\EduLab\StudentDashboardService;
use App\Services\EduLab\TeacherDashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function student(Request $request, StudentDashboardService $dashboard): View
    {
        return view('edulab.student.dashboard', $dashboard->data($request->user()));
    }

    public function teacher(Request $request, TeacherDashboardService $dashboard): View
    {
        return view('edulab.teacher.dashboard', $dashboard->data($request->user()));
    }

    public function methodist(): View
    {
        return view('platform.page', [
            'module' => 'DasturLab',
            'title' => 'Super admin / metodist dashboard',
            'links' => [
                ['label' => 'AdminLab', 'url' => route('admin.dashboard')],
                ['label' => 'EduLab', 'url' => route('edulab.teacher.courses.index')],
            ],
        ]);
    }

    public function redirect(Request $request)
    {
        $user = $request->user();

        if ($user->hasAnyRole([Role::TEACHER, Role::SUPER_ADMIN])) {
            return redirect()->route('edulab.teacher.dashboard');
        }

        return redirect()->route('edulab.student.dashboard');
    }
}
