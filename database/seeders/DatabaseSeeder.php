<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Permission;
use App\Models\Question;
use App\Models\Role;
use App\Models\Task;
use App\Models\TestLabTest;
use App\Models\User;
use App\Services\TeacherWorkloadService;
use App\Services\UserActivityService;
use App\Services\UserRiskService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $roles = [
            Role::ADMINISTRATOR => 'Administrator',
            Role::TEACHER => "O'qituvchi",
            Role::STUDENT => 'Talaba',
            Role::SUPER_ADMIN => 'Super admin / metodist',
        ];

        foreach ($roles as $name => $label) {
            Role::query()->updateOrCreate(
                ['name' => $name],
                ['label' => $label],
            );
        }

        $permissions = [
            'manage_users' => 'Foydalanuvchilarni boshqarish',
            'manage_roles' => 'Rollarni boshqarish',
            'manage_groups' => 'Guruhlarni boshqarish',
            'manage_courses' => 'Kurslarni boshqarish',
            'view_platform_statistics' => "Platforma statistikasini ko'rish",
            'block_users' => 'Foydalanuvchini bloklash',
            'view_students' => "Talabalarni ko'rish",
            'create_course' => 'Kurs yaratish',
            'check_assignments' => 'Topshiriqlarni tekshirish',
            'message_students' => 'Talabalarga xabar yuborish',
            'view_analytics' => "Analitikani ko'rish",
            'view_courses' => "Kurslarni ko'rish",
            'submit_tasks' => 'Masala yechimini yuborish',
            'take_tests' => 'Test topshirish',
            'view_own_progress' => "O'z progressini ko'rish",
        ];

        $permissionModels = collect($permissions)
            ->mapWithKeys(fn (string $label, string $name) => [
                $name => Permission::query()->updateOrCreate(
                    ['name' => $name],
                    ['label' => $label],
                ),
            ]);

        $rolePermissions = [
            Role::SUPER_ADMIN => array_keys($permissions),
            Role::ADMINISTRATOR => [
                'manage_users',
                'manage_roles',
                'manage_groups',
                'manage_courses',
                'view_platform_statistics',
                'block_users',
                'view_students',
                'message_students',
                'view_analytics',
            ],
            Role::TEACHER => [
                'view_students',
                'create_course',
                'check_assignments',
                'message_students',
                'view_analytics',
            ],
            Role::STUDENT => [
                'view_courses',
                'submit_tasks',
                'take_tests',
                'view_own_progress',
            ],
        ];

        foreach ($rolePermissions as $roleName => $permissionNames) {
            Role::query()
                ->where('name', $roleName)
                ->first()
                ?->permissions()
                ->sync($permissionModels->only($permissionNames)->pluck('id')->all());
        }

        $user = User::query()
            ->where('login', 'test')
            ->orWhere('email', 'test@example.com')
            ->first() ?? new User();

        $user->forceFill([
            'name' => 'Test User',
            'login' => 'test',
            'email' => 'test@dasturlab.local',
            'email_verified_at' => now(),
            'password' => Hash::make('testlab'),
            'status' => 'active',
        ])->save();

        $superAdminRole = Role::query()->where('name', Role::SUPER_ADMIN)->first();

        $user->forceFill([
            'role_id' => $superAdminRole?->id,
        ])->save();

        $user->roles()->syncWithoutDetaching([$superAdminRole?->id]);

        $demoAccounts = [
            [
                'name' => 'Demo Super Admin',
                'login' => 'superadmin',
                'role' => Role::SUPER_ADMIN,
            ],
            [
                'name' => 'Demo Administrator',
                'login' => 'admin',
                'role' => Role::ADMINISTRATOR,
            ],
            [
                'name' => "Demo O'qituvchi",
                'login' => 'teacher',
                'role' => Role::TEACHER,
            ],
            [
                'name' => 'Demo Talaba',
                'login' => 'student',
                'role' => Role::STUDENT,
            ],
        ];

        foreach ($demoAccounts as $account) {
            $role = Role::query()->where('name', $account['role'])->first();

            if (! $role) {
                continue;
            }

            $demoUser = User::query()->updateOrCreate(
                ['login' => $account['login']],
                [
                    'name' => $account['name'],
                    'email' => $account['login'].'@dasturlab.local',
                    'email_verified_at' => now(),
                    'password' => Hash::make($account['login'].'lab'),
                    'status' => 'active',
                    'role_id' => $role->id,
                ],
            );

            $demoUser->roles()->sync([$role->id]);
        }

        $course = Course::query()->firstOrCreate([
            'title' => 'Dasturlash asoslari',
        ], [
            'description' => 'DasturLab uchun demo kurs.',
            'teacher_id' => $user->id,
            'status' => 'published',
        ]);

        $module = CourseModule::query()->firstOrCreate([
            'course_id' => $course->id,
            'title' => 'Kirish',
        ], [
            'description' => 'Dasturlashga kirish moduli.',
            'order_number' => 1,
            'status' => 'active',
        ]);

        $lesson = $course->lessons()->firstOrCreate([
            'title' => "O'zgaruvchilar va arifmetik amallar",
        ], [
            'module_id' => $module->id,
            'content' => "O'zgaruvchi qiymat saqlash uchun ishlatiladi. Arifmetik amallar yordamida qiymatlar ustida hisoblash bajariladi.",
            'video_url' => null,
            'order_number' => 1,
        ]);

        $task = Task::query()->firstOrCreate([
            'slug' => 'ikki-son-yigindisi',
        ], [
            'course_id' => $course->id,
            'lesson_id' => $lesson->id,
            'title' => "Ikki son yig'indisi",
            'description' => "Berilgan ikkita butun sonning yig'indisini chiqaring.",
            'statement' => "Berilgan ikkita butun sonning yig'indisini chiqaring.",
            'input_format' => 'Bitta qatorda ikkita butun son a va b beriladi.',
            'output_format' => "a + b qiymatini chiqaring.",
            'sample_input' => '2 3',
            'sample_output' => '5',
            'constraints' => '-10^9 <= a, b <= 10^9',
            'difficulty' => 'easy',
            'topic' => 'Kirish',
            'time_limit' => 2000,
            'memory_limit' => 128000,
            'time_limit_ms' => 2000,
            'memory_limit_kb' => 128000,
            'is_active' => true,
        ]);

        $task->forceFill([
            'course_id' => $course->id,
            'lesson_id' => $lesson->id,
            'description' => $task->description ?: "Berilgan ikkita butun sonning yig'indisini chiqaring.",
            'time_limit' => $task->time_limit ?: 2000,
            'memory_limit' => $task->memory_limit ?: 128000,
        ])->save();

        $task->testCases()->firstOrCreate([
            'input_data' => '2 3',
            'expected_output' => '5',
        ], [
            'is_hidden' => false,
            'score' => 1,
        ]);

        $task->testCases()->firstOrCreate([
            'input_data' => '-4 10',
            'expected_output' => '6',
        ], [
            'is_hidden' => true,
            'score' => 1,
        ]);

        $test = TestLabTest::query()->firstOrCreate([
            'title' => 'Dasturlash asoslari diagnostik testi',
        ], [
            'course_id' => $course->id,
            'lesson_id' => $lesson->id,
            'description' => "O'zgaruvchi, shart operatori va kod natijasini tushunishni tekshiradi.",
            'topic' => 'Dasturlash asoslari',
            'duration_minutes' => 20,
            'duration' => 20,
            'total_score' => 3,
            'retry_allowed' => true,
            'is_active' => true,
        ]);

        $test->forceFill([
            'course_id' => $course->id,
            'lesson_id' => $lesson->id,
            'duration' => $test->duration ?: $test->duration_minutes,
            'total_score' => $test->total_score ?: 3,
        ])->save();

        $question = $test->questions()->firstOrCreate([
            'question_text' => "O'zgaruvchi nima?",
        ], [
            'type' => Question::SINGLE_CHOICE,
            'topic' => "O'zgaruvchilar",
            'points' => 1,
            'position' => 1,
        ]);
        $question->answers()->firstOrCreate(['answer_text' => "Qiymat saqlash uchun nomlangan joy"], ['is_correct' => true, 'position' => 1]);
        $question->answers()->firstOrCreate(['answer_text' => 'Faqat ekranga chiqarish buyrugi'], ['is_correct' => false, 'position' => 2]);

        $question = $test->questions()->firstOrCreate([
            'question_text' => 'Quyidagi kod natijasi nima?',
        ], [
            'type' => Question::CODE_OUTPUT,
            'topic' => 'Kod natijasi',
            'code_snippet' => "let x = 2;\nconsole.log(x + 3);",
            'points' => 1,
            'position' => 2,
        ]);
        $question->answers()->firstOrCreate(['answer_text' => '5'], ['is_correct' => true, 'position' => 1]);
        $question->answers()->firstOrCreate(['answer_text' => '23'], ['is_correct' => false, 'position' => 2]);

        $question = $test->questions()->firstOrCreate([
            'question_text' => 'PHP fayli qaysi teg bilan boshlanadi?',
        ], [
            'type' => Question::FILL_BLANK,
            'topic' => 'PHP sintaksisi',
            'points' => 1,
            'position' => 3,
        ]);
        $question->answers()->firstOrCreate(['answer_text' => '<?php'], ['is_correct' => true, 'position' => 1]);

        $user->courses()->syncWithoutDetaching([
            $course->id => [
                'status' => 'active',
                'progress_percent' => 68,
                'enrolled_at' => now()->subDays(20),
            ],
        ]);

        $user->statusHistories()->firstOrCreate([
            'new_status' => 'active',
            'reason' => 'seed',
        ], [
            'old_status' => null,
            'changed_by' => $user->id,
            'note' => "Demo foydalanuvchi aktivlashtirildi",
            'created_at' => now()->subDays(2),
        ]);

        $user->devices()->updateOrCreate([
            'fingerprint_hash' => sha1('seed-device-'.$user->id),
        ], [
            'device_name' => 'Demo browser',
            'device_type' => 'desktop',
            'browser' => 'Chrome',
            'platform' => 'Windows',
            'ip_address' => '127.0.0.1',
            'last_used_at' => now(),
            'trusted' => true,
        ]);

        if ($user->activityLogs()->where('action', 'login')->doesntExist()) {
            app(UserActivityService::class)->log($user, 'login', null, null, 'Demo login');
        }

        app(UserRiskService::class)->recalculate($user);
        app(TeacherWorkloadService::class)->recalculateAll();
    }
}
