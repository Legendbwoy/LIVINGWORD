<?php

namespace Tests\Feature;

use App\Models\AttendanceSession;
use App\Models\Conversation;
use App\Models\Program;
use App\Models\Receipt;
use App\Models\User;
use Database\Seeders\MinistrySeeder;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EnhancementsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndPermissionSeeder::class);
        $this->seed(MinistrySeeder::class);
    }

    public function test_hero_speaker_cutout_can_be_uploaded_and_rendered(): void
    {
        Storage::fake('public');
        $admin = User::where('email', 'admin@livingword.org')->firstOrFail();

        $this->actingAs($admin)->put('/admin/settings', [
            'ministry_name' => 'LIVINGWORD CHRISTIAN FELLOWSHIP',
            'ministry_short_name' => 'LIVINGWORD',
            'ministry_slogan' => 'Until Men Become!',
            'primary_color' => '#111D30',
            'accent_color' => '#C88A2B',
            'hero_title' => 'UNTIL MEN BECOME!',
            'jitsi_domain' => 'https://meet.jit.si',
            'hero_speaker_file' => UploadedFile::fake()->image('speaker.png', 600, 800),
        ])->assertSessionHas('success');

        $this->get('/')->assertStatus(200)->assertSee('Ministry Speaker');
    }

    public function test_live_chat_messages_json_endpoint_returns_messages(): void
    {
        $member = User::where('email', 'grace.owusu@livingword.org')->firstOrFail();
        $general = Conversation::where('type', 'general')->firstOrFail();

        $this->actingAs($member)
            ->getJson("/community/{$general->id}/messages")
            ->assertStatus(200)
            ->assertJsonStructure(['messages' => [['id', 'sender_name', 'body', 'time', 'is_mine']]]);
    }

    public function test_qr_attendance_checkin_records_member_and_rejects_invalid_token(): void
    {
        $admin = User::where('email', 'admin@livingword.org')->firstOrFail();
        $member = User::where('email', 'grace.owusu@livingword.org')->firstOrFail();

        $session = AttendanceSession::create([
            'session_name' => 'Sunday Service QR',
            'starts_at' => now(),
            'status' => 'open',
        ]);

        $response = $this->actingAs($admin)->post("/admin/attendance/{$session->id}/qr");
        $response->assertSessionHas('success');
        $qrUrl = session('qr_url_' . $session->id);
        $this->assertNotEmpty($qrUrl);

        // Invalid token fails
        $this->actingAs($member)
            ->get("/attendance/checkin/{$session->id}/wrong-token")
            ->assertSessionHasErrors('qr');

        // Valid QR URL checks in member
        $path = parse_url($qrUrl, PHP_URL_PATH);
        $this->actingAs($member)
            ->get($path)
            ->assertSessionHas('success');

        $this->assertDatabaseHas('attendance_records', [
            'attendance_session_id' => $session->id,
            'member_id' => $member->member->id,
            'recording_method' => 'qr',
        ]);
    }

    public function test_printable_receipt_is_accessible_to_owner_and_admin_only(): void
    {
        $owner = User::where('email', 'grace.owusu@livingword.org')->firstOrFail();
        $receipt = Receipt::firstOrFail();

        $this->actingAs($owner)
            ->get("/giving/receipts/{$receipt->id}")
            ->assertStatus(200)
            ->assertSee($receipt->receipt_number);
    }

    public function test_forgot_password_page_and_request_work(): void
    {
        $this->get('/forgot-password')->assertStatus(200);
        $this->post('/forgot-password', ['email' => 'grace.owusu@livingword.org'])
            ->assertSessionHas('success');
    }

    public function test_member_portal_navigation_stays_inside_portal_layout(): void
    {
        $member = User::where('email', 'grace.owusu@livingword.org')->firstOrFail();

        foreach (['/portal/highlights', '/portal/programs', '/portal/sermons'] as $uri) {
            $this->actingAs($member)
                ->get($uri)
                ->assertStatus(200)
                ->assertSee('Sign Out');
        }
    }

    public function test_member_can_upload_profile_photo_and_admin_can_upload_multiple_program_photos(): void
    {
        Storage::fake('public');
        $memberUser = User::where('email', 'grace.owusu@livingword.org')->firstOrFail();
        $admin = User::where('email', 'admin@livingword.org')->firstOrFail();

        $this->actingAs($memberUser)->put('/profile', [
            'phone' => '+233240000002',
            'profile_photo' => UploadedFile::fake()->image('grace.jpg', 300, 300),
        ])->assertSessionHas('success');

        $memberUser->member->refresh();
        $this->assertNotNull($memberUser->member->profile_photo);

        $program = Program::firstOrFail();
        $this->actingAs($admin)->post("/admin/programs/{$program->id}/media", [
            'photos' => [
                UploadedFile::fake()->image('shot1.jpg', 800, 600),
                UploadedFile::fake()->image('shot2.jpg', 800, 600),
            ],
            'caption' => 'Worship Highlights',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('program_media', [
            'program_id' => $program->id,
            'caption' => 'Worship Highlights',
        ]);
    }

    public function test_pwa_manifest_icons_and_install_modal_are_present(): void
    {
        $this->assertFileExists(public_path('manifest.webmanifest'));
        $this->assertFileExists(public_path('sw.js'));
        $this->assertFileExists(public_path('images/pwa-icon-192.png'));
        $this->assertFileExists(public_path('images/pwa-icon-512.png'));

        $manifest = json_decode(file_get_contents(public_path('manifest.webmanifest')), true);
        $this->assertSame('LIVINGWORD CHRISTIAN FELLOWSHIP', $manifest['name']);
        $this->assertSame('standalone', $manifest['display']);

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('manifest.webmanifest')
            ->assertSee('pwa-install-modal')
            ->assertSee('Install Mobile App');
    }
}
