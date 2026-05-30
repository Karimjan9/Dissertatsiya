<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Group;
use App\Models\Role;
use App\Models\Submission;
use App\Models\Task;
use App\Models\TeacherWorkload;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TeacherWorkloadService
{
    public function recalculate(User $teacher): TeacherWorkload
    {
        $teacherGroupIds = Group::query()
            ->where('teacher_id', $teacher->id)
            ->pluck('id');
        $groupsCount = $teacherGroupIds->count();
        $studentsCount = Group::query()
            ->whereIn('id', $teacherGroupIds)
            ->withCount('students')
            ->get()
            ->sum('students_count');
        $courseIds = Course::query()
            ->where('teacher_id', $teacher->id)
            ->pluck('id');
        $taskIds = Task::query()
            ->whereIn('course_id', $courseIds)
            ->pluck('id');
        $studentIds = DB::table('group_user')
            ->whereIn('group_id', $teacherGroupIds)
            ->pluck('user_id');
        $uncheckedSubmissionsCount = ($taskIds->isEmpty() && $studentIds->isEmpty())
            ? 0
            : Submission::query()
                ->whereIn('status', ['submitted', 'pending', 'Pending'])
                ->where(function ($query) use ($taskIds, $studentIds): void {
                    if ($taskIds->isNotEmpty()) {
                        $query->whereIn('task_id', $taskIds);
                    }

                    if ($studentIds->isNotEmpty()) {
                        $query->orWhereIn('user_id', $studentIds);
                    }
                })
                ->count();

        $loadScore = min(100, ($groupsCount * 12) + (int) round($studentsCount / 3) + (int) round($uncheckedSubmissionsCount / 4));
        $loadLevel = match (true) {
            $loadScore >= 75 => 'high',
            $loadScore >= 45 => 'medium',
            default => 'normal',
        };

        return TeacherWorkload::query()->updateOrCreate(
            ['user_id' => $teacher->id],
            [
                'groups_count' => $groupsCount,
                'students_count' => $studentsCount,
                'unchecked_submissions_count' => $uncheckedSubmissionsCount,
                'load_score' => $loadScore,
                'load_level' => $loadLevel,
                'calculated_at' => now(),
            ],
        );
    }

    public function recalculateAll(): int
    {
        $count = 0;

        User::query()
            ->where(function ($query): void {
                $query
                    ->whereHas('roles', fn ($roles) => $roles->where('name', Role::TEACHER))
                    ->orWhereHas('primaryRole', fn ($role) => $role->where('name', Role::TEACHER));
            })
            ->chunkById(100, function ($teachers) use (&$count): void {
                foreach ($teachers as $teacher) {
                    $this->recalculate($teacher);
                    $count++;
                }
            });

        return $count;
    }
}
