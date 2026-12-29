@extends('layouts.portal')
@section('title', 'Members & Invitations — LIVINGWORD CHRISTIAN FELLOWSHIP')
@section('header', 'Membership Directory & Invitations')
@section('sidebar')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <form method="GET" action="{{ route('admin.members') }}" class="flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, ID, phone..."
               class="rounded-lg border border-navy/20 bg-white px-3.5 py-2 text-sm w-64">
        <button type="submit" class="inline-flex items-center gap-1.5 bg-navy hover:bg-slate-blue text-white text-sm font-semibold px-4 py-2 rounded-lg">
            <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <span>Search</span>
        </button>
    </form>
    <div class="flex gap-2">
        <a href="{{ route('admin.members.import') }}" class="inline-flex items-center gap-1.5 bg-gold hover:bg-gold-dark text-white text-sm font-semibold px-4 py-2 rounded-lg">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
            <span>Bulk CSV Import</span>
        </a>
        <a href="{{ route('admin.members.export') }}" class="inline-flex items-center gap-1.5 bg-white border border-navy/20 hover:border-gold text-navy text-sm font-semibold px-4 py-2 rounded-lg">
            <svg class="w-4 h-4 text-gold-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            <span>Export CSV</span>
        </a>
    </div>
</div>

<!-- Add Member Form -->
<details class="bg-white rounded-2xl border border-navy/10 p-5 mb-6 shadow-sm">
    <summary class="font-display font-bold text-navy cursor-pointer">+ Register Individual Member</summary>
    <form method="POST" action="{{ route('admin.members.store') }}" enctype="multipart/form-data" class="grid sm:grid-cols-3 gap-4 mt-4 pt-4 border-t border-navy/10">
        @csrf
        <input type="text" name="first_name" required placeholder="First Name *" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
        <input type="text" name="last_name" required placeholder="Last Name *" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
        <input type="text" name="phone" required placeholder="Phone *" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
        <input type="email" name="email" placeholder="Email" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
        <select name="gender" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
            <option value="">Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>
        <select name="department_id" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
            <option value="">Department (Optional)</option>
            @foreach($departments as $dept)
                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
            @endforeach
        </select>
        <div class="sm:col-span-3">
            <x-image-upload
                name="profile_photo"
                label="Profile Photo (Optional)"
                hint="JPG, PNG or WebP up to 2MB"
            />
        </div>
        <button type="submit" class="sm:col-span-3 bg-navy text-white font-semibold py-2.5 rounded-lg text-sm">Save Member Record</button>
    </form>
</details>

<div class="bg-white rounded-2xl border border-navy/10 overflow-x-auto shadow-sm">
    <table class="w-full text-sm text-left">
        <thead class="bg-navy text-white text-xs uppercase">
            <tr>
                <th class="px-4 py-3">Member ID</th>
                <th class="px-4 py-3">Full Name</th>
                <th class="px-4 py-3">Phone / Email</th>
                <th class="px-4 py-3">Account</th>
                <th class="px-4 py-3 text-right">Invitation Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-navy/10">
            @foreach($members as $m)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs">{{ $m->member_number }}</td>
                    <td class="px-4 py-3 font-semibold text-navy">
                        <div class="flex items-center gap-2.5">
                            @if($m->profile_photo)
                                <img src="{{ asset('storage/' . $m->profile_photo) }}" alt="{{ $m->full_name }}" class="w-8 h-8 rounded-full object-cover border border-gold/40 shrink-0">
                            @else
                                <div class="w-8 h-8 rounded-full bg-navy/10 text-navy font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($m->first_name, 0, 1) . substr($m->last_name, 0, 1)) }}
                                </div>
                            @endif
                            <span>{{ $m->full_name }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-xs">{{ $m->phone }}<br><span class="text-slate-blue/70">{{ $m->email }}</span></td>
                    <td class="px-4 py-3">
                        @if($m->user_id)
                            <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-xs font-semibold">Activated</span>
                        @elseif($m->latestInvitation && $m->latestInvitation->isValid())
                            <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 text-xs font-semibold">Invited</span>
                        @else
                            <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-xs">Not Activated</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right space-x-2">
                        @if(!$m->user_id)
                            <form method="POST" action="{{ route('admin.members.invite', $m) }}" class="inline">
                                @csrf
                                <button type="submit" class="bg-gold hover:bg-gold-dark text-white text-xs font-semibold px-3 py-1.5 rounded-md">
                                    {{ $m->latestInvitation && $m->latestInvitation->isValid() ? 'Resend Invite' : 'Send Invite' }}
                                </button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('admin.members.destroy', $m) }}" class="inline" onsubmit="return confirm('Remove this member?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-red-700 hover:underline px-2 py-1">Delete</button>
                        </form>
                        <details class="inline-block text-left">
                            <summary class="text-xs font-semibold text-navy cursor-pointer hover:underline px-2 py-1">Edit</summary>
                            <form method="POST" action="{{ route('admin.members.update', $m) }}" enctype="multipart/form-data" class="mt-2 p-3 bg-offwhite rounded-lg border border-navy/10 grid grid-cols-2 gap-2 w-72">
                                @csrf
                                @method('PUT')
                                <input type="text" name="first_name" value="{{ $m->first_name }}" required class="rounded border border-navy/20 px-2 py-1 text-xs">
                                <input type="text" name="last_name" value="{{ $m->last_name }}" required class="rounded border border-navy/20 px-2 py-1 text-xs">
                                <input type="text" name="phone" value="{{ $m->phone }}" required class="rounded border border-navy/20 px-2 py-1 text-xs">
                                <input type="email" name="email" value="{{ $m->email }}" class="rounded border border-navy/20 px-2 py-1 text-xs">
                                <select name="status" class="rounded border border-navy/20 px-2 py-1 text-xs col-span-2">
                                    @foreach(['active', 'inactive', 'transferred', 'deceased'] as $st)
                                        <option value="{{ $st }}" @selected($m->status === $st)>{{ ucfirst($st) }}</option>
                                    @endforeach
                                </select>
                                <input type="file" name="profile_photo" accept="image/*" class="col-span-2 text-[11px] border border-navy/20 rounded p-1 bg-white">
                                <button type="submit" class="col-span-2 bg-navy text-white text-xs font-semibold py-1.5 rounded">Update Member</button>
                            </form>
                        </details>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $members->links() }}</div>
@endsection
