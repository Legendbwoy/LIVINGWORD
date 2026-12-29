@extends('layouts.portal')
@section('title', 'Admin Dashboard — LIVINGWORD CHRISTIAN FELLOWSHIP')
@section('header', 'Ministry Administration & Analytics')
@section('sidebar')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div class="bg-white rounded-2xl border border-navy/10 border-t-[3px] border-t-gold p-5 shadow-sm">
        <div class="text-xs font-bold uppercase text-slate-blue/70">Total Members</div>
        <div class="font-display font-extrabold text-3xl text-navy mt-1">{{ $metrics['total_members'] }}</div>
        <div class="text-xs text-gold-dark mt-1">{{ $metrics['activated_accounts'] }} activated accounts</div>
    </div>
    <div class="bg-white rounded-2xl border border-navy/10 border-t-[3px] border-t-gold p-5 shadow-sm">
        <div class="text-xs font-bold uppercase text-slate-blue/70">Upcoming Programs</div>
        <div class="font-display font-extrabold text-3xl text-navy mt-1">{{ $metrics['upcoming_programs'] }}</div>
        <div class="text-xs text-slate-blue/70 mt-1">{{ $metrics['published_highlights'] }} published highlights</div>
    </div>
    <div class="bg-white rounded-2xl border border-navy/10 border-t-[3px] border-t-gold p-5 shadow-sm">
        <div class="text-xs font-bold uppercase text-slate-blue/70">Online Meetings</div>
        <div class="font-display font-extrabold text-3xl text-navy mt-1">{{ $metrics['scheduled_meetings'] }}</div>
        <div class="text-xs text-slate-blue/70 mt-1">{{ $metrics['open_prayers'] }} open prayer requests</div>
    </div>
    <div class="bg-[#0B1220] text-white rounded-2xl border border-gold/35 p-5 shadow-sm">
        <div class="text-xs font-bold uppercase text-gold">Approved Giving (GHS)</div>
        <div class="font-display font-extrabold text-3xl mt-1">GHS {{ number_format($metrics['total_giving_minor'] / 100, 2) }}</div>
        <div class="text-xs text-white/70 mt-1">{{ $metrics['pending_approvals'] }} pending approval</div>
    </div>
</div>

<div class="bg-white rounded-2xl border border-navy/10 p-6 shadow-sm">
    <h2 class="font-display font-bold text-lg text-navy mb-4">Recent Audit Trail</h2>
    <div class="space-y-3 text-sm">
        @forelse($recentAuditLogs as $log)
            <div class="flex items-center justify-between py-2 border-b border-navy/10 last:border-0">
                <div>
                    <span class="font-mono text-xs px-2 py-0.5 rounded bg-navy/5 text-navy">{{ $log->action }}</span>
                    <span class="text-slate-blue/80 ml-2">by {{ $log->user?->name ?? 'System' }}</span>
                </div>
                <span class="text-xs text-slate-blue/60">{{ $log->created_at->timezone('Africa/Accra')->format('M j, g:i A') }}</span>
            </div>
        @empty
            <p class="text-slate-blue/70">No audit events recorded yet.</p>
        @endforelse
    </div>
</div>
@endsection
