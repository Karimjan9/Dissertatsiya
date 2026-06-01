<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PlatformStructureTest extends TestCase
{
    use RefreshDatabase;

    public function test_minimal_platform_tables_exist(): void
    {
        $tables = [
            'users',
            'roles',
            'groups',
            'group_user',
            'courses',
            'modules',
            'lessons',
            'lesson_progress',
            'tasks',
            'test_cases',
            'submissions',
            'submission_results',
            'tests',
            'questions',
            'answers',
            'student_test_attempts',
            'student_answers',
            'badges',
            'notifications',
            'analytics_logs',
        ];

        foreach ($tables as $table) {
            $this->assertTrue(Schema::hasTable($table), "Table [{$table}] is missing.");
        }
    }

    public function test_platform_page_map_routes_exist(): void
    {
        $routes = [
            'student.dashboard',
            'student.courses.index',
            'student.courses.show',
            'student.lessons.show',
            'student.tasks.index',
            'student.tasks.solve',
            'student.submissions.index',
            'student.tests.index',
            'student.results',
            'student.progress',
            'student.rating',
            'teacher.dashboard',
            'teacher.courses.index',
            'teacher.lessons.index',
            'teacher.tasks.index',
            'teacher.tasks.create',
            'teacher.test-cases.index',
            'teacher.tests.index',
            'teacher.groups.index',
            'teacher.students.index',
            'teacher.analytics.index',
            'teacher.reports.index',
            'admin.dashboard',
            'admin.users.index',
            'admin.roles.index',
            'admin.groups.index',
            'admin.courses.index',
            'admin.settings.index',
            'admin.reports.index',
            'corelab.dashboard',
            'learnlab.dashboard',
            'insightlab.dashboard',
            'insightlab.tests.index',
            'insightlab.question-bank',
            'insightlab.student-analytics',
            'insightlab.group-analytics',
            'insightlab.predictions',
        ];

        foreach ($routes as $route) {
            $this->assertTrue(Route::has($route), "Route [{$route}] is missing.");
        }
    }
}
