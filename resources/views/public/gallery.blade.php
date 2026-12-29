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
            @php $src = str_starts_with($item->file_path, 'http') ? $item->file_path : asset('storage/' . $item->file_path); @endphp
            <button type="button" onclick="openLightbox('{{ $src }}', '{{ addslashes($item->caption ?? $item->program->title) }}', '{{ addslashes($item->program->title) }}')"
                    class="text-left group bg-white rounded-2xl overflow-hidden border border-navy/10 shadow-sm hover:shadow-md transition focus:outline-none">
                <div class="overflow-hidden aspect-video bg-navy/5">
                    <img src="{{ $src }}" alt="{{ $item->caption }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                </div>
                <div class="p-4">
                    <div class="text-xs font-semibold text-gold-dark uppercase">{{ $item->program->title }}</div>
                    <div class="text-sm font-medium text-navy mt-1">{{ $item->caption }}</div>
                </div>
            </button>
        @empty
            <div class="col-span-full bg-white p-8 rounded-xl border border-navy/10 text-center text-slate-blue/70">No gallery photographs uploaded yet.</div>
        @endforelse
    </div>
    <div class="mt-8">{{ $media->links() }}</div>
</div>

<!-- Lightbox Modal -->
<div id="gallery-lightbox" class="hidden fixed inset-0 z-50 bg-black/90 flex items-center justify-center p-4" onclick="if(event.target===this)this.classList.add('hidden')">
    <div class="max-w-4xl w-full relative">
        <button type="button" onclick="document.getElementById('gallery-lightbox').classList.add('hidden')" class="absolute -top-10 right-0 text-white/80 hover:text-white text-3xl leading-none">&times;</button>
        <img id="lightbox-img" src="" alt="" class="w-full max-h-[80vh] object-contain rounded-xl shadow-2xl">
        <div class="mt-3 text-center text-white">
            <div id="lightbox-program" class="text-xs font-bold uppercase text-gold"></div>
            <div id="lightbox-caption" class="text-sm mt-0.5"></div>
        </div>
    </div>
</div>
<script>
    function openLightbox(src, caption, program) {
        document.getElementById('lightbox-img').src = src;
        document.getElementById('lightbox-caption').textContent = caption;
        document.getElementById('lightbox-program').textContent = program;
        document.getElementById('gallery-lightbox').classList.remove('hidden');
    }
</script>
@endsection
