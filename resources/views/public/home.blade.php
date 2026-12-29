@extends('layouts.public')

@section('content')
    <!-- Hero Section (Atmospheric Stage + Glassmorphic Monthly Focus Card) -->
    <section class="relative bg-[#0B1220] text-white overflow-hidden">
        @if(!empty($siteSettings['hero_bg_image']))
            <img src="{{ asset('storage/' . $siteSettings['hero_bg_image']) }}" alt="{{ $siteSettings['ministry_name'] }}" class="absolute inset-0 w-full h-full object-cover opacity-45">
            <div class="absolute inset-0 bg-gradient-to-r from-[#0B1220] via-[#0B1220]/80 to-[#0B1220]/55"></div>
        @else
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_70%_20%,rgba(200,138,43,0.28),transparent_55%),radial-gradient(circle_at_15%_85%,rgba(139,21,0,0.22),transparent_50%),linear-gradient(135deg,#0B1220_0%,#142238_60%,#1B283C_100%)]"></div>
        @endif
        @if(!empty($siteSettings['hero_speaker_image']))
            <img src="{{ asset('storage/' . $siteSettings['hero_speaker_image']) }}" alt="Ministry Speaker" class="hidden lg:block absolute bottom-0 left-1/2 -translate-x-1/4 h-[92%] max-h-[540px] w-auto object-contain pointer-events-none select-none drop-shadow-2xl opacity-95">
        @endif
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28 grid lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 space-y-6">
                @if(!empty($siteSettings['hero_badge']))
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-gold/15 border border-gold/35 text-gold text-xs font-semibold uppercase tracking-widest backdrop-blur-sm">
                        <span>{{ $siteSettings['hero_badge'] }}</span>
                    </div>
                @endif
                <h1 class="font-display font-extrabold text-4xl sm:text-5xl lg:text-6xl tracking-tight leading-[1.06] uppercase drop-shadow-sm">
                    {{ $siteSettings['hero_title'] }}
                </h1>
                <p class="text-base sm:text-lg text-white/80 max-w-xl leading-relaxed">
                    {{ $siteSettings['hero_subtitle'] }}
                </p>
                <div class="flex flex-wrap items-center gap-4 pt-2">
                    @if(!empty($siteSettings['hero_cta_text']))
                        <a href="{{ $siteSettings['hero_cta_url'] ?: route('about') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-gold to-gold-dark hover:brightness-110 text-white font-semibold px-6 py-3.5 rounded-lg shadow-lg shadow-gold/20 transition">
                            <span>{{ $siteSettings['hero_cta_text'] }}</span>
                            <span>&rarr;</span>
                        </a>
                    @endif
                    @if(!empty($siteSettings['hero_secondary_cta_text']))
                        <a href="{{ $siteSettings['hero_secondary_cta_url'] ?: route('programs') }}" class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/15 backdrop-blur-sm border border-white/25 text-white font-semibold px-6 py-3.5 rounded-lg transition">
                            <span>{{ $siteSettings['hero_secondary_cta_text'] }}</span>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Active Monthly Theme Spotlight Card -->
            <div class="lg:col-span-5">
                <div class="bg-[#182334]/75 backdrop-blur-md border border-gold/35 rounded-2xl p-7 sm:p-8 shadow-2xl">
                    <div class="text-[11px] font-bold uppercase tracking-[0.2em] text-gold mb-2">
                        Monthly Spiritual Focus • {{ now('Africa/Accra')->format('F Y') }}
                    </div>
                    @if($activeTheme)
                        <h2 class="font-display font-extrabold text-2xl sm:text-[26px] text-white uppercase tracking-tight mb-2">
                            {{ $activeTheme->title }}
                        </h2>
                        <p class="font-serif italic text-gold text-sm mb-4">
                            Scriptural Foundation: {{ $activeTheme->primary_scripture }}
                        </p>
                        <p class="text-sm text-white/80 leading-relaxed mb-5">
                            {{ $activeTheme->description }}
                        </p>
                        @if($activeTheme->declaration)
                            <div class="bg-[#0E1624]/85 border border-white/10 border-l-2 border-l-gold p-4 rounded-lg text-xs text-white/85 italic mb-5 leading-relaxed">
                                "{{ $activeTheme->declaration }}"
                            </div>
                        @endif
                        <a href="{{ route('themes') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-gold hover:underline">
                            <span>Explore Theme &amp; Weekly Highlights</span>
                            <span>&rarr;</span>
                        </a>
                    @else
                        <h2 class="font-display font-bold text-2xl text-white mb-2">Preparing This Month's Focus</h2>
                        <p class="text-sm text-white/75">Our leadership is preparing this month's spiritual focus. Check back shortly or browse our theme archive.</p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Weekly Spiritual Highlights -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-18">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <div class="text-xs font-bold uppercase tracking-[0.2em] text-gold mb-2">Weekly Spiritual Highlights</div>
                <h2 class="font-display font-extrabold text-3xl text-navy">Walk Out the Monthly Theme</h2>
            </div>
            <a href="{{ route('highlights') }}" class="text-sm font-semibold text-navy hover:text-gold transition">View All Highlights &rarr;</a>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($highlights as $highlight)
                <div class="bg-white rounded-2xl border border-navy/10 border-t-[3px] border-t-gold p-6 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition duration-200 flex flex-col justify-between">
                    <div>
                        <div class="inline-block px-2.5 py-1 rounded-md bg-gold/15 text-gold-dark text-[11px] font-bold uppercase tracking-wider mb-3">
                            Week {{ $highlight->week_number }}
                        </div>
                        <h3 class="font-display font-bold text-lg text-navy leading-snug mb-2">{{ $highlight->title }}</h3>
                        <p class="font-serif italic text-xs text-gold-dark mb-3">{{ $highlight->scripture }}</p>
                        <p class="text-sm text-slate-blue/80 line-clamp-3 leading-relaxed">{{ $highlight->body }}</p>
                    </div>
                    <a href="{{ route('highlights') }}" class="mt-5 inline-flex items-center text-xs font-semibold text-gold-dark hover:underline">
                        Read Devotional &rarr;
                    </a>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-xl p-8 text-center text-slate-blue/70 border border-navy/10">
                    No weekly highlights published yet for this month.
                </div>
            @endforelse
        </div>
    </section>

    <!-- Upcoming Programs & Events -->
    <section class="bg-white border-y border-navy/10 py-18">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                <div>
                    <div class="text-xs font-bold uppercase tracking-[0.2em] text-gold mb-2">Gatherings &amp; Conferences</div>
                    <h2 class="font-display font-extrabold text-3xl text-navy">Upcoming Programs</h2>
                </div>
                <a href="{{ route('programs') }}" class="text-sm font-semibold text-navy hover:text-gold transition">All Programs &rarr;</a>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                @forelse($upcomingPrograms as $program)
                    <div class="bg-offwhite rounded-xl border border-navy/10 p-6 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between text-xs font-semibold uppercase tracking-wider text-gold-dark mb-3">
                                <span>{{ str_replace('_', ' ', $program->category) }}</span>
                                <span class="px-2 py-0.5 rounded bg-navy text-white">{{ strtoupper($program->event_type) }}</span>
                            </div>
                            <h3 class="font-display font-bold text-xl text-navy mb-2">{{ $program->title }}</h3>
                            <p class="text-sm text-slate-blue/80 mb-4 line-clamp-3">{{ $program->description }}</p>
                            <div class="text-xs text-slate-blue space-y-1">
                                <div><strong>When:</strong> {{ $program->starts_at->timezone('Africa/Accra')->format('D, M j, Y • g:i A') }}</div>
                                <div><strong>Venue:</strong> {{ $program->venue ?? 'Online / TBA' }}</div>
                            </div>
                        </div>
                        <a href="{{ route('programs.show', $program->slug) }}" class="mt-6 inline-flex items-center justify-center bg-navy hover:bg-slate-blue text-white text-sm font-semibold py-2.5 px-4 rounded-md transition">
                            View Details &amp; Register
                        </a>
                    </div>
                @empty
                    <div class="col-span-full text-center text-slate-blue/70 py-8">No upcoming programs scheduled right now.</div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Leadership Directory Preview -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-18">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <div class="text-xs font-bold uppercase tracking-[0.2em] text-gold mb-2">Ministry Stewardship</div>
                <h2 class="font-display font-extrabold text-3xl text-navy">Our Leadership</h2>
            </div>
            <a href="{{ route('leaders') }}" class="text-sm font-semibold text-navy hover:text-gold transition">Meet All Leaders &rarr;</a>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($leaders as $leader)
                <div class="bg-white rounded-xl border border-navy/10 p-6 text-center shadow-sm">
                    @if($leader->member->profile_photo)
                        <img src="{{ asset('storage/' . $leader->member->profile_photo) }}" alt="{{ $leader->member->full_name }}" class="w-20 h-20 mx-auto rounded-full object-cover mb-4 border-2 border-gold/40">
                    @else
                        <div class="w-20 h-20 mx-auto rounded-full bg-navy text-gold font-display font-extrabold text-2xl flex items-center justify-center mb-4 border-2 border-gold/40">
                            {{ strtoupper(substr($leader->member->first_name, 0, 1) . substr($leader->member->last_name, 0, 1)) }}
                        </div>
                    @endif
                    <h3 class="font-display font-bold text-lg text-navy">{{ $leader->member->full_name }}</h3>
                    <div class="text-xs font-semibold text-gold-dark uppercase tracking-wider mt-1">{{ $leader->title }}</div>
                    @if($leader->department)
                        <div class="text-xs text-slate-blue/70 mt-1">{{ $leader->department->name }}</div>
                    @endif
                    <p class="text-xs text-slate-blue/80 mt-3 line-clamp-3">{{ $leader->biography }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Past Programs Gallery -->
    @if($galleryMedia->isNotEmpty())
        <section class="bg-navy text-white py-18">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                    <div>
                        <div class="text-xs font-bold uppercase tracking-[0.2em] text-gold mb-2">Visual History</div>
                        <h2 class="font-display font-extrabold text-3xl">Past Programs Gallery</h2>
                    </div>
                    <a href="{{ route('gallery') }}" class="text-sm font-semibold text-gold hover:underline">Explore Full Gallery &rarr;</a>
                </div>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($galleryMedia as $item)
                        <div class="group relative rounded-xl overflow-hidden bg-slate-blue border border-white/10 aspect-video">
                            <img src="{{ str_starts_with($item->file_path, 'http') ? $item->file_path : asset('storage/' . $item->file_path) }}"
                                 alt="{{ $item->caption ?? $item->program->title }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-navy/90 via-navy/20 to-transparent flex flex-col justify-end p-5">
                                <div class="text-xs text-gold font-semibold uppercase">{{ $item->program->title }}</div>
                                <div class="text-sm font-medium text-white">{{ $item->caption }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
