@extends('layouts.public')
@section('title', 'About & Vision — ' . $siteSettings['ministry_name'])
@section('content')
<!-- Atmospheric Stage Header -->
<section class="relative bg-[#0B1220] text-white py-16 sm:py-20 overflow-hidden">
    @if(!empty($siteSettings['about_banner_image']))
        <img src="{{ asset('storage/' . $siteSettings['about_banner_image']) }}" alt="{{ $siteSettings['ministry_name'] }}" class="absolute inset-0 w-full h-full object-cover opacity-35">
        <div class="absolute inset-0 bg-[#0B1220]/75"></div>
    @else
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,rgba(200,138,43,0.22),transparent_60%)]"></div>
    @endif
    <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="text-xs font-bold uppercase tracking-[0.2em] text-gold mb-2">Our Identity &amp; Mandate</div>
        <h1 class="font-display font-extrabold text-3xl sm:text-4xl lg:text-5xl uppercase tracking-tight mb-4">Our Vision, Mission &amp; Leadership</h1>
        <p class="text-base sm:text-lg text-white/80 max-w-2xl mx-auto leading-relaxed">
            {{ $siteSettings['ministry_name'] }} — {{ $siteSettings['ministry_slogan'] }}
        </p>
    </div>
</section>

<!-- Separated Vision & Mission Cards -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-4">
    <div class="grid md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-navy/10 border-t-[3px] border-t-gold p-7 shadow-xs">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-gold/15 text-gold-dark text-[11px] font-bold uppercase tracking-wider mb-3">
                Our Vision
            </div>
            <h2 class="font-display font-extrabold text-2xl text-navy mb-3">Where We Are Going</h2>
            <p class="text-sm sm:text-base text-slate-blue/85 leading-relaxed">{{ $siteSettings['about_vision'] }}</p>
        </div>
        <div class="bg-[#0B1220] text-white rounded-2xl border border-gold/30 border-t-[3px] border-t-gold p-7 shadow-xs">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-gold/20 text-gold text-[11px] font-bold uppercase tracking-wider mb-3">
                Our Mission
            </div>
            <h2 class="font-display font-extrabold text-2xl text-white mb-3">How We Fulfill It</h2>
            <p class="text-sm sm:text-base text-white/80 leading-relaxed">{{ $siteSettings['about_mission'] }}</p>
        </div>
    </div>
</section>

<!-- Mandate & Core Pillars -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="mb-8">
        <div class="text-xs font-bold uppercase tracking-[0.2em] text-gold mb-1">Who We Are</div>
        <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-navy">Our Mandate &amp; Core Pillars</h2>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-navy/10 shadow-sm flex items-start gap-4">
            <div class="w-11 h-11 rounded-xl bg-gold/15 text-gold-dark flex items-center justify-center shrink-0 font-display font-extrabold">01</div>
            <div>
                <h3 class="font-display font-bold text-lg text-navy mb-1">The Word</h3>
                <p class="text-sm text-slate-blue/80 leading-relaxed">Rooted in sound biblical teaching, monthly spiritual themes, and weekly highlights that renew the mind.</p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-navy/10 shadow-sm flex items-start gap-4">
            <div class="w-11 h-11 rounded-xl bg-gold/15 text-gold-dark flex items-center justify-center shrink-0 font-display font-extrabold">02</div>
            <div>
                <h3 class="font-display font-bold text-lg text-navy mb-1">Fellowship</h3>
                <p class="text-sm text-slate-blue/80 leading-relaxed">Connected across physical gatherings, departments, online Jitsi fellowships, and member community groups.</p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-navy/10 shadow-sm flex items-start gap-4 sm:col-span-2 lg:col-span-1">
            <div class="w-11 h-11 rounded-xl bg-gold/15 text-gold-dark flex items-center justify-center shrink-0 font-display font-extrabold">03</div>
            <div>
                <h3 class="font-display font-bold text-lg text-navy mb-1">Service &amp; Maturity</h3>
                <p class="text-sm text-slate-blue/80 leading-relaxed">Equipping men and women to live out their calling in the church, home, and marketplace until Christ is formed in them.</p>
            </div>
        </div>
    </div>
</section>

<!-- Ministry Leadership Preview -->
@if($leaders->isNotEmpty())
<section class="bg-white border-t border-navy/10 py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
            <div>
                <div class="text-xs font-bold uppercase tracking-[0.2em] text-gold mb-1">Stewardship</div>
                <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-navy">Ministry Leadership</h2>
            </div>
            <a href="{{ route('leaders') }}" class="text-sm font-semibold text-navy hover:text-gold transition">View All Leaders &rarr;</a>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($leaders as $leader)
                <div class="bg-offwhite rounded-2xl border border-navy/10 p-6">
                    @if($leader->member->profile_photo)
                        <img src="{{ asset('storage/' . $leader->member->profile_photo) }}" alt="{{ $leader->member->full_name }}" class="w-16 h-16 rounded-full object-cover mb-4 border-2 border-gold/40">
                    @else
                        <div class="w-16 h-16 rounded-full bg-navy text-gold font-display font-extrabold text-xl flex items-center justify-center mb-4 border-2 border-gold/40">
                            {{ strtoupper(substr($leader->member->first_name, 0, 1) . substr($leader->member->last_name, 0, 1)) }}
                        </div>
                    @endif
                    <h3 class="font-display font-bold text-lg text-navy">{{ $leader->member->full_name }}</h3>
                    <div class="text-xs font-semibold text-gold-dark uppercase tracking-wider mt-0.5">{{ $leader->title }}</div>
                    <p class="text-xs text-slate-blue/80 mt-3 line-clamp-3 leading-relaxed">{{ $leader->biography }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
