<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\Settings\SiteSettingsService;
use Database\Seeders\MinistrySeeder;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CommsSettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndPermissionSeeder::class);
        $this->seed(MinistrySeeder::class);
    }

    public function test_super_admin_can_save_smtp_and_sms_settings_and_preserve_secrets_when_blank(): void
    {
        $admin = User::where('email', 'admin@livingword.org')->firstOrFail();

        $this->actingAs($admin)->put('/admin/settings', [
            'ministry_name' => 'LIVINGWORD CHRISTIAN FELLOWSHIP',
            'ministry_short_name' => 'LIVINGWORD',
            'ministry_slogan' => 'Until Men Become!',
            'primary_color' => '#111D30',
            'accent_color' => '#C88A2B',
            'hero_title' => 'UNTIL MEN BECOME!',
            'jitsi_domain' => 'https://meet.jit.si',
            'mail_mailer' => 'smtp',
            'mail_host' => 'smtp.example.org',
            'mail_port' => 587,
            'mail_encryption' => 'tls',
            'mail_username' => 'noreply@livingword.org',
            'mail_password' => 'super-secret-smtp',
            'mail_from_address' => 'noreply@livingword.org',
            'mail_from_name' => 'LivingWord Comms',
            'sms_enabled' => '1',
            'sms_provider' => 'arkesel',
            'sms_sender_id' => 'LIVINGWORD',
            'sms_api_key' => 'arkesel-secret-key',
        ])->assertSessionHas('success');

        // Re-save with blank secret fields -> existing secrets must be preserved
        $this->actingAs($admin)->put('/admin/settings', [
            'ministry_name' => 'LIVINGWORD CHRISTIAN FELLOWSHIP',
            'ministry_short_name' => 'LIVINGWORD',
            'ministry_slogan' => 'Until Men Become!',
            'primary_color' => '#111D30',
            'accent_color' => '#C88A2B',
            'hero_title' => 'UNTIL MEN BECOME!',
            'jitsi_domain' => 'https://meet.jit.si',
            'mail_mailer' => 'smtp',
            'mail_host' => 'smtp.example.org',
            'mail_port' => 587,
            'mail_encryption' => 'tls',
            'sms_enabled' => '1',
            'sms_provider' => 'arkesel',
            'sms_sender_id' => 'LIVINGWORD',
        ])->assertSessionHas('success');

        $svc = app(SiteSettingsService::class);
        $this->assertSame('super-secret-smtp', $svc->get('mail_password'));
        $this->assertSame('arkesel-secret-key', $svc->get('sms_api_key'));
    }

    public function test_admin_can_dispatch_test_email_and_test_sms(): void
    {
        Http::fake([
            'https://sms.arkesel.com/*' => Http::response(['status' => 'success'], 200),
        ]);

        $admin = User::where('email', 'admin@livingword.org')->firstOrFail();

        app(SiteSettingsService::class)->setMany([
            'sms_enabled' => '1',
            'sms_provider' => 'arkesel',
            'sms_sender_id' => 'LIVINGWORD',
            'sms_api_key' => 'test-key',
        ]);

        $this->actingAs($admin)
            ->post('/admin/settings/test-email', ['test_email' => 'pastor@livingword.org'])
            ->assertSessionHas('success');

        $this->actingAs($admin)
            ->post('/admin/settings/test-sms', ['test_phone' => '+233240000001'])
            ->assertSessionHas('success');

        Http::assertSent(fn ($req) => str_contains($req->url(), 'sms.arkesel.com') && $req['sender'] === 'LIVINGWORD');
    }
}
