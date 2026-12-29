@extends('layouts.portal')
@section('title', 'My Profile — ' . $siteSettings['ministry_name'])
@section('header', 'My Member Profile')
@section('sidebar')
    @include('member._sidebar')
@endsection

@section('content')
@if($member)
<div class="bg-white rounded-2xl border border-navy/10 p-6 sm:p-8 max-w-2xl shadow-sm">
    <div class="flex flex-wrap items-center gap-5 pb-6 mb-6 border-b border-navy/10">
        @if($member->profile_photo)
            <img src="{{ asset('storage/' . $member->profile_photo) }}" alt="{{ $member->full_name }}" class="w-20 h-20 rounded-full object-cover border-2 border-gold/50 shadow-sm">
        @else
            <div class="w-20 h-20 rounded-full bg-navy text-gold font-display font-extrabold text-2xl flex items-center justify-center border-2 border-gold/50">
                {{ strtoupper(substr($member->first_name, 0, 1) . substr($member->last_name, 0, 1)) }}
            </div>
        @endif
        <div>
            <div class="text-xs font-bold uppercase text-gold-dark">Member ID: {{ $member->member_number }}</div>
            <h2 class="font-display font-extrabold text-2xl text-navy">{{ $member->full_name }}</h2>
            <p class="text-xs text-slate-blue/75">Status: {{ ucfirst($member->status) }} • Joined: {{ optional($member->date_joined)->format('M j, Y') ?? 'N/A' }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('member.profile.update') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-semibold text-navy mb-1">Profile Photo</label>
            <input type="file" name="profile_photo" accept="image/*" class="text-xs border border-navy/20 rounded-lg p-2 w-full bg-offwhite">
        </div>
        <div>
            <label class="block text-sm font-semibold text-navy mb-1">Phone Number</label>
            <input type="text" name="phone" value="{{ old('phone', $member->phone) }}" required class="w-full rounded-lg border border-navy/20 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-semibold text-navy mb-1">Residential Address</label>
            <textarea name="address" rows="2" class="w-full rounded-lg border border-navy/20 px-3.5 py-2 text-sm">{{ old('address', $member->address) }}</textarea>
        </div>
        <div class="grid sm:grid-cols-3 gap-3">
            <div>
                <label class="block text-xs font-semibold text-navy mb-1">Emergency Contact Name</label>
                <input type="text" name="emergency_contact_name" value="{{ old('emergency_contact_name', $member->emergency_contact_name) }}" class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1">Emergency Phone</label>
                <input type="text" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $member->emergency_contact_phone) }}" class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1">Relationship</label>
                <input type="text" name="emergency_contact_relationship" value="{{ old('emergency_contact_relationship', $member->emergency_contact_relationship) }}" class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm">
            </div>
        </div>
        <button type="submit" class="bg-navy hover:bg-slate-blue text-white font-semibold px-6 py-2.5 rounded-lg text-sm transition">
            Save Changes
        </button>
    </form>
</div>
@else
<div class="bg-white rounded-xl p-8 border border-navy/10 text-slate-blue">No member record is linked to this account.</div>
@endif
@endsection
