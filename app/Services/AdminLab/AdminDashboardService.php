<?php

namespace App\Services\AdminLab;

use App\Models\Course;
use App\Models\Group;
use App\Models\Role;
use App\Models\User;

class AdminDashboardService
{
    /**
     * @return array<string, mixed>
     */
    public function data(): array
    {
        $totalUsers = User::query()->count();
        $teacherCount = $this->countUsersByRole(Role::TEACHER);
        $studentCount = $this->countUsersByRole(Role::STUDENT);
        $groupCount = Group::query()->count();
        $courseCount = Course::query()->count();
        $activeUsers = User::query()->where('status', 'active')->count();
        $blockedUsers = User::query()->whereIn('status', ['inactive', 'blocked'])->count();
        $newUsers = User::query()->where('created_at', '>=', now()->subDays(30))->count();

        return [
            'stats' => [
                ['label' => 'Jami foydalanuvchilar soni', 'value' => $totalUsers, 'icon' => 'users', 'tone' => 'blue', 'trend' => $this->percentChange(User::class, 30), 'trend_direction' => 'up', 'url' => route('admin.users.index')],
                ['label' => "O'qituvchilar soni", 'value' => $teacherCount, 'icon' => 'teacher', 'tone' => 'violet', 'trend' => $this->rolePercent(Role::TEACHER), 'trend_direction' => 'up', 'url' => route('admin.users.index')],
                ['label' => 'Talabalar soni', 'value' => $studentCount, 'icon' => 'student', 'tone' => 'teal', 'trend' => $this->rolePercent(Role::STUDENT), 'trend_direction' => 'up', 'url' => route('admin.users.index')],
                ['label' => 'Guruhlar soni', 'value' => $groupCount, 'icon' => 'group', 'tone' => 'orange', 'trend' => $this->percentChange(Group::class, 30), 'trend_direction' => 'up', 'url' => route('admin.groups.index')],
                ['label' => 'Kurslar soni', 'value' => $courseCount, 'icon' => 'book', 'tone' => 'blue', 'trend' => $this->percentChange(Course::class, 30), 'trend_direction' => 'up', 'url' => route('admin.courses.index')],
                ['label' => 'Faol foydalanuvchilar', 'value' => $activeUsers, 'icon' => 'user-check', 'tone' => 'green', 'trend' => $this->ratio($activeUsers, $totalUsers), 'trend_direction' => 'up', 'url' => route('admin.users.index')],
                ['label' => 'Bloklangan foydalanuvchilar', 'value' => $blockedUsers, 'icon' => 'user-x', 'tone' => 'rose', 'trend' => $this->ratio($blockedUsers, $totalUsers), 'trend_direction' => 'down', 'url' => route('admin.users.index')],
                ['label' => 'Yangi foydalanuvchilar', 'value' => $newUsers, 'icon' => 'trend-up', 'tone' => 'cyan', 'trend' => $this->ratio($newUsers, $totalUsers), 'trend_direction' => 'up', 'url' => route('admin.users.index')],
            ],
            'actions' => [
                ['label' => 'Foydalanuvchi qo\'shish', 'url' => route('admin.users.create')],
                ['label' => 'Guruh yaratish', 'url' => route('admin.groups.create')],
                ['label' => 'Kurs yaratish', 'url' => route('admin.courses.create')],
            ],
            'chartData' => [
                'userGrowth' => $this->monthlySeries(User::class),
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
                ['label' => 'Bugun yangi foydalanuvchilar', 'value' => User::query()->whereDate('created_at', today())->count(), 'icon' => 'users', 'tone' => 'green', 'trend' => $this->percentChange(User::class, 1)],
                ['label' => 'Bugun yangi kurslar', 'value' => Course::query()->whereDate('created_at', today())->count(), 'icon' => 'book', 'tone' => 'violet', 'trend' => $this->percentChange(Course::class, 1)],
                ['label' => 'Faol guruhlar', 'value' => Group::query()->where('status', 'active')->count(), 'icon' => 'group', 'tone' => 'orange', 'meta' => $this->ratio(Group::query()->where('status', 'active')->count(), max($groupCount, 1))],
                ['label' => "O'rtacha faollik vaqti", 'value' => '-', 'icon' => 'clock', 'tone' => 'blue', 'trend' => '0%'],
                ['label' => 'Topshiriqlar bajarilishi', 'value' => '-', 'icon' => 'chart', 'tone' => 'rose', 'trend' => '0%'],
            ],
        ];
    }

    private function countUsersByRole(string $role): int
    {
        return User::query()
            ->where(fn ($query) => $query
                ->whereHas('roles', fn ($roles) => $roles->where('name', $role))
                ->orWhereHas('primaryRole', fn ($primaryRole) => $primaryRole->where('name', $role)))
            ->count();
    }

    private function rolePercent(string $role): string
    {
        return $this->ratio($this->countUsersByRole($role), max(User::query()->count(), 1));
    }

    private function ratio(int $value, int $total): string
    {
        return round(($value / max($total, 1)) * 100, 1).'%';
    }

    /**
     * @param class-string<\Illuminate\Database\Eloquent\Model> $model
     */
    private function percentChange(string $model, int $days): string
    {
        $current = $model::query()->where('created_at', '>=', now()->subDays($days))->count();
        $previous = $model::query()
            ->whereBetween('created_at', [now()->subDays($days * 2), now()->subDays($days)])
            ->count();

        if ($previous === 0) {
            return $current > 0 ? '100%' : '0%';
        }

        return round((($current - $previous) / $previous) * 100, 1).'%';
    }

    /**
     * @param class-string<\Illuminate\Database\Eloquent\Model> $model
     * @return array<int, array{label: string, value: int}>
     */
    private function monthlySeries(string $model): array
    {
        return collect(range(5, 0))
            ->map(function (int $monthsBack) use ($model): array {
                $date = now()->subMonths($monthsBack);

                return [
                    'label' => $date->translatedFormat('M'),
                    'value' => $model::query()
                        ->whereBetween('created_at', [$date->copy()->startOfMonth(), $date->copy()->endOfMonth()])
                        ->count(),
                ];
            })
            ->all();
    }
}
