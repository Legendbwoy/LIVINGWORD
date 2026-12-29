@extends('layouts.public')

@section('title', 'Activate Your Account — LIVINGWORD CHRISTIAN FELLOWSHIP')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white rounded-2xl border border-navy/10 shadow-xl p-8">
        <div class="text-center mb-6">
            <img src="{{ asset('images/livingword-logo-stacked.png') }}" alt="{{ $siteSettings['ministry_name'] }}" class="h-20 w-auto mx-auto mb-3 object-contain">
            <div class="text-xs font-bold uppercase tracking-widest text-gold mb-1">Invitation Activation</div>
            <h1 class="font-display font-extrabold text-2xl text-navy">Welcome, {{ $invitation->member->full_name }}</h1>
            <p class="text-sm text-slate-blue/75 mt-1">Member ID: <strong>{{ $invitation->member->member_number }}</strong></p>
        </div>

        @if($errors->any())
            <div class="mb-5 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('activate.post', $token) }}" class="space-y-5">
            @csrf
            <x-password-input name="password" label="Set Password (min. 8 characters)" :required="true" minlength="8" />
            <x-password-input name="password_confirmation" label="Confirm Password" :required="true" minlength="8" />
            <label class="flex items-start gap-2.5 text-xs text-slate-blue leading-relaxed">
                <input type="checkbox" name="accept_privacy" value="1" required class="mt-0.5 rounded border-navy/30 text-gold">
                <span>I confirm my membership details and consent to LIVINGWORD CHRISTIAN FELLOWSHIP processing my member profile in accordance with applicable privacy standards.</span>
            </label>
            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-gold to-gold-dark hover:brightness-110 text-white font-semibold py-3 rounded-lg transition shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Activate My Member Account</span>
            </button>
        </form>
    </div>
</div>
@endsection
