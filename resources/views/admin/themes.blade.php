@extends('layouts.portal')
@section('title', 'Monthly Themes — LIVINGWORD CHRISTIAN FELLOWSHIP')
@section('header', 'Monthly Theme Management (Africa/Accra)')
@section('sidebar')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="flex justify-end mb-4">
    <form method="POST" action="{{ route('admin.themes.activate') }}">
        @csrf
        <button type="submit" class="bg-gold hover:bg-gold-dark text-white text-sm font-semibold px-4 py-2 rounded-lg">
            Run Monthly Activation Now
        </button>
    </form>
</div>

<div class="bg-white rounded-2xl border border-navy/10 p-6 shadow-sm mb-6">
    <h2 class="font-display font-bold text-lg text-navy mb-4">Prepare Monthly Theme</h2>
    <form method="POST" action="{{ route('admin.themes.store') }}" class="grid sm:grid-cols-3 gap-4">
        @csrf
        <input type="text" name="title" required placeholder="Theme Title (e.g. THE POWER OF BECOMING)" class="sm:col-span-2 rounded-lg border border-navy/20 px-3 py-2 text-sm">
        <input type="text" name="primary_scripture" required placeholder="Key Scripture (e.g. Romans 12:2)" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
        <select name="month" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
            @for($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}" @selected($m == now('Africa/Accra')->month)>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
            @endfor
        </select>
        <input type="number" name="year" value="{{ now('Africa/Accra')->year }}" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
        <select name="status" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
            <option value="scheduled">Scheduled (Auto-activate 1st of month)</option>
            <option value="published">Published Now</option>
            <option value="draft">Draft</option>
        </select>
        <textarea name="description" rows="2" placeholder="Theme description" class="sm:col-span-3 rounded-lg border border-navy/20 px-3 py-2 text-sm"></textarea>
        <button type="submit" class="bg-navy text-white text-sm font-semibold px-5 py-2.5 rounded-lg">Save Theme</button>
    </form>
</div>

<div class="bg-white rounded-2xl border border-navy/10 overflow-hidden shadow-sm">
    <table class="w-full text-sm text-left">
        <thead class="bg-navy text-white text-xs uppercase">
            <tr>
                <th class="px-4 py-3">Month / Year</th>
                <th class="px-4 py-3">Title</th>
                <th class="px-4 py-3">Scripture</th>
                <th class="px-4 py-3">Highlights</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-navy/10">
            @foreach($themes as $t)
                <tr>
                    <td class="px-4 py-3 font-semibold">{{ $t->month_name }}</td>
                    <td class="px-4 py-3 font-bold text-navy">{{ $t->title }}</td>
                    <td class="px-4 py-3 font-serif italic text-xs">{{ $t->primary_scripture }}</td>
                    <td class="px-4 py-3">{{ $t->weekly_highlights_count }}</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 rounded bg-navy/10 text-navy text-xs uppercase font-bold">{{ $t->status }}</span></td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <details class="inline-block text-left">
                            <summary class="text-xs font-semibold text-navy cursor-pointer hover:underline">Edit</summary>
                            <form method="POST" action="{{ route('admin.themes.update', $t) }}" class="mt-2 p-3 bg-offwhite rounded-lg border border-navy/10 grid gap-2 w-64">
                                @csrf
                                @method('PUT')
                                <input type="text" name="title" value="{{ $t->title }}" required class="rounded border border-navy/20 px-2 py-1 text-xs">
                                <input type="text" name="primary_scripture" value="{{ $t->primary_scripture }}" required class="rounded border border-navy/20 px-2 py-1 text-xs">
                                <select name="status" class="rounded border border-navy/20 px-2 py-1 text-xs">
                                    @foreach(['draft', 'scheduled', 'published', 'archived'] as $st)
                                        <option value="{{ $st }}" @selected($t->status === $st)>{{ ucfirst($st) }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="bg-navy text-white text-xs font-semibold py-1 rounded">Save</button>
                            </form>
                        </details>
                        <form method="POST" action="{{ route('admin.themes.destroy', $t) }}" class="inline" onsubmit="return confirm('Delete theme?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-red-700 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
