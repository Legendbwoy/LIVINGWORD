@extends('layouts.portal')
@section('title', 'Announcements — LIVINGWORD CHRISTIAN FELLOWSHIP')
@section('header', 'Ministry Announcements')
@section('sidebar')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="bg-white rounded-2xl border border-navy/10 p-6 shadow-sm mb-6">
    <h2 class="font-display font-bold text-lg text-navy mb-4">Publish Announcement</h2>
    <form method="POST" action="{{ route('admin.announcements.store') }}" class="grid sm:grid-cols-2 gap-4">
        @csrf
        <input type="text" name="title" required placeholder="Announcement Title" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
        <select name="department_id" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
            <option value="">All Ministry</option>
            @foreach($departments as $d)
                <option value="{{ $d->id }}">{{ $d->name }}</option>
            @endforeach
        </select>
        <textarea name="body" rows="3" required placeholder="Announcement details..." class="sm:col-span-2 rounded-lg border border-navy/20 px-3 py-2 text-sm"></textarea>
        <button type="submit" class="bg-navy text-white text-sm font-semibold px-5 py-2.5 rounded-lg w-fit">Publish</button>
    </form>
</div>

<div class="space-y-4">
    @foreach($announcements as $a)
        <div class="bg-white rounded-2xl border border-navy/10 p-5 shadow-sm">
            <div class="flex flex-wrap justify-between items-start gap-4">
                <div>
                    <div class="text-xs font-bold uppercase text-gold-dark">{{ $a->department?->name ?? 'All Ministry' }} • {{ optional($a->published_at)->format('M j, Y') }}</div>
                    <h3 class="font-display font-bold text-lg text-navy">{{ $a->title }}</h3>
                    <p class="text-sm text-slate-blue/80 mt-1">{{ $a->body }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <form method="POST" action="{{ route('admin.announcements.destroy', $a) }}" onsubmit="return confirm('Delete this announcement?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-semibold text-red-700 hover:underline">Delete</button>
                    </form>
                </div>
            </div>
            <details class="mt-3 pt-3 border-t border-navy/10">
                <summary class="text-xs font-semibold text-navy cursor-pointer">Edit Announcement</summary>
                <form method="POST" action="{{ route('admin.announcements.update', $a) }}" class="grid gap-3 mt-3">
                    @csrf
                    @method('PUT')
                    <input type="text" name="title" value="{{ $a->title }}" required class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
                    <textarea name="body" rows="2" required class="rounded-lg border border-navy/20 px-3 py-2 text-sm">{{ $a->body }}</textarea>
                    <button type="submit" class="bg-gold text-white text-xs font-semibold px-4 py-2 rounded-lg w-fit">Save Changes</button>
                </form>
            </details>
        </div>
    @endforeach
</div>
@endsection
