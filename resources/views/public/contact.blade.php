@extends('layouts.public')
@section('title', 'Contact — ' . $siteSettings['ministry_name'])
@section('content')
<section class="relative bg-[#0B1220] text-white py-14 overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,rgba(200,138,43,0.22),transparent_60%)]"></div>
    <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="text-xs font-bold uppercase tracking-[0.2em] text-gold mb-2">Get in Touch</div>
        <h1 class="font-display font-extrabold text-3xl sm:text-4xl uppercase">Connect With Us</h1>
    </div>
</section>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-2xl border border-navy/10 p-6 sm:p-10 shadow-sm grid md:grid-cols-12 gap-8">
        <div class="md:col-span-5 space-y-6 text-sm text-slate-blue">
            <div>
                <h2 class="font-display font-bold text-lg text-navy mb-2">Ministry Office</h2>
                <p>{{ $siteSettings['contact_address'] }}</p>
                <p class="mt-2"><strong>Email:</strong> {{ $siteSettings['contact_email'] }}</p>
                <p><strong>Phone:</strong> {{ $siteSettings['contact_phone'] }}</p>
            </div>
            <div>
                <h2 class="font-display font-bold text-lg text-navy mb-2">Service &amp; Fellowship Times</h2>
                <div class="whitespace-pre-line leading-relaxed">{{ $siteSettings['service_times'] }}</div>
            </div>
        </div>

        <div class="md:col-span-7">
            <h2 class="font-display font-bold text-lg text-navy mb-4">Send a Message or Prayer Inquiry</h2>
            <form method="POST" action="{{ route('contact.send') }}" class="space-y-4">
                @csrf
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-navy mb-1">Full Name</label>
                        <input type="text" name="name" required class="w-full rounded-lg border border-navy/20 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-gold">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-navy mb-1">Email Address</label>
                        <input type="email" name="email" required class="w-full rounded-lg border border-navy/20 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-gold">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1">Message</label>
                    <textarea name="message" rows="4" required class="w-full rounded-lg border border-navy/20 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-gold"></textarea>
                </div>
                <button type="submit" class="bg-gradient-to-r from-gold to-gold-dark hover:brightness-110 text-white font-semibold px-6 py-3 rounded-lg text-sm shadow-sm transition">
                    Send Message &rarr;
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
