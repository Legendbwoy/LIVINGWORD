@extends('layouts.public')
@section('title', 'Past Programs Gallery — ' . $siteSettings['ministry_name'])
@section('content')
<section class="relative bg-[#0B1220] text-white py-14 overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,rgba(200,138,43,0.22),transparent_60%)]"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="text-xs font-bold uppercase tracking-[0.2em] text-gold mb-2">Visual History</div>
        <h1 class="font-display font-extrabold text-3xl sm:text-4xl uppercase">Moments of Fellowship &amp; Worship</h1>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($media as $item)
            <div class="group bg-white rounded-2xl overflow-hidden border border-navy/10 shadow-sm hover:shadow-md transition">
                <div class="overflow-hidden aspect-video bg-navy/5">
                    <img src="{{ str_starts_with($item->file_path, 'http') ? $item->file_path : asset('storage/' . $item->file_path) }}"
                         alt="{{ $item->caption }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                </div>
                <div class="p-4">
                    <div class="text-xs font-semibold text-gold-dark uppercase">{{ $item->program->title }}</div>
                    <div class="text-sm font-medium text-navy mt-1">{{ $item->caption }}</div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white p-8 rounded-xl border border-navy/10 text-center text-slate-blue/70">No gallery photographs uploaded yet.</div>
        @endforelse
    </div>
    <div class="mt-8">{{ $media->links() }}</div>
</div>
@endsection
