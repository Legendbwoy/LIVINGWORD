@extends('layouts.public')
@section('title', 'Sermon Library — ' . $siteSettings['ministry_name'])
@section('content')
<!-- Featured Latest Sermon Stage Banner -->
<section class="relative bg-[#0B1220] text-white py-14 sm:py-18 overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_70%_20%,rgba(200,138,43,0.22),transparent_55%)]"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($featuredSermon)
            <div class="grid lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 space-y-4">
                    <div class="text-xs font-bold uppercase tracking-[0.2em] text-gold">Latest Message • {{ $featuredSermon->category?->name ?? 'Sermon Series' }}</div>
                    <h1 class="font-display font-extrabold text-3xl sm:text-4xl lg:text-5xl uppercase tracking-tight">{{ $featuredSermon->title }}</h1>
                    <p class="font-serif italic text-gold text-sm">{{ $featuredSermon->speaker }} @if($featuredSermon->scripture) • {{ $featuredSermon->scripture }} @endif</p>
                    <p class="text-sm sm:text-base text-white/80 max-w-2xl leading-relaxed">{{ $featuredSermon->description }}</p>
                    <div class="flex flex-wrap gap-3 pt-2">
                        @if($featuredSermon->video_url)
                            <a href="{{ $featuredSermon->video_url }}" target="_blank" class="inline-flex items-center gap-2 bg-gradient-to-r from-gold to-gold-dark text-white text-sm font-semibold px-5 py-3 rounded-lg shadow-lg">
                                <span>Watch Message</span>
                                <span>&rarr;</span>
                            </a>
                        @endif
                    </div>
                </div>
                <div class="lg:col-span-5">
                    <div class="bg-[#182334]/80 border border-gold/30 rounded-2xl p-6 text-center">
                        <div class="w-16 h-16 mx-auto rounded-full bg-gold text-white flex items-center justify-center mb-3 shadow-lg">
                            <svg class="w-7 h-7 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </div>
                        <div class="font-display font-bold text-lg">{{ $featuredSermon->title }}</div>
                        <div class="text-xs text-white/70 mt-1">{{ $featuredSermon->sermon_date->format('F j, Y') }} • {{ $featuredSermon->duration ?? 'Audio/Video' }}</div>
                    </div>
                </div>
            </div>
        @else
            <div class="text-center">
                <div class="text-xs font-bold uppercase tracking-[0.2em] text-gold mb-2">Teachings &amp; Media</div>
                <h1 class="font-display font-extrabold text-3xl sm:text-4xl uppercase">Sermon &amp; Media Library</h1>
            </div>
        @endif
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Search & Category Filters -->
    <form method="GET" action="{{ route('sermons') }}" class="bg-white rounded-2xl border border-navy/10 p-4 mb-8 shadow-sm flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Search messages, speakers, or scriptures..."
               class="flex-1 rounded-lg border border-navy/20 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-gold">
        <select name="category" class="rounded-lg border border-navy/20 px-4 py-2.5 text-sm">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected($categoryId == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-navy hover:bg-slate-blue text-white text-sm font-semibold px-6 py-2.5 rounded-lg transition">Filter</button>
    </form>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($sermons as $sermon)
            <div class="bg-white rounded-2xl border border-navy/10 p-6 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between text-xs font-semibold text-gold-dark uppercase mb-2">
                        <span>{{ $sermon->category?->name ?? 'Teaching' }}</span>
                        <span class="text-slate-blue/60">{{ $sermon->sermon_date->format('M j, Y') }}</span>
                    </div>
                    <h2 class="font-display font-bold text-xl text-navy mb-2">{{ $sermon->title }}</h2>
                    <p class="text-xs text-slate-blue font-medium mb-3">{{ $sermon->speaker }} @if($sermon->scripture) • {{ $sermon->scripture }} @endif</p>
                    <p class="text-sm text-slate-blue/80 line-clamp-3">{{ $sermon->description }}</p>
                </div>
                <div class="mt-5 pt-4 border-t border-navy/10 space-y-3">
                    @if($sermon->audio_path)
                        <audio controls class="w-full h-9">
                            <source src="{{ str_starts_with($sermon->audio_path, 'http') ? $sermon->audio_path : asset('storage/' . $sermon->audio_path) }}">
                        </audio>
                    @endif
                    <div class="flex items-center justify-between text-xs text-slate-blue">
                        <span>Duration: {{ $sermon->duration ?? 'Audio/Video' }}</span>
                        @if($sermon->video_url)
                            <a href="{{ $sermon->video_url }}" target="_blank" class="font-semibold text-gold-dark hover:underline">Watch Video &rarr;</a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white p-8 rounded-xl border border-navy/10 text-center text-slate-blue/70">No sermons matched your search.</div>
        @endforelse
    </div>
    <div class="mt-8">{{ $sermons->links() }}</div>
</div>
@endsection
