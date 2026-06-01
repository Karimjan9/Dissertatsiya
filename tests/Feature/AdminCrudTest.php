<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Group;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_displays_platform_counts(): void
    {
        $this->actingAsAdmin();
        $this->userWithRole(Role::TEACHER);
        $this->userWithRole(Role::TEACHER, ['status' => 'blocked']);
        $this->userWithRole(Role::STUDENT);
        $this->userWithRole(Role::STUDENT, ['status' => 'inactive']);

        Group::query()->create([
            'name' => 'Frontend-01',
            'status' => 'active',
        ]);

        Course::query()->create([
            'title' => 'PHP asoslari',
            'status' => 'published',
        ]);

        $response = $this->get(route('admin.dashboard'));

        $response->assertOk();
        $stats = collect($response->viewData('stats'))->keyBy('label');

        $this->assertSame(5, $stats['Jami foydalanuvchilar soni']['value']);
        $this->assertSame(2, $stats["O'qituvchilar soni"]['value']);
        $this->assertSame(2, $stats['Talabalar soni']['value']);
        $this->assertSame(1, $stats['Guruhlar soni']['value']);
        $this->assertSame(1, $stats['Kurslar soni']['value']);
        $this->assertSame(3, $stats['Faol foydalanuvchilar']['value']);
        $this->assertSame(2, $stats['Bloklangan foydalanuvchilar']['value']);
    }

    public function test_admin_can_view_risk_users_page(): void
    {
        $this->actingAsAdmin();
        $this->userWithRole(Role::STUDENT, ['status' => 'inactive', 'updated_at' => now()->subDays(10)]);
        $this->userWithRole(Role::STUDENT, ['status' => 'blocked', 'updated_at' => now()->subDays(16)]);

        $response = $this->get(route('admin.users.risk'));

        $response
            ->assertOk()
            ->assertSee('Xavf ostidagi foydalanuvchilar')
            ->assertSee('Smart ogohlantirishlar')
            ->assertSee('Tizim tavsiyalari');
    }

    public function test_admin_can_view_audit_users_page(): void
    {
        $this->actingAsAdmin();
        $this->userWithRole(Role::STUDENT, ['status' => 'blocked']);
        $this->userWithRole(Role::TEACHER, ['status' => 'inactive']);

        $response = $this->get(route('admin.users.audit'));

        $response
            ->assertOk()
            ->assertSee('Audit va shubhali akkauntlar')
            ->assertSee('Ehtimoliy takroriy akkauntlar')
            ->assertSee('Login xavfsizligi')
            ->assertSee('Faollik jurnali');
    }

    public function test_admin_can_view_main_teacher_page(): void
    {
        $this->actingAsAdmin();
        $teacher = $this->userWithRole(Role::TEACHER, ['name' => 'Karimov Akmal']);
        $student = $this->userWithRole(Role::STUDENT);
        $group = Group::query()->create([
            'name' => 'Frontend-21',
            'teacher_id' => $teacher->id,
            'status' => 'active',
        ]);
        $group->students()->sync([$student->id]);
        Course::query()->create([
            'title' => 'Frontend asoslari',
            'teacher_id' => $teacher->id,
            'status' => 'published',
        ]);

        $response = $this->get(route('admin.teachers.index'));

        $response
            ->assertOk()
            ->assertSeeText("O'qituvchilar", false)
            ->assertSee('Jami o&#039;qituvchilar', false)
            ->assertSeeText("O'qituvchilar ro'yxati", false)
            ->assertSeeText('Tezkor insightlar')
            ->assertSeeText('Karimov Akmal');
    }

    public function test_admin_can_view_corelab_ai_settings(): void
    {
        config()->set('services.openai.api_key', 'test-key');
        config()->set('services.openai.model', 'gpt-5.5');

        $this->actingAsAdmin();

        $response = $this->get(route('corelab.ai-settings'));

        $response
            ->assertOk()
            ->assertSee('AI API Settings')
            ->assertSee('Configured')
            ->assertSee('gpt-5.5')
            ->assertSee('Generation Logs');
    }

    public function test_admin_can_manage_users(): void
    {
        $this->actingAsAdmin();
        $teacherRole = $this->role(Role::TEACHER);
        $group = Group::query()->create([
            'name' => 'CS-101',
            'status' => 'active',
        ]);

        $this->get(route('admin.users.index'))->assertOk();
        $this->get(route('admin.users.create'))->assertOk();

        $response = $this->post(route('admin.users.store'), [
            'name' => 'Ali Valiyev',
            'login' => 'ali.teacher',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role_id' => $teacherRole->id,
            'status' => 'active',
            'group_ids' => [$group->id],
        ]);

        $response->assertRedirect(route('admin.users.index', absolute: false));
        $user = User::query()->where('login', 'ali.teacher')->firstOrFail();

        $this->get(route('admin.users.show', $user))
            ->assertOk()
            ->assertSee('Foydalanuvchi profili')
            ->assertSee('Risk score');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => 'ali.teacher@dasturlab.local',
            'role_id' => $teacherRole->id,
        ]);
        $this->assertDatabaseHas('group_user', [
            'group_id' => $group->id,
            'user_id' => $user->id,
        ]);

        $this->put(route('admin.users.update', $user), [
            'name' => 'Ali Teacher',
            'login' => 'ali.teacher2',
            'password' => null,
            'password_confirmation' => null,
            'role_id' => $teacherRole->id,
            'status' => 'inactive',
            'group_ids' => [],
        ])->assertRedirect(route('admin.users.index', absolute: false));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'login' => 'ali.teacher2',
            'status' => 'inactive',
        ]);

        $this->delete(route('admin.users.destroy', $user))
            ->assertRedirect(route('admin.users.index', absolute: false));

        $this->assertSoftDeleted('users', ['id' => $user->id]);
    }

    public function test_admin_can_manage_groups(): void
    {
        $this->actingAsAdmin();
        $teacher = $this->userWithRole(Role::TEACHER);
        $student = $this->userWithRole(Role::STUDENT);

        $this->get(route('admin.groups.index'))->assertOk();
        $this->get(route('admin.groups.create'))->assertOk();

        $this->post(route('admin.groups.store'), [
            'name' => 'Backend-01',
            'description' => 'Backend guruhi',
            'teacher_id' => $teacher->id,
            'status' => 'active',
            'student_ids' => [$student->id],
        ])->assertRedirect(route('admin.groups.index', absolute: false));

        $group = Group::query()->where('name', 'Backend-01')->firstOrFail();

        $this->assertDatabaseHas('group_user', [
            'group_id' => $group->id,
            'user_id' => $student->id,
        ]);

        $this->put(route('admin.groups.update', $group), [
            'name' => 'Backend-02',
            'description' => 'Yangilangan guruh',
            'teacher_id' => $teacher->id,
            'status' => 'inactive',
            'student_ids' => [],
        ])->assertRedirect(route('admin.groups.index', absolute: false));

        $this->assertDatabaseHas('groups', [
            'id' => $group->id,
            'name' => 'Backend-02',
            'status' => 'inactive',
        ]);

        $this->delete(route('admin.groups.destroy', $group))
            ->assertRedirect(route('admin.groups.index', absolute: false));

        $this->assertNull($group->fresh());
    }

    public function test_admin_can_manage_courses(): void
    {
        $this->actingAsAdmin();
        $teacher = $this->userWithRole(Role::TEACHER);

        $this->get(route('admin.courses.index'))->assertOk();
        $this->get(route('admin.courses.create'))->assertOk();

        $this->post(route('admin.courses.store'), [
            'title' => 'Laravel asoslari',
            'description' => 'Laravel CRUD va routing.',
            'teacher_id' => $teacher->id,
            'status' => 'draft',
        ])->assertRedirect(route('admin.courses.index', absolute: false));

        $course = Course::query()->where('title', 'Laravel asoslari')->firstOrFail();

        $this->put(route('admin.courses.update', $course), [
            'title' => 'Laravel amaliyoti',
            'description' => 'Yangilangan kurs.',
            'teacher_id' => $teacher->id,
            'status' => 'published',
        ])->assertRedirect(route('admin.courses.index', absolute: false));

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'title' => 'Laravel amaliyoti',
            'status' => 'published',
        ]);

        $this->delete(route('admin.courses.destroy', $course))
            ->assertRedirect(route('admin.courses.index', absolute: false));

        $this->assertNull($course->fresh());
    }

    private function actingAsAdmin(): User
    {
        return tap($this->userWithRole(Role::ADMINISTRATOR), fn (User $user) => $this->actingAs($user));
    }

    private function userWithRole(string $roleName, array $attributes = []): User
    {
        $role = $this->role($roleName);
        $user = User::factory()->create(['role_id' => $role->id, ...$attributes]);
        $user->roles()->attach($role);

        return $user;
    }

    private function role(string $roleName): Role
    {
        return Role::query()->firstOrCreate(
            ['name' => $roleName],
            ['label' => str($roleName)->headline()->toString()],
        );
    }
}
