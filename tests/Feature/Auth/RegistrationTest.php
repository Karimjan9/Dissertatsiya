<?php

namespace Tests\Feature\Auth;

use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'login' => 'testuser',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $this->assertTrue($this->app['auth']->user()->hasRole(Role::STUDENT));
        $this->assertSame('testuser', $this->app['auth']->user()->login);
        $this->assertDatabaseHas('roles', ['name' => Role::STUDENT]);
        $response->assertRedirect(route('dashboard', absolute: false));
    }
}
