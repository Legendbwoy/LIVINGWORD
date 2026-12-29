@extends('layouts.portal')
@section('title', 'My Attendance — LIVINGWORD CHRISTIAN FELLOWSHIP')
@section('header', 'My Attendance Records')
@section('sidebar')
    @include('member._sidebar')
@endsection

@section('content')
<div class="bg-white rounded-2xl border border-navy/10 overflow-hidden shadow-sm">
    <table class="w-full text-sm text-left">
        <thead class="bg-navy text-white text-xs uppercase">
            <tr>
                <th class="px-5 py-3.5">Session</th>
                <th class="px-5 py-3.5">Program</th>
                <th class="px-5 py-3.5">Check-In</th>
                <th class="px-5 py-3.5">Method</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-navy/10">
            @forelse($records as $rec)
                <tr>
                    <td class="px-5 py-3.5 font-medium">{{ $rec->session->session_name }}</td>
                    <td class="px-5 py-3.5">{{ $rec->session->program?->title ?? 'General Gathering' }}</td>
                    <td class="px-5 py-3.5">{{ $rec->checkin_at->timezone('Africa/Accra')->format('M j, Y • g:i A') }}</td>
                    <td class="px-5 py-3.5 uppercase text-xs">{{ $rec->recording_method }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-5 py-8 text-center text-slate-blue/70">No attendance records recorded yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
