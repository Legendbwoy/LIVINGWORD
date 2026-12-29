@extends('layouts.portal')
@section('title', 'Online Meetings — LIVINGWORD CHRISTIAN FELLOWSHIP')
@section('header', 'Jitsi Online Meetings')
@section('sidebar')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="bg-white rounded-2xl border border-navy/10 p-6 shadow-sm mb-6">
    <h2 class="font-display font-bold text-lg text-navy mb-4">Schedule Jitsi Meeting</h2>
    <form method="POST" action="{{ route('admin.meetings.store') }}" class="grid sm:grid-cols-3 gap-4">
        @csrf
        <input type="text" name="title" required placeholder="Meeting Title" class="sm:col-span-2 rounded-lg border border-navy/20 px-3 py-2 text-sm">
        <select name="category" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
            <option value="bible_study">Bible Study</option>
            <option value="prayer">Prayer Meeting</option>
            <option value="departmental">Departmental Meeting</option>
            <option value="leadership">Leadership Meeting</option>
            <option value="general_fellowship">General Fellowship</option>
        </select>
        <input type="datetime-local" name="starts_at" required class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
        <input type="datetime-local" name="ends_at" required class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
        <select name="access_type" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
            <option value="all_members">All Members</option>
            <option value="department">Department Only</option>
            <option value="invited_only">Invited Only</option>
        </select>
        <select name="department_id" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
            <option value="">Department (If applicable)</option>
            @foreach($departments as $d)
                <option value="{{ $d->id }}">{{ $d->name }}</option>
            @endforeach
        </select>
        <input type="text" name="description" placeholder="Short description" class="sm:col-span-2 rounded-lg border border-navy/20 px-3 py-2 text-sm">
        <button type="submit" class="bg-navy text-white text-sm font-semibold px-5 py-2.5 rounded-lg">Schedule Meeting</button>
    </form>
</div>

<div class="space-y-3">
    @foreach($meetings as $m)
        <div class="bg-white rounded-xl border border-navy/10 p-5">
            <div class="flex flex-wrap justify-between items-center gap-4">
                <div>
                    <div class="font-display font-bold text-navy">{{ $m->title }}</div>
                    <div class="text-xs text-slate-blue/70">{{ $m->starts_at->timezone('Africa/Accra')->format('M j, Y g:i A') }} • Room: <code>{{ $m->provider_room_id }}</code> • Status: <strong>{{ $m->status }}</strong></div>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('member.meetings.join', $m) }}" class="bg-gold text-white text-xs font-semibold px-4 py-2 rounded-lg">Join Room</a>
                    <form method="POST" action="{{ route('admin.meetings.destroy', $m) }}" onsubmit="return confirm('Delete meeting?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-red-700 hover:underline">Delete</button>
                    </form>
                </div>
            </div>
            <details class="mt-3 pt-3 border-t border-navy/10">
                <summary class="text-xs font-semibold text-navy cursor-pointer">Edit Meeting</summary>
                <form method="POST" action="{{ route('admin.meetings.update', $m) }}" class="grid sm:grid-cols-3 gap-2 mt-2">
                    @csrf
                    @method('PUT')
                    <input type="text" name="title" value="{{ $m->title }}" required class="rounded border border-navy/20 px-2 py-1 text-xs">
                    <input type="datetime-local" name="starts_at" value="{{ $m->starts_at->format('Y-m-d\TH:i') }}" required class="rounded border border-navy/20 px-2 py-1 text-xs">
                    <input type="datetime-local" name="ends_at" value="{{ $m->ends_at->format('Y-m-d\TH:i') }}" required class="rounded border border-navy/20 px-2 py-1 text-xs">
                    <select name="access_type" class="rounded border border-navy/20 px-2 py-1 text-xs">
                        @foreach(['all_members', 'department', 'invited_only'] as $at)
                            <option value="{{ $at }}" @selected($m->access_type === $at)>{{ ucfirst(str_replace('_', ' ', $at)) }}</option>
                        @endforeach
                    </select>
                    <select name="status" class="rounded border border-navy/20 px-2 py-1 text-xs">
                        @foreach(['scheduled', 'live', 'ended', 'cancelled'] as $st)
                            <option value="{{ $st }}" @selected($m->status === $st)>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="bg-navy text-white text-xs font-semibold rounded py-1">Update Meeting</button>
                </form>
            </details>

            <details class="mt-2 pt-2 border-t border-navy/10">
                <summary class="text-xs font-semibold text-gold-dark cursor-pointer">Send Email / SMS Notification Draft</summary>
                @php
                    $mVars = [
                        '{title}' => $m->title,
                        '{date}' => $m->starts_at->timezone('Africa/Accra')->format('D, M j, Y g:i A'),
                        '{join_url}' => route('member.meetings.join', $m),
                    ];
                @endphp
                <form method="POST" action="{{ route('admin.meetings.notify', $m) }}" class="grid gap-3 mt-3 bg-offwhite/70 p-4 rounded-xl border border-navy/10">
                    @csrf
                    <div class="flex flex-wrap items-center gap-3">
                        <label class="text-xs font-semibold text-navy">Channel:</label>
                        <select name="channel" class="px-3 py-1.5 text-xs">
                            <option value="both">Email &amp; SMS</option>
                            <option value="email">Email Only</option>
                            <option value="sms">SMS Only</option>
                        </select>
                    </div>
                    <input type="text" name="email_subject" value="{{ strtr($siteSettings['tpl_meeting_email_subject'], $mVars) }}" placeholder="Email Subject" class="px-3 py-2 text-xs">
                    <textarea name="email_body" rows="3" placeholder="Email Message" class="px-3 py-2 text-xs">{{ strtr($siteSettings['tpl_meeting_email_body'], $mVars) }}</textarea>
                    <textarea name="sms_body" rows="2" placeholder="SMS Message" class="px-3 py-2 text-xs">{{ strtr($siteSettings['tpl_meeting_sms_body'], $mVars) }}</textarea>
                    <button type="submit" class="inline-flex items-center gap-1.5 bg-gold hover:bg-gold-dark text-white text-xs font-semibold px-4 py-2 rounded-lg w-fit">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        <span>Send Notification</span>
                    </button>
                </form>
            </details>
        </div>
    @endforeach
</div>
@endsection
