@extends('layouts.portal')
@section('title', 'Weekly Highlights — ' . $siteSettings['ministry_name'])
@section('header', 'Weekly Spiritual Highlights')
@section('sidebar')
    @include('member._sidebar')
@endsection

@section('content')
@if($activeTheme)
    <div class="bg-[#0B1220] text-white rounded-2xl p-6 mb-6 border border-gold/30">
        <div class="text-xs font-bold uppercase tracking-widest text-gold">{{ $activeTheme->month_name }}</div>
        <div class="font-display font-extrabold text-xl uppercase mt-1">{{ $activeTheme->title }}</div>
        <div class="font-serif italic text-gold text-xs mt-1">{{ $activeTheme->primary_scripture }}</div>
    </div>
@endif

<div class="space-y-5">
    @forelse($highlights as $highlight)
        <article class="bg-white rounded-2xl border border-navy/10 border-t-[3px] border-t-gold p-6 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                <span class="px-2.5 py-1 rounded-full bg-gold/15 text-gold-dark text-xs font-bold uppercase">
                    {{ $highlight->monthlyTheme->title }} • Week {{ $highlight->week_number }}
                </span>
                <span class="text-xs text-slate-blue/70">{{ optional($highlight->published_at)->format('M j, Y') }}</span>
            </div>
            <h2 class="font-display font-extrabold text-xl text-navy">{{ $highlight->title }}</h2>
            <p class="font-serif italic text-gold-dark text-xs mb-3">{{ $highlight->scripture }}</p>
            <div class="text-sm text-slate-blue/90 leading-relaxed whitespace-pre-line">{{ $highlight->body }}</div>
        </article>
    @empty
        <div class="bg-white p-8 rounded-2xl border border-navy/10 text-center text-slate-blue/70">No weekly highlights published yet.</div>
    @endforelse
</div>
<div class="mt-6">{{ $highlights->links() }}</div>
@endsection
