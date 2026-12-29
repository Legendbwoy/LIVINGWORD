@extends('layouts.portal')
@section('title', 'Prayer Requests — LIVINGWORD CHRISTIAN FELLOWSHIP')
@section('header', 'Confidential Prayer & Counselling Inbox')
@section('sidebar')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="space-y-4">
    @forelse($requests as $req)
        <div class="bg-white rounded-2xl border border-navy/10 p-6 shadow-sm">
            <div class="flex flex-wrap justify-between items-start gap-4">
                <div>
                    <div class="text-xs font-bold uppercase text-gold-dark">{{ $req->request_type }} • {{ $req->confidentiality }} • From: {{ $req->submitter->full_name }}</div>
                    <h3 class="font-display font-bold text-lg text-navy mt-1">{{ $req->title }}</h3>
                    <p class="text-sm text-slate-blue/85 mt-2">{{ $req->description }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <form method="POST" action="{{ route('admin.prayer.status', $req) }}" class="flex items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="rounded-lg border border-navy/20 text-xs px-2.5 py-1.5">
                            @foreach(['open', 'assigned', 'praying', 'closed', 'archived'] as $st)
                                <option value="{{ $st }}" @selected($req->status === $st)>{{ ucfirst($st) }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="bg-navy text-white text-xs font-semibold px-3 py-1.5 rounded-lg">Update</button>
                    </form>
                    <form method="POST" action="{{ route('admin.prayer.destroy', $req) }}" onsubmit="return confirm('Delete prayer request?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-red-700 hover:underline">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-xl p-8 border border-navy/10 text-center text-slate-blue/70">No prayer requests yet.</div>
    @endforelse
</div>
@endsection
