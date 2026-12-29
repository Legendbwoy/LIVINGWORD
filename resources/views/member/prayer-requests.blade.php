@extends('layouts.portal')
@section('title', 'Prayer Requests — LIVINGWORD CHRISTIAN FELLOWSHIP')
@section('header', 'Prayer & Counselling Requests')
@section('sidebar')
    @include('member._sidebar')
@endsection

@section('content')
<div class="grid lg:grid-cols-12 gap-6">
    <div class="lg:col-span-5 bg-white rounded-2xl border border-navy/10 p-6 shadow-sm">
        <h2 class="font-display font-bold text-lg text-navy mb-4">Submit a Prayer Request</h2>
        <form method="POST" action="{{ route('member.prayer.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-navy mb-1">Title</label>
                <input type="text" name="title" required class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1">Request Type</label>
                    <select name="request_type" class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm">
                        <option value="personal">Personal</option>
                        <option value="family">Family</option>
                        <option value="counselling">Counselling</option>
                        <option value="testimony">Testimony</option>
                        <option value="general">General</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1">Confidentiality</label>
                    <select name="confidentiality" class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm">
                        <option value="private">Private (Prayer Team Only)</option>
                        <option value="public">Public</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1">Details</label>
                <textarea name="description" rows="4" required class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm"></textarea>
            </div>
            <button type="submit" class="w-full bg-navy hover:bg-slate-blue text-white font-semibold py-2.5 rounded-lg text-sm transition">
                Submit Request
            </button>
        </form>
    </div>

    <div class="lg:col-span-7 bg-white rounded-2xl border border-navy/10 p-6 shadow-sm">
        <h2 class="font-display font-bold text-lg text-navy mb-4">My Submitted Requests</h2>
        <div class="space-y-4">
            @forelse($requests as $req)
                <div class="p-4 rounded-xl bg-offwhite border border-navy/10">
                    <div class="flex items-center justify-between text-xs mb-1">
                        <span class="font-bold uppercase text-gold-dark">{{ $req->request_type }} • {{ $req->confidentiality }}</span>
                        <span class="px-2 py-0.5 rounded bg-navy text-white uppercase">{{ $req->status }}</span>
                    </div>
                    <h3 class="font-display font-bold text-navy">{{ $req->title }}</h3>
                    <p class="text-sm text-slate-blue/80 mt-1">{{ $req->description }}</p>
                    <div class="text-[11px] text-slate-blue/60 mt-2">Submitted {{ $req->submitted_at->format('M j, Y') }}</div>
                </div>
            @empty
                <p class="text-sm text-slate-blue/70">You have not submitted any prayer requests yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
