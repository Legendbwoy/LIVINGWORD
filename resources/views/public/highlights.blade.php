@extends('layouts.public')
@section('title', 'Weekly Spiritual Highlights — ' . $siteSettings['ministry_name'])
@section('content')
<section class="relative bg-[#0B1220] text-white py-14 overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,rgba(200,138,43,0.22),transparent_60%)]"></div>
    <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="text-xs font-bold uppercase tracking-[0.2em] text-gold mb-2">Devotionals &amp; Study</div>
        <h1 class="font-display font-extrabold text-3xl sm:text-4xl uppercase">Weekly Spiritual Highlights</h1>
    </div>
</section>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="space-y-6">
        @forelse($highlights as $highlight)
            <article class="bg-white rounded-2xl border border-navy/10 border-t-[3px] border-t-gold p-7 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <span class="px-3 py-1 rounded-full bg-gold/15 text-gold-dark text-xs font-bold uppercase">
                        {{ $highlight->monthlyTheme->title }} • Week {{ $highlight->week_number }}
                    </span>
                    <span class="text-xs text-slate-blue/70">{{ optional($highlight->published_at)->format('M j, Y') }}</span>
                </div>
                <h2 class="font-display font-extrabold text-2xl text-navy mb-1">{{ $highlight->title }}</h2>
                <p class="font-serif italic text-gold-dark text-sm mb-4">Key Scripture: {{ $highlight->scripture }}</p>
                <div class="text-sm text-slate-blue/90 leading-relaxed whitespace-pre-line mb-6">{{ $highlight->body }}</div>

                <div class="grid md:grid-cols-2 gap-5 pt-5 border-t border-navy/10 text-sm">
                    @if(!empty($highlight->reflection_questions))
                        <div>
                            <h3 class="font-display font-bold text-navy mb-2">Reflection Questions</h3>
                            <ul class="list-disc list-inside space-y-1 text-slate-blue/80">
                                @foreach($highlight->reflection_questions as $q)
                                    <li>{{ $q }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if(!empty($highlight->prayer_points))
                        <div>
                            <h3 class="font-display font-bold text-navy mb-2">Prayer Points</h3>
                            <ul class="list-disc list-inside space-y-1 text-slate-blue/80">
                                @foreach($highlight->prayer_points as $p)
                                    <li>{{ $p }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </article>
        @empty
            <div class="bg-white p-8 rounded-2xl border border-navy/10 text-center text-slate-blue/70">No weekly highlights published yet.</div>
        @endforelse
    </div>

    <div class="mt-8">{{ $highlights->links() }}</div>
</div>
@endsection
