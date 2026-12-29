@extends('layouts.portal')
@section('title', 'System Settings & Branding — LIVINGWORD MINISTRY')
@section('header', 'System Settings, Branding & Appearance')
@section('sidebar')
    @include('admin._sidebar')
@endsection

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-8">
    @csrf
    @method('PUT')

    <!-- 1. Brand Identity & Colors -->
    <div class="bg-white rounded-2xl border border-navy/10 p-6 shadow-sm">
        <h2 class="font-display font-bold text-lg text-navy mb-4">1. Brand Identity, Logo &amp; Colors</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-navy mb-1">Ministry Full Name</label>
                <input type="text" name="ministry_name" value="{{ old('ministry_name', $current['ministry_name']) }}" required class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1">Navbar Short Name</label>
                <input type="text" name="ministry_short_name" value="{{ old('ministry_short_name', $current['ministry_short_name']) }}" required class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1">Ministry Slogan</label>
                <input type="text" name="ministry_slogan" value="{{ old('ministry_slogan', $current['ministry_slogan']) }}" required class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1">Primary Color (Navy)</label>
                <input type="color" name="primary_color" value="{{ old('primary_color', $current['primary_color']) }}" class="h-10 w-24 rounded border border-navy/20">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1">Accent Color (Gold)</label>
                <input type="color" name="accent_color" value="{{ old('accent_color', $current['accent_color']) }}" class="h-10 w-24 rounded border border-navy/20">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1">Ministry Logo</label>
                <input type="file" name="logo_file" accept="image/*" class="text-xs border border-navy/20 rounded-lg p-1.5 w-full">
                @if($current['logo_path'])
                    <div class="mt-2 flex items-center gap-3">
                        <img src="{{ asset('storage/' . $current['logo_path']) }}" alt="Logo" class="h-10 rounded border">
                        <label class="text-xs text-red-700 inline-flex items-center gap-1">
                            <input type="checkbox" name="remove_logo" value="1"> Remove logo
                        </label>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- 2. Top Announcement Bar -->
    <div class="bg-white rounded-2xl border border-navy/10 p-6 shadow-sm">
        <h2 class="font-display font-bold text-lg text-navy mb-4">2. Top Announcement Bar</h2>
        <div class="space-y-4">
            <label class="inline-flex items-center gap-2 text-sm font-semibold text-navy">
                <input type="checkbox" name="announcement_enabled" value="1" @checked($current['announcement_enabled'] == '1') class="rounded">
                <span>Display Top Announcement Bar on Public Site</span>
            </label>
            <div class="grid sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-navy mb-1">Announcement Text</label>
                    <input type="text" name="announcement_text" value="{{ old('announcement_text', $current['announcement_text']) }}" class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1">Link URL</label>
                    <input type="text" name="announcement_url" value="{{ old('announcement_url', $current['announcement_url']) }}" class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm">
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Hero Header & Background Image -->
    <div class="bg-white rounded-2xl border border-navy/10 p-6 shadow-sm">
        <h2 class="font-display font-bold text-lg text-navy mb-4">3. Homepage Hero Header &amp; Background Image</h2>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-navy mb-1">Hero Eyebrow Badge</label>
                <input type="text" name="hero_badge" value="{{ old('hero_badge', $current['hero_badge']) }}" class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1">Hero Main Headline</label>
                <input type="text" name="hero_title" value="{{ old('hero_title', $current['hero_title']) }}" required class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-navy mb-1">Hero Subtitle</label>
                <textarea name="hero_subtitle" rows="2" class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm">{{ old('hero_subtitle', $current['hero_subtitle']) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1">Primary Button Label</label>
                <input type="text" name="hero_cta_text" value="{{ old('hero_cta_text', $current['hero_cta_text']) }}" class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1">Primary Button URL</label>
                <input type="text" name="hero_cta_url" value="{{ old('hero_cta_url', $current['hero_cta_url']) }}" class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1">Secondary Button Label</label>
                <input type="text" name="hero_secondary_cta_text" value="{{ old('hero_secondary_cta_text', $current['hero_secondary_cta_text']) }}" class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1">Secondary Button URL</label>
                <input type="text" name="hero_secondary_cta_url" value="{{ old('hero_secondary_cta_url', $current['hero_secondary_cta_url']) }}" class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1">Hero Background Image</label>
                <input type="file" name="hero_bg_file" accept="image/*" class="text-xs border border-navy/20 rounded-lg p-1.5 w-full">
                @if($current['hero_bg_image'])
                    <div class="mt-2 flex items-center gap-3">
                        <img src="{{ asset('storage/' . $current['hero_bg_image']) }}" alt="Hero BG" class="h-16 rounded border object-cover">
                        <label class="text-xs text-red-700 inline-flex items-center gap-1">
                            <input type="checkbox" name="remove_hero_bg" value="1"> Remove background
                        </label>
                    </div>
                @endif
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1">Hero Speaker Cutout Image (Optional PNG)</label>
                <input type="file" name="hero_speaker_file" accept="image/*" class="text-xs border border-navy/20 rounded-lg p-1.5 w-full">
                @if(!empty($current['hero_speaker_image']))
                    <div class="mt-2 flex items-center gap-3">
                        <img src="{{ asset('storage/' . $current['hero_speaker_image']) }}" alt="Hero Speaker" class="h-16 rounded border object-contain bg-navy/5">
                        <label class="text-xs text-red-700 inline-flex items-center gap-1">
                            <input type="checkbox" name="remove_hero_speaker" value="1"> Remove speaker image
                        </label>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- 4. About, Contact, Socials & Jitsi -->
    <div class="bg-white rounded-2xl border border-navy/10 p-6 shadow-sm">
        <h2 class="font-display font-bold text-lg text-navy mb-4">4. Vision, Contact, Social Links &amp; Jitsi</h2>
        <div class="grid sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-navy mb-1">Ministry Vision Statement</label>
                <textarea name="about_vision" rows="2" class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm">{{ old('about_vision', $current['about_vision']) }}</textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-navy mb-1">About Page Banner Background Image</label>
                <input type="file" name="about_banner_file" accept="image/*" class="text-xs border border-navy/20 rounded-lg p-1.5">
                @if($current['about_banner_image'])
                    <div class="mt-2 flex items-center gap-3">
                        <img src="{{ asset('storage/' . $current['about_banner_image']) }}" alt="About Banner" class="h-14 rounded border object-cover">
                        <label class="text-xs text-red-700 inline-flex items-center gap-1">
                            <input type="checkbox" name="remove_about_banner" value="1"> Remove banner
                        </label>
                    </div>
                @endif
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1">Address</label>
                <input type="text" name="contact_address" value="{{ old('contact_address', $current['contact_address']) }}" class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1">Contact Email</label>
                <input type="email" name="contact_email" value="{{ old('contact_email', $current['contact_email']) }}" class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1">Phone</label>
                <input type="text" name="contact_phone" value="{{ old('contact_phone', $current['contact_phone']) }}" class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1">Jitsi Meet Domain</label>
                <input type="url" name="jitsi_domain" value="{{ old('jitsi_domain', $current['jitsi_domain']) }}" required class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-navy mb-1">Service &amp; Fellowship Times</label>
                <textarea name="service_times" rows="3" class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm">{{ old('service_times', $current['service_times']) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1">Facebook URL</label>
                <input type="text" name="social_facebook" value="{{ old('social_facebook', $current['social_facebook']) }}" class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1">YouTube URL</label>
                <input type="text" name="social_youtube" value="{{ old('social_youtube', $current['social_youtube']) }}" class="w-full rounded-lg border border-navy/20 px-3 py-2 text-sm">
            </div>
        </div>
    </div>

    <div class="flex justify-end">
        <button type="submit" class="bg-gold hover:bg-gold-dark text-white font-semibold px-8 py-3 rounded-xl shadow-md transition">
            Save All System Settings
        </button>
    </div>
</form>
@endsection
