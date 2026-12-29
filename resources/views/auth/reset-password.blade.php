@extends('layouts.public')
@section('title', 'Set New Password — ' . $siteSettings['ministry_name'])
@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white rounded-2xl border border-navy/10 shadow-xl p-8">
        <div class="text-center mb-6">
            <img src="{{ asset('images/livingword-logo-stacked.png') }}" alt="{{ $siteSettings['ministry_name'] }}" class="h-24 w-auto mx-auto mb-3 object-contain">
            <h1 class="font-display font-extrabold text-2xl text-navy">Set New Password</h1>
        </div>
        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div>
                <label class="block text-sm font-semibold text-navy mb-1">Email Address</label>
                <input type="email" name="email" value="{{ old('email', $email) }}" required class="w-full rounded-lg border border-navy/20 px-3.5 py-2.5 text-sm">
            </div>
            <x-password-input name="password" label="New Password" :required="true" minlength="8" />
            <x-password-input name="password_confirmation" label="Confirm Password" :required="true" minlength="8" />
            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-gold to-gold-dark hover:brightness-110 text-white font-semibold py-3 rounded-lg transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                <span>Reset Password</span>
            </button>
        </form>
    </div>
</div>
@endsection
