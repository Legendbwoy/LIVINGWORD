@extends('layouts.public')
@section('title', $program->title . ' — ' . $siteSettings['ministry_name'])
@section('content')
<section class="relative bg-[#0B1220] text-white py-14 overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,rgba(200,138,43,0.22),transparent_60%)]"></div>
    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('programs') }}" class="text-xs font-semibold text-gold hover:underline">&larr; All Programs</a>
        <div class="flex flex-wrap items-center gap-2 text-xs font-semibold uppercase tracking-wider text-gold mt-3 mb-2">
            <span>{{ str_replace('_', ' ', $program->category) }}</span>
            <span>•</span>
            <span>{{ strtoupper($program->event_type) }}</span>
            @if($program->department)
                <span>•</span>
                <span>{{ $program->department->name }}</span>
            @endif
        </div>
        <h1 class="font-display font-extrabold text-3xl sm:text-4xl uppercase">{{ $program->title }}</h1>
    </div>
</section>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-2xl border border-navy/10 p-6 sm:p-8 shadow-sm">
        <p class="text-slate-blue/85 leading-relaxed mb-6">{{ $program->description }}</p>
        <div class="grid sm:grid-cols-2 gap-4 bg-offwhite p-5 rounded-xl text-sm mb-6 border border-navy/10">
            <div><strong>Start:</strong> {{ $program->starts_at->timezone('Africa/Accra')->format('l, F j, Y • g:i A') }}</div>
            <div><strong>Venue:</strong> {{ $program->venue ?? 'Online / TBA' }}</div>
            @if($program->registration_capacity)
                <div><strong>Capacity:</strong> {{ $program->registrations()->where('registration_status', 'registered')->count() }} / {{ $program->registration_capacity }}</div>
            @endif
            <div><strong>Status:</strong> {{ ucfirst(str_replace('_', ' ', $program->status)) }}</div>
        </div>

        @if($program->registration_required && in_array($program->status, ['published', 'registration_open']))
            @auth
                @if(auth()->user()->member)
                    <form method="POST" action="{{ route('member.programs.register', $program) }}">
                        @csrf
                        <button type="submit" class="bg-gradient-to-r from-gold to-gold-dark hover:brightness-110 text-white font-semibold px-6 py-3 rounded-lg transition shadow-sm">
                            Register for This Program &rarr;
                        </button>
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}" class="inline-flex items-center bg-navy hover:bg-slate-blue text-white font-semibold px-6 py-3 rounded-lg transition">
                    Sign In to Register &rarr;
                </a>
            @endauth
        @endif

        @if($program->media->isNotEmpty())
            <div class="mt-10 pt-8 border-t border-navy/10">
                <h2 class="font-display font-bold text-xl text-navy mb-4">Program Gallery</h2>
                <div class="grid sm:grid-cols-2 gap-4">
                    @foreach($program->media as $media)
                        <div class="rounded-xl overflow-hidden border border-navy/10">
                            <img src="{{ str_starts_with($media->file_path, 'http') ? $media->file_path : asset('storage/' . $media->file_path) }}" alt="{{ $media->caption }}" class="w-full h-52 object-cover">
                            @if($media->caption)
                                <div class="p-3 text-xs text-slate-blue">{{ $media->caption }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
