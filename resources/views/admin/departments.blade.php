@extends('layouts.portal')
@section('title', 'Departments & Leaders — LIVINGWORD CHRISTIAN FELLOWSHIP')
@section('header', 'Departments & Leadership Directory')
@section('sidebar')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="grid lg:grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-2xl border border-navy/10 p-6 shadow-sm">
        <h2 class="font-display font-bold text-lg text-navy mb-4">Create Department</h2>
        <form method="POST" action="{{ route('admin.departments.store') }}" class="space-y-3">
            @csrf
            <input type="text" name="name" required placeholder="Department Name" class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm">
            <input type="text" name="meeting_schedule" placeholder="Meeting Schedule (e.g. Saturdays 4 PM)" class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm">
            <textarea name="description" rows="2" placeholder="Description" class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm"></textarea>
            <button type="submit" class="bg-navy text-white text-sm font-semibold px-4 py-2 rounded-lg">Add Department</button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-navy/10 p-6 shadow-sm">
        <h2 class="font-display font-bold text-lg text-navy mb-4">Assign Public / Internal Leader</h2>
        <form method="POST" action="{{ route('admin.leaders.store') }}" class="space-y-3">
            @csrf
            <select name="member_id" required class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm">
                <option value="">Select Member</option>
                @foreach($members as $m)
                    <option value="{{ $m->id }}">{{ $m->full_name }} ({{ $m->member_number }})</option>
                @endforeach
            </select>
            <div class="grid grid-cols-2 gap-3">
                <input type="text" name="title" required placeholder="Position / Title" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
                <select name="department_id" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
                    <option value="">Department (Optional)</option>
                    @foreach($departments as $d)
                        <option value="{{ $d->id }}">{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>
            <textarea name="biography" rows="2" placeholder="Short Biography" class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm"></textarea>
            <label class="inline-flex items-center gap-2 text-xs text-slate-blue">
                <input type="checkbox" name="public_visibility" value="1" class="rounded">
                <span>Show on Public Leadership Directory</span>
            </label>
            <button type="submit" class="block bg-gold text-white text-sm font-semibold px-4 py-2 rounded-lg">Save Leader</button>
        </form>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl border border-navy/10 p-6 shadow-sm">
        <h3 class="font-display font-bold text-navy mb-3">Departments ({{ $departments->count() }})</h3>
        <div class="space-y-3">
            @foreach($departments as $d)
                <div class="p-3 rounded-xl bg-offwhite border border-navy/10">
                    <div class="flex justify-between items-center">
                        <div>
                            <div class="font-semibold text-sm text-navy">{{ $d->name }}</div>
                            <div class="text-xs text-slate-blue/70">{{ $d->meeting_schedule }}</div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-xs font-bold text-gold-dark">{{ $d->members_count }} members</span>
                            <form method="POST" action="{{ route('admin.departments.destroy', $d) }}" onsubmit="return confirm('Delete department?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-700 hover:underline">Delete</button>
                            </form>
                        </div>
                    </div>
                    <details class="mt-2">
                        <summary class="text-[11px] font-semibold text-navy cursor-pointer">Edit</summary>
                        <form method="POST" action="{{ route('admin.departments.update', $d) }}" class="grid grid-cols-2 gap-2 mt-2">
                            @csrf
                            @method('PUT')
                            <input type="text" name="name" value="{{ $d->name }}" required class="rounded border border-navy/20 px-2 py-1 text-xs">
                            <input type="text" name="meeting_schedule" value="{{ $d->meeting_schedule }}" class="rounded border border-navy/20 px-2 py-1 text-xs">
                            <select name="status" class="rounded border border-navy/20 px-2 py-1 text-xs">
                                <option value="active" @selected($d->status === 'active')>Active</option>
                                <option value="inactive" @selected($d->status === 'inactive')>Inactive</option>
                            </select>
                            <button type="submit" class="bg-navy text-white text-xs font-semibold rounded py-1">Save</button>
                        </form>
                    </details>
                </div>
            @endforeach
        </div>
    </div>
    <div class="bg-white rounded-2xl border border-navy/10 p-6 shadow-sm">
        <h3 class="font-display font-bold text-navy mb-3">Leadership Roster ({{ $leaders->count() }})</h3>
        <div class="space-y-3">
            @foreach($leaders as $l)
                <div class="p-3 rounded-xl bg-offwhite border border-navy/10">
                    <div class="flex justify-between items-center">
                        <div>
                            <div class="font-semibold text-sm text-navy">{{ $l->member->full_name }}</div>
                            <div class="text-xs text-slate-blue/70">{{ $l->title }}</div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-xs px-2 py-0.5 rounded {{ $l->public_visibility ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                                {{ $l->public_visibility ? 'Public' : 'Internal' }}
                            </span>
                            <form method="POST" action="{{ route('admin.leaders.destroy', $l) }}" onsubmit="return confirm('Remove leader?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-700 hover:underline">Delete</button>
                            </form>
                        </div>
                    </div>
                    <details class="mt-2">
                        <summary class="text-[11px] font-semibold text-navy cursor-pointer">Edit</summary>
                        <form method="POST" action="{{ route('admin.leaders.update', $l) }}" class="grid grid-cols-2 gap-2 mt-2">
                            @csrf
                            @method('PUT')
                            <input type="text" name="title" value="{{ $l->title }}" required class="rounded border border-navy/20 px-2 py-1 text-xs">
                            <select name="status" class="rounded border border-navy/20 px-2 py-1 text-xs">
                                <option value="active" @selected($l->status === 'active')>Active</option>
                                <option value="inactive" @selected($l->status === 'inactive')>Inactive</option>
                            </select>
                            <label class="inline-flex items-center gap-1 text-xs col-span-2">
                                <input type="checkbox" name="public_visibility" value="1" @checked($l->public_visibility)>
                                <span>Publicly Visible</span>
                            </label>
                            <button type="submit" class="col-span-2 bg-navy text-white text-xs font-semibold rounded py-1">Save Leader</button>
                        </form>
                    </details>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
