@extends('layouts.public')

@section('title', 'Member Login — LIVINGWORD CHRISTIAN FELLOWSHIP')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white rounded-2xl border border-navy/10 shadow-xl p-8">
        <div class="text-center mb-8">
            <img src="{{ asset('images/livingword-logo-stacked.png') }}" alt="{{ $siteSettings['ministry_name'] }}" class="h-32 w-auto mx-auto mb-4 object-contain">
            <h1 class="font-display font-extrabold text-2xl text-navy">Member &amp; Leadership Portal</h1>
            <p class="text-sm text-slate-blue/75 mt-1">Sign in to access {{ $siteSettings['ministry_name'] }}</p>
        </div>

        @if($errors->any())
            <div class="mb-5 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
            @csrf
            <div>
                <label for="email" class="block text-sm font-semibold text-navy mb-1.5">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-lg border border-navy/20 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-gold">
            </div>
            <x-password-input name="password" id="password" label="Password" :required="true" />
            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2 text-slate-blue">
                    <input type="checkbox" name="remember" class="rounded border-navy/30 text-gold focus:ring-gold">
                    <span>Remember me</span>
                </label>
                <a href="{{ route('password.request') }}" class="text-xs font-semibold text-gold-dark hover:underline">Forgot password?</a>
            </div>
            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-navy hover:bg-slate-blue text-white font-semibold py-3 rounded-lg transition shadow-sm">
                <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                <span>Sign In to Portal</span>
            </button>
        </form>

        <div class="mt-6 pt-6 border-t border-navy/10 text-xs text-center text-slate-blue/70">
            Membership access is by invitation. Contact the Membership Office if you need a new activation link.
        </div>
    </div>
</div>
@endsection
