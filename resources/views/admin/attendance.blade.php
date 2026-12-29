@extends('layouts.portal')
@section('title', 'Attendance — LIVINGWORD CHRISTIAN FELLOWSHIP')
@section('header', 'Attendance Management')
@section('sidebar')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="bg-white rounded-2xl border border-navy/10 p-6 shadow-sm mb-6">
    <h2 class="font-display font-bold text-lg text-navy mb-4">Create Attendance Session</h2>
    <form method="POST" action="{{ route('admin.attendance.store') }}" class="grid sm:grid-cols-3 gap-4">
        @csrf
        <input type="text" name="session_name" required placeholder="Session Name (e.g. Sunday Service)" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
        <select name="program_id" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
            <option value="">General Service (No Program)</option>
            @foreach($programs as $p)
                <option value="{{ $p->id }}">{{ $p->title }}</option>
            @endforeach
        </select>
        <input type="datetime-local" name="starts_at" required class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
        <button type="submit" class="bg-navy text-white text-sm font-semibold px-5 py-2 rounded-lg">Open Session</button>
    </form>
</div>

<div class="space-y-4">
    @foreach($sessions as $s)
        <div class="bg-white rounded-2xl border border-navy/10 p-5 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-3">
                <div>
                    <h3 class="font-display font-bold text-lg text-navy">{{ $s->session_name }}</h3>
                    <div class="text-xs text-slate-blue/70">{{ $s->starts_at->timezone('Africa/Accra')->format('M j, Y g:i A') }} • {{ $s->records->count() }} checked in</div>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <form method="POST" action="{{ route('admin.attendance.record', $s) }}" class="flex gap-2">
                        @csrf
                        <select name="member_id" required class="rounded-lg border border-navy/20 px-3 py-1.5 text-xs">
                            @foreach($members as $m)
                                <option value="{{ $m->id }}">{{ $m->full_name }} ({{ $m->member_number }})</option>
                            @endforeach
                        </select>
                        <button type="submit" class="bg-gold text-white text-xs font-semibold px-3 py-1.5 rounded-lg">Mark Present</button>
                    </form>
                    <form method="POST" action="{{ route('admin.attendance.qr', $s) }}">
                        @csrf
                        <button type="submit" class="bg-navy text-white text-xs font-semibold px-3 py-1.5 rounded-lg">QR Check-In</button>
                    </form>
                    <form method="POST" action="{{ route('admin.attendance.destroy', $s) }}" onsubmit="return confirm('Delete session?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-semibold text-red-700 hover:underline">Delete</button>
                    </form>
                </div>
            </div>
            @if(session('qr_url_' . $s->id))
                <div class="my-3 p-4 rounded-xl bg-offwhite border border-gold/40 flex flex-wrap items-center gap-4">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=140x140&data={{ urlencode(session('qr_url_' . $s->id)) }}" alt="Session QR Code" class="rounded-lg border bg-white p-1">
                    <div class="text-xs space-y-1">
                        <div class="font-bold text-navy uppercase">Event Check-In QR Ready</div>
                        <div class="text-slate-blue/80 break-all"><code>{{ session('qr_url_' . $s->id) }}</code></div>
                    </div>
                </div>
            @endif
            @if($s->records->isNotEmpty())
                <div class="pt-3 border-t border-navy/10 flex flex-wrap gap-2">
                    @foreach($s->records as $rec)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-offwhite border border-navy/10 text-xs">
                            {{ $rec->member->full_name }}
                            <form method="POST" action="{{ route('admin.attendance.record.destroy', $rec) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 font-bold hover:text-red-800" title="Remove">&times;</button>
                            </form>
                        </span>
                    @endforeach
                </div>
            @endif
        </div>
    @endforeach
</div>
@endsection
