<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserRiskScore;

class UserRiskService
{
    public function recalculate(User $user): UserRiskScore
    {
        $score = 0;
        $reasons = [];

        $lastActivityAt = $user->activityLogs()
            ->latest('created_at')
            ->value('created_at') ?? $user->updated_at;
        $daysInactive = $lastActivityAt ? (int) now()->diffInDays($lastActivityAt) : 0;
        if ($daysInactive >= 14) {
            $score += 35;
            $reasons[] = "{$daysInactive} kundan beri platformaga kirmagan";
        } elseif ($daysInactive >= 7) {
            $score += 20;
            $reasons[] = "{$daysInactive} kundan beri platformaga kirmagan";
        }

        if ($user->submissions()->count() === 0) {
            $score += 20;
            $reasons[] = 'Topshiriq yubormagan';
        }

        $latestAttempt = $user->testAttempts()->latest()->first();
        if ($latestAttempt && (float) $latestAttempt->max_score > 0) {
            $percent = ((float) $latestAttempt->score / (float) $latestAttempt->max_score) * 100;
            if ($percent < 50) {
                $score += 20;
                $reasons[] = 'Test natijasi past';
            }
        }

        $failedLogins = $user->loginAttempts()
            ->where('successful', false)
            ->where('attempted_at', '>=', now()->subDays(7))
            ->count();

        if ($failedLogins >= 5) {
            $score += 15;
            $reasons[] = "{$failedLogins} marta noto'g'ri login urinish";
        }

        $averageProgress = $user->courses()->avg('course_user.progress_percent');
        if ($averageProgress !== null && $averageProgress < 20) {
            $score += 15;
            $reasons[] = 'Kurs progressi 20% dan past';
        }

        if ($user->status === 'blocked') {
            $score += 30;
            $reasons[] = 'Foydalanuvchi bloklangan';
        } elseif ($user->status === 'inactive') {
            $score += 15;
            $reasons[] = 'Foydalanuvchi inactive statusda';
        } elseif ($user->status === 'pending') {
            $score += 10;
            $reasons[] = 'Tasdiqlanishi kutilmoqda';
        }

        $score = min($score, 100);
        $level = match (true) {
            $score >= 70 => 'high',
            $score >= 35 => 'medium',
            default => 'low',
        };

        return UserRiskScore::query()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'score' => $score,
                'level' => $level,
                'reasons' => $reasons,
                'recommendation' => $this->recommendation($score, $reasons),
                'calculated_at' => now(),
            ],
        );
    }

    public function label(UserRiskScore $riskScore): string
    {
        if ($riskScore->score >= 70) {
            return 'Kursni tark etish xavfi yuqori';
        }

        if ($riskScore->score >= 50) {
            return 'Topshiriq bajarmayapti';
        }

        if ($riskScore->score >= 35) {
            return 'Kam faol';
        }

        return 'Normal';
    }

    public function recalculateAll(): int
    {
        $count = 0;

        User::query()->chunkById(100, function ($users) use (&$count): void {
            foreach ($users as $user) {
                $this->recalculate($user);
                $count++;
            }
        });

        return $count;
    }

    /**
     * @param array<int, string> $reasons
     */
    private function recommendation(int $score, array $reasons): string
    {
        if ($score >= 70) {
            return "O'qituvchi yoki mentor bilan bog'lash";
        }

        if (collect($reasons)->contains(fn (string $reason): bool => str_contains($reason, 'login'))) {
            return 'Akkaunt xavfsizligini tekshirish';
        }

        if ($score >= 35) {
            return 'Eslatma yuborish';
        }

        return 'Kuzatishda davom etish';
    }
}
