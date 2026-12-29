@extends('layouts.public')
@section('title', 'Programs & Events — ' . $siteSettings['ministry_name'])
@section('content')
<!-- Atmospheric Stage Header -->
<section class="relative bg-[#0B1220] text-white py-14 sm:py-18 overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,rgba(200,138,43,0.22),transparent_60%)]"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="text-xs font-bold uppercase tracking-[0.2em] text-gold mb-2">Ministry Calendar</div>
        <h1 class="font-display font-extrabold text-3xl sm:text-4xl lg:text-5xl uppercase tracking-tight">Upcoming Programs &amp; Gatherings</h1>
        <p class="text-sm sm:text-base text-white/75 mt-2">Encounter God &amp; Grow Together</p>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Category Filter Pills -->
    <div class="flex flex-wrap items-center gap-2 mb-8">
        @php
            $cats = [
                '' => 'All Programs',
                'conference' => 'Conferences',
                'worship' => 'Worship Services',
                'retreat' => 'Retreats',
                'outreach' => 'Outreach',
                'bible_study' => 'Bible Study',
            ];
        @endphp
        @foreach($cats as $slug => $label)
            <a href="{{ route('programs', $slug ? ['category' => $slug] : []) }}"
               class="px-4 py-1.5 rounded-full text-xs font-semibold transition {{ $category === $slug ? 'bg-gold text-white shadow-sm' : 'bg-white border border-navy/15 text-slate-blue hover:border-gold' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <!-- Featured Next Program Spotlight -->
    @if($featuredProgram)
        <div class="bg-white rounded-2xl border border-navy/10 p-6 sm:p-8 shadow-sm mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6 border-l-4 border-l-gold">
            <div class="flex items-start gap-5">
                <div class="w-16 h-16 rounded-xl bg-navy text-white flex flex-col items-center justify-center shrink-0 border border-gold/40">
                    <span class="text-xl font-display font-extrabold leading-none text-gold">{{ $featuredProgram->starts_at->timezone('Africa/Accra')->format('d') }}</span>
                    <span class="text-[10px] uppercase tracking-wider mt-1">{{ $featuredProgram->starts_at->timezone('Africa/Accra')->format('M') }}</span>
                </div>
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-gold-dark mb-1">Featured • {{ str_replace('_', ' ', $featuredProgram->category) }} • {{ $featuredProgram->venue ?? 'Online' }}</div>
                    <h2 class="font-display font-extrabold text-xl sm:text-2xl text-navy">{{ $featuredProgram->title }}</h2>
                    <p class="text-sm text-slate-blue/80 mt-1 max-w-2xl">{{ $featuredProgram->description }}</p>
                </div>
            </div>
            <a href="{{ route('programs.show', $featuredProgram->slug) }}" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-gold to-gold-dark text-white text-sm font-semibold px-6 py-3 rounded-lg shrink-0 shadow-sm hover:brightness-110 transition">
                <span>Register / Details</span>
                <span>&rarr;</span>
            </a>
        </div>
    @endif

    <!-- Upcoming Grid -->
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-16">
        @forelse($upcoming as $program)
            <div class="bg-white rounded-2xl border border-navy/10 p-6 flex flex-col justify-between shadow-sm hover:shadow-md transition">
                <div>
                    <div class="flex items-center justify-between text-xs font-semibold uppercase text-gold-dark mb-2">
                        <span>{{ str_replace('_', ' ', $program->category) }}</span>
                        <span class="px-2 py-0.5 rounded bg-navy text-white text-[10px]">{{ strtoupper($program->event_type) }}</span>
                    </div>
                    <h3 class="font-display font-bold text-xl text-navy mb-2">{{ $program->title }}</h3>
                    <p class="text-sm text-slate-blue/80 mb-4 line-clamp-3">{{ $program->description }}</p>
                    <div class="text-xs text-slate-blue space-y-1">
                        <div><strong>Starts:</strong> {{ $program->starts_at->timezone('Africa/Accra')->format('D, M j, Y • g:i A') }}</div>
                        <div><strong>Venue:</strong> {{ $program->venue ?? 'Online' }}</div>
                    </div>
                </div>
                <a href="{{ route('programs.show', $program->slug) }}" class="mt-5 inline-flex justify-center bg-navy hover:bg-slate-blue text-white text-sm font-semibold py-2.5 px-4 rounded-lg transition">
                    Register / Details &rarr;
                </a>
            </div>
        @empty
            <div class="col-span-full bg-white p-8 rounded-xl border border-navy/10 text-center text-slate-blue/70">No upcoming programs found in this category.</div>
        @endforelse
    </div>

    @if($past->isNotEmpty())
        <h2 class="font-display font-extrabold text-2xl text-navy mb-6">Past Programs Archive</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($past as $program)
                <div class="bg-white rounded-2xl border border-navy/10 p-5 shadow-sm">
                    <div class="text-xs text-gold-dark font-semibold uppercase">{{ $program->starts_at->format('M j, Y') }}</div>
                    <h3 class="font-display font-bold text-lg text-navy mt-1">{{ $program->title }}</h3>
                    <p class="text-xs text-slate-blue/80 mt-2 line-clamp-2">{{ $program->description }}</p>
                    <a href="{{ route('programs.show', $program->slug) }}" class="inline-block mt-3 text-xs font-semibold text-navy hover:text-gold">View Archive &rarr;</a>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
