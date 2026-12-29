@extends('layouts.portal')
@section('title', 'Member Dashboard — LIVINGWORD CHRISTIAN FELLOWSHIP')
@section('header', 'Welcome, ' . $user->name)
@section('sidebar')
    @include('member._sidebar')
@endsection

@section('content')
<div class="grid lg:grid-cols-3 gap-6 mb-8">
    <!-- Current Monthly Theme -->
    <div class="lg:col-span-2 bg-navy text-white rounded-2xl p-7 border border-gold/30 shadow-md">
        <div class="text-xs font-bold uppercase tracking-widest text-gold mb-2">Current Monthly Theme • {{ now('Africa/Accra')->format('F Y') }}</div>
        @if($activeTheme)
            <h2 class="font-display font-extrabold text-2xl uppercase mb-2">{{ $activeTheme->title }}</h2>
            <p class="font-serif italic text-gold text-sm mb-3">{{ $activeTheme->primary_scripture }}</p>
            <p class="text-sm text-white/80 mb-4">{{ $activeTheme->description }}</p>
            @if($latestHighlight)
                <div class="bg-white/10 rounded-xl p-4 border border-white/10">
                    <div class="text-xs font-bold text-gold uppercase">Week {{ $latestHighlight->week_number }} Highlight</div>
                    <div class="font-display font-bold text-base mt-1">{{ $latestHighlight->title }}</div>
                    <p class="text-xs text-white/80 mt-1 line-clamp-2">{{ $latestHighlight->body }}</p>
                    <a href="{{ route('member.highlights') }}" class="inline-block mt-2 text-xs font-semibold text-gold hover:underline">Read Full Devotional &rarr;</a>
                </div>
            @endif
        @else
            <p class="text-sm text-white/75">No active theme published for this month yet.</p>
        @endif
    </div>

    <!-- Announcements & Quick Actions -->
    <div class="bg-white rounded-2xl border border-navy/10 p-6 shadow-sm flex flex-col justify-between">
        <div>
            <h3 class="font-display font-bold text-lg text-navy mb-4">Ministry Announcements</h3>
            <div class="space-y-4">
                @forelse($announcements as $ann)
                    <div class="border-l-2 border-gold pl-3">
                        <div class="font-semibold text-sm text-navy">{{ $ann->title }}</div>
                        <p class="text-xs text-slate-blue/80 mt-1">{{ $ann->body }}</p>
                    </div>
                @empty
                    <p class="text-xs text-slate-blue/70">No announcements at this time.</p>
                @endforelse
            </div>
        </div>
        <div class="mt-6 pt-4 border-t border-navy/10 flex gap-2">
            <a href="{{ route('member.community') }}" class="flex-1 text-center bg-navy text-white text-xs font-semibold py-2.5 rounded-lg">Open Chat</a>
            <a href="{{ route('member.prayer') }}" class="flex-1 text-center bg-gold text-white text-xs font-semibold py-2.5 rounded-lg">Prayer Request</a>
        </div>
    </div>
</div>

<div class="grid md:grid-cols-2 gap-6">
    <!-- Upcoming Online Meetings -->
    <div class="bg-white rounded-2xl border border-navy/10 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-display font-bold text-lg text-navy">Upcoming Online Meetings</h3>
            <a href="{{ route('member.meetings') }}" class="text-xs font-semibold text-gold-dark hover:underline">All Meetings &rarr;</a>
        </div>
        <div class="space-y-3">
            @forelse($upcomingMeetings as $meeting)
                <div class="p-4 rounded-xl bg-offwhite border border-navy/10 flex items-center justify-between gap-4">
                    <div>
                        <div class="font-semibold text-sm text-navy">{{ $meeting->title }}</div>
                        <div class="text-xs text-slate-blue/75">{{ $meeting->starts_at->timezone('Africa/Accra')->format('D, M j • g:i A') }}</div>
                    </div>
                    <a href="{{ route('member.meetings.join', $meeting) }}" class="bg-gold hover:bg-gold-dark text-white text-xs font-semibold px-3.5 py-2 rounded-md shrink-0">Join Jitsi</a>
                </div>
            @empty
                <p class="text-sm text-slate-blue/70">No upcoming online meetings scheduled.</p>
            @endforelse
        </div>
    </div>

    <!-- Upcoming Programs -->
    <div class="bg-white rounded-2xl border border-navy/10 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-display font-bold text-lg text-navy">Upcoming Programs</h3>
            <a href="{{ route('member.programs') }}" class="text-xs font-semibold text-gold-dark hover:underline">View All &rarr;</a>
        </div>
        <div class="space-y-3">
            @forelse($upcomingPrograms as $program)
                <div class="p-4 rounded-xl bg-offwhite border border-navy/10 flex items-center justify-between gap-4">
                    <div>
                        <div class="font-semibold text-sm text-navy">{{ $program->title }}</div>
                        <div class="text-xs text-slate-blue/75">{{ $program->starts_at->timezone('Africa/Accra')->format('D, M j • g:i A') }} • {{ $program->venue }}</div>
                    </div>
                    <a href="{{ route('programs.show', $program->slug) }}" class="bg-navy text-white text-xs font-semibold px-3.5 py-2 rounded-md shrink-0">Details</a>
                </div>
            @empty
                <p class="text-sm text-slate-blue/70">No upcoming programs.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
