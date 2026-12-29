@extends('layouts.public')
@section('title', 'Leadership Directory — ' . $siteSettings['ministry_name'])
@section('content')
<section class="relative bg-[#0B1220] text-white py-14 overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,rgba(200,138,43,0.22),transparent_60%)]"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="text-xs font-bold uppercase tracking-[0.2em] text-gold mb-2">Stewards of the Vision</div>
        <h1 class="font-display font-extrabold text-3xl sm:text-4xl uppercase">Ministry Leadership</h1>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($leaders as $leader)
            <div class="bg-white rounded-2xl border border-navy/10 border-t-[3px] border-t-gold p-7 shadow-sm hover:shadow-md transition">
                <div class="flex items-center gap-4 mb-4">
                    @if($leader->member->profile_photo)
                        <img src="{{ asset('storage/' . $leader->member->profile_photo) }}" alt="{{ $leader->member->full_name }}" class="w-16 h-16 rounded-full object-cover border-2 border-gold/40 shrink-0">
                    @else
                        <div class="w-16 h-16 rounded-full bg-navy text-gold font-display font-extrabold text-xl flex items-center justify-center border-2 border-gold/40 shrink-0">
                            {{ strtoupper(substr($leader->member->first_name, 0, 1) . substr($leader->member->last_name, 0, 1)) }}
                        </div>
                    @endif
                    <div>
                        <h2 class="font-display font-bold text-xl text-navy">{{ $leader->member->full_name }}</h2>
                        <div class="text-xs font-semibold text-gold-dark uppercase tracking-wider">{{ $leader->title }}</div>
                        @if($leader->department)
                            <div class="text-xs text-slate-blue/70">{{ $leader->department->name }}</div>
                        @endif
                    </div>
                </div>
                <p class="text-sm text-slate-blue/85 leading-relaxed">{{ $leader->biography }}</p>
                @if($leader->public_contact)
                    <div class="mt-4 pt-4 border-t border-navy/10 text-xs text-slate-blue/70">Contact: {{ $leader->public_contact }}</div>
                @endif
            </div>
        @empty
            <div class="col-span-full bg-white p-8 rounded-2xl border border-navy/10 text-center text-slate-blue/70">No public leadership profiles configured yet.</div>
        @endforelse
    </div>
</div>
@endsection
