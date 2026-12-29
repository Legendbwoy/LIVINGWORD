@extends('layouts.portal')
@section('title', 'Weekly Highlights — LIVINGWORD CHRISTIAN FELLOWSHIP')
@section('header', 'Weekly Spiritual Highlights')
@section('sidebar')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="bg-white rounded-2xl border border-navy/10 p-6 shadow-sm mb-6">
    <h2 class="font-display font-bold text-lg text-navy mb-4">Publish Weekly Highlight</h2>
    <form method="POST" action="{{ route('admin.highlights.store') }}" class="grid sm:grid-cols-3 gap-4">
        @csrf
        <select name="monthly_theme_id" required class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
            @foreach($themes as $t)
                <option value="{{ $t->id }}">{{ $t->month_name }} — {{ $t->title }}</option>
            @endforeach
        </select>
        <input type="number" name="week_number" min="1" max="5" value="1" required placeholder="Week #" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
        <select name="status" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
            <option value="published">Published</option>
            <option value="draft">Draft</option>
        </select>
        <input type="text" name="title" required placeholder="Weekly Topic" class="sm:col-span-2 rounded-lg border border-navy/20 px-3 py-2 text-sm">
        <input type="text" name="scripture" required placeholder="Key Scripture" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
        <textarea name="body" rows="4" required placeholder="Short teaching or devotional..." class="sm:col-span-3 rounded-lg border border-navy/20 px-3 py-2 text-sm"></textarea>
        <button type="submit" class="bg-navy text-white text-sm font-semibold px-5 py-2.5 rounded-lg">Save Highlight</button>
    </form>
</div>

<div class="space-y-3">
    @foreach($highlights as $h)
        <div class="bg-white rounded-xl border border-navy/10 p-5">
            <div class="flex justify-between items-center">
                <div>
                    <div class="text-xs font-bold text-gold-dark uppercase">{{ $h->monthlyTheme->title }} • Week {{ $h->week_number }}</div>
                    <div class="font-display font-bold text-navy">{{ $h->title }}</div>
                    <div class="text-xs text-slate-blue/70">{{ $h->scripture }}</div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="px-2.5 py-1 rounded bg-navy/10 text-navy text-xs font-bold uppercase">{{ $h->status }}</span>
                    <form method="POST" action="{{ route('admin.highlights.destroy', $h) }}" onsubmit="return confirm('Delete highlight?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-red-700 hover:underline">Delete</button>
                    </form>
                </div>
            </div>
            <details class="mt-3 pt-3 border-t border-navy/10">
                <summary class="text-xs font-semibold text-navy cursor-pointer">Edit Highlight</summary>
                <form method="POST" action="{{ route('admin.highlights.update', $h) }}" class="grid sm:grid-cols-3 gap-3 mt-3">
                    @csrf
                    @method('PUT')
                    <input type="number" name="week_number" value="{{ $h->week_number }}" min="1" max="5" required class="rounded border border-navy/20 px-2 py-1.5 text-xs">
                    <input type="text" name="title" value="{{ $h->title }}" required class="rounded border border-navy/20 px-2 py-1.5 text-xs">
                    <input type="text" name="scripture" value="{{ $h->scripture }}" required class="rounded border border-navy/20 px-2 py-1.5 text-xs">
                    <select name="status" class="rounded border border-navy/20 px-2 py-1.5 text-xs">
                        @foreach(['draft', 'published', 'archived'] as $st)
                            <option value="{{ $st }}" @selected($h->status === $st)>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                    <textarea name="body" rows="2" required class="sm:col-span-2 rounded border border-navy/20 px-2 py-1.5 text-xs">{{ $h->body }}</textarea>
                    <button type="submit" class="bg-navy text-white text-xs font-semibold px-4 py-1.5 rounded w-fit">Update Highlight</button>
                </form>
            </details>
        </div>
    @endforeach
</div>
<div class="mt-4">{{ $highlights->links() }}</div>
@endsection
