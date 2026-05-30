<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardRedirectController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasRole(Role::SUPER_ADMIN)) {
            return redirect()->route('methodist.dashboard');
        }

        if ($user->hasRole(Role::ADMINISTRATOR)) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->hasRole(Role::TEACHER)) {
            return redirect()->route('teacher.dashboard');
        }

        return redirect()->route('student.dashboard');
    }
}
