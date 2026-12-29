@extends('layouts.portal')
@section('title', $meeting->title . ' — Jitsi Room')
@section('header', 'Virtual Fellowship: ' . $meeting->title)
@section('sidebar')
    @include('member._sidebar')
@endsection

@section('content')
<div class="bg-white rounded-2xl border border-navy/10 p-6 shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
        <div>
            <h2 class="font-display font-bold text-xl text-navy">{{ $meeting->title }}</h2>
            <p class="text-xs text-slate-blue/75">Room ID: <code>{{ $meeting->provider_room_id }}</code> • Connected via Jitsi Meet</p>
        </div>
        <a href="{{ $joinUrl }}" target="_blank" rel="noopener" class="bg-navy text-white text-xs font-semibold px-4 py-2 rounded-lg">
            Open in New Tab &nearr;
        </a>
    </div>

    <div class="rounded-xl overflow-hidden border border-navy/15 bg-navy aspect-video">
        <iframe
            src="{{ $joinUrl }}#userInfo.displayName=%22{{ urlencode($user->name) }}%22"
            allow="camera; microphone; fullscreen; display-capture; autoplay"
            class="w-full h-full border-0"
            title="Jitsi Meeting Room">
        </iframe>
    </div>
</div>
@endsection
