@extends('layouts.portal')
@section('title', 'Sermon Library — ' . $siteSettings['ministry_name'])
@section('header', 'Sermon & Media Library')
@section('sidebar')
    @include('member._sidebar')
@endsection

@section('content')
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($sermons as $sermon)
        <div class="bg-white rounded-2xl border border-navy/10 border-t-[3px] border-t-gold p-6 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between text-xs font-semibold text-gold-dark uppercase mb-2">
                    <span>{{ $sermon->category?->name ?? 'Teaching' }}</span>
                    <span class="text-slate-blue/60">{{ $sermon->sermon_date->format('M j, Y') }}</span>
                </div>
                <h2 class="font-display font-bold text-lg text-navy mb-2">{{ $sermon->title }}</h2>
                <p class="text-xs text-slate-blue font-medium mb-3">{{ $sermon->speaker }} @if($sermon->scripture) • {{ $sermon->scripture }} @endif</p>
                <p class="text-sm text-slate-blue/80 line-clamp-3">{{ $sermon->description }}</p>
            </div>
            <div class="mt-5 pt-4 border-t border-navy/10 space-y-2">
                @if($sermon->audio_path)
                    <audio controls class="w-full h-9">
                        <source src="{{ str_starts_with($sermon->audio_path, 'http') ? $sermon->audio_path : asset('storage/' . $sermon->audio_path) }}">
                    </audio>
                @endif
                <div class="flex items-center justify-between text-xs text-slate-blue">
                    <span>{{ $sermon->duration ?? 'Audio/Video' }}</span>
                    @if($sermon->video_url)
                        <a href="{{ $sermon->video_url }}" target="_blank" class="font-semibold text-gold-dark hover:underline">Watch Video &rarr;</a>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full bg-white p-8 rounded-2xl border border-navy/10 text-center text-slate-blue/70">No sermons published yet.</div>
    @endforelse
</div>
<div class="mt-6">{{ $sermons->links() }}</div>
@endsection
