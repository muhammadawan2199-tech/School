<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstallerTest extends TestCase
{
    use RefreshDatabase;

    public function test_any_page_redirects_to_installer_before_installation(): void
    {
        $this->markNotInstalled();

        $this->get('/dashboard')->assertRedirect('/install');
        $this->get('/login')->assertRedirect('/install');
    }

    public function test_installer_is_reachable_before_installation(): void
    {
        $this->markNotInstalled();

        $this->get('/install')->assertOk()->assertSee('Server check');
    }

    public function test_installer_returns_404_after_installation(): void
    {
        $this->markInstalled();

        $this->get('/install')->assertNotFound();
        $this->get('/install/database')->assertNotFound();
        $this->get('/install/admin')->assertNotFound();
        $this->post('/install/admin')->assertNotFound();
    }

    public function test_installed_app_never_redirects_to_installer(): void
    {
        $this->markInstalled();

        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/login')->assertOk();
    }
}
