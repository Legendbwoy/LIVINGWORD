<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\AuditLog;
use App\Models\Department;
use App\Models\FinancialCategory;
use App\Models\Invitation;
use App\Models\Leader;
use App\Models\Meeting;
use App\Models\Member;
use App\Models\MonthlyTheme;
use App\Models\Payment;
use App\Models\PrayerRequest;
use App\Models\Program;
use App\Models\ProgramMedia;
use App\Models\Sermon;
use App\Models\SermonCategory;
use App\Models\WeeklyHighlight;
use App\Services\Comms\SmsProviderInterface;
use App\Services\Finance\LedgerService;
use App\Services\Meetings\MeetingProviderInterface;
use App\Services\Membership\InvitationService;
use App\Services\Membership\MemberImportService;
use App\Services\Settings\SiteSettingsService;
use App\Services\Themes\ThemeActivationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        $metrics = [
            'total_members' => Member::count(),
            'activated_accounts' => Member::whereNotNull('user_id')->count(),
            'upcoming_programs' => Program::upcoming()->count(),
            'published_highlights' => WeeklyHighlight::published()->count(),
            'scheduled_meetings' => Meeting::where('status', 'scheduled')->count(),
            'open_prayers' => PrayerRequest::whereIn('status', ['open', 'assigned'])->count(),
            'total_giving_minor' => (int) Payment::where('verification_status', 'approved')->sum('amount_minor'),
            'pending_approvals' => Payment::where('verification_status', '!=', 'approved')->count(),
        ];

        $recentAuditLogs = AuditLog::with('user')->latest()->limit(8)->get();

        return view('admin.dashboard', compact('metrics', 'recentAuditLogs'));
    }

    // --- MEMBERS, CSV IMPORT & INVITATIONS ---
    public function members(Request $request)
    {
        $query = Member::with(['departments', 'latestInvitation']);

        if ($search = $request->string('search')->toString()) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('member_number', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $members = $query->latest()->paginate(15)->withQueryString();
        $departments = Department::orderBy('name')->get();

        return view('admin.members', compact('members', 'departments'));
    }

    public function storeMember(Request $request, MemberImportService $importService)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'unique:members,email'],
            'gender' => ['nullable', 'string', 'max:30'],
            'date_of_birth' => ['nullable', 'date'],
            'address' => ['nullable', 'string'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'profile_photo' => ['nullable', 'image', 'max:2048'],
        ]);

        $photoPath = $request->hasFile('profile_photo')
            ? $request->file('profile_photo')->store('profile-photos', 'public')
            : null;

        $member = Member::create([
            'member_number' => $importService->generateMemberNumber(),
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'phone' => $data['phone'],
            'email' => $data['email'] ?? null,
            'gender' => $data['gender'] ?? null,
            'date_of_birth' => $data['date_of_birth'] ?? null,
            'address' => $data['address'] ?? null,
            'profile_photo' => $photoPath,
            'date_joined' => now('Africa/Accra')->toDateString(),
            'status' => 'active',
        ]);

        if (!empty($data['department_id'])) {
            $member->departments()->attach($data['department_id'], [
                'position' => 'member',
                'joined_at' => now('Africa/Accra')->toDateString(),
                'status' => 'active',
            ]);
        }

        AuditLog::record('member.created', $member);

        return back()->with('success', "Member {$member->full_name} ({$member->member_number}) added.");
    }

    public function updateMember(Request $request, Member $member)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'unique:members,email,' . $member->id],
            'gender' => ['nullable', 'string', 'max:30'],
            'status' => ['required', 'in:active,inactive,transferred,deceased'],
            'address' => ['nullable', 'string'],
            'profile_photo' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('profile_photo')) {
            $data['profile_photo'] = $request->file('profile_photo')->store('profile-photos', 'public');
        } else {
            unset($data['profile_photo']);
        }

        $member->update($data);
        AuditLog::record('member.updated', $member);

        return back()->with('success', "Member {$member->full_name} updated.");
    }

    public function destroyMember(Member $member)
    {
        $member->delete();
        AuditLog::record('member.deleted', $member);

        return back()->with('success', "Member {$member->full_name} removed.");
    }

    public function importMembersForm()
    {
        $preview = session('member_import_preview');
        return view('admin.members-import', compact('preview'));
    }

    public function importMembersPreview(Request $request, MemberImportService $importService)
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $preview = $importService->previewCsv($request->file('csv_file')->getRealPath());
        session(['member_import_preview' => $preview]);

        return redirect()->route('admin.members.import');
    }

    public function importMembersCommit(MemberImportService $importService)
    {
        $preview = session('member_import_preview');
        if (!$preview || empty($preview['rows'])) {
            return redirect()->route('admin.members.import')->withErrors(['csv_file' => 'No previewed rows to import.']);
        }

        $count = $importService->commit($preview['rows']);
        session()->forget('member_import_preview');

        return redirect()->route('admin.members')->with('success', "Successfully imported {$count} new member(s).");
    }

    public function exportMembersCsv()
    {
        $members = Member::orderBy('member_number')->get();
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => 'attachment; filename="livingword-members.csv"'];

        return response()->stream(function () use ($members) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['member_number', 'first_name', 'last_name', 'gender', 'phone', 'email', 'status', 'date_joined']);
            foreach ($members as $m) {
                fputcsv($out, [$m->member_number, $m->first_name, $m->last_name, $m->gender, $m->phone, $m->email, $m->status, optional($m->date_joined)->toDateString()]);
            }
            fclose($out);
        }, 200, $headers);
    }

    public function inviteMember(Member $member, InvitationService $invitations)
    {
        if ($member->user_id) {
            return back()->withErrors(['member' => 'This member already has an active user account.']);
        }

        $result = $invitations->createForMember($member, Auth::id());
        $activationUrl = route('activate', $result['plain_token']);

        return back()->with('success', "Invitation created for {$member->full_name}. Activation link (valid 72h): {$activationUrl}");
    }

    public function revokeInvitation(Invitation $invitation, InvitationService $invitations)
    {
        $invitations->revoke($invitation);
        return back()->with('success', 'Invitation revoked.');
    }

    // --- DEPARTMENTS & LEADERS ---
    public function departments()
    {
        $departments = Department::withCount('members')->orderBy('name')->get();
        $leaders = Leader::with(['member', 'department'])->orderBy('display_order')->get();
        $members = Member::orderBy('first_name')->get();

        return view('admin.departments', compact('departments', 'leaders', 'members'));
    }

    public function storeDepartment(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'meeting_schedule' => ['nullable', 'string', 'max:180'],
        ]);

        Department::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']) . '-' . Str::lower(Str::random(4)),
            'description' => $data['description'] ?? null,
            'meeting_schedule' => $data['meeting_schedule'] ?? null,
            'status' => 'active',
            'created_by' => Auth::id(),
        ]);

        return back()->with('success', 'Department created.');
    }

    public function updateDepartment(Request $request, Department $department)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'meeting_schedule' => ['nullable', 'string', 'max:180'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $department->update($data);

        return back()->with('success', "Department '{$department->name}' updated.");
    }

    public function destroyDepartment(Department $department)
    {
        $department->delete();
        return back()->with('success', 'Department deleted.');
    }

    public function storeLeader(Request $request)
    {
        $data = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'title' => ['required', 'string', 'max:150'],
            'biography' => ['nullable', 'string'],
            'public_visibility' => ['nullable', 'boolean'],
            'display_order' => ['nullable', 'integer', 'min:0'],
        ]);

        Leader::create([
            'member_id' => $data['member_id'],
            'department_id' => $data['department_id'] ?? null,
            'title' => $data['title'],
            'biography' => $data['biography'] ?? null,
            'public_visibility' => $request->boolean('public_visibility'),
            'display_order' => $data['display_order'] ?? 0,
            'start_date' => now('Africa/Accra')->toDateString(),
            'status' => 'active',
        ]);

        return back()->with('success', 'Leader profile added.');
    }

    public function updateLeader(Request $request, Leader $leader)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'biography' => ['nullable', 'string'],
            'public_visibility' => ['nullable', 'boolean'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $leader->update([
            'title' => $data['title'],
            'department_id' => $data['department_id'] ?? null,
            'biography' => $data['biography'] ?? null,
            'public_visibility' => $request->boolean('public_visibility'),
            'display_order' => $data['display_order'] ?? 0,
            'status' => $data['status'],
        ]);

        return back()->with('success', 'Leader profile updated.');
    }

    public function destroyLeader(Leader $leader)
    {
        $leader->delete();
        return back()->with('success', 'Leader profile removed.');
    }

    // --- MONTHLY THEMES & WEEKLY HIGHLIGHTS ---
    public function themes()
    {
        $themes = MonthlyTheme::withCount('weeklyHighlights')->orderByDesc('year')->orderByDesc('month')->get();
        return view('admin.themes', compact('themes'));
    }

    public function storeTheme(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'month' => ['required', 'integer', 'min:1', 'max:12'],
            'year' => ['required', 'integer', 'min:2024', 'max:2035'],
            'primary_scripture' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
            'declaration' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,scheduled,published'],
        ]);

        $theme = MonthlyTheme::create([
            'title' => $data['title'],
            'slug' => Str::slug($data['title']) . "-{$data['year']}-{$data['month']}",
            'month' => $data['month'],
            'year' => $data['year'],
            'primary_scripture' => $data['primary_scripture'],
            'description' => $data['description'] ?? null,
            'declaration' => $data['declaration'] ?? null,
            'status' => $data['status'],
            'published_at' => $data['status'] === 'published' ? now() : null,
            'created_by' => Auth::id(),
        ]);

        AuditLog::record('monthly_theme.created', $theme);

        return back()->with('success', "Monthly theme '{$theme->title}' saved.");
    }

    public function updateTheme(Request $request, MonthlyTheme $theme)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'primary_scripture' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
            'declaration' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,scheduled,published,archived'],
        ]);

        $theme->update($data);
        AuditLog::record('monthly_theme.updated', $theme);

        return back()->with('success', "Monthly theme '{$theme->title}' updated.");
    }

    public function destroyTheme(MonthlyTheme $theme)
    {
        $theme->delete();
        AuditLog::record('monthly_theme.deleted', $theme);

        return back()->with('success', 'Monthly theme deleted.');
    }

    public function activateCurrentTheme(ThemeActivationService $service)
    {
        $theme = $service->activateForCurrentMonth();
        if (!$theme) {
            return back()->withErrors(['theme' => 'No scheduled or published theme found for the current month.']);
        }

        return back()->with('success', "Activated monthly theme: {$theme->title}");
    }

    public function highlights()
    {
        $themes = MonthlyTheme::orderByDesc('year')->orderByDesc('month')->get();
        $highlights = WeeklyHighlight::with('monthlyTheme')->latest()->paginate(12);

        return view('admin.highlights', compact('themes', 'highlights'));
    }

    public function storeHighlight(Request $request)
    {
        $data = $request->validate([
            'monthly_theme_id' => ['required', 'exists:monthly_themes,id'],
            'week_number' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['required', 'string', 'max:180'],
            'scripture' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string'],
            'status' => ['required', 'in:draft,published'],
        ]);

        WeeklyHighlight::create([
            'monthly_theme_id' => $data['monthly_theme_id'],
            'week_number' => $data['week_number'],
            'title' => $data['title'],
            'scripture' => $data['scripture'],
            'body' => $data['body'],
            'author_id' => Auth::id(),
            'status' => $data['status'],
            'published_at' => $data['status'] === 'published' ? now() : null,
        ]);

        return back()->with('success', 'Weekly highlight saved.');
    }

    public function updateHighlight(Request $request, WeeklyHighlight $highlight)
    {
        $data = $request->validate([
            'week_number' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['required', 'string', 'max:180'],
            'scripture' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string'],
            'status' => ['required', 'in:draft,published,archived'],
        ]);

        $highlight->update([
            ...$data,
            'published_at' => $data['status'] === 'published' ? ($highlight->published_at ?? now()) : $highlight->published_at,
        ]);

        return back()->with('success', 'Weekly highlight updated.');
    }

    public function destroyHighlight(WeeklyHighlight $highlight)
    {
        $highlight->delete();
        return back()->with('success', 'Weekly highlight deleted.');
    }

    // --- PROGRAMS, GALLERY & ATTENDANCE ---
    public function programs()
    {
        $programs = Program::with('media')->withCount(['registrations', 'media'])->orderByDesc('starts_at')->get();
        $departments = Department::orderBy('name')->get();

        return view('admin.programs', compact('programs', 'departments'));
    }

    public function storeProgram(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:80'],
            'event_type' => ['required', 'in:physical,online,hybrid'],
            'venue' => ['nullable', 'string', 'max:180'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date'],
            'description' => ['nullable', 'string'],
            'registration_required' => ['nullable', 'boolean'],
            'registration_capacity' => ['nullable', 'integer', 'min:1'],
            'responsible_department_id' => ['nullable', 'exists:departments,id'],
            'status' => ['required', 'in:draft,published,registration_open,completed'],
        ]);

        Program::create([
            'title' => $data['title'],
            'slug' => Str::slug($data['title']) . '-' . Str::lower(Str::random(4)),
            'category' => $data['category'],
            'event_type' => $data['event_type'],
            'venue' => $data['venue'] ?? null,
            'starts_at' => $data['starts_at'],
            'ends_at' => $data['ends_at'] ?? null,
            'description' => $data['description'] ?? null,
            'registration_required' => $request->boolean('registration_required'),
            'registration_capacity' => $data['registration_capacity'] ?? null,
            'responsible_department_id' => $data['responsible_department_id'] ?? null,
            'is_featured' => true,
            'status' => $data['status'],
            'published_at' => $data['status'] !== 'draft' ? now() : null,
        ]);

        return back()->with('success', 'Program created.');
    }

    public function updateProgram(Request $request, Program $program)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:80'],
            'event_type' => ['required', 'in:physical,online,hybrid'],
            'venue' => ['nullable', 'string', 'max:180'],
            'starts_at' => ['required', 'date'],
            'description' => ['nullable', 'string'],
            'registration_capacity' => ['nullable', 'integer', 'min:1'],
            'status' => ['required', 'in:draft,published,registration_open,completed,archived,cancelled'],
        ]);

        $program->update($data);

        return back()->with('success', "Program '{$program->title}' updated.");
    }

    public function destroyProgram(Program $program)
    {
        $program->delete();
        return back()->with('success', 'Program deleted.');
    }

    public function storeProgramMedia(Request $request, Program $program)
    {
        $request->validate([
            'photo' => ['nullable', 'image', 'max:4096'],
            'photos' => ['nullable', 'array'],
            'photos.*' => ['image', 'max:4096'],
            'caption' => ['nullable', 'string', 'max:255'],
        ]);

        $files = [];
        if ($request->hasFile('photos')) {
            $files = $request->file('photos');
        } elseif ($request->hasFile('photo')) {
            $files = [$request->file('photo')];
        }

        if (empty($files)) {
            return back()->withErrors(['photos' => 'Please select or drop at least one image.']);
        }

        $caption = $request->input('caption') ?: $program->title;
        foreach ($files as $file) {
            $path = $file->store('program-gallery', 'public');
            ProgramMedia::create([
                'program_id' => $program->id,
                'file_path' => $path,
                'media_type' => 'image',
                'caption' => $caption,
                'visibility' => 'public',
            ]);
        }

        $count = count($files);
        return back()->with('success', "{$count} gallery photograph(s) uploaded.");
    }

    public function destroyProgramMedia(ProgramMedia $media)
    {
        $media->delete();
        return back()->with('success', 'Gallery photo removed.');
    }

    public function notifyProgram(Request $request, Program $program, SmsProviderInterface $sms)
    {
        $data = $request->validate([
            'channel' => ['required', 'in:email,sms,both'],
            'email_subject' => ['required_if:channel,email,both', 'nullable', 'string', 'max:180'],
            'email_body' => ['required_if:channel,email,both', 'nullable', 'string', 'max:3000'],
            'sms_body' => ['required_if:channel,sms,both', 'nullable', 'string', 'max:480'],
        ]);

        $members = Member::where('status', 'active')->get();
        $sentCount = 0;

        foreach ($members as $member) {
            $vars = [
                '{member_name}' => $member->first_name,
                '{title}' => $program->title,
                '{date}' => $program->starts_at->timezone('Africa/Accra')->format('D, M j, Y g:i A'),
                '{venue}' => $program->venue ?? 'Online',
            ];

            if (in_array($data['channel'], ['email', 'both']) && $member->email) {
                $subject = strtr($data['email_subject'] ?? $program->title, $vars);
                $body = strtr($data['email_body'] ?? '', $vars);
                \Illuminate\Support\Facades\Mail::raw($body, fn ($m) => $m->to($member->email)->subject($subject));
            }

            if (in_array($data['channel'], ['sms', 'both']) && $member->phone) {
                $smsText = strtr($data['sms_body'] ?? '', $vars);
                $sms->send($member->phone, $smsText);
            }

            $sentCount++;
        }

        AuditLog::record('program.notified', $program, ['channel' => $data['channel'], 'recipients' => $sentCount]);

        return back()->with('success', "Notification sent to {$sentCount} active member(s) via {$data['channel']}.");
    }

    public function attendance()
    {
        $sessions = AttendanceSession::with(['program', 'records.member'])->latest('starts_at')->get();
        $programs = Program::orderByDesc('starts_at')->get();
        $members = Member::orderBy('first_name')->get();

        return view('admin.attendance', compact('sessions', 'programs', 'members'));
    }

    public function storeAttendanceSession(Request $request)
    {
        $data = $request->validate([
            'session_name' => ['required', 'string', 'max:180'],
            'program_id' => ['nullable', 'exists:programs,id'],
            'starts_at' => ['required', 'date'],
        ]);

        AttendanceSession::create([
            'session_name' => $data['session_name'],
            'program_id' => $data['program_id'] ?? null,
            'starts_at' => $data['starts_at'],
            'status' => 'open',
        ]);

        return back()->with('success', 'Attendance session created.');
    }

    public function recordAttendance(Request $request, AttendanceSession $session)
    {
        $data = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
        ]);

        AttendanceRecord::firstOrCreate(
            ['attendance_session_id' => $session->id, 'member_id' => $data['member_id']],
            [
                'checkin_at' => now(),
                'recorded_by' => Auth::id(),
                'recording_method' => 'manual',
                'verification_status' => 'verified',
            ]
        );

        return back()->with('success', 'Attendance recorded.');
    }

    public function updateAttendanceSession(Request $request, AttendanceSession $session)
    {
        $data = $request->validate([
            'session_name' => ['required', 'string', 'max:180'],
            'status' => ['required', 'in:open,closed'],
        ]);
        $session->update($data);

        return back()->with('success', 'Attendance session updated.');
    }

    public function destroyAttendanceSession(AttendanceSession $session)
    {
        $session->delete();
        return back()->with('success', 'Attendance session deleted.');
    }

    public function destroyAttendanceRecord(AttendanceRecord $record)
    {
        $record->delete();
        return back()->with('success', 'Attendance record removed.');
    }

    public function generateAttendanceQr(AttendanceSession $session)
    {
        $plainToken = Str::random(32);
        $session->update(['checkin_token_hash' => hash('sha256', $plainToken)]);
        $qrUrl = route('member.attendance.qr', ['session' => $session->id, 'token' => $plainToken]);

        return back()->with('qr_url_' . $session->id, $qrUrl)->with('success', "QR Check-In link generated for {$session->session_name}.");
    }

    // --- SERMONS & MEETINGS ---
    public function sermons()
    {
        $sermons = Sermon::with('category')->latest('sermon_date')->get();
        $categories = SermonCategory::orderBy('name')->get();

        return view('admin.sermons', compact('sermons', 'categories'));
    }

    public function storeSermon(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'speaker' => ['required', 'string', 'max:150'],
            'sermon_date' => ['required', 'date'],
            'scripture' => ['nullable', 'string', 'max:180'],
            'category_id' => ['nullable', 'exists:sermon_categories,id'],
            'video_url' => ['nullable', 'url'],
            'audio_file' => ['nullable', 'file', 'mimes:mp3,wav,m4a,ogg', 'max:20480'],
            'duration' => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string'],
        ]);

        $audioPath = $request->hasFile('audio_file')
            ? $request->file('audio_file')->store('sermon-audio', 'public')
            : null;

        Sermon::create([
            'title' => $data['title'],
            'slug' => Str::slug($data['title']) . '-' . Str::lower(Str::random(4)),
            'speaker' => $data['speaker'],
            'sermon_date' => $data['sermon_date'],
            'scripture' => $data['scripture'] ?? null,
            'category_id' => $data['category_id'] ?? null,
            'audio_path' => $audioPath,
            'video_url' => $data['video_url'] ?? null,
            'duration' => $data['duration'] ?? null,
            'description' => $data['description'] ?? null,
            'visibility' => 'public',
            'status' => 'published',
            'published_at' => now(),
        ]);

        return back()->with('success', 'Sermon published to library.');
    }

    public function updateSermon(Request $request, Sermon $sermon)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'speaker' => ['required', 'string', 'max:150'],
            'sermon_date' => ['required', 'date'],
            'scripture' => ['nullable', 'string', 'max:180'],
            'video_url' => ['nullable', 'url'],
            'duration' => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $sermon->update($data);
        return back()->with('success', 'Sermon updated.');
    }

    public function destroySermon(Sermon $sermon)
    {
        $sermon->delete();
        return back()->with('success', 'Sermon deleted.');
    }

    public function meetings()
    {
        $meetings = Meeting::with(['department', 'host'])->orderByDesc('starts_at')->get();
        $departments = Department::orderBy('name')->get();

        return view('admin.meetings', compact('meetings', 'departments'));
    }

    public function joinMeeting(Meeting $meeting, MeetingProviderInterface $provider)
    {
        $user = Auth::user();
        $joinUrl = $provider->generateJoinUrl($meeting, $user);

        return view('admin.meeting-room', compact('meeting', 'joinUrl', 'user'));
    }

    public function storeMeeting(Request $request, MeetingProviderInterface $provider)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:60'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'access_type' => ['required', 'in:all_members,department,invited_only'],
            'description' => ['nullable', 'string'],
        ]);

        Meeting::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'category' => $data['category'],
            'department_id' => $data['department_id'] ?? null,
            'host_user_id' => Auth::id(),
            'meeting_provider' => 'jitsi',
            'provider_room_id' => $provider->createRoomIdentifier($data['title']),
            'starts_at' => $data['starts_at'],
            'ends_at' => $data['ends_at'],
            'access_type' => $data['access_type'],
            'status' => 'scheduled',
        ]);

        return back()->with('success', 'Jitsi online meeting scheduled.');
    }

    public function updateMeeting(Request $request, Meeting $meeting)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'access_type' => ['required', 'in:all_members,department,invited_only'],
            'status' => ['required', 'in:scheduled,live,ended,cancelled'],
            'description' => ['nullable', 'string'],
        ]);

        $meeting->update($data);
        return back()->with('success', 'Meeting updated.');
    }

    public function destroyMeeting(Meeting $meeting)
    {
        $meeting->delete();
        return back()->with('success', 'Meeting deleted.');
    }

    public function notifyMeeting(Request $request, Meeting $meeting, SmsProviderInterface $sms)
    {
        $data = $request->validate([
            'channel' => ['required', 'in:email,sms,both'],
            'email_subject' => ['required_if:channel,email,both', 'nullable', 'string', 'max:180'],
            'email_body' => ['required_if:channel,email,both', 'nullable', 'string', 'max:3000'],
            'sms_body' => ['required_if:channel,sms,both', 'nullable', 'string', 'max:480'],
        ]);

        $members = $meeting->access_type === 'department' && $meeting->department_id
            ? Member::whereHas('departments', fn ($q) => $q->where('departments.id', $meeting->department_id))->get()
            : Member::where('status', 'active')->get();

        $joinUrl = route('member.meetings.join', $meeting);
        $sentCount = 0;

        foreach ($members as $member) {
            $vars = [
                '{member_name}' => $member->first_name,
                '{title}' => $meeting->title,
                '{date}' => $meeting->starts_at->timezone('Africa/Accra')->format('D, M j, Y g:i A'),
                '{join_url}' => $joinUrl,
            ];

            if (in_array($data['channel'], ['email', 'both']) && $member->email) {
                $subject = strtr($data['email_subject'] ?? $meeting->title, $vars);
                $body = strtr($data['email_body'] ?? '', $vars);
                \Illuminate\Support\Facades\Mail::raw($body, fn ($m) => $m->to($member->email)->subject($subject));
            }

            if (in_array($data['channel'], ['sms', 'both']) && $member->phone) {
                $smsText = strtr($data['sms_body'] ?? '', $vars);
                $sms->send($member->phone, $smsText);
            }

            $sentCount++;
        }

        AuditLog::record('meeting.notified', $meeting, ['channel' => $data['channel'], 'recipients' => $sentCount]);

        return back()->with('success', "Meeting notification sent to {$sentCount} member(s) via {$data['channel']}.");
    }

    // --- PRAYER & FINANCE ---
    public function prayerRequests()
    {
        $requests = PrayerRequest::with(['submitter', 'assignee'])->latest('submitted_at')->get();
        return view('admin.prayer-requests', compact('requests'));
    }

    public function updatePrayerStatus(Request $request, PrayerRequest $prayerRequest)
    {
        $data = $request->validate(['status' => ['required', 'in:open,assigned,praying,closed,archived']]);
        $prayerRequest->update(['status' => $data['status']]);
        AuditLog::record('prayer_request.status_updated', $prayerRequest, ['status' => $data['status']]);

        return back()->with('success', 'Prayer request status updated.');
    }

    public function destroyPrayerRequest(PrayerRequest $prayerRequest)
    {
        $prayerRequest->delete();
        AuditLog::record('prayer_request.deleted', $prayerRequest);

        return back()->with('success', 'Prayer request deleted.');
    }

    public function finance()
    {
        $payments = Payment::with(['member', 'category', 'receipt', 'journalEntry.lines.account'])->latest()->get();
        $categories = FinancialCategory::where('is_active', true)->get();
        $members = Member::orderBy('first_name')->get();
        $totalApprovedMinor = (int) Payment::where('verification_status', 'approved')->sum('amount_minor');

        return view('admin.finance', compact('payments', 'categories', 'members', 'totalApprovedMinor'));
    }

    public function storePayment(Request $request, LedgerService $ledger)
    {
        $data = $request->validate([
            'member_id' => ['nullable', 'exists:members,id'],
            'donor_name' => ['nullable', 'string', 'max:150'],
            'amount_ghs' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['required', 'in:cash,bank_transfer,mobile_money,paystack'],
            'category_id' => ['required', 'exists:financial_categories,id'],
        ]);

        $ledger->recordPayment([
            'member_id' => $data['member_id'] ?? null,
            'donor_name' => $data['donor_name'] ?? null,
            'amount_minor' => (int) round($data['amount_ghs'] * 100),
            'currency' => 'GHS',
            'payment_method' => $data['payment_method'],
            'category_id' => $data['category_id'],
        ], Auth::user());

        return back()->with('success', 'Giving transaction recorded and awaiting approval.');
    }

    public function approvePayment(Payment $payment, LedgerService $ledger)
    {
        $ledger->approveAndPost($payment, Auth::user());
        return back()->with('success', "Payment {$payment->reference} approved, posted to ledger, and receipt issued.");
    }

    public function destroyPayment(Payment $payment)
    {
        if ($payment->verification_status === 'approved') {
            return back()->withErrors(['payment' => 'Approved & posted financial transactions cannot be deleted.']);
        }

        $payment->delete();
        return back()->with('success', 'Unapproved transaction deleted.');
    }

    // --- ANNOUNCEMENTS ---
    public function announcements()
    {
        $announcements = Announcement::with('department')->latest()->get();
        $departments = Department::orderBy('name')->get();

        return view('admin.announcements', compact('announcements', 'departments'));
    }

    public function storeAnnouncement(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string'],
            'department_id' => ['nullable', 'exists:departments,id'],
        ]);

        Announcement::create([
            ...$data,
            'created_by' => Auth::id(),
            'published_at' => now(),
        ]);

        return back()->with('success', 'Announcement published.');
    }

    public function updateAnnouncement(Request $request, Announcement $announcement)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string'],
        ]);

        $announcement->update($data);
        return back()->with('success', 'Announcement updated.');
    }

    public function destroyAnnouncement(Announcement $announcement)
    {
        $announcement->delete();
        return back()->with('success', 'Announcement deleted.');
    }

    // --- SYSTEM SETTINGS ---
    public function settings(SiteSettingsService $settings)
    {
        $current = $settings->all();
        return view('admin.settings', compact('current'));
    }

    public function updateSettings(Request $request, SiteSettingsService $settings)
    {
        $data = $request->validate([
            'ministry_name' => ['required', 'string', 'max:120'],
            'ministry_short_name' => ['required', 'string', 'max:60'],
            'ministry_slogan' => ['required', 'string', 'max:150'],
            'primary_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'accent_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'announcement_text' => ['nullable', 'string', 'max:255'],
            'announcement_url' => ['nullable', 'string', 'max:255'],
            'hero_badge' => ['nullable', 'string', 'max:150'],
            'hero_title' => ['required', 'string', 'max:150'],
            'hero_subtitle' => ['nullable', 'string', 'max:500'],
            'hero_cta_text' => ['nullable', 'string', 'max:80'],
            'hero_cta_url' => ['nullable', 'string', 'max:255'],
            'hero_secondary_cta_text' => ['nullable', 'string', 'max:80'],
            'hero_secondary_cta_url' => ['nullable', 'string', 'max:255'],
            'about_vision' => ['nullable', 'string', 'max:1000'],
            'about_mission' => ['nullable', 'string', 'max:1000'],
            'contact_address' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:150'],
            'contact_phone' => ['nullable', 'string', 'max:60'],
            'service_times' => ['nullable', 'string', 'max:1000'],
            'social_facebook' => ['nullable', 'string', 'max:255'],
            'social_youtube' => ['nullable', 'string', 'max:255'],
            'social_instagram' => ['nullable', 'string', 'max:255'],
            'jitsi_domain' => ['required', 'url', 'max:255'],

            'mail_mailer' => ['nullable', 'in:smtp,log,sendmail'],
            'mail_host' => ['nullable', 'string', 'max:255'],
            'mail_port' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'mail_encryption' => ['nullable', 'in:tls,ssl,none'],
            'mail_username' => ['nullable', 'string', 'max:255'],
            'mail_password' => ['nullable', 'string', 'max:255'],
            'mail_from_address' => ['nullable', 'email', 'max:191'],
            'mail_from_name' => ['nullable', 'string', 'max:150'],

            'sms_provider' => ['nullable', 'in:log,hubtel,arkesel,mnotify,twilio,custom_webhook'],
            'sms_sender_id' => ['nullable', 'string', 'max:30'],
            'sms_api_key' => ['nullable', 'string', 'max:255'],
            'sms_api_secret' => ['nullable', 'string', 'max:255'],
            'sms_endpoint_url' => ['nullable', 'url', 'max:255'],

            'tpl_event_email_subject' => ['nullable', 'string', 'max:180'],
            'tpl_event_email_body' => ['nullable', 'string', 'max:2000'],
            'tpl_event_sms_body' => ['nullable', 'string', 'max:480'],
            'tpl_meeting_email_subject' => ['nullable', 'string', 'max:180'],
            'tpl_meeting_email_body' => ['nullable', 'string', 'max:2000'],
            'tpl_meeting_sms_body' => ['nullable', 'string', 'max:480'],

            'logo_file' => ['nullable', 'image', 'max:2048'],
            'hero_bg_file' => ['nullable', 'image', 'max:5120'],
            'hero_speaker_file' => ['nullable', 'image', 'max:5120'],
            'about_banner_file' => ['nullable', 'image', 'max:5120'],
        ]);

        $payload = collect($data)->except(['logo_file', 'hero_bg_file', 'hero_speaker_file', 'about_banner_file', 'mail_password', 'sms_api_key', 'sms_api_secret'])->toArray();
        $payload['announcement_enabled'] = $request->boolean('announcement_enabled') ? '1' : '0';
        $payload['sms_enabled'] = $request->boolean('sms_enabled') ? '1' : '0';

        foreach (['mail_password', 'sms_api_key', 'sms_api_secret'] as $secretKey) {
            if (!empty($data[$secretKey])) {
                $payload[$secretKey] = $data[$secretKey];
            }
        }

        $imageMap = [
            'logo_file' => ['key' => 'logo_path', 'remove' => 'remove_logo'],
            'hero_bg_file' => ['key' => 'hero_bg_image', 'remove' => 'remove_hero_bg'],
            'hero_speaker_file' => ['key' => 'hero_speaker_image', 'remove' => 'remove_hero_speaker'],
            'about_banner_file' => ['key' => 'about_banner_image', 'remove' => 'remove_about_banner'],
        ];

        foreach ($imageMap as $input => $cfg) {
            if ($request->boolean($cfg['remove'])) {
                $payload[$cfg['key']] = null;
            } elseif ($request->hasFile($input)) {
                $payload[$cfg['key']] = $request->file($input)->store('site-branding', 'public');
            }
        }

        $settings->setMany($payload);
        AuditLog::record('settings.updated', null, ['keys' => array_keys($payload)]);

        return back()->with('success', 'System settings and branding updated.');
    }

    public function testEmail(Request $request)
    {
        $data = $request->validate(['test_email' => ['required', 'email']]);

        \Illuminate\Support\Facades\Mail::raw(
            'This is a test email from LIVINGWORD CHRISTIAN FELLOWSHIP platform verifying your SMTP configuration.',
            fn ($m) => $m->to($data['test_email'])->subject('LIVINGWORD CHRISTIAN FELLOWSHIP — SMTP Test')
        );

        AuditLog::record('comms.test_email_sent', null, ['to' => $data['test_email']]);

        return back()->with('success', "Test email dispatched to {$data['test_email']}.");
    }

    public function testSms(Request $request, SmsProviderInterface $sms)
    {
        $data = $request->validate(['test_phone' => ['required', 'string', 'max:30']]);

        $result = $sms->send($data['test_phone'], 'LIVINGWORD CHRISTIAN FELLOWSHIP: Your SMS API configuration is working!');

        if (!$result['ok']) {
            return back()->withErrors(['sms' => 'SMS test failed: ' . ($result['detail'] ?? 'Unknown error')]);
        }

        return back()->with('success', "Test SMS processed via {$result['provider']}: {$result['detail']}");
    }
}
