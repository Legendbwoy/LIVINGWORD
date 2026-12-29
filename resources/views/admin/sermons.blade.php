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
            <label class="block text-xs font-semibold text-navy mb-1">Audio File (MP3/WAV/M4A, Optional)</label>
            <input type="file" name="audio_file" accept="audio/*" class="text-xs border border-navy/20 rounded-lg p-1.5 w-full bg-offwhite">
        </div>
        <textarea name="description" rows="2" placeholder="Summary" class="sm:col-span-3 rounded-lg border border-navy/20 px-3 py-2 text-sm"></textarea>
        <button type="submit" class="bg-navy text-white text-sm font-semibold px-5 py-2.5 rounded-lg">Publish Sermon</button>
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
