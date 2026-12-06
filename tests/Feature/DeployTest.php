<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/** Setelan produksi (hosting Railway): akun uji tidak dibocorkan, seed aman, HTTPS di belakang proxy. */
class DeployTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_shows_test_accounts_outside_production(): void
    {
        $this->get('/login')->assertOk()->assertSee('Akun uji');
    }

    public function test_login_page_hides_test_accounts_in_production(): void
    {
        $this->app['env'] = 'production';

        $this->get('/login')->assertOk()->assertDontSee('Akun uji')->assertDontSee('pj@edusync.test');
    }

    public function test_seed_command_skips_when_data_already_exists(): void
    {
        User::factory()->create();

        $this->artisan('edusync:seed-awal')->expectsOutput('Data sudah ada, seed dilewati.')->assertExitCode(0);
        $this->assertSame(0, Room::count());
    }

    public function test_seed_command_refuses_default_password_in_production(): void
    {
        $this->app['env'] = 'production';
        config(['edusync.seed_password' => 'password']);

        $this->artisan('edusync:seed-awal')->assertExitCode(1);
        $this->assertSame(0, User::count());
    }

    public function test_seed_command_uses_seed_password_in_production(): void
    {
        $this->app['env'] = 'production';
        config(['edusync.seed_password' => 'KataSandiKuat-2026']);

        $this->artisan('edusync:seed-awal')->assertExitCode(0);

        $pj = User::where('email', 'pj@edusync.test')->firstOrFail();
        $this->assertTrue(Hash::check('KataSandiKuat-2026', $pj->password));
        $this->assertFalse(Hash::check('password', $pj->password));
        $this->assertSame(3, User::count());
    }

    public function test_urls_use_https_behind_a_proxy(): void
    {
        $this->withHeaders(['X-Forwarded-Proto' => 'https', 'X-Forwarded-Port' => '443'])
            ->get('/login')
            ->assertOk()
            ->assertSee('https://localhost/login', false);
    }
}
