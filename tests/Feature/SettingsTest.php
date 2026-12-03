<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->markInstalled();
        $this->seed();
    }

    private function user(string $role): User
    {
        return User::query()->create([
            'role_id' => Role::query()->where('name', $role)->value('id'),
            'name' => ucfirst($role),
            'email' => $role.'@example.com',
            'username' => $role,
            'password' => 'Secret123',
        ]);
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'school_name' => 'Green Valley School',
            'currency_code' => 'PKR',
            'currency_symbol' => 'Rs',
            'timezone' => 'Asia/Karachi',
            'date_format' => 'd M Y',
            'mail_host' => 'smtp.example.com',
            'mail_port' => 587,
            'mail_username' => 'mailer@example.com',
            'mail_password' => 'SmtpSecret!',
            'mail_encryption' => 'tls',
            'mail_from_address' => 'office@example.com',
            'mail_from_name' => 'Green Valley School',
        ], $overrides);
    }

    public function test_admin_can_open_settings(): void
    {
        $this->actingAs($this->user('admin'))->get('/admin/settings')->assertOk()->assertSee('School Profile');
    }

    public function test_teacher_cannot_open_settings(): void
    {
        $this->actingAs($this->user('teacher'))->get('/admin/settings')->assertForbidden();
    }

    public function test_settings_are_saved_in_database(): void
    {
        $this->actingAs($this->user('admin'))
            ->put('/admin/settings', $this->payload())
            ->assertRedirect('/admin/settings');

        $this->assertSame('Green Valley School', Setting::valueFor('school_name'));
        $this->assertSame('smtp.example.com', Setting::valueFor('mail_host'));
    }

    public function test_smtp_password_is_encrypted_at_rest(): void
    {
        $this->actingAs($this->user('admin'))->put('/admin/settings', $this->payload());

        $raw = Setting::query()->where('key', 'mail_password')->value('value');

        $this->assertNotSame('SmtpSecret!', $raw);
        $this->assertSame('SmtpSecret!', Setting::valueFor('mail_password'));
    }

    public function test_blank_password_keeps_existing_smtp_password(): void
    {
        $admin = $this->user('admin');
        $this->actingAs($admin)->put('/admin/settings', $this->payload());
        $this->actingAs($admin)->put('/admin/settings', $this->payload(['mail_password' => '']));

        $this->assertSame('SmtpSecret!', Setting::valueFor('mail_password'));
    }

    public function test_seeder_does_not_overwrite_saved_settings(): void
    {
        $this->actingAs($this->user('admin'))->put('/admin/settings', $this->payload());
        $this->seed();

        $this->assertSame('Green Valley School', Setting::valueFor('school_name'));
    }
}
