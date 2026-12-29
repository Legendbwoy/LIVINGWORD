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
            <div>
                <label class="block text-sm font-semibold text-navy mb-1">Set Password (min. 8 characters)</label>
                <input type="password" name="password" required minlength="8"
                       class="w-full rounded-lg border border-navy/20 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-gold">
            </div>
            <div>
                <label class="block text-sm font-semibold text-navy mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation" required minlength="8"
                       class="w-full rounded-lg border border-navy/20 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-gold">
            </div>
            <label class="flex items-start gap-2.5 text-xs text-slate-blue leading-relaxed">
                <input type="checkbox" name="accept_privacy" value="1" required class="mt-0.5 rounded border-navy/30 text-gold">
                <span>I confirm my membership details and consent to LIVINGWORD CHRISTIAN FELLOWSHIP processing my member profile in accordance with applicable privacy standards.</span>
            </label>
            <button type="submit" class="w-full bg-gold hover:bg-gold-dark text-white font-semibold py-3 rounded-lg transition shadow-sm">
                Activate My Member Account
            </button>
        </form>
    </div>
</div>
@endsection
