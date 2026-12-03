<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->markInstalled();
        $this->seed();
    }

    private function makeUser(string $role = 'admin', bool $active = true): User
    {
        return User::query()->create([
            'role_id' => Role::query()->where('name', $role)->value('id'),
            'name' => 'Test '.$role,
            'email' => $role.'@example.com',
            'username' => $role.'user',
            'password' => 'Secret123',
            'is_active' => $active,
        ]);
    }

    public function test_user_can_log_in_with_username(): void
    {
        $this->makeUser();

        $this->post('/login', ['login' => 'adminuser', 'password' => 'Secret123'])
            ->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }

    public function test_user_can_log_in_with_email(): void
    {
        $this->makeUser();

        $this->post('/login', ['login' => 'admin@example.com', 'password' => 'Secret123'])
            ->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }

    public function test_wrong_password_is_rejected(): void
    {
        $this->makeUser();

        $this->post('/login', ['login' => 'adminuser', 'password' => 'wrong'])
            ->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_inactive_user_cannot_log_in(): void
    {
        $this->makeUser('admin', false);

        $this->post('/login', ['login' => 'adminuser', 'password' => 'Secret123'])
            ->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_dashboard_loads_for_admin(): void
    {
        $this->actingAs($this->makeUser())->get('/dashboard')->assertOk()->assertSee('Total Users');
    }

    public function test_logout_redirects_to_login_not_installer(): void
    {
        $this->actingAs($this->makeUser())->post('/logout')->assertRedirect('/login');
    }
}
