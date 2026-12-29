@extends('layouts.public')

@section('title', 'Invalid Invitation — LIVINGWORD MINISTRY')

@section('content')
<div class="max-w-md mx-auto px-4 py-20 text-center">
    <div class="bg-white rounded-2xl border border-navy/10 shadow-lg p-8">
        <img src="{{ asset('storage/site-branding/livingword-logo-stacked.png') }}" alt="{{ $siteSettings['ministry_name'] }}" class="h-16 w-auto mx-auto mb-4 object-contain">
        <h1 class="font-display font-extrabold text-2xl text-navy mb-3">Invitation Link Invalid or Expired</h1>
        <p class="text-sm text-slate-blue/80 mb-6">
            This activation link has either expired (72-hour limit), been used already, or was revoked by an administrator.
        </p>
        <a href="{{ route('home') }}" class="inline-flex items-center bg-navy text-white text-sm font-semibold px-5 py-2.5 rounded-md">
            Return to Homepage
        </a>
    </div>
</div>
@endsection
