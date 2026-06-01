<?php

use App\Http\Controllers\AdminLabController;
use App\Http\Controllers\CodeLabController;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\EduLabController;
use App\Http\Controllers\EduLab\CourseController as EduLabCourseController;
use App\Http\Controllers\EduLab\DashboardController as EduLabDashboardController;
use App\Http\Controllers\EduLab\LessonController as EduLabLessonController;
use App\Http\Controllers\EduLab\ModuleController as EduLabModuleController;
use App\Http\Controllers\InsightLab\AiTestGeneratorController;
use App\Http\Controllers\InsightLabController;
use App\Http\Controllers\JudgeLabController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TestLabController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', DashboardRedirectController::class)
    ->middleware(['auth', 'verified', 'active'])
    ->name('dashboard');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified', 'active'])->group(function () {
    Route::prefix('codelab')
        ->name('codelab.')
        ->group(function () {
            Route::get('/tasks', [CodeLabController::class, 'tasks'])->name('tasks.index');
            Route::middleware('role:teacher,super_admin')->group(function () {
                Route::get('/tasks/create', [JudgeLabController::class, 'createTask'])->name('tasks.create');
                Route::post('/tasks', [JudgeLabController::class, 'storeTask'])->name('tasks.store');
            });
            Route::get('/tasks/{task}', [CodeLabController::class, 'showTask'])->name('tasks.show');
            Route::get('/editor/{task}', [CodeLabController::class, 'taskEditor'])->name('editor');
            Route::post('/tasks/{task}/submit', [CodeLabController::class, 'submitTask'])->name('tasks.submit');
            Route::post('/save', [CodeLabController::class, 'save'])->name('save');
            Route::post('/run', [CodeLabController::class, 'run'])->name('run');
            Route::get('/submissions', [CodeLabController::class, 'submissions'])->name('submissions.index');
            Route::get('/leaderboard', [CodeLabController::class, 'leaderboard'])->name('leaderboard');
            Route::get('/topics', [CodeLabController::class, 'topics'])->name('topics');
        });

    Route::prefix('edulab')
        ->name('edulab.')
        ->group(function () {
            Route::get('/', [EduLabDashboardController::class, 'redirect'])->name('dashboard');
            Route::get('/student/dashboard', [EduLabDashboardController::class, 'student'])->name('student.dashboard');
            Route::get('/courses', [EduLabCourseController::class, 'studentIndex'])->name('student.courses.index');
            Route::get('/courses/{course}', [EduLabCourseController::class, 'studentShow'])->name('student.courses.show');
            Route::post('/courses/{course}/enroll', [EduLabCourseController::class, 'enroll'])->name('student.courses.enroll');
            Route::get('/lessons/{lesson}', [EduLabLessonController::class, 'studentShow'])->name('student.lessons.show');
            Route::post('/lessons/{lesson}/complete', [EduLabLessonController::class, 'complete'])->name('student.lessons.complete');
            Route::get('/progress', [EduLabCourseController::class, 'progress'])->name('progress');
            Route::get('/analytics', [EduLabCourseController::class, 'analytics'])->name('analytics');

            Route::middleware('role:teacher,super_admin')->group(function () {
                Route::get('/teacher/dashboard', [EduLabDashboardController::class, 'teacher'])->name('teacher.dashboard');
                Route::get('/teacher/courses', [EduLabCourseController::class, 'teacherIndex'])->name('teacher.courses.index');
                Route::get('/teacher/courses/create', [EduLabCourseController::class, 'create'])->name('teacher.courses.create');
                Route::post('/teacher/courses', [EduLabCourseController::class, 'store'])->name('teacher.courses.store');
                Route::get('/teacher/courses/{course}', [EduLabCourseController::class, 'show'])->name('teacher.courses.show');
                Route::get('/teacher/courses/{course}/edit', [EduLabCourseController::class, 'edit'])->name('teacher.courses.edit');
                Route::put('/teacher/courses/{course}', [EduLabCourseController::class, 'update'])->name('teacher.courses.update');
                Route::delete('/teacher/courses/{course}', [EduLabCourseController::class, 'destroy'])->name('teacher.courses.destroy');
                Route::get('/teacher/courses/{course}/enrollment', [EduLabCourseController::class, 'enrollment'])->name('teacher.courses.enrollment');
                Route::post('/teacher/courses/{course}/enrollment/students', [EduLabCourseController::class, 'enrollStudents'])->name('teacher.courses.enrollment.students');
                Route::post('/teacher/courses/{course}/enrollment/group', [EduLabCourseController::class, 'enrollGroup'])->name('teacher.courses.enrollment.group');
                Route::get('/courses/{course}/modules', [EduLabCourseController::class, 'show'])->name('teacher.modules.index');
                Route::get('/courses/{course}/modules/create', [EduLabModuleController::class, 'create'])->name('teacher.modules.create');
                Route::post('/courses/{course}/modules', [EduLabModuleController::class, 'store'])->name('teacher.modules.store');
                Route::get('/courses/{course}/modules/{module}/edit', [EduLabModuleController::class, 'edit'])->name('teacher.modules.edit');
                Route::put('/courses/{course}/modules/{module}', [EduLabModuleController::class, 'update'])->name('teacher.modules.update');
                Route::delete('/courses/{course}/modules/{module}', [EduLabModuleController::class, 'destroy'])->name('teacher.modules.destroy');
                Route::get('/courses/{course}/lessons/create', [EduLabLessonController::class, 'create'])->name('teacher.lessons.create');
                Route::post('/courses/{course}/lessons', [EduLabLessonController::class, 'store'])->name('teacher.lessons.store');
                Route::get('/courses/{course}/lessons/{lesson}/edit', [EduLabLessonController::class, 'edit'])->name('teacher.lessons.edit');
                Route::put('/courses/{course}/lessons/{lesson}', [EduLabLessonController::class, 'update'])->name('teacher.lessons.update');
                Route::delete('/courses/{course}/lessons/{lesson}', [EduLabLessonController::class, 'destroy'])->name('teacher.lessons.destroy');
            });
        });

    Route::prefix('learnlab')
        ->name('learnlab.')
        ->middleware('role:student')
        ->group(function () {
            Route::redirect('/', '/learnlab/dashboard')->name('home');
            Route::get('/dashboard', [EduLabDashboardController::class, 'student'])->name('dashboard');
            Route::get('/courses', [EduLabCourseController::class, 'studentIndex'])->name('courses.index');
            Route::get('/courses/{course}', [EduLabCourseController::class, 'studentShow'])->name('courses.show');
            Route::post('/courses/{course}/enroll', [EduLabCourseController::class, 'enroll'])->name('courses.enroll');
            Route::get('/lesson/{lesson}', [EduLabLessonController::class, 'studentShow'])->name('lessons.show');
            Route::post('/lesson/{lesson}/complete', [EduLabLessonController::class, 'complete'])->name('lessons.complete');
            Route::get('/tasks', [CodeLabController::class, 'tasks'])->name('tasks.index');
            Route::get('/practice/{task}', [CodeLabController::class, 'taskEditor'])->name('practice.show');
            Route::post('/practice/{task}/submit', [CodeLabController::class, 'submitTask'])->name('practice.submit');
            Route::post('/save', [CodeLabController::class, 'save'])->name('save');
            Route::post('/run', [CodeLabController::class, 'run'])->name('run');
            Route::get('/submissions', [CodeLabController::class, 'submissions'])->name('submissions.index');
            Route::get('/leaderboard', [CodeLabController::class, 'leaderboard'])->name('leaderboard');
            Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
        });

    Route::prefix('insightlab')
        ->name('insightlab.')
        ->middleware('role:administrator,admin,teacher,super_admin')
        ->group(function () {
            Route::redirect('/', '/insightlab/dashboard')->name('home');
            Route::get('/dashboard', [InsightLabController::class, 'dashboard'])->name('dashboard');
            Route::get('/ai-test-generator', [AiTestGeneratorController::class, 'index'])->name('ai-test-generator.index');
            Route::post('/ai-test-generator', [AiTestGeneratorController::class, 'store'])->name('ai-test-generator.store');
            Route::get('/ai-test-generator/{generation}', [AiTestGeneratorController::class, 'show'])->name('ai-test-generator.show');
            Route::patch('/ai-test-generator/{generation}/questions/{question}', [AiTestGeneratorController::class, 'updateQuestion'])->name('ai-test-generator.questions.update');
            Route::post('/ai-test-generator/{generation}/questions/{question}/regenerate', [AiTestGeneratorController::class, 'regenerateQuestion'])->name('ai-test-generator.questions.regenerate');
            Route::delete('/ai-test-generator/{generation}/questions/{question}', [AiTestGeneratorController::class, 'deleteQuestion'])->name('ai-test-generator.questions.destroy');
            Route::post('/ai-test-generator/{generation}/approve', [AiTestGeneratorController::class, 'approve'])->name('ai-test-generator.approve');
            Route::get('/tests', [InsightLabController::class, 'tests'])->name('tests.index');
            Route::post('/tests', [TestLabController::class, 'storeTeacherTest'])->name('tests.store');
            Route::get('/question-bank', [InsightLabController::class, 'questionBank'])->name('question-bank');
            Route::post('/question-bank', [TestLabController::class, 'storeQuestion'])->name('questions.store');
            Route::get('/student-analytics', [InsightLabController::class, 'studentAnalytics'])->name('student-analytics');
            Route::get('/group-analytics', [InsightLabController::class, 'groupAnalytics'])->name('group-analytics');
            Route::get('/predictions', [InsightLabController::class, 'predictions'])->name('predictions');
        });

    Route::prefix('admin')
        ->name('admin.')
        ->middleware('admin')
        ->group(function () {
            Route::get('/dashboard', [AdminLabController::class, 'dashboard'])->name('dashboard');
            Route::get('/users', [AdminLabController::class, 'users'])->name('users.index');
            Route::get('/users/create', [AdminLabController::class, 'createUser'])->name('users.create');
            Route::get('/users/risk', [AdminLabController::class, 'riskUsers'])->name('users.risk');
            Route::get('/users/audit', [AdminLabController::class, 'auditUsers'])->name('users.audit');
            Route::post('/users/bulk-message', [AdminLabController::class, 'bulkMessageUsers'])->name('users.bulk-message');
            Route::post('/users/bulk-assign-group', [AdminLabController::class, 'bulkAssignGroup'])->name('users.bulk-assign-group');
            Route::post('/users/recalculate-risk', [AdminLabController::class, 'recalculateUserRisks'])->name('users.recalculate-risk');
            Route::post('/users', [AdminLabController::class, 'storeUser'])->name('users.store');
            Route::get('/users/{user}', [AdminLabController::class, 'showUser'])->name('users.show');
            Route::post('/users/{user}/block', [AdminLabController::class, 'blockUser'])->name('users.block');
            Route::post('/users/{user}/unblock', [AdminLabController::class, 'unblockUser'])->name('users.unblock');
            Route::post('/users/{user}/restore', [AdminLabController::class, 'restoreUser'])->name('users.restore');
            Route::get('/users/{user}/edit', [AdminLabController::class, 'editUser'])->name('users.edit');
            Route::put('/users/{user}', [AdminLabController::class, 'updateUser'])->name('users.update');
            Route::delete('/users/{user}', [AdminLabController::class, 'destroyUser'])->name('users.destroy');
            Route::get('/teachers', [AdminLabController::class, 'teachers'])->name('teachers.index');
            Route::get('/teachers/intelligence', [AdminLabController::class, 'teacherIntelligence'])->name('teachers.intelligence');
            Route::get('/teachers/intervention', [AdminLabController::class, 'teacherIntervention'])->name('teachers.intervention');
            Route::get('/students', [AdminLabController::class, 'students'])->name('students.index');
            Route::get('/students/{user}', [AdminLabController::class, 'showUser'])->name('students.show');
            Route::get('/groups', [AdminLabController::class, 'groups'])->name('groups.index');
            Route::get('/groups/create', [AdminLabController::class, 'createGroup'])->name('groups.create');
            Route::post('/groups', [AdminLabController::class, 'storeGroup'])->name('groups.store');
            Route::get('/groups/{group}/edit', [AdminLabController::class, 'editGroup'])->name('groups.edit');
            Route::put('/groups/{group}', [AdminLabController::class, 'updateGroup'])->name('groups.update');
            Route::delete('/groups/{group}', [AdminLabController::class, 'destroyGroup'])->name('groups.destroy');
            Route::get('/courses', [AdminLabController::class, 'courses'])->name('courses.index');
            Route::get('/courses/create', [AdminLabController::class, 'createCourse'])->name('courses.create');
            Route::post('/courses', [AdminLabController::class, 'storeCourse'])->name('courses.store');
            Route::get('/courses/{course}/edit', [AdminLabController::class, 'editCourse'])->name('courses.edit');
            Route::put('/courses/{course}', [AdminLabController::class, 'updateCourse'])->name('courses.update');
            Route::delete('/courses/{course}', [AdminLabController::class, 'destroyCourse'])->name('courses.destroy');
            Route::get('/settings', [AdminLabController::class, 'settings'])->name('settings.index');
            Route::get('/roles', [AdminLabController::class, 'roles'])->name('roles.index');
            Route::get('/reports', [AdminLabController::class, 'reports'])->name('reports.index');
        });

    Route::prefix('CoreLab')
        ->name('corelab.')
        ->middleware('role:administrator,admin,teacher,super_admin')
        ->group(function () {
            Route::get('/dashboard', [AdminLabController::class, 'dashboard'])->name('dashboard');
            Route::get('/users', [AdminLabController::class, 'users'])->name('users.index');
            Route::get('/groups', [AdminLabController::class, 'groups'])->name('groups.index');
            Route::get('/courses', [AdminLabController::class, 'courses'])->name('courses.index');
            Route::get('/tasks', [AdminLabController::class, 'coreTasks'])->name('tasks.index');
            Route::get('/submissions', [AdminLabController::class, 'coreSubmissions'])->name('submissions.index');
            Route::get('/ai-settings', [AdminLabController::class, 'aiSettings'])->name('ai-settings');
            Route::get('/risk-monitor', [AdminLabController::class, 'riskUsers'])->name('risk-monitor');
            Route::get('/analytics', [AdminLabController::class, 'reports'])->name('analytics');
        });

    Route::prefix('student')
        ->name('student.')
        ->middleware('role:student')
        ->group(function () {
            Route::get('/dashboard', [EduLabController::class, 'studentDashboard'])->name('dashboard');
            Route::get('/courses', [EduLabController::class, 'studentCourses'])->name('courses.index');
            Route::get('/courses/{course}', [EduLabController::class, 'studentCourse'])->name('courses.show');
            Route::get('/lessons/{lesson}', [EduLabController::class, 'studentLesson'])->name('lessons.show');
            Route::get('/code-lab', [CodeLabController::class, 'codeLab'])->name('code-lab');
            Route::get('/tasks', [CodeLabController::class, 'tasks'])->name('tasks.index');
            Route::get('/tasks/{task_id}/solve', [CodeLabController::class, 'solveTask'])
                ->whereNumber('task_id')
                ->name('tasks.solve');
            Route::post('/tasks/{task_id}/submit', [CodeLabController::class, 'submitTask'])
                ->whereNumber('task_id')
                ->name('tasks.submit');
            Route::get('/submissions', [CodeLabController::class, 'submissions'])->name('submissions.index');
            Route::get('/tests', [TestLabController::class, 'studentTests'])->name('tests.index');
            Route::get('/tests/{test_id}', [TestLabController::class, 'showStudentTest'])
                ->whereNumber('test_id')
                ->name('tests.show');
            Route::post('/tests/{test_id}', [TestLabController::class, 'submitStudentTest'])
                ->whereNumber('test_id')
                ->name('tests.submit');
            Route::get('/test-results', [TestLabController::class, 'studentResults'])->name('test-results');
            Route::get('/results', [EduLabController::class, 'studentResults'])->name('results');
            Route::get('/progress', [EduLabController::class, 'studentProgress'])->name('progress');
            Route::get('/rating', [EduLabController::class, 'studentRating'])->name('rating');
            Route::get('/codelab/{lesson?}', [CodeLabController::class, 'editor'])->name('codelab');
            Route::post('/codelab/save', [CodeLabController::class, 'save'])->name('codelab.save');
            Route::post('/codelab/run', [CodeLabController::class, 'run'])->name('codelab.run');
        });

    Route::prefix('teacher')
        ->name('teacher.')
        ->middleware('role:teacher,super_admin')
        ->group(function () {
            Route::get('/dashboard', [EduLabDashboardController::class, 'teacher'])->name('dashboard');
            Route::get('/courses', [EduLabController::class, 'teacherCourses'])->name('courses.index');
            Route::get('/lessons', [EduLabController::class, 'teacherLessons'])->name('lessons.index');
            Route::get('/lessons/create', [EduLabController::class, 'createLesson'])->name('lessons.create');
            Route::get('/lessons/{lesson}/edit', [EduLabController::class, 'editLesson'])->name('lessons.edit');
            Route::get('/codelab/{lesson?}', [CodeLabController::class, 'editor'])->name('codelab');
            Route::post('/codelab/save', [CodeLabController::class, 'save'])->name('codelab.save');
            Route::post('/codelab/run', [CodeLabController::class, 'run'])->name('codelab.run');
            Route::get('/judge-lab/tasks', [JudgeLabController::class, 'tasks'])->name('judgelab.tasks.index');
            Route::get('/tasks', [JudgeLabController::class, 'tasks'])->name('tasks.index');
            Route::get('/judge-lab/tasks/create', [JudgeLabController::class, 'createTask'])->name('judgelab.tasks.create');
            Route::get('/tasks/create', [JudgeLabController::class, 'createTask'])->name('tasks.create');
            Route::post('/judge-lab/tasks', [JudgeLabController::class, 'storeTask'])->name('judgelab.tasks.store');
            Route::post('/tasks', [JudgeLabController::class, 'storeTask'])->name('tasks.store');
            Route::get('/test-cases', [JudgeLabController::class, 'tasks'])->name('test-cases.index');
            Route::get('/judge-lab/tasks/{task}/test-cases/create', [JudgeLabController::class, 'createTestCase'])->name('judgelab.tasks.test-cases.create');
            Route::post('/judge-lab/tasks/{task}/test-cases', [JudgeLabController::class, 'storeTestCase'])->name('judgelab.tasks.test-cases.store');
            Route::get('/tests', [TestLabController::class, 'teacherTests'])->name('tests.index');
            Route::post('/tests', [TestLabController::class, 'storeTeacherTest'])->name('tests.store');
            Route::get('/questions/create', [TestLabController::class, 'createQuestion'])->name('questions.create');
            Route::post('/questions', [TestLabController::class, 'storeQuestion'])->name('questions.store');
            Route::get('/groups', [EduLabController::class, 'teacherGroups'])->name('groups.index');
            Route::get('/students', [EduLabController::class, 'teacherStudents'])->name('students.index');
            Route::get('/analytics', [EduLabController::class, 'teacherAnalytics'])->name('analytics.index');
            Route::get('/reports', [EduLabController::class, 'teacherReports'])->name('reports.index');
        });

    Route::prefix('methodist')
        ->name('methodist.')
        ->middleware('role:super_admin')
        ->group(function () {
            Route::get('/dashboard', [EduLabController::class, 'methodistDashboard'])->name('dashboard');
        });
});

require __DIR__.'/auth.php';
