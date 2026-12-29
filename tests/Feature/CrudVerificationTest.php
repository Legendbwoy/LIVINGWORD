<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\Department;
use App\Models\FinancialCategory;
use App\Models\Leader;
use App\Models\Meeting;
use App\Models\Member;
use App\Models\MonthlyTheme;
use App\Models\Payment;
use App\Models\PrayerRequest;
use App\Models\Program;
use App\Models\Sermon;
use App\Models\User;
use App\Models\WeeklyHighlight;
use Database\Seeders\MinistrySeeder;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrudVerificationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndPermissionSeeder::class);
        $this->seed(MinistrySeeder::class);
        $this->admin = User::where('email', 'admin@livingword.org')->firstOrFail();
    }

    public function test_members_crud(): void
    {
        $this->actingAs($this->admin)->get('/admin/members')->assertStatus(200);

        $this->actingAs($this->admin)->post('/admin/members', [
            'first_name' => 'Samuel',
            'last_name' => 'Osei',
            'phone' => '+233245551122',
            'email' => 'samuel.osei@livingword.org',
        ])->assertSessionHas('success');

        $member = Member::where('email', 'samuel.osei@livingword.org')->firstOrFail();

        $this->actingAs($this->admin)->put("/admin/members/{$member->id}", [
            'first_name' => 'Samuel',
            'last_name' => 'Osei-Mensah',
            'phone' => '+233245551122',
            'email' => 'samuel.osei@livingword.org',
            'status' => 'active',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('members', ['id' => $member->id, 'last_name' => 'Osei-Mensah']);

        $this->actingAs($this->admin)->delete("/admin/members/{$member->id}")->assertSessionHas('success');
        $this->assertSoftDeleted('members', ['id' => $member->id]);
    }

    public function test_departments_and_leaders_crud(): void
    {
        $this->actingAs($this->admin)->get('/admin/departments')->assertStatus(200);

        $this->actingAs($this->admin)->post('/admin/departments', [
            'name' => 'Media & Technical',
            'meeting_schedule' => 'Sundays 7 AM',
        ])->assertSessionHas('success');

        $dept = Department::where('name', 'Media & Technical')->firstOrFail();

        $this->actingAs($this->admin)->put("/admin/departments/{$dept->id}", [
            'name' => 'Media & Broadcast',
            'meeting_schedule' => 'Saturdays 5 PM',
            'status' => 'active',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('departments', ['id' => $dept->id, 'name' => 'Media & Broadcast']);

        $kofi = Member::where('member_number', 'LWM-2026-0003')->firstOrFail();
        $this->actingAs($this->admin)->post('/admin/leaders', [
            'member_id' => $kofi->id,
            'department_id' => $dept->id,
            'title' => 'Media Lead',
            'public_visibility' => '1',
        ])->assertSessionHas('success');

        $leader = Leader::where('member_id', $kofi->id)->firstOrFail();

        $this->actingAs($this->admin)->put("/admin/leaders/{$leader->id}", [
            'title' => 'Head of Media',
            'status' => 'active',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('leaders', ['id' => $leader->id, 'title' => 'Head of Media']);

        $this->actingAs($this->admin)->delete("/admin/leaders/{$leader->id}")->assertSessionHas('success');
        $this->assertSoftDeleted('leaders', ['id' => $leader->id]);

        $this->actingAs($this->admin)->delete("/admin/departments/{$dept->id}")->assertSessionHas('success');
        $this->assertSoftDeleted('departments', ['id' => $dept->id]);
    }

    public function test_themes_and_highlights_crud(): void
    {
        $this->actingAs($this->admin)->get('/admin/themes')->assertStatus(200);

        $this->actingAs($this->admin)->post('/admin/themes', [
            'title' => 'SEASON OF FRUITFULNESS',
            'month' => 5,
            'year' => 2027,
            'primary_scripture' => 'John 15:5',
            'status' => 'draft',
        ])->assertSessionHas('success');

        $theme = MonthlyTheme::where('year', 2027)->where('month', 5)->firstOrFail();

        $this->actingAs($this->admin)->put("/admin/themes/{$theme->id}", [
            'title' => 'ABIDING IN THE VINE',
            'primary_scripture' => 'John 15:5-8',
            'status' => 'scheduled',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('monthly_themes', ['id' => $theme->id, 'title' => 'ABIDING IN THE VINE']);

        $this->actingAs($this->admin)->post('/admin/highlights', [
            'monthly_theme_id' => $theme->id,
            'week_number' => 1,
            'title' => 'Connected to the Source',
            'scripture' => 'John 15:4',
            'body' => 'Abide in Him daily.',
            'status' => 'published',
        ])->assertSessionHas('success');

        $highlight = WeeklyHighlight::where('monthly_theme_id', $theme->id)->firstOrFail();

        $this->actingAs($this->admin)->put("/admin/highlights/{$highlight->id}", [
            'week_number' => 1,
            'title' => 'Bearing Lasting Fruit',
            'scripture' => 'John 15:5',
            'body' => 'Updated teaching.',
            'status' => 'published',
        ])->assertSessionHas('success');

        $this->actingAs($this->admin)->delete("/admin/highlights/{$highlight->id}")->assertSessionHas('success');
        $this->assertSoftDeleted('weekly_highlights', ['id' => $highlight->id]);

        $this->actingAs($this->admin)->delete("/admin/themes/{$theme->id}")->assertSessionHas('success');
        $this->assertSoftDeleted('monthly_themes', ['id' => $theme->id]);
    }

    public function test_programs_attendance_sermons_meetings_announcements_prayer_and_finance_crud(): void
    {
        // Programs
        $this->actingAs($this->admin)->post('/admin/programs', [
            'title' => 'Youth Empowerment Day',
            'category' => 'conference',
            'event_type' => 'physical',
            'starts_at' => now()->addDays(15)->format('Y-m-d\TH:i'),
            'status' => 'published',
        ])->assertSessionHas('success');
        $program = Program::where('title', 'Youth Empowerment Day')->firstOrFail();
        $this->actingAs($this->admin)->put("/admin/programs/{$program->id}", [
            'title' => 'Youth Empowerment Summit',
            'category' => 'conference',
            'event_type' => 'hybrid',
            'starts_at' => now()->addDays(15)->format('Y-m-d\TH:i'),
            'status' => 'registration_open',
        ])->assertSessionHas('success');
        $this->actingAs($this->admin)->delete("/admin/programs/{$program->id}")->assertSessionHas('success');
        $this->assertSoftDeleted('programs', ['id' => $program->id]);

        // Attendance
        $this->actingAs($this->admin)->post('/admin/attendance', [
            'session_name' => 'Sunday Morning Service',
            'starts_at' => now()->format('Y-m-d\TH:i'),
        ])->assertSessionHas('success');
        $session = AttendanceSession::where('session_name', 'Sunday Morning Service')->firstOrFail();
        $member = Member::firstOrFail();
        $this->actingAs($this->admin)->post("/admin/attendance/{$session->id}/record", ['member_id' => $member->id])->assertSessionHas('success');
        $record = AttendanceRecord::where('attendance_session_id', $session->id)->firstOrFail();
        $this->actingAs($this->admin)->delete("/admin/attendance-records/{$record->id}")->assertSessionHas('success');
        $this->actingAs($this->admin)->delete("/admin/attendance/{$session->id}")->assertSessionHas('success');

        // Sermons
        $this->actingAs($this->admin)->post('/admin/sermons', [
            'title' => 'Walking in Wisdom',
            'speaker' => 'Pastor Emmanuel Mensah',
            'sermon_date' => now()->toDateString(),
        ])->assertSessionHas('success');
        $sermon = Sermon::where('title', 'Walking in Wisdom')->firstOrFail();
        $this->actingAs($this->admin)->put("/admin/sermons/{$sermon->id}", [
            'title' => 'Walking in Divine Wisdom',
            'speaker' => 'Pastor Emmanuel Mensah',
            'sermon_date' => now()->toDateString(),
            'status' => 'published',
        ])->assertSessionHas('success');
        $this->actingAs($this->admin)->delete("/admin/sermons/{$sermon->id}")->assertSessionHas('success');

        // Meetings
        $this->actingAs($this->admin)->post('/admin/meetings', [
            'title' => 'Prayer Watch Online',
            'category' => 'prayer',
            'starts_at' => now()->addDay()->format('Y-m-d\TH:i'),
            'ends_at' => now()->addDay()->addHour()->format('Y-m-d\TH:i'),
            'access_type' => 'all_members',
        ])->assertSessionHas('success');
        $meeting = Meeting::where('title', 'Prayer Watch Online')->firstOrFail();
        $this->actingAs($this->admin)->put("/admin/meetings/{$meeting->id}", [
            'title' => 'Prayer Watch Live',
            'starts_at' => now()->addDay()->format('Y-m-d\TH:i'),
            'ends_at' => now()->addDay()->addHour()->format('Y-m-d\TH:i'),
            'access_type' => 'all_members',
            'status' => 'live',
        ])->assertSessionHas('success');
        $this->actingAs($this->admin)->delete("/admin/meetings/{$meeting->id}")->assertSessionHas('success');

        // Announcements
        $this->actingAs($this->admin)->post('/admin/announcements', [
            'title' => 'Fasting Week',
            'body' => 'Starts Monday at 6 AM.',
        ])->assertSessionHas('success');
        $ann = Announcement::where('title', 'Fasting Week')->firstOrFail();
        $this->actingAs($this->admin)->put("/admin/announcements/{$ann->id}", [
            'title' => 'Corporate Fasting Week',
            'body' => 'Updated schedule.',
        ])->assertSessionHas('success');
        $this->actingAs($this->admin)->delete("/admin/announcements/{$ann->id}")->assertSessionHas('success');

        // Prayer Request delete
        $prayer = PrayerRequest::firstOrFail();
        $this->actingAs($this->admin)->patch("/admin/prayer-requests/{$prayer->id}/status", ['status' => 'praying'])->assertSessionHas('success');
        $this->actingAs($this->admin)->delete("/admin/prayer-requests/{$prayer->id}")->assertSessionHas('success');

        // Finance: unapproved can be deleted; approved cannot
        $cat = FinancialCategory::firstOrFail();
        $this->actingAs($this->admin)->post('/admin/finance', [
            'donor_name' => 'Test Giver',
            'amount_ghs' => 100,
            'payment_method' => 'cash',
            'category_id' => $cat->id,
        ])->assertSessionHas('success');
        $unapproved = Payment::where('donor_name', 'Test Giver')->firstOrFail();
        $this->actingAs($this->admin)->delete("/admin/finance/{$unapproved->id}")->assertSessionHas('success');

        $approved = Payment::where('verification_status', 'approved')->firstOrFail();
        $this->actingAs($this->admin)->delete("/admin/finance/{$approved->id}")->assertSessionHasErrors('payment');
    }
}
