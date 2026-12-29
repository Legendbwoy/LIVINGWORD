@extends('layouts.public')
@section('title', 'Forgot Password — ' . $siteSettings['ministry_name'])
@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white rounded-2xl border border-navy/10 shadow-xl p-8">
        <div class="text-center mb-6">
            <img src="{{ asset('storage/site-branding/livingword-logo-stacked.png') }}" alt="{{ $siteSettings['ministry_name'] }}" class="h-24 w-auto mx-auto mb-3 object-contain">
            <h1 class="font-display font-extrabold text-2xl text-navy">Reset Your Password</h1>
            <p class="text-sm text-slate-blue/75 mt-1">Enter your registered email address</p>
        </div>
        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-navy mb-1">Email Address</label>
                <input type="email" name="email" required class="w-full rounded-lg border border-navy/20 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-gold">
            </div>
            <button type="submit" class="w-full bg-navy hover:bg-slate-blue text-white font-semibold py-3 rounded-lg transition">
                Request Reset Link
            </button>
        </form>
        <div class="mt-5 text-center text-xs">
            <a href="{{ route('login') }}" class="text-gold-dark font-semibold hover:underline">&larr; Back to Login</a>
        </div>
    </div>
</div>
@endsection
