<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_user_is_redirected_to_admin_lab_dashboard(): void
    {
        $user = $this->userWithRole(Role::ADMINISTRATOR);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertRedirect(route('admin.dashboard', absolute: false));
    }

    public function test_student_cannot_access_admin_lab(): void
    {
        $user = $this->userWithRole(Role::STUDENT);

        $response = $this->actingAs($user)->get('/admin/dashboard');

        $response->assertForbidden();
    }

    public function test_inactive_user_is_redirected_to_login(): void
    {
        $user = $this->userWithRole(Role::STUDENT, ['status' => 'inactive']);

        $response = $this->actingAs($user)->get('/student/dashboard');

        $response->assertRedirect(route('login', absolute: false));
        $this->assertGuest();
    }

    private function userWithRole(string $roleName, array $attributes = []): User
    {
        $role = Role::query()->create([
            'name' => $roleName,
            'label' => str($roleName)->headline()->toString(),
        ]);

        $user = User::factory()->create($attributes);
        $user->roles()->attach($role);

        return $user;
    }
}
