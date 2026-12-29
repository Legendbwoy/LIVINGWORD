<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\Conversation;
use App\Models\Meeting;
use App\Models\MeetingAttendance;
use App\Models\Member;
use App\Models\Message;
use App\Models\PrayerRequest;
use App\Models\Program;
use App\Models\ProgramRegistration;
use App\Models\Receipt;
use App\Models\Sermon;
use App\Models\WeeklyHighlight;
use App\Services\Meetings\MeetingProviderInterface;
use App\Services\Themes\ThemeActivationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemberPortalController extends Controller
{
    public function dashboard(ThemeActivationService $themeService)
    {
        $user = Auth::user();
        $member = $user->member;
        $activeTheme = $themeService->currentActiveTheme();
        $latestHighlight = $activeTheme?->weeklyHighlights()->published()->latest('week_number')->first();
        $upcomingPrograms = Program::upcoming()->limit(3)->get();
        $upcomingMeetings = Meeting::where('status', '!=', 'cancelled')
            ->where('ends_at', '>=', now())
            ->orderBy('starts_at')
            ->get()
            ->filter(fn (Meeting $m) => $m->isJoinableBy($user))
            ->take(3);
        $announcements = Announcement::latest('published_at')->limit(3)->get();

        return view('member.dashboard', compact(
            'user',
            'member',
            'activeTheme',
            'latestHighlight',
            'upcomingPrograms',
            'upcomingMeetings',
            'announcements'
        ));
    }

    public function profile()
    {
        $member = Auth::user()->member;
        return view('member.profile', compact('member'));
    }

    public function updateProfile(Request $request)
    {
        $member = Auth::user()->member;
        abort_unless($member, 403);

        $data = $request->validate([
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'emergency_contact_name' => ['nullable', 'string', 'max:150'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:30'],
            'emergency_contact_relationship' => ['nullable', 'string', 'max:80'],
            'profile_photo' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('profile_photo')) {
            $data['profile_photo'] = $request->file('profile_photo')->store('profile-photos', 'public');
        } else {
            unset($data['profile_photo']);
        }

        $member->update($data);

        return back()->with('success', 'Your profile details have been updated.');
    }

    public function registerProgram(Program $program)
    {
        $member = Auth::user()->member;
        abort_unless($member, 403, 'A linked member profile is required to register.');

        if (!$program->hasAvailableCapacity()) {
            return back()->withErrors(['program' => 'This program has reached its maximum registration capacity.']);
        }

        ProgramRegistration::firstOrCreate(
            ['program_id' => $program->id, 'member_id' => $member->id],
            ['registration_status' => 'registered', 'registered_at' => now()]
        );

        return back()->with('success', "You are registered for {$program->title}.");
    }

    public function meetings()
    {
        $user = Auth::user();
        $meetings = Meeting::with(['department', 'host'])
            ->where('status', '!=', 'cancelled')
            ->orderByDesc('starts_at')
            ->get()
            ->filter(fn (Meeting $m) => $m->isJoinableBy($user));

        return view('member.meetings', compact('meetings'));
    }

    public function joinMeeting(Meeting $meeting, MeetingProviderInterface $provider)
    {
        $user = Auth::user();
        abort_unless($meeting->isJoinableBy($user), 403, 'You are not authorized to join this meeting.');

        if ($user->member) {
            MeetingAttendance::firstOrCreate(
                ['meeting_id' => $meeting->id, 'member_id' => $user->member->id],
                ['joined_at' => now(), 'attendance_source' => 'jitsi']
            );
        }

        $joinUrl = $provider->generateJoinUrl($meeting, $user);

        return view('member.meeting-room', compact('meeting', 'joinUrl', 'user'));
    }

    public function community(?Conversation $conversation = null)
    {
        $user = Auth::user();
        $conversations = Conversation::with('department')
            ->where('status', 'active')
            ->get()
            ->filter(fn (Conversation $c) => $c->isAccessibleBy($user))
            ->values();

        if (!$conversation) {
            $conversation = $conversations->first();
        } else {
            abort_unless($conversation->isAccessibleBy($user), 403, 'You do not have access to this conversation.');
        }

        $messages = $conversation
            ? $conversation->messages()->with('sender')->latest()->limit(50)->get()->reverse()->values()
            : collect();

        $membersList = Member::whereNotNull('user_id')
            ->when($user->member, fn ($q) => $q->where('id', '!=', $user->member->id))
            ->orderBy('first_name')
            ->get();

        return view('member.community', compact('conversations', 'conversation', 'messages', 'membersList'));
    }

    public function sendMessage(Request $request, Conversation $conversation)
    {
        $user = Auth::user();
        abort_unless($conversation->isAccessibleBy($user), 403);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_user_id' => $user->id,
            'body' => $data['body'],
            'message_type' => 'text',
        ]);

        return redirect()->route('member.community', $conversation);
    }

    public function fetchMessages(Conversation $conversation)
    {
        $user = Auth::user();
        abort_unless($conversation->isAccessibleBy($user), 403);

        $messages = $conversation->messages()
            ->with('sender:id,name')
            ->latest()
            ->limit(50)
            ->get()
            ->reverse()
            ->values()
            ->map(fn (Message $m) => [
                'id' => $m->id,
                'sender_id' => $m->sender_user_id,
                'sender_name' => $m->sender->name,
                'body' => $m->body,
                'message_type' => $m->message_type,
                'time' => $m->created_at->timezone('Africa/Accra')->format('M j, g:i A'),
                'is_mine' => $m->sender_user_id === $user->id,
            ]);

        return response()->json(['messages' => $messages]);
    }

    public function startDirectMessage(Request $request)
    {
        $user = Auth::user();
        $myMember = $user->member;
        abort_unless($myMember, 403);

        $data = $request->validate([
            'recipient_member_id' => ['required', 'exists:members,id'],
        ]);

        $recipient = Member::findOrFail($data['recipient_member_id']);

        // Find existing direct conversation between these two members
        $existing = Conversation::where('type', 'direct')
            ->whereHas('members', fn ($q) => $q->where('members.id', $myMember->id))
            ->whereHas('members', fn ($q) => $q->where('members.id', $recipient->id))
            ->first();

        if (!$existing) {
            $existing = Conversation::create([
                'type' => 'direct',
                'title' => "{$myMember->first_name} & {$recipient->first_name}",
                'created_by' => $user->id,
                'status' => 'active',
            ]);
            $existing->members()->attach([
                $myMember->id => ['role' => 'member', 'joined_at' => now()],
                $recipient->id => ['role' => 'member', 'joined_at' => now()],
            ]);
        }

        return redirect()->route('member.community', $existing);
    }

    public function prayerRequests()
    {
        $member = Auth::user()->member;
        $requests = $member
            ? $member->prayerRequests()->latest('submitted_at')->get()
            : collect();

        return view('member.prayer-requests', compact('requests'));
    }

    public function storePrayerRequest(Request $request)
    {
        $member = Auth::user()->member;
        abort_unless($member, 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:3000'],
            'request_type' => ['required', 'in:general,personal,family,counselling,testimony,follow_up'],
            'confidentiality' => ['required', 'in:private,public'],
            'publication_consent' => ['nullable', 'boolean'],
        ]);

        PrayerRequest::create([
            'submitted_by_member_id' => $member->id,
            'title' => $data['title'],
            'description' => $data['description'],
            'request_type' => $data['request_type'],
            'confidentiality' => $data['confidentiality'],
            'publication_consent' => $request->boolean('publication_consent'),
            'status' => 'open',
            'submitted_at' => now(),
        ]);

        return back()->with('success', 'Your prayer request has been submitted confidentially.');
    }

    public function giving()
    {
        $member = Auth::user()->member;
        $payments = $member
            ? $member->payments()->with(['category', 'receipt'])->latest('received_at')->get()
            : collect();

        return view('member.giving', compact('payments'));
    }

    public function attendance()
    {
        $member = Auth::user()->member;
        $records = $member
            ? $member->attendanceRecords()->with('session.program')->latest('checkin_at')->get()
            : collect();

        return view('member.attendance', compact('records'));
    }

    public function highlights(ThemeActivationService $themeService)
    {
        $activeTheme = $themeService->currentActiveTheme();
        $highlights = WeeklyHighlight::with('monthlyTheme')
            ->published()
            ->orderByDesc('published_at')
            ->paginate(8);

        return view('member.highlights', compact('activeTheme', 'highlights'));
    }

    public function programs()
    {
        $upcoming = Program::upcoming()->get();
        $myRegistrations = Auth::user()->member
            ? Auth::user()->member->programRegistrations()->pluck('program_id')->toArray()
            : [];

        return view('member.programs', compact('upcoming', 'myRegistrations'));
    }

    public function sermons()
    {
        $sermons = Sermon::with('category')->publishedPublic()->latest('sermon_date')->paginate(9);

        return view('member.sermons', compact('sermons'));
    }

    public function qrCheckin(AttendanceSession $session, string $token)
    {
        $user = Auth::user();
        $member = $user->member;
        abort_unless($member, 403, 'A linked member profile is required for check-in.');

        if ($session->status !== 'open' || !$session->checkin_token_hash || !hash_equals($session->checkin_token_hash, hash('sha256', $token))) {
            return redirect()->route('member.attendance')->withErrors(['qr' => 'Invalid or expired QR check-in code.']);
        }

        AttendanceRecord::firstOrCreate(
            ['attendance_session_id' => $session->id, 'member_id' => $member->id],
            [
                'checkin_at' => now(),
                'recorded_by' => $user->id,
                'recording_method' => 'qr',
                'verification_status' => 'verified',
            ]
        );

        return redirect()->route('member.attendance')->with('success', "Checked in to {$session->session_name} via QR!");
    }

    public function showReceipt(Receipt $receipt)
    {
        $user = Auth::user();
        $payment = $receipt->payment()->with(['member', 'category'])->firstOrFail();

        if (!$user->isStaffOrAdmin() && $payment->member_id !== $user->member?->id) {
            abort(403, 'You are not authorized to view this receipt.');
        }

        return view('member.receipt', compact('receipt', 'payment'));
    }
}
