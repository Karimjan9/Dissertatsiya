<?php

namespace App\Domain\Core;

use App\Models\Submission;
use App\Models\Task;
use App\Models\User;
use App\Services\JudgeLabGraderService;

class JudgeEngine
{
    public function __construct(
        private readonly JudgeLabGraderService $grader,
    ) {}

    public function grade(User $student, Task $task, string $language, string $sourceCode): Submission
    {
        return $this->grader->grade($student, $task, $language, $sourceCode);
    }
}
