<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\MinistrySeeder;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndPermissionSeeder::class);
        $this->seed(MinistrySeeder::class);
    }

    public function test_non_super_admin_cannot_access_system_settings(): void
    {
        $member = User::where('email', 'grace.owusu@livingword.org')->firstOrFail();

        $this->actingAs($member)->get('/admin/settings')->assertStatus(403);
    }

    public function test_super_admin_can_configure_branding_logo_hero_and_backgrounds(): void
    {
        Storage::fake('public');
        $admin = User::where('email', 'admin@livingword.org')->firstOrFail();

        $this->actingAs($admin)->get('/admin/settings')->assertStatus(200);

        $logo = UploadedFile::fake()->image('logo.png', 200, 200);
        $heroBg = UploadedFile::fake()->image('hero.jpg', 1600, 900);

        $this->actingAs($admin)->put('/admin/settings', [
            'ministry_name' => 'LIVINGWORD GLOBAL',
            'ministry_short_name' => 'LW GLOBAL',
            'ministry_slogan' => 'Until Men Become!',
            'primary_color' => '#0F172A',
            'accent_color' => '#D4AF37',
            'announcement_enabled' => '1',
            'announcement_text' => 'Special Revival Week Starts Sunday!',
            'hero_badge' => 'GLOBAL MANDATE',
            'hero_title' => 'RAISING KINGDOM SONS',
            'hero_subtitle' => 'Transformed by the Word and Spirit.',
            'hero_cta_text' => 'Join Us',
            'hero_cta_url' => '/about',
            'jitsi_domain' => 'https://meet.jit.si',
            'logo_file' => $logo,
            'hero_bg_file' => $heroBg,
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('settings', ['key' => 'hero_title', 'value' => 'RAISING KINGDOM SONS']);

        $home = $this->get('/');
        $home->assertStatus(200)
            ->assertSee('RAISING KINGDOM SONS')
            ->assertSee('Special Revival Week Starts Sunday!')
            ->assertSee('LIVINGWORD GLOBAL')
            ->assertSee('site-branding/');
    }
}
