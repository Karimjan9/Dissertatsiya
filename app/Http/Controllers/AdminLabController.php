<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\AiTestGeneration;
use App\Models\Group;
use App\Models\Submission;
use App\Models\Task;
use App\Models\User;
use App\Services\AdminLab\AdminLabService;
use App\Services\TeacherWorkloadService;
use App\Services\UserActivityService;
use App\Services\UserRiskService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminLabController extends Controller
{
    public function __construct(
        private readonly AdminLabService $adminLab,
    ) {}

    public function dashboard(): View
    {
        return $this->adminLab->dashboard();
    }

    public function users(): View
    {
        return $this->adminLab->users();
    }

    public function riskUsers(UserRiskService $riskService): View
    {
        return $this->adminLab->riskUsers($riskService);
    }

    public function auditUsers(): View
    {
        return $this->adminLab->auditUsers();
    }

    public function createUser(): View
    {
        return $this->adminLab->createUser();
    }

    public function storeUser(Request $request, UserActivityService $activityService, UserRiskService $riskService): RedirectResponse
    {
        return $this->adminLab->storeUser($request, $activityService, $riskService);
    }

    public function showUser(User $user, UserRiskService $riskService): View
    {
        return $this->adminLab->showUser($user, $riskService);
    }

    public function editUser(User $user): View
    {
        return $this->adminLab->editUser($user);
    }

    public function updateUser(Request $request, User $user, UserActivityService $activityService, UserRiskService $riskService): RedirectResponse
    {
        return $this->adminLab->updateUser($request, $user, $activityService, $riskService);
    }

    public function destroyUser(Request $request, User $user, UserActivityService $activityService): RedirectResponse
    {
        return $this->adminLab->destroyUser($request, $user, $activityService);
    }

    public function blockUser(Request $request, User $user, UserActivityService $activityService, UserRiskService $riskService): RedirectResponse
    {
        return $this->adminLab->blockUser($request, $user, $activityService, $riskService);
    }

    public function unblockUser(Request $request, User $user, UserActivityService $activityService, UserRiskService $riskService): RedirectResponse
    {
        return $this->adminLab->unblockUser($request, $user, $activityService, $riskService);
    }

    public function restoreUser(Request $request, string $user, UserActivityService $activityService): RedirectResponse
    {
        return $this->adminLab->restoreUser($request, $user, $activityService);
    }

    public function bulkMessageUsers(Request $request, UserActivityService $activityService): RedirectResponse
    {
        return $this->adminLab->bulkMessageUsers($request, $activityService);
    }

    public function bulkAssignGroup(Request $request, UserActivityService $activityService): RedirectResponse
    {
        return $this->adminLab->bulkAssignGroup($request, $activityService);
    }

    public function recalculateUserRisks(UserRiskService $riskService): RedirectResponse
    {
        return $this->adminLab->recalculateUserRisks($riskService);
    }

    public function teachers(TeacherWorkloadService $workloadService): View
    {
        return $this->adminLab->teachers($workloadService);
    }

    public function teacherIntelligence(TeacherWorkloadService $workloadService): View
    {
        return $this->adminLab->teacherIntelligence($workloadService);
    }

    public function teacherIntervention(TeacherWorkloadService $workloadService): View
    {
        return $this->adminLab->teacherIntervention($workloadService);
    }

    public function students(UserRiskService $riskService): View
    {
        return $this->adminLab->students($riskService);
    }

    public function groups(): View
    {
        return $this->adminLab->groups();
    }

    public function createGroup(): View
    {
        return $this->adminLab->createGroup();
    }

    public function storeGroup(Request $request): RedirectResponse
    {
        return $this->adminLab->storeGroup($request);
    }

    public function editGroup(Group $group): View
    {
        return $this->adminLab->editGroup($group);
    }

    public function updateGroup(Request $request, Group $group): RedirectResponse
    {
        return $this->adminLab->updateGroup($request, $group);
    }

    public function destroyGroup(Group $group): RedirectResponse
    {
        return $this->adminLab->destroyGroup($group);
    }

    public function courses(): View
    {
        return $this->adminLab->courses();
    }

    public function createCourse(): View
    {
        return $this->adminLab->createCourse();
    }

    public function storeCourse(Request $request): RedirectResponse
    {
        return $this->adminLab->storeCourse($request);
    }

    public function editCourse(Course $course): View
    {
        return $this->adminLab->editCourse($course);
    }

    public function updateCourse(Request $request, Course $course): RedirectResponse
    {
        return $this->adminLab->updateCourse($request, $course);
    }

    public function destroyCourse(Course $course): RedirectResponse
    {
        return $this->adminLab->destroyCourse($course);
    }

    public function settings(): View
    {
        return $this->adminLab->settings();
    }

    public function roles(): View
    {
        return $this->adminLab->roles();
    }

    public function reports(): View
    {
        return $this->adminLab->reports();
    }

    public function aiSettings(): View
    {
        $logs = AiTestGeneration::query()
            ->with(['teacher', 'test'])
            ->latest()
            ->paginate(15);

        return view('corelab.ai-settings.index', [
            'apiKeyConfigured' => filled(config('services.openai.api_key')),
            'model' => config('services.openai.model'),
            'timeout' => config('services.openai.timeout'),
            'stats' => [
                'generations' => AiTestGeneration::query()->count(),
                'approved' => AiTestGeneration::query()->where('status', AiTestGeneration::STATUS_APPROVED)->count(),
                'rejected' => AiTestGeneration::query()->where('status', AiTestGeneration::STATUS_REJECTED)->count(),
                'tokens' => AiTestGeneration::query()->sum('total_tokens'),
            ],
            'logs' => $logs,
        ]);
    }

    public function coreTasks(): View
    {
        return view('corelab.tasks.index', [
            'tasks' => Task::query()
                ->with(['course', 'lesson'])
                ->withCount('testCases')
                ->latest()
                ->paginate(15),
        ]);
    }

    public function coreSubmissions(): View
    {
        return view('corelab.submissions.index', [
            'submissions' => Submission::query()
                ->with(['user', 'task.lesson.course'])
                ->latest('created_at')
                ->paginate(15),
            'stats' => [
                'total' => Submission::query()->count(),
                'accepted' => Submission::query()->where('status', 'Accepted')->count(),
                'failed' => Submission::query()->whereNotNull('status')->where('status', '!=', 'Accepted')->count(),
                'avg_score' => round((float) Submission::query()->avg('score'), 1),
            ],
        ]);
    }
}

 
