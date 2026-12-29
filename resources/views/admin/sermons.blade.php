@extends('layouts.portal')
@section('title', 'Sermon Library — LIVINGWORD CHRISTIAN FELLOWSHIP')
@section('header', 'Sermon & Media Library')
@section('sidebar')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="bg-white rounded-2xl border border-navy/10 p-6 shadow-sm mb-6">
    <h2 class="font-display font-bold text-lg text-navy mb-4">Publish Sermon</h2>
    <form method="POST" action="{{ route('admin.sermons.store') }}" enctype="multipart/form-data" class="grid sm:grid-cols-3 gap-4">
        @csrf
        <input type="text" name="title" required placeholder="Sermon Title" class="sm:col-span-2 rounded-lg border border-navy/20 px-3 py-2 text-sm">
        <input type="text" name="speaker" required placeholder="Speaker" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
        <input type="date" name="sermon_date" required class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
        <input type="text" name="scripture" placeholder="Scripture" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
        <select name="category_id" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
            @foreach($categories as $c)
                <option value="{{ $c->id }}">{{ $c->name }}</option>
            @endforeach
        </select>
        <input type="url" name="video_url" placeholder="Video URL (optional)" class="sm:col-span-2 rounded-lg border border-navy/20 px-3 py-2 text-sm">
        <input type="text" name="duration" placeholder="Duration (e.g. 45:00)" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
        <div class="sm:col-span-3">
            <label class="flex items-center gap-4 p-4 rounded-xl border border-dashed border-navy/20 bg-offwhite/60 hover:border-gold hover:bg-gold/5 transition cursor-pointer">
                <div class="w-10 h-10 rounded-lg bg-white border border-navy/10 flex items-center justify-center text-gold-dark shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/></svg>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-xs font-bold text-navy">Upload Audio File (Optional)</div>
                    <div id="sermon-audio-name" class="text-[11px] text-slate-blue/70 truncate">MP3, WAV, M4A or OGG up to 20MB</div>
                </div>
                <input type="file" name="audio_file" accept="audio/*" class="hidden" onchange="document.getElementById('sermon-audio-name').textContent = this.files[0]?.name || 'MP3, WAV, M4A or OGG up to 20MB'">
                <span class="px-3 py-1.5 rounded-lg bg-white border border-navy/15 text-xs font-semibold text-navy">Choose Audio</span>
            </label>
        </div>
        <textarea name="description" rows="2" placeholder="Summary" class="sm:col-span-3 rounded-lg border border-navy/20 px-3 py-2 text-sm"></textarea>
        <button type="submit" class="inline-flex items-center justify-center gap-2 bg-navy hover:bg-slate-blue text-white text-sm font-semibold px-5 py-2.5 rounded-lg w-fit">
            <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
            <span>Publish Sermon</span>
        </button>
    </form>
</div>

<div class="space-y-3">
    @foreach($sermons as $s)
        <div class="bg-white rounded-xl border border-navy/10 p-5">
            <div class="flex justify-between items-center">
                <div>
                    <div class="font-display font-bold text-navy">{{ $s->title }}</div>
                    <div class="text-xs text-slate-blue/70">{{ $s->speaker }} • {{ $s->sermon_date->format('M j, Y') }} • {{ $s->scripture }}</div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-xs font-semibold uppercase">{{ $s->status }}</span>
                    <form method="POST" action="{{ route('admin.sermons.destroy', $s) }}" onsubmit="return confirm('Delete sermon?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-red-700 hover:underline">Delete</button>
                    </form>
                </div>
            </div>
            <details class="mt-3 pt-3 border-t border-navy/10">
                <summary class="text-xs font-semibold text-navy cursor-pointer">Edit Sermon</summary>
                <form method="POST" action="{{ route('admin.sermons.update', $s) }}" class="grid sm:grid-cols-3 gap-2 mt-2">
                    @csrf
                    @method('PUT')
                    <input type="text" name="title" value="{{ $s->title }}" required class="rounded border border-navy/20 px-2 py-1 text-xs">
                    <input type="text" name="speaker" value="{{ $s->speaker }}" required class="rounded border border-navy/20 px-2 py-1 text-xs">
                    <input type="date" name="sermon_date" value="{{ $s->sermon_date->toDateString() }}" required class="rounded border border-navy/20 px-2 py-1 text-xs">
                    <input type="text" name="scripture" value="{{ $s->scripture }}" placeholder="Scripture" class="rounded border border-navy/20 px-2 py-1 text-xs">
                    <select name="status" class="rounded border border-navy/20 px-2 py-1 text-xs">
                        <option value="published" @selected($s->status === 'published')>Published</option>
                        <option value="draft" @selected($s->status === 'draft')>Draft</option>
                    </select>
                    <button type="submit" class="bg-navy text-white text-xs font-semibold rounded py-1">Save Sermon</button>
                </form>
            </details>
        </div>
    @endforeach
</div>
@endsection
