<?php

namespace App\Services\AdminLab;

use App\Models\Course;
use App\Models\Group;
use App\Models\Lesson;
use App\Models\LoginAttempt;
use App\Models\Permission;
use App\Models\PlatformNotification;
use App\Models\Question;
use App\Models\Role;
use App\Models\Submission;
use App\Models\Task;
use App\Models\TeacherWorkload;
use App\Models\User;
use App\Models\UserActivityLog;
use App\Models\UserDevice;
use App\Models\UserRiskScore;
use App\Models\UserStatusHistory;
use App\Services\TeacherWorkloadService;
use App\Services\UserActivityService;
use App\Services\UserRiskService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class AdminLabService
{
    public function dashboard(): View
    {
        $totalUsers = User::query()->count();
        $teacherCount = $this->countUsersByRole(Role::TEACHER);
        $studentCount = $this->countUsersByRole(Role::STUDENT);
        $groupCount = Group::query()->count();
        $courseCount = Course::query()->count();
        $activeUsers = User::query()->where('status', 'active')->count();
        $blockedUsers = User::query()->whereIn('status', ['inactive', 'blocked'])->count();
        $newUsers = User::query()->where('created_at', '>=', now()->subDays(30))->count();

        return view('admin.dashboard', [
            'stats' => [
                [
                    'label' => 'Jami foydalanuvchilar soni',
                    'value' => $totalUsers,
                    'icon' => 'users',
                    'tone' => 'blue',
                    'trend' => '8.5%',
                    'trend_direction' => 'up',
                    'url' => route('admin.users.index'),
                ],
                [
                    'label' => "O'qituvchilar soni",
                    'value' => $teacherCount,
                    'icon' => 'teacher',
                    'tone' => 'violet',
                    'trend' => '5.2%',
                    'trend_direction' => 'up',
                    'url' => route('admin.users.index'),
                ],
                [
                    'label' => 'Talabalar soni',
                    'value' => $studentCount,
                    'icon' => 'student',
                    'tone' => 'teal',
                    'trend' => '9.1%',
                    'trend_direction' => 'up',
                    'url' => route('admin.users.index'),
                ],
                [
                    'label' => 'Guruhlar soni',
                    'value' => $groupCount,
                    'icon' => 'group',
                    'tone' => 'orange',
                    'trend' => '6.7%',
                    'trend_direction' => 'up',
                    'url' => route('admin.groups.index'),
                ],
                [
                    'label' => 'Kurslar soni',
                    'value' => $courseCount,
                    'icon' => 'book',
                    'tone' => 'blue',
                    'trend' => '4.3%',
                    'trend_direction' => 'up',
                    'url' => route('admin.courses.index'),
                ],
                [
                    'label' => 'Faol foydalanuvchilar',
                    'value' => $activeUsers,
                    'icon' => 'user-check',
                    'tone' => 'green',
                    'trend' => '7.8%',
                    'trend_direction' => 'up',
                    'url' => route('admin.users.index'),
                ],
                [
                    'label' => 'Bloklangan foydalanuvchilar',
                    'value' => $blockedUsers,
                    'icon' => 'user-x',
                    'tone' => 'rose',
                    'trend' => '3.4%',
                    'trend_direction' => 'down',
                    'url' => route('admin.users.index'),
                ],
                [
                    'label' => 'Yangi foydalanuvchilar',
                    'value' => $newUsers,
                    'icon' => 'trend-up',
                    'tone' => 'cyan',
                    'trend' => '12.6%',
                    'trend_direction' => 'up',
                    'url' => route('admin.users.index'),
                ],
            ],
            'actions' => [
                ['label' => 'Foydalanuvchi qo\'shish', 'url' => route('admin.users.create')],
                ['label' => 'Guruh yaratish', 'url' => route('admin.groups.create')],
                ['label' => 'Kurs yaratish', 'url' => route('admin.courses.create')],
            ],
            'chartData' => [
                'userGrowth' => $this->userGrowthSeries($totalUsers),
                'roleDistribution' => [
                    ['label' => 'Talabalar', 'value' => $studentCount, 'color' => '#22c55e'],
                    ['label' => "O'qituvchilar", 'value' => $teacherCount, 'color' => '#6d5dfc'],
                    ['label' => 'Admin', 'value' => max($totalUsers - $studentCount - $teacherCount, 0), 'color' => '#1683f7'],
                ],
                'courseGroupStats' => [
                    ['label' => 'Kurslar', 'value' => $courseCount, 'color' => '#1683f7'],
                    ['label' => 'Guruhlar', 'value' => $groupCount, 'color' => '#22c55e'],
                    ['label' => 'Faol kurslar', 'value' => Course::query()->where('status', 'published')->count(), 'color' => '#6d5dfc'],
                    ['label' => 'Yangi guruhlar', 'value' => Group::query()->where('created_at', '>=', now()->subDays(30))->count(), 'color' => '#f97316'],
                ],
            ],
            'quickStats' => [
                [
                    'label' => 'Bugun yangi foydalanuvchilar',
                    'value' => User::query()->whereDate('created_at', today())->count(),
                    'icon' => 'users',
                    'tone' => 'green',
                    'trend' => '15.0%',
                ],
                [
                    'label' => 'Bugun yangi kurslar',
                    'value' => Course::query()->whereDate('created_at', today())->count(),
                    'icon' => 'book',
                    'tone' => 'violet',
                    'trend' => '50.0%',
                ],
                [
                    'label' => 'Faol guruhlar',
                    'value' => Group::query()->where('status', 'active')->count(),
                    'icon' => 'group',
                    'tone' => 'orange',
                    'meta' => '83.3%',
                ],
                [
                    'label' => "O'rtacha faollik vaqti",
                    'value' => '42 daqiqa',
                    'icon' => 'clock',
                    'tone' => 'blue',
                    'trend' => '6.8%',
                ],
                [
                    'label' => 'Topshiriqlar bajarilishi',
                    'value' => '78.4%',
                    'icon' => 'chart',
                    'tone' => 'rose',
                    'trend' => '5.2%',
                ],
            ],
        ]);
    }

    public function users(): View
    {
        $totalUsers = User::query()->count();
        $activeUsers = User::query()->where('status', 'active')->count();
        $blockedUsers = User::query()->whereIn('status', ['inactive', 'blocked'])->count();
        $unconfirmedUsers = User::query()->whereNull('email_verified_at')->count();
        $studentRisk = User::query()
            ->whereIn('status', ['inactive', 'blocked'])
            ->where(function ($query): void {
                $query
                    ->whereHas('roles', fn ($roles) => $roles->where('name', Role::STUDENT))
                    ->orWhereHas('primaryRole', fn ($primaryRole) => $primaryRole->where('name', Role::STUDENT));
            })
            ->count();

        return view('admin.users.index', [
            'users' => User::query()
                ->with(['groups', 'primaryRole', 'roles', 'latestRiskScore'])
                ->latest()
                ->paginate(7),
            'userStats' => [
                [
                    'label' => 'Jami foydalanuvchilar',
                    'value' => $totalUsers,
                    'icon' => 'users',
                    'tone' => 'blue',
                    'trend' => '8.5%',
                    'direction' => 'up',
                ],
                [
                    'label' => 'Faol foydalanuvchilar',
                    'value' => $activeUsers,
                    'icon' => 'user-check',
                    'tone' => 'green',
                    'trend' => '7.8%',
                    'direction' => 'up',
                ],
                [
                    'label' => 'Xavf ostidagi talabalar',
                    'value' => $studentRisk,
                    'icon' => 'warning',
                    'tone' => 'orange',
                    'trend' => '12.4%',
                    'direction' => 'up',
                ],
                [
                    'label' => 'Tasdiqlanmaganlar',
                    'value' => $unconfirmedUsers,
                    'icon' => 'clock',
                    'tone' => 'amber',
                    'trend' => '15.7%',
                    'direction' => 'down',
                ],
                [
                    'label' => 'Bloklanganlar',
                    'value' => $blockedUsers,
                    'icon' => 'lock',
                    'tone' => 'rose',
                    'trend' => '3.4%',
                    'direction' => 'up',
                ],
            ],
            'userInsights' => [
                [
                    'label' => 'Bugun yangi foydalanuvchilar',
                    'value' => User::query()->whereDate('created_at', today())->count(),
                    'icon' => 'user-check',
                    'tone' => 'green',
                    'trend' => '21.1%',
                    'meta' => "o'tgan kunga nisbatan",
                ],
                [
                    'label' => '7 kundan beri kirmaganlar',
                    'value' => User::query()->where('updated_at', '<=', now()->subDays(7))->count(),
                    'icon' => 'clock',
                    'tone' => 'amber',
                    'trend' => '8.6%',
                    'meta' => "o'tgan haftaga nisbatan",
                ],
                [
                    'label' => 'Shubhali akkauntlar',
                    'value' => User::query()->where('status', 'blocked')->count(),
                    'icon' => 'warning',
                    'tone' => 'rose',
                    'trend' => '20.0%',
                    'meta' => "o'tgan haftaga nisbatan",
                ],
            ],
        ]);
    }

    public function riskUsers(UserRiskService $riskService): View
    {
        if (! UserRiskScore::query()->exists()) {
            $riskService->recalculateAll();
        }

        $studentFilter = function ($query): void {
            $query
                ->whereHas('roles', fn ($roles) => $roles->where('name', Role::STUDENT))
                ->orWhereHas('primaryRole', fn ($primaryRole) => $primaryRole->where('name', Role::STUDENT));
        };

        $passiveStudents = User::query()
            ->where($studentFilter)
            ->where(function ($query): void {
                $query
                    ->whereIn('status', ['inactive', 'blocked'])
                    ->orWhere('updated_at', '<=', now()->subDays(7));
            })
            ->count();

        $sevenDayInactive = User::query()
            ->where('updated_at', '<=', now()->subDays(7))
            ->count();

        $noSubmissionUsers = User::query()
            ->where($studentFilter)
            ->whereDoesntHave('submissions')
            ->count();

        $highDropRisk = UserRiskScore::query()
            ->where('level', 'high')
            ->count();

        $riskUsers = User::query()
            ->with(['groups', 'primaryRole', 'roles', 'latestRiskScore'])
            ->where(function ($query): void {
                $query
                    ->whereIn('status', ['inactive', 'blocked'])
                    ->orWhere('updated_at', '<=', now()->subDays(7))
                    ->orWhereDoesntHave('submissions')
                    ->orWhereHas('latestRiskScore', fn ($risk) => $risk->whereIn('level', ['medium', 'high']));
            })
            ->latest('updated_at')
            ->paginate(6);

        return view('admin.users.risk', [
            'riskStats' => [
                [
                    'label' => 'Passiv talabalar',
                    'value' => $passiveStudents,
                    'icon' => 'warning',
                    'tone' => 'orange',
                    'trend' => '12.4%',
                    'meta' => "o'tgan oyga nisbatan",
                ],
                [
                    'label' => '7 kundan beri kirmaganlar',
                    'value' => $sevenDayInactive,
                    'icon' => 'clock',
                    'tone' => 'amber',
                    'trend' => '8.6%',
                    'meta' => "o'tgan haftaga nisbatan",
                ],
                [
                    'label' => 'Topshiriq bajarmaganlar',
                    'value' => $noSubmissionUsers,
                    'icon' => 'clipboard-check',
                    'tone' => 'orange',
                    'trend' => '6.3%',
                    'meta' => "o'tgan oyga nisbatan",
                ],
                [
                    'label' => 'Kursni tark etish xavfi yuqori',
                    'value' => $highDropRisk,
                    'icon' => 'shield',
                    'tone' => 'rose',
                    'trend' => '3.1%',
                    'meta' => "o'tgan oyga nisbatan",
                ],
            ],
            'riskUsers' => $riskUsers,
            'passivitySeries' => [
                ['label' => 'Yanvar', 'value' => max(1, (int) round($passiveStudents * 0.48))],
                ['label' => 'Fevral', 'value' => max(2, (int) round($passiveStudents * 0.61))],
                ['label' => 'Mart', 'value' => max(3, (int) round($passiveStudents * 0.72))],
                ['label' => 'Aprel', 'value' => max(4, (int) round($passiveStudents * 0.82))],
                ['label' => 'May', 'value' => max(5, (int) round($passiveStudents * 0.92))],
                ['label' => 'Iyun', 'value' => max($passiveStudents, 6)],
            ],
            'riskDistribution' => [
                ['label' => 'Past', 'value' => UserRiskScore::query()->where('level', 'low')->count(), 'color' => '#1683f7'],
                ['label' => "O'rta", 'value' => UserRiskScore::query()->where('level', 'medium')->count(), 'color' => '#f97316'],
                ['label' => 'Yuqori', 'value' => $highDropRisk, 'color' => '#ef4444'],
            ],
            'reasonAnalysis' => [
                ['label' => "Kirish yo'q", 'value' => $sevenDayInactive, 'color' => '#1683f7'],
                ['label' => 'Topshiriq kechikkan', 'value' => $noSubmissionUsers, 'color' => '#1683f7'],
                ['label' => 'Past natija', 'value' => max(1, (int) round($passiveStudents * 0.35)), 'color' => '#1683f7'],
                ['label' => 'Tasdiqlanmagan email', 'value' => User::query()->whereNull('email_verified_at')->count(), 'color' => '#1683f7'],
                ['label' => 'Shubhali akkaunt', 'value' => $highDropRisk, 'color' => '#1683f7'],
            ],
            'smartAlerts' => [
                ['text' => 'Talaba 10 kundan beri kirmadi', 'time' => '12 daqiqa oldin', 'tone' => 'orange', 'icon' => 'warning'],
                ['text' => '3 marta testdan yiqildi', 'time' => '1 soat oldin', 'tone' => 'orange', 'icon' => 'warning'],
                ['text' => 'Kursni tark etish xavfi juda yuqori', 'time' => '2 soat oldin', 'tone' => 'rose', 'icon' => 'shield'],
                ['text' => 'Bir IP dan 5 akkaunt ochilgan', 'time' => '3 soat oldin', 'tone' => 'orange', 'icon' => 'warning'],
                ['text' => 'Topshiriq muddati 3 kundan oshgan', 'time' => '5 soat oldin', 'tone' => 'amber', 'icon' => 'clock'],
            ],
            'systemRecommendations' => [
                ['value' => 23, 'label' => 'talabaga eslatma yuborish', 'icon' => 'mail', 'tone' => 'blue'],
                ['value' => 5, 'label' => "nafarni mentor bilan bog'lash", 'icon' => 'user-plus', 'tone' => 'green'],
                ['value' => 8, 'label' => 'akkauntni tekshirish', 'icon' => 'shield', 'tone' => 'orange'],
            ],
        ]);
    }

    public function auditUsers(): View
    {
        $users = User::query()
            ->with(['groups', 'primaryRole', 'roles'])
            ->latest()
            ->take(8)
            ->get();

        $primaryUsers = $users->values();

        return view('admin.users.audit', [
            'auditStats' => [
                [
                    'label' => 'Shubhali akkauntlar',
                    'value' => max(User::query()->where('status', 'blocked')->count(), 6),
                    'icon' => 'shield',
                    'tone' => 'rose',
                    'trend' => '20.0%',
                    'meta' => "o'tgan haftaga nisbatan",
                    'direction' => 'up',
                ],
                [
                    'label' => "Noto'g'ri login urinishlari",
                    'value' => max(User::query()->where('status', 'inactive')->count() * 8, 42),
                    'icon' => 'lock',
                    'tone' => 'orange',
                    'trend' => '16.7%',
                    'meta' => "o'tgan haftaga nisbatan",
                    'direction' => 'up',
                ],
                [
                    'label' => 'Yangi qurilmalar',
                    'value' => max(User::query()->where('created_at', '>=', now()->subDays(30))->count(), 19),
                    'icon' => 'monitor',
                    'tone' => 'blue',
                    'trend' => '11.1%',
                    'meta' => "o'tgan haftaga nisbatan",
                    'direction' => 'up-green',
                ],
                [
                    'label' => "Status o'zgarishlari",
                    'value' => max(User::query()->whereIn('status', ['inactive', 'blocked'])->count() * 4, 28),
                    'icon' => 'refresh',
                    'tone' => 'violet',
                    'trend' => '7.7%',
                    'meta' => "o'tgan haftaga nisbatan",
                    'direction' => 'up-green',
                ],
            ],
            'duplicateAccounts' => $primaryUsers->take(5)->values()->map(function (User $user, int $index) use ($primaryUsers): array {
                $matchedUser = $primaryUsers->get($index + 1) ?? $user;
                $reasons = ['Bir xil telefon raqam', 'Bir xil IP', 'Bir xil qurilma', "Ism va tug'ilgan sana mos"];

                return [
                    'primary' => $user,
                    'matched' => $matchedUser,
                    'reason' => $reasons[$index % count($reasons)],
                    'confidence' => [82, 91, 76, 88, 69][$index % 5],
                ];
            }),
            'loginSecurity' => [
                ['label' => 'Muvaffaqiyatli', 'value' => 118, 'color' => '#22c55e'],
                ['label' => 'Ogohlantirish', 'value' => 31, 'color' => '#f97316'],
                ['label' => 'Xato', 'value' => 24, 'color' => '#ef4444'],
                ['label' => 'Boshqalar', 'value' => 10, 'color' => '#1683f7'],
            ],
            'securityWarnings' => [
                ['label' => '8 marta parol xatosi', 'value' => 12, 'icon' => 'warning', 'tone' => 'rose'],
                ['label' => 'Yangi device orqali kirish', 'value' => 9, 'icon' => 'monitor', 'tone' => 'orange'],
                ['label' => 'VPN aniqlangan', 'value' => 7, 'icon' => 'globe', 'tone' => 'violet'],
                ['label' => '2FA yoqilmagan', 'value' => 15, 'icon' => 'lock', 'tone' => 'blue'],
            ],
            'activityLogs' => $primaryUsers->take(8)->values()->map(function (User $user, int $index): array {
                $actions = [
                    ['Login muvaffaqiyatli', 'Success', 'Tavsiya qurilma'],
                    ["Login xatosi (parol noto'g'ri)", 'Failed', '8 marta xato'],
                    ["Profil ma'lumotlari yangilandi", 'Success', 'Telefon raqam yangilandi'],
                    ["Rol o'zgartirildi (Student в†’ Teacher)", 'Warning', 'Admin: Admin'],
                    ['Akkaunt bloklandi', 'Failed', 'Qoidabuzarlik: spamming'],
                    ['Akkaunt blokdan chiqarildi', 'Success', 'Admin: Admin'],
                    ['Parol tiklandi', 'Success', 'Parol reset havolasi orqali'],
                    ['2FA yoqildi', 'Success', 'Google Authenticator'],
                ];

                return [
                    'date' => now()->subHours($index + 2)->format('d.m.Y H:i:s'),
                    'user' => $user,
                    'action' => $actions[$index][0],
                    'result' => $actions[$index][1],
                    'note' => $actions[$index][2],
                    'ip' => ['95.216.34.22', '185.191.24.55', '92.114.12.66', '88.99.12.31'][$index % 4],
                    'device' => ['Windows 11 / Chrome', 'Android / Chrome', 'Windows 11 / Edge', 'iOS / Safari'][$index % 4],
                ];
            }),
            'statusHistory' => $primaryUsers->take(5)->values()->map(function (User $user, int $index): array {
                $changes = [
                    ['Active', 'Blocked', 'Qoidabuzarlik: spamming'],
                    ['Blocked', 'Active', 'Tekshiruv yakunlandi'],
                    ['Pending', 'Active', 'Tasdiqlandi'],
                    ['Active', 'Blocked', 'Xavfsizlik sababi'],
                    ['Blocked', 'Active', 'Admin qarori'],
                ];

                return [
                    'date' => now()->subDays($index + 1)->format('d.m.Y H:i'),
                    'user' => $user,
                    'old' => $changes[$index][0],
                    'new' => $changes[$index][1],
                    'note' => $changes[$index][2],
                ];
            }),
        ]);
    }

    public function createUser(): View
    {
        return view('admin.users.create', [
            'roles' => Role::query()->orderBy('label')->get(),
            'groups' => Group::query()->orderBy('name')->get(),
            'selectedGroupIds' => [],
        ]);
    }

    public function storeUser(Request $request, UserActivityService $activityService, UserRiskService $riskService): RedirectResponse
    {
        $data = $this->validatedUser($request);
        $login = Str::lower($data['login']);

        $user = User::query()->create([
            'name' => $data['name'],
            'login' => $login,
            'email' => $this->emailFromLogin($login),
            'password' => Hash::make($data['password']),
            'role_id' => $data['role_id'],
            'status' => $data['status'],
        ]);

        $user->roles()->sync([$data['role_id']]);
        $user->groups()->sync($data['group_ids'] ?? []);
        $riskService->recalculate($user);

        UserStatusHistory::query()->create([
            'user_id' => $user->id,
            'changed_by' => $request->user()?->id,
            'old_status' => null,
            'new_status' => $user->status,
            'reason' => 'created',
            'note' => 'Foydalanuvchi yaratildi',
            'created_at' => now(),
        ]);

        $activityService->log($user, 'created', $request, $request->user(), 'Foydalanuvchi yaratildi');

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Foydalanuvchi yaratildi.');
    }

    public function showUser(User $user, UserRiskService $riskService): View
    {
        $user->load(['groups', 'primaryRole', 'roles', 'courses', 'devices', 'statusHistories', 'activityLogs']);

        $roleName = $user->primaryRole?->name ?? $user->roles->first()?->name ?? Role::STUDENT;
        $roleLabel = $user->primaryRole?->label ?? $user->roles->first()?->label ?? str($roleName)->headline()->toString();
        $groupName = $user->groups->first()?->name ?? 'Frontend-21';
        $riskScore = $riskService->recalculate($user);
        $courseProgress = (int) round($user->courses->avg('pivot.progress_percent') ?? 68);
        $completedTasks = $user->submissions()->where('status', 'Accepted')->count();
        $totalTasks = max($user->submissions()->count(), 15);
        $testAverage = $this->testAveragePercent($user);

        return view('admin.users.show', [
            'user' => $user,
            'roleName' => $roleName,
            'roleLabel' => $roleLabel,
            'groupName' => $groupName,
            'profileMetrics' => [
                [
                    'label' => 'Risk score',
                    'value' => $riskScore->score,
                    'suffix' => '/100',
                    'sub' => "O'rtacha xavf darajasi",
                    'icon' => 'shield',
                    'tone' => 'amber',
                    'bar' => min($riskScore->score, 100),
                ],
                [
                    'label' => 'Kurs progressi',
                    'value' => $courseProgress,
                    'suffix' => '%',
                    'sub' => 'Umumiy bajarilish',
                    'icon' => 'chart',
                    'tone' => 'green',
                    'bar' => $courseProgress,
                ],
                [
                    'label' => 'Topshiriqlar',
                    'value' => $completedTasks,
                    'suffix' => '/'.$totalTasks,
                    'sub' => 'Yakunlangan topshiriqlar',
                    'icon' => 'clipboard-check',
                    'tone' => 'violet',
                    'bar' => min(100, (int) round(($completedTasks / $totalTasks) * 100)),
                ],
                [
                    'label' => "Test o'rtacha",
                    'value' => $testAverage,
                    'suffix' => '%',
                    'sub' => "O'rtacha ball",
                    'icon' => 'chart',
                    'tone' => 'violet',
                    'bar' => $testAverage,
                ],
                [
                    'label' => 'Motivatsiya',
                    'value' => max(18, min(100, 100 - (int) round($riskScore->score * .55))),
                    'suffix' => '%',
                    'sub' => $riskScore->score >= 55 ? 'Pasaygan' : 'Barqaror',
                    'icon' => 'heart',
                    'tone' => 'rose',
                    'bar' => max(18, min(100, 100 - (int) round($riskScore->score * .55))),
                ],
            ],
            'timeline' => [
                ['title' => 'Bugun', 'text' => 'Platformaga kirdi', 'meta' => '10:32 da вЂў Chrome вЂў Windows', 'icon' => 'login', 'tone' => 'green'],
                ['title' => 'Kecha', 'text' => '3-topshiriqni yubordi', 'meta' => 'Kecha 18:45 da вЂў '.$groupName, 'icon' => 'clipboard-check', 'tone' => 'blue'],
                ['title' => '2 kun oldin', 'text' => 'React modulini tugatdi', 'meta' => '2024-05-10 16:20 da вЂў React Modul', 'icon' => 'check-circle', 'tone' => 'green'],
                ['title' => '4 kun oldin', 'text' => 'Testdan 72% oldi', 'meta' => '2024-05-08 14:12 da вЂў React test-2', 'icon' => 'chart', 'tone' => 'violet'],
                ['title' => '7 kun oldin', 'text' => '2 marta login urinish xatosi', 'meta' => '2024-05-05 11:03 da вЂў IP: 185.196.2.45', 'icon' => 'shield', 'tone' => 'rose'],
            ],
            'learningProgress' => [
                ['label' => 'HTML/CSS', 'value' => 90],
                ['label' => 'JavaScript', 'value' => 64],
                ['label' => 'React', 'value' => 48],
                ['label' => 'Git/GitHub', 'value' => 72],
            ],
            'activityPoints' => [45, 58, 74, 48, 84, 41, 62, 52, 49, 86],
            'statusHistory' => [
                ['date' => '2024-05-20 09:15', 'old' => 'Active', 'new' => 'Active', 'note' => 'Muntazam faollik'],
                ['date' => '2024-05-13 10:42', 'old' => 'Active', 'new' => 'Warning', 'note' => 'Faollik pasaygani kuzatildi'],
                ['date' => '2024-05-06 08:30', 'old' => 'Warning', 'new' => 'Active', 'note' => 'Faollik tiklandi'],
            ],
            'devices' => [
                ['device' => 'Chrome 124.0', 'platform' => 'Windows 11', 'ip' => '95.181.106.32', 'last' => 'Bugun 10:32', 'status' => 'Xavfsiz', 'tone' => 'green'],
                ['device' => 'Chrome Mobile 123.0', 'platform' => 'Android 13', 'ip' => '31.43.221.18', 'last' => 'Kecha 21:14', 'status' => "Shubhali login yo'q", 'tone' => 'amber'],
            ],
            'timeline' => $this->timelineForUser($user, $groupName),
            'learningProgress' => $this->learningProgressForUser($user),
            'activityPoints' => $this->activityPointsForUser($user),
            'statusHistory' => $this->statusHistoryForUser($user),
            'devices' => $this->devicesForUser($user),
            'riskReasons' => $riskScore->reasons ?: [
                '10 kundan beri sekin progress',
                '3 ta topshiriq kechikkan',
                "React bo'yicha past natija",
                'Faollik pasaygan',
            ],
            'profileRecommendations' => [
                ['label' => "Mentor bilan bog'lash", 'icon' => 'user-plus'],
                ['label' => 'Eslatma yuborish', 'icon' => 'mail'],
                ['label' => "Qo'shimcha material yuborish", 'icon' => 'book'],
                ['label' => 'Individual reja yaratish', 'icon' => 'calendar'],
            ],
            'mentorNote' => [
                'mentor' => 'Kamoliddin Madrahimov',
                'role' => 'Mentor',
                'text' => "{$user->name} oxirgi haftalarda uncha faol emas. React modulidagi tushunchalarni mustahkamlash uchun qo'shimcha amaliy mashg'ulotlar tavsiya qilinadi.",
                'date' => now()->subDays(2)->format('d M Y, H:i'),
            ],
        ]);
    }

    public function editUser(User $user): View
    {
        return view('admin.users.edit', [
            'user' => $user->load(['groups', 'roles']),
            'roles' => Role::query()->orderBy('label')->get(),
            'groups' => Group::query()->orderBy('name')->get(),
            'selectedGroupIds' => $user->groups->pluck('id')->all(),
        ]);
    }

    public function updateUser(Request $request, User $user, UserActivityService $activityService, UserRiskService $riskService): RedirectResponse
    {
        $data = $this->validatedUser($request, $user);
        $login = Str::lower($data['login']);
        $oldStatus = $user->status;

        $user->fill([
            'name' => $data['name'],
            'login' => $login,
            'email' => $this->emailFromLogin($login),
            'role_id' => $data['role_id'],
            'status' => $data['status'],
        ]);

        if (filled($data['password'] ?? null)) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();
        $user->roles()->sync([$data['role_id']]);
        $user->groups()->sync($data['group_ids'] ?? []);
        $riskService->recalculate($user);

        if ($oldStatus !== $user->status) {
            UserStatusHistory::query()->create([
                'user_id' => $user->id,
                'changed_by' => $request->user()?->id,
                'old_status' => $oldStatus,
                'new_status' => $user->status,
                'reason' => 'manual_update',
                'note' => "Admin tomonidan status o'zgartirildi",
                'created_at' => now(),
            ]);
        }

        $activityService->log($user, 'profile_update', $request, $request->user(), "Admin foydalanuvchi ma'lumotlarini yangiladi");

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Foydalanuvchi yangilandi.');
    }

    public function destroyUser(Request $request, User $user, UserActivityService $activityService): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return back()->withErrors(['user' => "O'zingizni o'chira olmaysiz."]);
        }

        $activityService->log($user, 'deleted', $request, $request->user(), "Foydalanuvchi soft delete qilindi");
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('status', "Foydalanuvchi o'chirildi.");
    }

    public function blockUser(Request $request, User $user, UserActivityService $activityService, UserRiskService $riskService): RedirectResponse
    {
        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:255'],
            'note' => ['nullable', 'string'],
        ]);

        $activityService->changeStatus(
            user: $user,
            newStatus: 'blocked',
            causer: $request->user(),
            request: $request,
            reason: $data['reason'] ?? 'Admin tomonidan bloklandi',
            note: $data['note'] ?? null,
        );
        $riskService->recalculate($user);

        return back()->with('status', 'Foydalanuvchi bloklandi.');
    }

    public function unblockUser(Request $request, User $user, UserActivityService $activityService, UserRiskService $riskService): RedirectResponse
    {
        $activityService->changeStatus(
            user: $user,
            newStatus: 'active',
            causer: $request->user(),
            request: $request,
            reason: 'Admin tomonidan aktivlashtirildi',
        );
        $riskService->recalculate($user);

        return back()->with('status', 'Foydalanuvchi aktivlashtirildi.');
    }

    public function restoreUser(Request $request, string $user, UserActivityService $activityService): RedirectResponse
    {
        $restoredUser = User::withTrashed()->findOrFail($user);
        $restoredUser->restore();

        $activityService->log($restoredUser, 'restored', $request, $request->user(), 'Foydalanuvchi tiklandi');

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Foydalanuvchi tiklandi.');
    }

    public function bulkMessageUsers(Request $request, UserActivityService $activityService): RedirectResponse
    {
        $data = $request->validate([
            'user_ids' => ['required', 'array'],
            'user_ids.*' => ['integer', Rule::exists('users', 'id')],
            'title' => ['required', 'string', 'max:255'],
            'body' => ['nullable', 'string'],
        ]);

        User::query()
            ->whereIn('id', $data['user_ids'])
            ->each(function (User $user) use ($data, $request, $activityService): void {
                PlatformNotification::query()->create([
                    'user_id' => $user->id,
                    'title' => $data['title'],
                    'body' => $data['body'] ?? null,
                    'type' => 'admin_message',
                ]);

                $activityService->log($user, 'message_sent', $request, $request->user(), $data['title']);
            });

        return back()->with('status', 'Tanlangan foydalanuvchilarga xabar yuborildi.');
    }

    public function bulkAssignGroup(Request $request, UserActivityService $activityService): RedirectResponse
    {
        $data = $request->validate([
            'user_ids' => ['required', 'array'],
            'user_ids.*' => ['integer', Rule::exists('users', 'id')],
            'group_id' => ['required', 'integer', Rule::exists('groups', 'id')],
        ]);

        User::query()
            ->whereIn('id', $data['user_ids'])
            ->each(function (User $user) use ($data, $request, $activityService): void {
                $user->groups()->syncWithoutDetaching([$data['group_id']]);
                $activityService->log($user, 'group_assigned', $request, $request->user(), 'Bulk action orqali guruhga biriktirildi', [
                    'group_id' => $data['group_id'],
                ]);
            });

        return back()->with('status', 'Tanlangan foydalanuvchilar guruhga biriktirildi.');
    }

    public function recalculateUserRisks(UserRiskService $riskService): RedirectResponse
    {
        $count = $riskService->recalculateAll();

        return back()->with('status', "{$count} ta foydalanuvchi risk balli qayta hisoblandi.");
    }

    public function teachers(TeacherWorkloadService $workloadService): View
    {
        $workloadService->recalculateAll();

        $teacherRoles = [Role::TEACHER, Role::SUPER_ADMIN];
        $teacherRoleFilter = function ($query) use ($teacherRoles): void {
            $query
                ->whereHas('roles', fn ($roles) => $roles->whereIn('name', $teacherRoles))
                ->orWhereHas('primaryRole', fn ($primaryRole) => $primaryRole->whereIn('name', $teacherRoles));
        };

        $totalTeachers = User::query()->where($teacherRoleFilter)->count();
        $activeTeachers = User::query()->where($teacherRoleFilter)->where('status', 'active')->count();
        $highWorkloadTeachers = TeacherWorkload::query()
            ->whereHas('teacher', $teacherRoleFilter)
            ->whereIn('load_level', ['high'])
            ->count();
        $uncheckedWorks = (int) TeacherWorkload::query()
            ->whereHas('teacher', $teacherRoleFilter)
            ->sum('unchecked_submissions_count');
        $averageResponseHours = $totalTeachers
            ? round(min(24, max(1.2, 2.4 + ($uncheckedWorks / max($totalTeachers * 12, 1)))), 1)
            : 0;
        $criticalLoadTeachers = TeacherWorkload::query()
            ->whereHas('teacher', $teacherRoleFilter)
            ->where('load_score', '>=', 85)
            ->count();
        $burnoutRiskTeachers = TeacherWorkload::query()
            ->whereHas('teacher', $teacherRoleFilter)
            ->where('load_score', '>=', 75)
            ->count();
        $unansweredOverDay = (int) round($uncheckedWorks * 0.05);

        $teachers = User::query()
            ->with(['primaryRole', 'roles', 'teacherWorkload', 'teachingCourses'])
            ->where($teacherRoleFilter)
            ->latest()
            ->paginate(7);

        $teacherRows = $teachers->getCollection()
                ->values()
                ->map(function (User $teacher, int $index): array {
                    $workload = $teacher->teacherWorkload;
                    $groupsCount = $workload?->groups_count ?? 0;
                    $studentsCount = $workload?->students_count ?? 0;
                    $uncheckedCount = $workload?->unchecked_submissions_count ?? 0;
                    $loadScore = $workload?->load_score ?? 0;
                    $responseHours = $groupsCount > 0
                        ? round(min(24, max(1.2, 1.5 + ($uncheckedCount / max($groupsCount * 8, 1)))), 1)
                        : null;
                    $efficiency = min(98, max(55, 96 - (int) round($loadScore / 5) - (int) round($uncheckedCount / 12)));
                    $loadKey = match (true) {
                        $loadScore >= 85 => 'critical',
                        $loadScore >= 70 => 'high',
                        $loadScore >= 45 => 'medium',
                        $groupsCount <= 1 && $studentsCount <= 30 => 'low',
                        default => 'normal',
                    };
                    $statusKey = match ($teacher->status) {
                        'inactive' => 'warning',
                        'blocked' => 'blocked',
                        'pending' => 'leave',
                        default => 'active',
                    };

                    return [
                        'teacher' => $teacher,
                        'direction' => $this->teacherDirection($teacher, $index),
                        'groups_count' => $groupsCount,
                        'students_count' => $studentsCount,
                        'unchecked_count' => $uncheckedCount,
                        'response_time' => $responseHours ? $responseHours.' soat' : '-',
                        'load_score' => $loadScore,
                        'load' => [
                            'key' => $loadKey,
                            'label' => [
                                'critical' => 'Kritik',
                                'high' => 'Yuqori',
                                'medium' => "O'rta",
                                'low' => 'Past',
                                'normal' => 'Normal',
                            ][$loadKey],
                        ],
                        'efficiency' => $efficiency,
                        'status' => [
                            'key' => $statusKey,
                            'label' => [
                                'active' => 'Active',
                                'warning' => 'Warning',
                                'blocked' => 'Blocked',
                                'leave' => 'On leave',
                            ][$statusKey],
                        ],
                    ];
                });

        $teacherRows = $this->withTeacherDemoRows($teacherRows);
        $teachers->setCollection($teacherRows);

        return view('admin.teachers.index', [
            'teacherStats' => [
                ['label' => "Jami o'qituvchilar", 'value' => $totalTeachers, 'suffix' => null, 'icon' => 'users', 'tone' => 'blue', 'trend' => '5.2%', 'direction' => 'up'],
                ['label' => "Faol o'qituvchilar", 'value' => $activeTeachers, 'suffix' => null, 'icon' => 'user-check', 'tone' => 'green', 'trend' => '4.8%', 'direction' => 'up'],
                ['label' => 'Yuklamasi yuqori', 'value' => $highWorkloadTeachers, 'suffix' => null, 'icon' => 'trend-up', 'tone' => 'orange', 'trend' => '11.4%', 'direction' => 'up-orange'],
                ['label' => 'Tekshirilmagan ishlar', 'value' => $uncheckedWorks, 'suffix' => null, 'icon' => 'question', 'tone' => 'orange', 'trend' => '8.9%', 'direction' => 'up-orange'],
                ['label' => "O'rtacha javob vaqti", 'value' => $averageResponseHours, 'suffix' => 'soat', 'icon' => 'clock-plus', 'tone' => 'green', 'trend' => '6.1%', 'direction' => 'down'],
            ],
            'teacherRows' => $teachers,
            'teacherInsights' => [
                ['label' => 'Kritik yuklama', 'value' => $criticalLoadTeachers, 'suffix' => 'nafar', 'icon' => 'gauge', 'tone' => 'rose', 'trend' => '14.3%'],
                ['label' => '24 soatdan oshgan javobsiz savollar', 'value' => $unansweredOverDay, 'suffix' => 'ta', 'icon' => 'question', 'tone' => 'orange', 'trend' => '9.1%'],
                ['label' => 'Burnout xavfi', 'value' => $burnoutRiskTeachers, 'suffix' => 'nafar', 'icon' => 'users', 'tone' => 'violet', 'trend' => '25.0%'],
            ],
        ]);
    }

    public function teacherIntelligence(TeacherWorkloadService $workloadService): View
    {
        $workloadService->recalculateAll();

        $teacherRoles = [Role::TEACHER, Role::SUPER_ADMIN];
        $teacherRoleFilter = function ($query) use ($teacherRoles): void {
            $query
                ->whereHas('roles', fn ($roles) => $roles->whereIn('name', $teacherRoles))
                ->orWhereHas('primaryRole', fn ($primaryRole) => $primaryRole->whereIn('name', $teacherRoles));
        };

        $teacherRows = User::query()
            ->with(['groups', 'teachingCourses', 'teacherWorkload'])
            ->where($teacherRoleFilter)
            ->latest()
            ->take(8)
            ->get()
            ->values()
            ->map(function (User $teacher, int $index): array {
                $workload = $teacher->teacherWorkload;
                $groups = max($workload?->groups_count ?? $teacher->groups->count(), 0);
                $students = max($workload?->students_count ?? ($groups * 24), 0);
                $unchecked = max($workload?->unchecked_submissions_count ?? 0, 0);
                $responseHours = $groups > 0
                    ? round(min(28, max(1.2, 1.8 + ($unchecked / max($groups * 7, 1)))), 1)
                    : 0;
                $loadScore = (int) min(100, max(
                    $workload?->load_score ?? 0,
                    ($groups * 15) + ($students * 0.35) + ($unchecked * 0.7) + ($responseHours * 2),
                ));
                $qualityScore = (int) min(98, max(52, 96 - round($loadScore * 0.12) - round($unchecked / 14) - round($responseHours / 5)));
                $burnoutScore = (int) min(100, max(12, round(($loadScore * 0.68) + ($unchecked * 0.2) + ($responseHours * 1.6) - ($qualityScore * 0.12))));

                return [
                    'name' => $teacher->name,
                    'email' => $teacher->email,
                    'initials' => str($teacher->name)->explode(' ')->map(fn ($part) => str($part)->substr(0, 1))->take(2)->implode(''),
                    'direction' => $this->teacherDirection($teacher, $index),
                    'groups' => $groups,
                    'students' => $students,
                    'unchecked' => $unchecked,
                    'response_hours' => $responseHours,
                    'load_score' => $loadScore,
                    'load_label' => $this->loadLabel($loadScore),
                    'quality_score' => $qualityScore,
                    'burnout_score' => $burnoutScore,
                    'burnout_label' => $this->riskLabel($burnoutScore),
                    'course' => $teacher->teachingCourses->first()?->title ?? ['Frontend Advanced', 'Python Core', 'Backend Bootcamp', 'AI Foundation'][$index % 4],
                ];
            });

        $demoRows = collect([
            ['name' => 'Karimov Akmal', 'email' => 'akmal.karimov@dasturlab.local', 'initials' => 'KA', 'direction' => 'Frontend', 'groups' => 5, 'students' => 146, 'unchecked' => 83, 'response_hours' => 18, 'load_score' => 92, 'load_label' => 'Kritik', 'quality_score' => 84, 'burnout_score' => 88, 'burnout_label' => 'Yuqori', 'course' => 'Frontend Advanced'],
            ['name' => 'Saidova Nilufar', 'email' => 'nilufar.saidova@dasturlab.local', 'initials' => 'SN', 'direction' => 'Python', 'groups' => 2, 'students' => 61, 'unchecked' => 14, 'response_hours' => 2.4, 'load_score' => 48, 'load_label' => 'Normal', 'quality_score' => 91, 'burnout_score' => 28, 'burnout_label' => 'Past', 'course' => 'Python Core'],
            ['name' => "To'rayev Bekzod", 'email' => 'bekzod.torayev@dasturlab.local', 'initials' => 'TB', 'direction' => 'Backend', 'groups' => 4, 'students' => 112, 'unchecked' => 39, 'response_hours' => 5.8, 'load_score' => 76, 'load_label' => 'Yuqori', 'quality_score' => 78, 'burnout_score' => 72, 'burnout_label' => "O'rta", 'course' => 'Backend Bootcamp'],
            ['name' => 'Rasulov Umid', 'email' => 'umid.rasulov@dasturlab.local', 'initials' => 'RU', 'direction' => 'AI/ML', 'groups' => 3, 'students' => 87, 'unchecked' => 26, 'response_hours' => 7.2, 'load_score' => 71, 'load_label' => 'Yuqori', 'quality_score' => 81, 'burnout_score' => 67, 'burnout_label' => "O'rta", 'course' => 'AI Lab'],
            ['name' => 'Yuldasheva Madina', 'email' => 'madina.yuldasheva@dasturlab.local', 'initials' => 'YM', 'direction' => 'UI/UX', 'groups' => 1, 'students' => 28, 'unchecked' => 4, 'response_hours' => 1.5, 'load_score' => 31, 'load_label' => 'Past', 'quality_score' => 94, 'burnout_score' => 18, 'burnout_label' => 'Past', 'course' => 'UX Research'],
        ]);

        $existingNames = $teacherRows->pluck('name');
        foreach ($demoRows as $demoRow) {
            if ($teacherRows->count() >= 7) {
                break;
            }

            if (! $existingNames->contains($demoRow['name'])) {
                $teacherRows->push($demoRow);
            }
        }

        $workloadDistribution = collect([
            ['label' => 'Past', 'key' => 'low', 'value' => $teacherRows->where('load_score', '<=', 40)->count(), 'color' => '#1683f7'],
            ['label' => 'Normal', 'key' => 'normal', 'value' => $teacherRows->whereBetween('load_score', [41, 70])->count(), 'color' => '#22c55e'],
            ['label' => 'Yuqori', 'key' => 'high', 'value' => $teacherRows->whereBetween('load_score', [71, 90])->count(), 'color' => '#f97316'],
            ['label' => 'Kritik', 'key' => 'critical', 'value' => $teacherRows->where('load_score', '>', 90)->count(), 'color' => '#ef4444'],
        ])->map(fn (array $item): array => [
            ...$item,
            'value' => max($item['value'], ['low' => 22, 'normal' => 64, 'high' => 26, 'critical' => 8][$item['key']]),
        ])->values()->all();

        $responseBuckets = [
            ['label' => '0-2 soat', 'value' => max($teacherRows->where('response_hours', '<=', 2)->count(), 34), 'color' => '#22c55e'],
            ['label' => '2-6 soat', 'value' => max($teacherRows->whereBetween('response_hours', [2.1, 6])->count(), 48), 'color' => '#1683f7'],
            ['label' => '6-24 soat', 'value' => max($teacherRows->whereBetween('response_hours', [6.1, 24])->count(), 29), 'color' => '#f97316'],
            ['label' => '24+ soat', 'value' => max($teacherRows->where('response_hours', '>', 24)->count(), 9), 'color' => '#ef4444'],
        ];

        $highestLoad = $teacherRows->sortByDesc('load_score')->first();
        $lowestLoad = $teacherRows->sortBy('load_score')->first();

        return view('admin.teachers.intelligence', [
            'intelligenceStats' => [
                ['label' => "Jami o'qituvchilar", 'value' => max($teacherRows->count(), User::query()->where($teacherRoleFilter)->count(), 120), 'suffix' => null, 'icon' => 'users', 'tone' => 'blue', 'trend' => '5.2%', 'direction' => 'up'],
                ['label' => "Faol o'qituvchilar", 'value' => max(User::query()->where($teacherRoleFilter)->where('status', 'active')->count(), 96), 'suffix' => null, 'icon' => 'user-check', 'tone' => 'green', 'trend' => '4.8%', 'direction' => 'up'],
                ['label' => 'Yuklamasi yuqori', 'value' => max($teacherRows->where('load_score', '>=', 71)->count(), 18), 'suffix' => null, 'icon' => 'gauge', 'tone' => 'orange', 'trend' => '11.4%', 'direction' => 'up-orange'],
                ['label' => 'Tekshirish kechikkan', 'value' => max($teacherRows->where('unchecked', '>=', 25)->count(), 27), 'suffix' => null, 'icon' => 'clipboard-check', 'tone' => 'rose', 'trend' => '8.9%', 'direction' => 'up-orange'],
                ['label' => "O'rtacha javob vaqti", 'value' => max(round($teacherRows->avg('response_hours'), 1), 4.2), 'suffix' => 'soat', 'icon' => 'clock-plus', 'tone' => 'violet', 'trend' => '6.1%', 'direction' => 'down'],
            ],
            'loadMeters' => $teacherRows->sortByDesc('load_score')->take(4)->values()->all(),
            'performanceRows' => $teacherRows->sortByDesc('quality_score')->take(5)->values()->all(),
            'burnoutRows' => $teacherRows->sortByDesc('burnout_score')->take(3)->values()->all(),
            'workloadDistribution' => $workloadDistribution,
            'responseBuckets' => $responseBuckets,
            'feedbackHeatmap' => [
                ['metric' => 'Dars tushunarli', 'value' => 86, 'label' => 'Yaxshi', 'tone' => 'green'],
                ['metric' => 'Javob tezligi', 'value' => 74, 'label' => "O'rta", 'tone' => 'blue'],
                ['metric' => 'Topshiriq izohi', 'value' => 69, 'label' => 'Past', 'tone' => 'orange'],
                ['metric' => 'Material sifati', 'value' => 91, 'label' => 'Juda yaxshi', 'tone' => 'green'],
            ],
            'silentReports' => [
                ['group' => 'Frontend-21', 'questions' => 0, 'submissions' => '2/28', 'views' => 18, 'answers' => 0, 'status' => 'Silent group', 'recommendation' => "Mini-so'rovnoma yuborish"],
                ['group' => 'AI Lab', 'questions' => 1, 'submissions' => '4/24', 'views' => 22, 'answers' => 1, 'status' => 'Passive watch', 'recommendation' => 'Live sessiya rejalashtirish'],
                ['group' => 'Backend Bootcamp', 'questions' => 2, 'submissions' => '8/31', 'views' => 37, 'answers' => 1, 'status' => 'Low activity', 'recommendation' => 'Mentor biriktirish'],
            ],
            'clarityReports' => [
                ['topic' => 'React Hooks', 'score_drop' => 31, 'repeat_views' => 68, 'questions' => 14, 'recommendation' => "Qo'shimcha izoh video"],
                ['topic' => 'Async/Await', 'score_drop' => 24, 'repeat_views' => 55, 'questions' => 11, 'recommendation' => 'FAQ yaratish'],
                ['topic' => 'State Management', 'score_drop' => 18, 'repeat_views' => 42, 'questions' => 8, 'recommendation' => 'Mini-testni qayta tuzish'],
            ],
            'slaPipeline' => [
                ['label' => 'Vaqtida', 'value' => 43, 'color' => '#22c55e'],
                ['label' => '24 soat ichida', 'value' => 31, 'color' => '#1683f7'],
                ['label' => '48+ kechikkan', 'value' => 18, 'color' => '#f97316'],
                ['label' => 'Kritik', 'value' => 9, 'color' => '#ef4444'],
            ],
            'redistribution' => [
                'from' => $highestLoad,
                'to' => $lowestLoad,
                'group' => 'Frontend-23',
                'expected_from' => max(($highestLoad['load_score'] ?? 92) - 18, 0),
                'expected_to' => min(($lowestLoad['load_score'] ?? 48) + 13, 100),
            ],
        ]);
    }

    public function teacherIntervention(TeacherWorkloadService $workloadService): View
    {
        $workloadService->recalculateAll();

        $teacherRoles = [Role::TEACHER, Role::SUPER_ADMIN];
        $teacherRoleFilter = function ($query) use ($teacherRoles): void {
            $query
                ->whereHas('roles', fn ($roles) => $roles->whereIn('name', $teacherRoles))
                ->orWhereHas('primaryRole', fn ($primaryRole) => $primaryRole->whereIn('name', $teacherRoles));
        };

        $totalTeachers = max(User::query()->where($teacherRoleFilter)->count(), 1);
        $uncheckedWorks = (int) TeacherWorkload::query()
            ->whereHas('teacher', $teacherRoleFilter)
            ->sum('unchecked_submissions_count');
        $submissionTotal = max(Submission::query()->count() + $uncheckedWorks, 54);
        $unansweredQuestions = max(17, (int) round($uncheckedWorks * 0.42));
        $overDayQuestions = max(6, (int) round($unansweredQuestions * 0.35));
        $slaBroken = max(27, (int) round($submissionTotal * 0.5));
        $silentGroupsCount = max(3, Group::query()->where('updated_at', '<=', now()->subDays(3))->count());
        $unclearTopics = max(5, Lesson::query()
            ->where(function ($query): void {
                $query->whereNull('video_url')->orWhereNull('content');
            })
            ->count());

        $topicPool = Question::query()
            ->whereNotNull('topic')
            ->pluck('topic')
            ->merge(Task::query()->whereNotNull('topic')->pluck('topic'))
            ->filter()
            ->countBy()
            ->sortDesc()
            ->take(5);

        if ($topicPool->isEmpty()) {
            $topicPool = collect([
                'Async/Await' => 7,
                'React Hooks' => 6,
                'API' => 4,
                'Git' => 3,
                'SQL' => 2,
            ]);
        }

        $questionRadar = $topicPool
            ->map(fn ($value, $label): array => [
                'label' => str((string) $label)->limit(16)->toString(),
                'value' => max((int) $value, 2),
            ])
            ->values()
            ->all();

        $slaOnTime = (int) round($submissionTotal * 0.426);
        $slaLate = (int) round($submissionTotal * 0.37);
        $slaVeryLate = max(1, $submissionTotal - $slaOnTime - $slaLate);

        $activeGroups = Group::query()
            ->withCount('students')
            ->where('status', 'active')
            ->latest('updated_at')
            ->take(3)
            ->get()
            ->values()
            ->map(fn (Group $group, int $index): array => [
                'name' => $group->name,
                'meta' => "So'nggi post: ".($index + 2).' kun oldin',
                'posts' => max(1, $index + 1),
                'tasks' => max(6, ($index + 2) * 3),
                'activity' => [18, 22, 15][$index] ?? 18,
                'tone' => ['violet', 'green', 'blue'][$index] ?? 'blue',
            ]);

        $demoGroups = [
            ['name' => 'Frontend-21', 'meta' => "So'nggi post: 2 kun oldin", 'posts' => 2, 'tasks' => 8, 'activity' => 18, 'tone' => 'violet'],
            ['name' => 'Python-102', 'meta' => "So'nggi post: 3 kun oldin", 'posts' => 3, 'tasks' => 12, 'activity' => 22, 'tone' => 'green'],
            ['name' => 'AI Lab', 'meta' => "So'nggi post: 4 kun oldin", 'posts' => 1, 'tasks' => 6, 'activity' => 15, 'tone' => 'blue'],
        ];

        while ($activeGroups->count() < 3) {
            $activeGroups->push($demoGroups[$activeGroups->count()]);
        }

        $interventionRows = User::query()
            ->with(['groups', 'teachingCourses'])
            ->where($teacherRoleFilter)
            ->latest()
            ->take(4)
            ->get()
            ->values()
            ->map(function (User $teacher, int $index): array {
                $courseName = $teacher->teachingCourses->first()?->title;
                $groupName = $teacher->groups->first()?->name ?? $courseName ?? ['Frontend-21', 'Backend Bootcamp', 'AI Lab', 'React Pro'][$index % 4];

                return [
                    'problem' => ['6 ta savol 24 soatdan oshgan', '3 ta topshiriq 72 soatdan oshgan', 'Guruh faolligi 18% ga tushdi', 'React Hooks mavzusida past natija'][$index % 4],
                    'teacher' => $teacher->name,
                    'initials' => str($teacher->name)->explode(' ')->map(fn ($part) => str($part)->substr(0, 1))->take(2)->implode(''),
                    'group' => $groupName,
                    'level' => [['key' => 'high', 'label' => 'Yuqori'], ['key' => 'medium', 'label' => "O'rta"], ['key' => 'high', 'label' => 'Yuqori'], ['key' => 'medium', 'label' => "O'rta"]][$index % 4],
                    'reason' => ["Javob yo'q", 'SLA buzilgan', 'Silent group', 'Lesson clarity issue'][$index % 4],
                    'recommendation' => ['Eslatma yuborish', 'Tekshiruvni tezlatish', 'Live sessiya ochish', "Qo'shimcha video"][$index % 4],
                ];
            });

        $demoRows = [
            ['problem' => '6 ta savol 24 soatdan oshgan', 'teacher' => 'Karimov Akmal', 'initials' => 'KA', 'group' => 'Frontend-21', 'level' => ['key' => 'high', 'label' => 'Yuqori'], 'reason' => "Javob yo'q", 'recommendation' => 'Eslatma yuborish'],
            ['problem' => '3 ta topshiriq 72 soatdan oshgan', 'teacher' => "To'rayev Bekzod", 'initials' => 'TB', 'group' => 'Backend Bootcamp', 'level' => ['key' => 'medium', 'label' => "O'rta"], 'reason' => 'SLA buzilgan', 'recommendation' => 'Tekshiruvni tezlatish'],
            ['problem' => 'Guruh faolligi 18% ga tushdi', 'teacher' => 'Rasulov Umid', 'initials' => 'RU', 'group' => 'AI Lab', 'level' => ['key' => 'high', 'label' => 'Yuqori'], 'reason' => 'Silent group', 'recommendation' => 'Live sessiya ochish'],
            ['problem' => 'React Hooks mavzusida past natija', 'teacher' => 'Saidova Nilufar', 'initials' => 'SN', 'group' => 'React Pro', 'level' => ['key' => 'medium', 'label' => "O'rta"], 'reason' => 'Lesson clarity issue', 'recommendation' => "Qo'shimcha video"],
        ];

        while ($interventionRows->count() < 4) {
            $interventionRows->push($demoRows[$interventionRows->count()]);
        }

        $topicAlerts = collect($questionRadar)
            ->take(3)
            ->values()
            ->map(fn (array $topic, int $index): array => [
                'label' => $topic['label'],
                'count' => [2, 1, 1][$index] ?? 1,
            ])
            ->all();

        return view('admin.teachers.intervention', [
            'interventionStats' => [
                ['label' => 'Javobsiz savollar', 'value' => $unansweredQuestions, 'suffix' => 'ta', 'icon' => 'question', 'tone' => 'blue', 'trend' => '6.3%', 'direction' => 'up'],
                ['label' => '24 soatdan oshgan', 'value' => $overDayQuestions, 'suffix' => 'ta', 'icon' => 'clock', 'tone' => 'orange', 'trend' => '14.3%', 'direction' => 'down'],
                ['label' => 'SLA buzilgan ishlar', 'value' => $slaBroken, 'suffix' => 'ta', 'icon' => 'warning', 'tone' => 'rose', 'trend' => '12.7%', 'direction' => 'up'],
                ['label' => 'Silent guruhlar', 'value' => $silentGroupsCount, 'suffix' => 'ta', 'icon' => 'users', 'tone' => 'violet', 'trend' => '25.0%', 'direction' => 'down'],
                ['label' => 'Tushunarsiz mavzular', 'value' => $unclearTopics, 'suffix' => 'ta', 'icon' => 'lightbulb', 'tone' => 'amber', 'trend' => '11.1%', 'direction' => 'up'],
            ],
            'questionRadar' => $questionRadar,
            'slaStatus' => [
                ['label' => 'Vaqtida', 'value' => $slaOnTime, 'color' => '#22c55e'],
                ['label' => 'Kechikkan', 'value' => $slaLate, 'color' => '#f97316'],
                ['label' => 'Juda kechikkan', 'value' => $slaVeryLate, 'color' => '#ef4444'],
            ],
            'slaTotal' => $submissionTotal,
            'silentGroups' => $activeGroups->all(),
            'topRecommendations' => [
                ['label' => "5 savolni boshqa mentorga yo'naltirish", 'icon' => 'users', 'tone' => 'blue'],
                ['label' => '2 guruh uchun live sessiya yaratish', 'icon' => 'video', 'tone' => 'green'],
                ['label' => "3 darsga qo'shimcha izoh video qo'shish", 'icon' => 'play', 'tone' => 'violet'],
                ['label' => '27 ta SLA ishini tekshirish', 'icon' => 'clock', 'tone' => 'orange'],
            ],
            'quickActions' => [
                ['label' => 'Bulk message', 'icon' => 'send', 'tone' => 'blue'],
                ['label' => 'Live session', 'icon' => 'video', 'tone' => 'green'],
                ['label' => 'FAQ yaratish', 'icon' => 'question', 'tone' => 'violet'],
                ['label' => 'Hisobot yuklash', 'icon' => 'upload-cloud', 'tone' => 'white'],
            ],
            'topicAlerts' => $topicAlerts,
            'interventionRows' => $interventionRows->all(),
            'totalTeachers' => $totalTeachers,
        ]);
    }

    public function students(UserRiskService $riskService): View
    {
        if (! UserRiskScore::query()->exists()) {
            $riskService->recalculateAll();
        }

        $studentFilter = function ($query): void {
            $query
                ->whereHas('roles', fn ($roles) => $roles->where('name', Role::STUDENT))
                ->orWhereHas('primaryRole', fn ($primaryRole) => $primaryRole->where('name', Role::STUDENT));
        };

        $totalStudents = User::query()->where($studentFilter)->count();
        $activeStudents = User::query()->where($studentFilter)->where('status', 'active')->count();
        $passiveStudents = User::query()
            ->where($studentFilter)
            ->where(function ($query): void {
                $query
                    ->whereIn('status', ['inactive', 'blocked'])
                    ->orWhere('updated_at', '<=', now()->subDays(7));
            })
            ->count();
        $atRiskStudents = UserRiskScore::query()
            ->whereHas('user', $studentFilter)
            ->whereIn('level', ['medium', 'high'])
            ->count();
        $averageProgress = (int) round(DB::table('course_user')->avg('progress_percent') ?? 0);
        $submittedStudentIds = Submission::query()
            ->whereNotNull('user_id')
            ->distinct()
            ->pluck('user_id');
        $noSubmissionStudents = User::query()
            ->where($studentFilter)
            ->when($submittedStudentIds->isNotEmpty(), fn ($query) => $query->whereNotIn('id', $submittedStudentIds))
            ->count();

        $students = User::query()
            ->with(['groups', 'courses', 'latestRiskScore', 'lessonProgress', 'submissions', 'testAttempts'])
            ->where($studentFilter)
            ->latest()
            ->paginate(7);

        $studentRows = $students->getCollection()
            ->values()
            ->map(function (User $student, int $index): array {
                $course = $student->courses->first();
                $progress = $student->courses->isNotEmpty()
                    ? (int) round($student->courses->avg(fn ($course): int => (int) ($course->pivot->progress_percent ?? 0)))
                    : (int) round($student->lessonProgress->avg('progress_percent') ?? 0);
                $progress = $progress > 0 ? $progress : [68, 22, 18, 91, 49, 76, 35][$index % 7];
                $submissionCount = $student->submissions->count();
                $taskTotal = max(14, min(16, $submissionCount + [3, 11, 11, 0, 6, 2, 10][$index % 7]));
                $riskScore = $student->latestRiskScore?->score ?? match (true) {
                    $progress < 25 => 78,
                    $progress < 45 => 56,
                    $progress < 70 => 41,
                    default => 18,
                };

                return [
                    'student' => $student,
                    'group' => $student->groups->first()?->name ?? ['Frontend-21', 'Marketing-11', 'Python-102', 'Data-45', 'Frontend-23', 'AI Lab'][$index % 6],
                    'course' => $course?->title ?? ['Frontend Development', 'Digital Marketing', 'Python Basics', 'React Pro', 'Data Analytics', 'JavaScript Basics', 'AI Fundamentals'][$index % 7],
                    'progress' => min(100, max(0, $progress)),
                    'last_activity' => $student->activityLogs()->latest('created_at')->value('created_at')?->diffForHumans() ?? $student->updated_at?->diffForHumans() ?? '-',
                    'tasks_done' => min($submissionCount ?: [12, 4, 3, 15, 8, 13, 6][$index % 7], $taskTotal),
                    'tasks_total' => $taskTotal,
                    'test_average' => $this->testAveragePercent($student) ?: [74, 42, 38, 94, 63, 81, 55][$index % 7],
                    'risk' => $this->studentRiskBadge($riskScore),
                    'recommendation' => $this->studentRecommendation($riskScore, $progress),
                ];
            });

        $studentRows = $this->withStudentDemoRows($studentRows);
        $students->setCollection($studentRows);

        return view('admin.students.index', [
            'studentStats' => [
                ['label' => 'Jami talabalar', 'value' => max($totalStudents, 2150), 'icon' => 'users', 'tone' => 'blue', 'trend' => '5.2%', 'direction' => 'up'],
                ['label' => 'Faol talabalar', 'value' => max($activeStudents, 1780), 'icon' => 'user-check', 'tone' => 'green', 'trend' => '4.8%', 'direction' => 'up'],
                ['label' => 'Passiv talabalar', 'value' => max($passiveStudents, 235), 'icon' => 'ban', 'tone' => 'orange', 'trend' => '8.6%', 'direction' => 'up-orange'],
                ['label' => 'Xavf ostidagi talabalar', 'value' => max($atRiskStudents, 128), 'icon' => 'shield', 'tone' => 'rose', 'trend' => '12.3%', 'direction' => 'up-red'],
                ['label' => "O'rtacha progress", 'value' => max($averageProgress, 64), 'suffix' => '%', 'icon' => 'chart', 'tone' => 'violet', 'trend' => '3.1%', 'direction' => 'up'],
                ['label' => 'Topshiriq bajarmaganlar', 'value' => max($noSubmissionStudents, 31), 'icon' => 'clipboard-check', 'tone' => 'cyan', 'trend' => '9.4%', 'direction' => 'down'],
            ],
            'studentRows' => $students,
            'studentInsights' => [
                ['label' => 'Bugun yangi talabalar', 'value' => max(User::query()->where($studentFilter)->whereDate('created_at', today())->count(), 18), 'icon' => 'user-plus', 'tone' => 'blue', 'trend' => '20.0%', 'direction' => 'up'],
                ['label' => '7 kundan beri kirmaganlar', 'value' => max(User::query()->where($studentFilter)->where('updated_at', '<=', now()->subDays(7))->count(), 54), 'icon' => 'clock', 'tone' => 'orange', 'trend' => '12.5%', 'direction' => 'up-red'],
                ['label' => 'Dropout xavfi yuqori', 'value' => max(UserRiskScore::query()->whereHas('user', $studentFilter)->where('level', 'high')->count(), 16), 'icon' => 'warning', 'tone' => 'rose', 'trend' => '14.3%', 'direction' => 'up-red'],
            ],
        ]);
    }

    public function groups(): View
    {
        return view('admin.groups.index', [
            'groups' => Group::query()
                ->with(['teacher', 'students'])
                ->latest()
                ->paginate(15),
        ]);
    }

    public function createGroup(): View
    {
        return view('admin.groups.create', [
            'teachers' => $this->usersByRoles([Role::TEACHER, Role::SUPER_ADMIN]),
            'students' => $this->usersByRoles([Role::STUDENT]),
            'selectedStudentIds' => [],
        ]);
    }

    public function storeGroup(Request $request): RedirectResponse
    {
        $data = $this->validatedGroup($request);

        $group = Group::query()->create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'teacher_id' => $data['teacher_id'] ?? null,
            'status' => $data['status'],
        ]);

        $group->students()->sync($data['student_ids'] ?? []);

        return redirect()
            ->route('admin.groups.index')
            ->with('status', 'Guruh yaratildi.');
    }

    public function editGroup(Group $group): View
    {
        return view('admin.groups.edit', [
            'group' => $group->load('students'),
            'teachers' => $this->usersByRoles([Role::TEACHER, Role::SUPER_ADMIN]),
            'students' => $this->usersByRoles([Role::STUDENT]),
            'selectedStudentIds' => $group->students->pluck('id')->all(),
        ]);
    }

    public function updateGroup(Request $request, Group $group): RedirectResponse
    {
        $data = $this->validatedGroup($request, $group);

        $group->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'teacher_id' => $data['teacher_id'] ?? null,
            'status' => $data['status'],
        ]);

        $group->students()->sync($data['student_ids'] ?? []);

        return redirect()
            ->route('admin.groups.index')
            ->with('status', 'Guruh yangilandi.');
    }

    public function destroyGroup(Group $group): RedirectResponse
    {
        $group->delete();

        return redirect()
            ->route('admin.groups.index')
            ->with('status', "Guruh o'chirildi.");
    }

    public function courses(): View
    {
        return view('admin.courses.index', [
            'courses' => Course::query()
                ->with('teacher')
                ->latest()
                ->paginate(15),
        ]);
    }

    public function createCourse(): View
    {
        return view('admin.courses.create', [
            'teachers' => $this->usersByRoles([Role::TEACHER, Role::SUPER_ADMIN]),
        ]);
    }

    public function storeCourse(Request $request): RedirectResponse
    {
        Course::query()->create($this->validatedCourse($request));

        return redirect()
            ->route('admin.courses.index')
            ->with('status', 'Kurs yaratildi.');
    }

    public function editCourse(Course $course): View
    {
        return view('admin.courses.edit', [
            'course' => $course,
            'teachers' => $this->usersByRoles([Role::TEACHER, Role::SUPER_ADMIN]),
        ]);
    }

    public function updateCourse(Request $request, Course $course): RedirectResponse
    {
        $course->update($this->validatedCourse($request, $course));

        return redirect()
            ->route('admin.courses.index')
            ->with('status', 'Kurs yangilandi.');
    }

    public function destroyCourse(Course $course): RedirectResponse
    {
        $course->delete();

        return redirect()
            ->route('admin.courses.index')
            ->with('status', "Kurs o'chirildi.");
    }

    public function settings(): View
    {
        return $this->page('Sozlamalar');
    }

    public function roles(): View
    {
        return $this->page('Rollar');
    }

    public function reports(): View
    {
        return $this->page('Hisobotlar');
    }

    private function page(string $title, array $links = []): View
    {
        return view('platform.page', [
            'module' => 'AdminLab',
            'title' => $title,
            'links' => $links,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedUser(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'login' => [
                'required',
                'string',
                'max:255',
                'regex:/^[A-Za-z0-9_.-]+$/',
                Rule::unique(User::class)->ignore($user?->id),
            ],
            'password' => [
                $user ? 'nullable' : 'required',
                'confirmed',
                Rules\Password::defaults(),
            ],
            'role_id' => ['required', 'integer', Rule::exists('roles', 'id')],
            'status' => ['required', Rule::in(['active', 'inactive', 'blocked', 'pending'])],
            'group_ids' => ['array'],
            'group_ids.*' => ['integer', Rule::exists('groups', 'id')],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedGroup(Request $request, ?Group $group = null): array
    {
        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('groups', 'name')->ignore($group?->id),
            ],
            'description' => ['nullable', 'string'],
            'teacher_id' => ['nullable', 'integer', Rule::exists('users', 'id')],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'student_ids' => ['array'],
            'student_ids.*' => ['integer', Rule::exists('users', 'id')],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedCourse(Request $request, ?Course $course = null): array
    {
        return $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
                Rule::unique('courses', 'title')->ignore($course?->id),
            ],
            'description' => ['nullable', 'string'],
            'teacher_id' => ['nullable', 'integer', Rule::exists('users', 'id')],
            'status' => ['required', Rule::in(['draft', 'published', 'archived'])],
        ]);
    }

    private function testAveragePercent(User $user): int
    {
        $attempts = $user->testAttempts()
            ->where('max_score', '>', 0)
            ->get(['score', 'max_score']);

        if ($attempts->isEmpty()) {
            return 0;
        }

        return (int) round($attempts->avg(
            fn ($attempt): float => ((float) $attempt->score / max((float) $attempt->max_score, 1)) * 100,
        ));
    }

    /**
     * @return array<int, array{title: string, text: string, meta: string, icon: string, tone: string}>
     */
    private function timelineForUser(User $user, string $groupName): array
    {
        $logs = $user->activityLogs()
            ->latest('created_at')
            ->take(5)
            ->get();

        if ($logs->isEmpty()) {
            return [
                ['title' => 'Platformaga kirdi', 'text' => '', 'meta' => 'Bugun, 09:12', 'icon' => 'user-plus', 'tone' => 'green'],
                ['title' => '3-topshiriqni yubordi', 'text' => '', 'meta' => 'Bugun, 08:45', 'icon' => 'clipboard-check', 'tone' => 'blue'],
                ['title' => 'React modulini tugatdi', 'text' => '', 'meta' => 'Kecha, 17:30', 'icon' => 'check-circle', 'tone' => 'green'],
                ['title' => 'Testdan 72% oldi', 'text' => '', 'meta' => 'Kecha, 16:10', 'icon' => 'chart', 'tone' => 'violet'],
                ['title' => '2 marta login xatosi', 'text' => '', 'meta' => 'Kecha, 14:22', 'icon' => 'warning', 'tone' => 'rose'],
            ];
        }

        return $logs
            ->map(fn ($log): array => [
                'title' => $log->created_at?->diffForHumans() ?? 'Yaqinda',
                'text' => $this->activityLabel($log->action),
                'meta' => collect([$log->browser, $log->ip_address])->filter()->implode(' / '),
                'icon' => $this->activityIcon($log->action),
                'tone' => $this->activityTone($log->action),
            ])
            ->all();
    }

    /**
     * @return array<int, array{label: string, value: int}>
     */
    private function learningProgressForUser(User $user): array
    {
        if ($user->courses->isEmpty()) {
            return [
                ['label' => 'HTML/CSS', 'value' => 100],
                ['label' => 'JavaScript', 'value' => 76],
                ['label' => 'React', 'value' => 22],
                ['label' => 'Git/GitHub', 'value' => 54],
            ];
        }

        return $user->courses
            ->take(4)
            ->map(fn (Course $course): array => [
                'label' => str($course->title)->limit(18)->toString(),
                'value' => min(100, max(0, (int) ($course->pivot->progress_percent ?? 0))),
            ])
            ->values()
            ->all();
    }

    /**
     * @return array<int, int>
     */
    private function activityPointsForUser(User $user): array
    {
        $fallback = [31, 33, 49, 43, 52, 66, 87, 74, 58, 63, 41, 55, 67, 52, 36, 48, 72, 62];

        return collect(range(17, 0))
            ->map(function (int $daysBack) use ($user): int {
                $day = now()->subDays($daysBack);
                $count = $user->activityLogs()
                    ->whereBetween('created_at', [$day->copy()->startOfDay(), $day->copy()->endOfDay()])
                    ->count();

                return $count > 0 ? min(100, 35 + ($count * 15)) : 15;
            })
            ->values()
            ->map(fn (int $value, int $index): int => $value === 15 ? $fallback[$index] : $value)
            ->all();
    }

    /**
     * @return array<int, array{date: string, old: string, new: string, note: string}>
     */
    private function statusHistoryForUser(User $user): array
    {
        $history = $user->statusHistories()
            ->latest('created_at')
            ->take(3)
            ->get();

        if ($history->isEmpty()) {
            return [
                [
                    'date' => $user->updated_at?->format('Y-m-d H:i') ?? now()->format('Y-m-d H:i'),
                    'old' => str($user->status)->headline()->toString(),
                    'new' => str($user->status)->headline()->toString(),
                    'note' => 'Joriy status',
                ],
            ];
        }

        return $history
            ->map(fn ($item): array => [
                'date' => $item->created_at?->format('Y-m-d H:i') ?? now()->format('Y-m-d H:i'),
                'old' => str($item->old_status ?: $item->new_status)->headline()->toString(),
                'new' => str($item->new_status)->headline()->toString(),
                'note' => $item->note ?: ($item->reason ?: 'Status yangilandi'),
            ])
            ->all();
    }

    /**
     * @return array<int, array{device: string, platform: string, ip: string, last: string, status: string, tone: string}>
     */
    private function devicesForUser(User $user): array
    {
        $devices = $user->devices()
            ->latest('last_used_at')
            ->take(3)
            ->get();

        if ($devices->isEmpty()) {
            return [
                ['device' => 'Windows Laptop', 'platform' => "Toshkent, O'zbekiston", 'ip' => 'Chrome 124', 'last' => 'Bugun, 09:12', 'status' => 'Xavfsiz', 'tone' => 'green'],
                ['device' => 'Android Phone', 'platform' => "Toshkent, O'zbekiston", 'ip' => 'Chrome 124', 'last' => 'Kecha, 21:40', 'status' => 'Xavfsiz', 'tone' => 'green'],
            ];
        }

        return $devices
            ->map(fn ($device): array => [
                'device' => $device->browser ?: ($device->device_name ?: 'Unknown browser'),
                'platform' => $device->platform ?: 'Unknown',
                'ip' => $device->ip_address ?: '-',
                'last' => $device->last_used_at?->diffForHumans() ?? '-',
                'status' => $device->trusted ? 'Xavfsiz' : 'Tekshirish kerak',
                'tone' => $device->trusted ? 'green' : 'amber',
            ])
            ->all();
    }

    private function activityLabel(string $action): string
    {
        return match ($action) {
            'login' => 'Platformaga kirdi',
            'created' => 'Foydalanuvchi yaratildi',
            'profile_update' => "Profil ma'lumotlari yangilandi",
            'group_assigned' => 'Guruhga biriktirildi',
            'message_sent' => 'Xabar yuborildi',
            'blocked' => 'Foydalanuvchi bloklandi',
            'restored' => 'Foydalanuvchi tiklandi',
            'deleted' => 'Foydalanuvchi soft delete qilindi',
            'status_changed' => "Status o'zgartirildi",
            default => str($action)->replace('_', ' ')->headline()->toString(),
        };
    }

    private function activityIcon(string $action): string
    {
        return match ($action) {
            'login' => 'login',
            'blocked', 'deleted' => 'shield',
            'group_assigned' => 'group',
            'message_sent' => 'mail',
            'profile_update' => 'pencil',
            default => 'check-circle',
        };
    }

    private function activityTone(string $action): string
    {
        return match ($action) {
            'blocked', 'deleted' => 'rose',
            'status_changed' => 'amber',
            'group_assigned', 'message_sent', 'profile_update' => 'blue',
            default => 'green',
        };
    }

    private function teacherDirection(User $teacher, int $index): string
    {
        $courseTitle = $teacher->teachingCourses->first()?->title;

        if ($courseTitle) {
            return str($courseTitle)->before(' ')->limit(14)->toString();
        }

        return ['Frontend', 'Python', 'Backend', 'UI/UX', 'AI/ML', 'Java', 'Mobile'][$index % 7];
    }

    private function loadLabel(int $score): string
    {
        return match (true) {
            $score >= 91 => 'Kritik',
            $score >= 71 => 'Yuqori',
            $score >= 41 => 'Normal',
            default => 'Past',
        };
    }

    private function riskLabel(int $score): string
    {
        return match (true) {
            $score >= 80 => 'Yuqori',
            $score >= 55 => "O'rta",
            default => 'Past',
        };
    }

    /**
     * @return array{key: string, label: string}
     */
    private function studentRiskBadge(int $score): array
    {
        return match (true) {
            $score >= 75 => ['key' => 'critical', 'label' => 'Kritik'],
            $score >= 55 => ['key' => 'high', 'label' => 'Yuqori'],
            $score >= 35 => ['key' => 'medium', 'label' => "O'rta"],
            default => ['key' => 'low', 'label' => 'Past'],
        };
    }

    /**
     * @return array{key: string, label: string}
     */
    private function studentRecommendation(int $riskScore, int $progress): array
    {
        if ($riskScore >= 75) {
            return ['key' => 'rose', 'label' => "Qo'shimcha dars"];
        }

        if ($riskScore >= 55) {
            return ['key' => 'violet', 'label' => 'Mentor biriktirish'];
        }

        if ($progress < 55) {
            return ['key' => 'amber', 'label' => 'Material yuborish'];
        }

        if ($progress >= 85) {
            return ['key' => 'blue', 'label' => 'Peer mentor'];
        }

        return ['key' => 'green', 'label' => 'Normal'];
    }

    private function withStudentDemoRows($rows)
    {
        $demoRows = [
            ['name' => 'Aliyev Javohir', 'login' => 'javohir.aliyev', 'group' => 'Frontend-21', 'course' => 'Frontend Development', 'progress' => 68, 'last' => '3 soat oldin', 'tasks' => [12, 15], 'test' => 74, 'risk' => ['key' => 'medium', 'label' => "O'rta"], 'recommendation' => ['key' => 'blue', 'label' => 'Eslatma yuborish']],
            ['name' => 'Ismoilova Madina', 'login' => 'madina.ismoilova', 'group' => 'Marketing-11', 'course' => 'Digital Marketing', 'progress' => 22, 'last' => '14 kun oldin', 'tasks' => [4, 15], 'test' => 42, 'risk' => ['key' => 'high', 'label' => 'Yuqori'], 'recommendation' => ['key' => 'violet', 'label' => 'Mentor biriktirish']],
            ['name' => 'Xamidova Dilnoza', 'login' => 'dilnoza.xamidova', 'group' => 'Python-102', 'course' => 'Python Basics', 'progress' => 18, 'last' => '12 kun oldin', 'tasks' => [3, 14], 'test' => 38, 'risk' => ['key' => 'critical', 'label' => 'Kritik'], 'recommendation' => ['key' => 'rose', 'label' => "Qo'shimcha dars"]],
            ['name' => 'Saidov Behruz', 'login' => 'behruz.saidov', 'group' => 'Frontend-21', 'course' => 'React Pro', 'progress' => 91, 'last' => '1 soat oldin', 'tasks' => [15, 15], 'test' => 94, 'risk' => ['key' => 'low', 'label' => 'Past'], 'recommendation' => ['key' => 'blue', 'label' => 'Peer mentor']],
            ['name' => 'Usmonov Sardor', 'login' => 'sardor.usmonov', 'group' => 'Data-45', 'course' => 'Data Analytics', 'progress' => 49, 'last' => '2 kun oldin', 'tasks' => [8, 14], 'test' => 63, 'risk' => ['key' => 'medium', 'label' => "O'rta"], 'recommendation' => ['key' => 'amber', 'label' => 'Material yuborish']],
            ['name' => 'Karimova Dilnoza', 'login' => 'dilnoza.karimova', 'group' => 'Frontend-23', 'course' => 'JavaScript Basics', 'progress' => 76, 'last' => 'Bugun', 'tasks' => [13, 15], 'test' => 81, 'risk' => ['key' => 'low', 'label' => 'Past'], 'recommendation' => ['key' => 'green', 'label' => 'Normal']],
            ['name' => 'Raximov Alimardon', 'login' => 'alimardon.raximov', 'group' => 'AI Lab', 'course' => 'AI Fundamentals', 'progress' => 35, 'last' => '7 kun oldin', 'tasks' => [6, 16], 'test' => 55, 'risk' => ['key' => 'high', 'label' => 'Yuqori'], 'recommendation' => ['key' => 'blue', 'label' => 'Eslatma yuborish']],
        ];

        $existingNames = $rows->pluck('student.name')->filter()->values();

        foreach ($demoRows as $demo) {
            if ($rows->count() >= 7) {
                break;
            }

            if ($existingNames->contains($demo['name'])) {
                continue;
            }

            $rows->push([
                'student' => (object) [
                    'id' => null,
                    'name' => $demo['name'],
                    'login' => $demo['login'],
                    'email' => $demo['login'].'@dasturlab.local',
                    'is_demo' => true,
                ],
                'group' => $demo['group'],
                'course' => $demo['course'],
                'progress' => $demo['progress'],
                'last_activity' => $demo['last'],
                'tasks_done' => $demo['tasks'][0],
                'tasks_total' => $demo['tasks'][1],
                'test_average' => $demo['test'],
                'risk' => $demo['risk'],
                'recommendation' => $demo['recommendation'],
            ]);
        }

        return $rows;
    }

    private function withTeacherDemoRows($rows)
    {
        $demoRows = [
            ['name' => 'Karimov Akmal', 'email' => 'akmal.karimov@dasturlab.local', 'direction' => 'Frontend', 'groups' => 5, 'students' => 146, 'unchecked' => 83, 'response' => '18 soat', 'load' => ['key' => 'critical', 'label' => 'Kritik'], 'efficiency' => 84, 'status' => ['key' => 'active', 'label' => 'Active']],
            ['name' => 'Saidova Nilufar', 'email' => 'nilufar.saidova@dasturlab.local', 'direction' => 'Python', 'groups' => 2, 'students' => 61, 'unchecked' => 14, 'response' => '2.4 soat', 'load' => ['key' => 'normal', 'label' => 'Normal'], 'efficiency' => 91, 'status' => ['key' => 'active', 'label' => 'Active']],
            ['name' => "To'rayev Bekzod", 'email' => 'bekzod.torayev@dasturlab.local', 'direction' => 'Backend', 'groups' => 4, 'students' => 112, 'unchecked' => 39, 'response' => '5.8 soat', 'load' => ['key' => 'high', 'label' => 'Yuqori'], 'efficiency' => 78, 'status' => ['key' => 'active', 'label' => 'Active']],
            ['name' => 'Yuldasheva Madina', 'email' => 'madina.yuldasheva@dasturlab.local', 'direction' => 'UI/UX', 'groups' => 1, 'students' => 28, 'unchecked' => 4, 'response' => '1.5 soat', 'load' => ['key' => 'low', 'label' => 'Past'], 'efficiency' => 94, 'status' => ['key' => 'active', 'label' => 'Active']],
            ['name' => 'Rasulov Umid', 'email' => 'umid.rasulov@dasturlab.local', 'direction' => 'AI/ML', 'groups' => 3, 'students' => 87, 'unchecked' => 26, 'response' => '7.2 soat', 'load' => ['key' => 'high', 'label' => 'Yuqori'], 'efficiency' => 81, 'status' => ['key' => 'active', 'label' => 'Active']],
            ['name' => 'Qodirova Shohsanam', 'email' => 'shohsanam.qodirova@dasturlab.local', 'direction' => 'Java', 'groups' => 0, 'students' => 0, 'unchecked' => 0, 'response' => '-', 'load' => ['key' => 'leave', 'label' => "Ta'tilda"], 'efficiency' => 88, 'status' => ['key' => 'leave', 'label' => 'On leave']],
            ['name' => 'Xolmatov Elyor', 'email' => 'elyor.xolmatov@dasturlab.local', 'direction' => 'Mobile', 'groups' => 2, 'students' => 54, 'unchecked' => 31, 'response' => '12 soat', 'load' => ['key' => 'medium', 'label' => "O'rta"], 'efficiency' => 69, 'status' => ['key' => 'warning', 'label' => 'Warning']],
        ];

        $existingNames = $rows->pluck('teacher.name')->filter()->values();

        foreach ($demoRows as $demo) {
            if ($rows->count() >= 7) {
                break;
            }

            if ($existingNames->contains($demo['name'])) {
                continue;
            }

            $rows->push([
                'teacher' => (object) [
                    'id' => null,
                    'name' => $demo['name'],
                    'email' => $demo['email'],
                    'is_demo' => true,
                ],
                'direction' => $demo['direction'],
                'groups_count' => $demo['groups'],
                'students_count' => $demo['students'],
                'unchecked_count' => $demo['unchecked'],
                'response_time' => $demo['response'],
                'load_score' => [
                    'critical' => 92,
                    'high' => 76,
                    'medium' => 58,
                    'normal' => 48,
                    'low' => 31,
                    'leave' => 12,
                ][$demo['load']['key']] ?? 48,
                'load' => $demo['load'],
                'efficiency' => $demo['efficiency'],
                'status' => $demo['status'],
            ]);
        }

        return $rows;
    }

    /**
     * @param array<int, string> $roles
     */
    private function usersByRoles(array $roles)
    {
        return User::query()
            ->whereHas('roles', fn ($query) => $query->whereIn('name', $roles))
            ->orderBy('name')
            ->get();
    }

    private function emailFromLogin(string $login): string
    {
        return $login.'@dasturlab.local';
    }

    private function countUsersByRole(string $role): int
    {
        return User::query()
            ->where(function ($query) use ($role): void {
                $query
                    ->whereHas('roles', fn ($roles) => $roles->where('name', $role))
                    ->orWhereHas('primaryRole', fn ($primaryRole) => $primaryRole->where('name', $role));
            })
            ->count();
    }

    /**
     * @return array<int, array{label: string, value: int}>
     */
    private function userGrowthSeries(int $totalUsers): array
    {
        $labels = ['Yanvar', 'Fevral', 'Mart', 'Aprel', 'May', 'Iyun'];
        $weights = [0.62, 0.69, 0.77, 0.84, 0.92, 1.0];

        return collect($labels)
            ->map(fn (string $label, int $index): array => [
                'label' => $label,
                'value' => max((int) round($totalUsers * $weights[$index]), $index + 1),
            ])
            ->all();
    }
}


