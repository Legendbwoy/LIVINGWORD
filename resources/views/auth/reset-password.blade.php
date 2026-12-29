@extends('layouts.public')
@section('title', 'Set New Password — ' . $siteSettings['ministry_name'])
@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white rounded-2xl border border-navy/10 shadow-xl p-8">
        <div class="text-center mb-6">
            <img src="{{ asset('storage/site-branding/livingword-logo-stacked.png') }}" alt="{{ $siteSettings['ministry_name'] }}" class="h-24 w-auto mx-auto mb-3 object-contain">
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
            <div>
                <label class="block text-sm font-semibold text-navy mb-1">New Password</label>
                <input type="password" name="password" required minlength="8" class="w-full rounded-lg border border-navy/20 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-navy mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation" required minlength="8" class="w-full rounded-lg border border-navy/20 px-3.5 py-2.5 text-sm">
            </div>
            <button type="submit" class="w-full bg-gold hover:bg-gold-dark text-white font-semibold py-3 rounded-lg transition">
                Reset Password
            </button>
        </form>
    </div>
</div>
@endsection
