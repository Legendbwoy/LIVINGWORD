@extends('layouts.portal')
@section('title', 'Online Meetings — LIVINGWORD CHRISTIAN FELLOWSHIP')
@section('header', 'Jitsi Online Meetings')
@section('sidebar')
    @include('member._sidebar')
@endsection

@section('content')
<div class="grid md:grid-cols-2 gap-6">
    @forelse($meetings as $meeting)
        <div class="bg-white rounded-2xl border border-navy/10 p-6 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between text-xs font-semibold uppercase text-gold-dark mb-2">
                    <span>{{ str_replace('_', ' ', $meeting->category) }}</span>
                    <span class="px-2 py-0.5 rounded bg-navy/10 text-navy">{{ str_replace('_', ' ', $meeting->access_type) }}</span>
                </div>
                <h2 class="font-display font-bold text-xl text-navy mb-2">{{ $meeting->title }}</h2>
                <p class="text-sm text-slate-blue/80 mb-4">{{ $meeting->description }}</p>
                <div class="text-xs text-slate-blue space-y-1">
                    <div><strong>Schedule:</strong> {{ $meeting->starts_at->timezone('Africa/Accra')->format('D, M j, Y • g:i A') }} – {{ $meeting->ends_at->timezone('Africa/Accra')->format('g:i A') }}</div>
                    <div><strong>Host:</strong> {{ $meeting->host->name }}</div>
                </div>
            </div>
            <div class="mt-5 pt-4 border-t border-navy/10">
                <a href="{{ route('member.meetings.join', $meeting) }}" class="inline-flex items-center justify-center w-full bg-gold hover:bg-gold-dark text-white font-semibold py-2.5 rounded-lg text-sm transition">
                    Enter Meeting Room &rarr;
                </a>
            </div>
        </div>
    @empty
        <div class="col-span-full bg-white p-8 rounded-xl border border-navy/10 text-center text-slate-blue/70">No meetings available to you right now.</div>
    @endforelse
</div>
@endsection
