@extends('layouts.public')
@section('title', 'Monthly Themes — ' . $siteSettings['ministry_name'])
@section('content')
<section class="relative bg-[#0B1220] text-white py-14 overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,rgba(200,138,43,0.22),transparent_60%)]"></div>
    <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="text-xs font-bold uppercase tracking-[0.2em] text-gold mb-2">Monthly Spiritual Focus</div>
        <h1 class="font-display font-extrabold text-3xl sm:text-4xl uppercase">Theme of the Month</h1>
    </div>
</section>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    @if($activeTheme)
        <div class="bg-[#0B1220] text-white rounded-2xl p-8 md:p-10 shadow-xl mb-12 border border-gold/35">
            <div class="text-xs font-bold uppercase tracking-[0.2em] text-gold mb-2">{{ $activeTheme->month_name }} • Active Theme</div>
            <h2 class="font-display font-extrabold text-3xl md:text-4xl uppercase mb-3">{{ $activeTheme->title }}</h2>
            <p class="font-serif italic text-gold text-lg mb-4">{{ $activeTheme->primary_scripture }}</p>
            <p class="text-white/85 leading-relaxed mb-6">{{ $activeTheme->description }}</p>
            @if($activeTheme->declaration)
                <div class="bg-white/10 border-l-4 border-gold p-4 rounded-r-xl text-sm italic">
                    "{{ $activeTheme->declaration }}"
                </div>
            @endif
        </div>
    @else
        <div class="bg-white rounded-2xl p-8 border border-navy/10 mb-12 text-slate-blue text-center">
            No active theme is published for {{ now('Africa/Accra')->format('F Y') }} yet.
        </div>
    @endif

    @if($archivedThemes->isNotEmpty())
        <h2 class="font-display font-bold text-2xl text-navy mb-5">Previous Themes Archive</h2>
        <div class="grid sm:grid-cols-2 gap-6">
            @foreach($archivedThemes as $theme)
                <div class="bg-white rounded-2xl border border-navy/10 border-t-[3px] border-t-gold p-6 shadow-sm">
                    <div class="text-xs font-bold uppercase text-gold-dark">{{ $theme->month_name }}</div>
                    <h3 class="font-display font-bold text-xl text-navy mt-1">{{ $theme->title }}</h3>
                    <p class="font-serif italic text-xs text-slate-blue mt-1">{{ $theme->primary_scripture }}</p>
                    <p class="text-sm text-slate-blue/80 mt-3">{{ $theme->description }}</p>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
