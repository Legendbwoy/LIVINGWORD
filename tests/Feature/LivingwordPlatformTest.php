<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\Department;
use App\Models\FinancialCategory;
use App\Models\Meeting;
use App\Models\Member;
use App\Models\MonthlyTheme;
use App\Models\Program;
use App\Models\User;
use App\Services\Finance\LedgerService;
use App\Services\Membership\InvitationService;
use App\Services\Membership\MemberImportService;
use Database\Seeders\MinistrySeeder;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LivingwordPlatformTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndPermissionSeeder::class);
        $this->seed(MinistrySeeder::class);
    }

    public function test_public_pages_render_and_preserve_ministry_slogan(): void
    {
        foreach (['/', '/about', '/programs', '/programs?category=conference', '/themes', '/highlights', '/leaders', '/sermons', '/sermons?q=Christ', '/gallery', '/contact'] as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
        }

        $this->get('/')->assertSee('UNTIL MEN BECOME!');

        $this->post('/contact', [
            'name' => 'Visitor Kwame',
            'email' => 'kwame@example.com',
            'message' => 'I would like to visit this Sunday.',
        ])->assertSessionHas('success');
    }

    public function test_guests_cannot_access_member_or_admin_portals(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/admin/dashboard')->assertRedirect('/login');
    }

    public function test_regular_member_cannot_access_admin_dashboard_and_admin_cannot_access_member_portal(): void
    {
        $memberUser = User::where('email', 'grace.owusu@livingword.org')->firstOrFail();
        $adminUser = User::where('email', 'admin@livingword.org')->firstOrFail();

        $this->actingAs($memberUser)
            ->get('/dashboard')
            ->assertStatus(200);

        $this->actingAs($memberUser)
            ->get('/admin/dashboard')
            ->assertStatus(403);

        $this->actingAs($adminUser)
            ->get('/admin/dashboard')
            ->assertStatus(200);

        $this->actingAs($adminUser)
            ->get('/dashboard')
            ->assertStatus(403);
    }

    public function test_invitation_activation_creates_user_and_rejects_reuse(): void
    {
        $kofi = Member::where('member_number', 'LWM-2026-0003')->firstOrFail();
        $service = app(InvitationService::class);
        $created = $service->createForMember($kofi);

        $this->get("/activate/{$created['plain_token']}")
            ->assertStatus(200)
            ->assertSee($kofi->full_name);

        $this->post("/activate/{$created['plain_token']}", [
            'password' => 'SecretPass123!',
            'password_confirmation' => 'SecretPass123!',
            'accept_privacy' => '1',
        ])->assertRedirect('/dashboard');

        $kofi->refresh();
        $this->assertNotNull($kofi->user_id);

        // Reusing the same token as a guest must fail
        auth()->logout();
        $this->get("/activate/{$created['plain_token']}")
            ->assertStatus(200)
            ->assertSee('Invitation Link Invalid or Expired');
    }

    public function test_csv_import_detects_duplicates_and_commits_valid_rows(): void
    {
        $csv = "first_name,last_name,phone,email\n"
            . "Grace,Owusu,+233240000002,grace.owusu@livingword.org\n" // duplicate
            . "Daniel,Agyei,+233249998877,daniel.agyei@livingword.org\n"; // valid

        $tmp = tempnam(sys_get_temp_dir(), 'lwm_csv_');
        file_put_contents($tmp, $csv);

        $importService = app(MemberImportService::class);
        $preview = $importService->previewCsv($tmp);
        unlink($tmp);

        $this->assertSame(2, $preview['summary']['total']);
        $this->assertSame(1, $preview['summary']['duplicate']);
        $this->assertSame(1, $preview['summary']['valid']);

        $imported = $importService->commit($preview['rows']);
        $this->assertSame(1, $imported);
        $this->assertDatabaseHas('members', ['email' => 'daniel.agyei@livingword.org']);
    }

    public function test_monthly_theme_activation_command_activates_current_month(): void
    {
        $now = now('Africa/Accra');
        MonthlyTheme::where('year', $now->year)->where('month', $now->month)->update(['status' => 'scheduled']);

        $this->artisan('themes:activate')->assertExitCode(0);

        $this->assertDatabaseHas('monthly_themes', [
            'year' => $now->year,
            'month' => $now->month,
            'status' => 'published',
        ]);
    }

    public function test_program_registration_enforces_capacity(): void
    {
        $program = Program::create([
            'title' => 'Limited Workshop',
            'slug' => 'limited-workshop',
            'category' => 'bible_study',
            'event_type' => 'physical',
            'starts_at' => now()->addDays(5),
            'registration_required' => true,
            'registration_capacity' => 1,
            'status' => 'registration_open',
        ]);

        $kofi = Member::where('member_number', 'LWM-2026-0003')->firstOrFail();
        $kofiUser = app(InvitationService::class)->activate(
            app(InvitationService::class)->createForMember($kofi)['invitation'],
            'SecretPass123!'
        );
        $memberUser = User::where('email', 'grace.owusu@livingword.org')->firstOrFail();

        $this->actingAs($kofiUser)
            ->post("/programs/{$program->id}/register")
            ->assertSessionHas('success');

        $this->actingAs($memberUser)
            ->post("/programs/{$program->id}/register")
            ->assertSessionHasErrors('program');
    }

    public function test_jitsi_and_department_chat_enforce_authorization(): void
    {
        $wordDept = Department::where('slug', 'word-and-discipleship')->firstOrFail();
        $adminUser = User::where('email', 'admin@livingword.org')->firstOrFail();
        $memberUser = User::where('email', 'grace.owusu@livingword.org')->firstOrFail(); // in Worship, not Word

        $restrictedMeeting = Meeting::create([
            'title' => 'Word Dept Strategy',
            'category' => 'departmental',
            'department_id' => $wordDept->id,
            'host_user_id' => $adminUser->id,
            'meeting_provider' => 'jitsi',
            'provider_room_id' => 'livingword-word-dept-test',
            'starts_at' => now()->addHour(),
            'ends_at' => now()->addHours(2),
            'access_type' => 'department',
            'status' => 'scheduled',
        ]);

        $this->actingAs($memberUser)
            ->get("/meetings/{$restrictedMeeting->id}/join")
            ->assertStatus(403);

        $wordChat = Conversation::create([
            'type' => 'department',
            'title' => 'Word Dept Private',
            'department_id' => $wordDept->id,
            'created_by' => $adminUser->id,
            'status' => 'active',
        ]);

        $this->actingAs($memberUser)
            ->get("/community/{$wordChat->id}")
            ->assertStatus(403);
    }

    public function test_double_entry_finance_posts_balanced_journal_and_receipt(): void
    {
        $adminUser = User::where('email', 'admin@livingword.org')->firstOrFail();
        $category = FinancialCategory::where('slug', 'tithes')->firstOrFail();
        $ledger = app(LedgerService::class);

        $payment = $ledger->recordPayment([
            'donor_name' => 'Faithful Partner',
            'amount_minor' => 50000,
            'currency' => 'GHS',
            'payment_method' => 'bank_transfer',
            'category_id' => $category->id,
        ], $adminUser);

        $approved = $ledger->approveAndPost($payment, $adminUser);

        $this->assertSame('approved', $approved->verification_status);
        $this->assertNotNull($approved->receipt);
        $this->assertTrue($approved->journalEntry->isBalanced());
    }
}
