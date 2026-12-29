@extends('layouts.portal')
@section('title', 'System Settings & Branding — LIVINGWORD CHRISTIAN FELLOWSHIP')
@section('header', 'System Settings & Branding')
@section('sidebar')
    @include('admin._sidebar')
@endsection

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6 pb-20">
    @csrf
    @method('PUT')

    <!-- Section 1: Brand Identity, Logo & Colors -->
    <section class="bg-white rounded-2xl border border-navy/10 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-navy/10 bg-offwhite/50 flex items-center justify-between">
            <div>
                <h2 class="font-display font-bold text-base text-navy">Brand Identity &amp; Theme</h2>
                <p class="text-xs text-slate-blue/70">Configure your fellowship name, slogan, brand colors, and official logo.</p>
            </div>
            <span class="px-2.5 py-1 rounded-full bg-gold/15 text-gold-dark text-[11px] font-bold uppercase tracking-wider">Branding</span>
        </div>
        <div class="p-6 space-y-5">
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1.5">Ministry Full Name</label>
                    <input type="text" name="ministry_name" value="{{ old('ministry_name', $current['ministry_name']) }}" required class="w-full px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1.5">Navbar Short Name</label>
                    <input type="text" name="ministry_short_name" value="{{ old('ministry_short_name', $current['ministry_short_name']) }}" required class="w-full px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1.5">Ministry Slogan</label>
                    <input type="text" name="ministry_slogan" value="{{ old('ministry_slogan', $current['ministry_slogan']) }}" required class="w-full px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-5 items-start">
                <div class="rounded-xl border border-navy/10 bg-offwhite/60 p-4">
                    <label class="block text-xs font-bold text-navy mb-2">Primary Color (Navy)</label>
                    <div class="flex items-center gap-3">
                        <input type="color" name="primary_color" value="{{ old('primary_color', $current['primary_color']) }}" oninput="this.nextElementSibling.textContent = this.value.toUpperCase()" class="h-10 w-14 rounded-lg border border-navy/15 cursor-pointer bg-white p-0.5">
                        <span class="font-mono text-xs font-semibold px-2.5 py-1 rounded-md bg-white border border-navy/10 text-navy">{{ strtoupper($current['primary_color']) }}</span>
                    </div>
                </div>
                <div class="rounded-xl border border-navy/10 bg-offwhite/60 p-4">
                    <label class="block text-xs font-bold text-navy mb-2">Accent Color (Gold)</label>
                    <div class="flex items-center gap-3">
                        <input type="color" name="accent_color" value="{{ old('accent_color', $current['accent_color']) }}" oninput="this.nextElementSibling.textContent = this.value.toUpperCase()" class="h-10 w-14 rounded-lg border border-navy/15 cursor-pointer bg-white p-0.5">
                        <span class="font-mono text-xs font-semibold px-2.5 py-1 rounded-md bg-white border border-navy/10 text-navy">{{ strtoupper($current['accent_color']) }}</span>
                    </div>
                </div>
                <x-image-upload
                    name="logo_file"
                    label="Ministry Logo"
                    hint="Horizontal or transparent PNG"
                    :current="$current['logo_path']"
                    remove-name="remove_logo"
                    remove-label="Remove"
                />
            </div>
        </div>
    </section>

    <!-- Section 2: Top Announcement Bar -->
    <section class="bg-white rounded-2xl border border-navy/10 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-navy/10 bg-offwhite/50 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-display font-bold text-base text-navy">Top Announcement Bar</h2>
                <p class="text-xs text-slate-blue/70">Highlight upcoming programs or urgent ministry notices at the top of the site.</p>
            </div>
            <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                <input type="checkbox" name="announcement_enabled" value="1" @checked($current['announcement_enabled'] == '1') class="sr-only peer">
                <div class="w-10 h-5 bg-navy/20 peer-checked:bg-gold rounded-full relative transition after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:w-4 after:h-4 after:bg-white after:rounded-full after:transition peer-checked:after:translate-x-5"></div>
                <span class="text-xs font-semibold text-navy">Visible on Site</span>
            </label>
        </div>
        <div class="p-6 grid sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-navy mb-1.5">Announcement Text</label>
                <input type="text" name="announcement_text" value="{{ old('announcement_text', $current['announcement_text']) }}" class="w-full px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy mb-1.5">Target Link URL</label>
                <input type="text" name="announcement_url" value="{{ old('announcement_url', $current['announcement_url']) }}" class="w-full px-3.5 py-2.5 text-sm">
            </div>
        </div>
    </section>

    <!-- Section 3: Homepage Hero Header & Visuals -->
    <section class="bg-white rounded-2xl border border-navy/10 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-navy/10 bg-offwhite/50 flex items-center justify-between">
            <div>
                <h2 class="font-display font-bold text-base text-navy">Homepage Hero Stage &amp; Imagery</h2>
                <p class="text-xs text-slate-blue/70">Customize the hero copy, action buttons, stage background, and speaker cutout.</p>
            </div>
            <span class="px-2.5 py-1 rounded-full bg-navy/5 text-navy text-[11px] font-bold uppercase tracking-wider">Homepage</span>
        </div>
        <div class="p-6 space-y-5">
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1.5">Hero Eyebrow Badge</label>
                    <input type="text" name="hero_badge" value="{{ old('hero_badge', $current['hero_badge']) }}" class="w-full px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1.5">Hero Main Headline</label>
                    <input type="text" name="hero_title" value="{{ old('hero_title', $current['hero_title']) }}" required class="w-full px-3.5 py-2.5 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-navy mb-1.5">Hero Subtitle</label>
                    <textarea name="hero_subtitle" rows="2" class="w-full px-3.5 py-2.5 text-sm">{{ old('hero_subtitle', $current['hero_subtitle']) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1.5">Primary Button Label</label>
                    <input type="text" name="hero_cta_text" value="{{ old('hero_cta_text', $current['hero_cta_text']) }}" class="w-full px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1.5">Primary Button URL</label>
                    <input type="text" name="hero_cta_url" value="{{ old('hero_cta_url', $current['hero_cta_url']) }}" class="w-full px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1.5">Secondary Button Label</label>
                    <input type="text" name="hero_secondary_cta_text" value="{{ old('hero_secondary_cta_text', $current['hero_secondary_cta_text']) }}" class="w-full px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1.5">Secondary Button URL</label>
                    <input type="text" name="hero_secondary_cta_url" value="{{ old('hero_secondary_cta_url', $current['hero_secondary_cta_url']) }}" class="w-full px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-5 pt-2">
                <x-image-upload
                    name="hero_bg_file"
                    label="Hero Background Image"
                    hint="Wide stage or congregation photo (1600×900+)"
                    :current="$current['hero_bg_image']"
                    remove-name="remove_hero_bg"
                    remove-label="Remove background"
                />
                <x-image-upload
                    name="hero_speaker_file"
                    label="Hero Speaker Cutout (Optional)"
                    hint="Transparent PNG layered behind the Monthly Focus card"
                    :current="$current['hero_speaker_image'] ?? null"
                    remove-name="remove_hero_speaker"
                    remove-label="Remove speaker"
                />
            </div>
        </div>
    </section>

    <!-- Section 4: Vision, Contact, Socials & Jitsi -->
    <section class="bg-white rounded-2xl border border-navy/10 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-navy/10 bg-offwhite/50">
            <h2 class="font-display font-bold text-base text-navy">Vision, Contact, Social Links &amp; Online Meetings</h2>
            <p class="text-xs text-slate-blue/70">Public contact information, service schedule, social profiles, and Jitsi Meet server.</p>
        </div>
        <div class="p-6 space-y-5">
            <div class="grid md:grid-cols-3 gap-5 items-start">
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1.5">Vision Statement</label>
                    <textarea name="about_vision" rows="4" class="w-full px-3.5 py-2.5 text-sm">{{ old('about_vision', $current['about_vision']) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1.5">Mission Statement</label>
                    <textarea name="about_mission" rows="4" class="w-full px-3.5 py-2.5 text-sm">{{ old('about_mission', $current['about_mission']) }}</textarea>
                </div>
                <x-image-upload
                    name="about_banner_file"
                    label="About Page Banner Image"
                    hint="Optional header background for /about"
                    :current="$current['about_banner_image']"
                    remove-name="remove_about_banner"
                    remove-label="Remove banner"
                />
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1.5">Office Address</label>
                    <input type="text" name="contact_address" value="{{ old('contact_address', $current['contact_address']) }}" class="w-full px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1.5">Contact Email</label>
                    <input type="email" name="contact_email" value="{{ old('contact_email', $current['contact_email']) }}" class="w-full px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1.5">Contact Phone</label>
                    <input type="text" name="contact_phone" value="{{ old('contact_phone', $current['contact_phone']) }}" class="w-full px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1.5">Jitsi Meet Domain</label>
                    <input type="url" name="jitsi_domain" value="{{ old('jitsi_domain', $current['jitsi_domain']) }}" required class="w-full px-3.5 py-2.5 text-sm">
                </div>
            </div>
            <div class="grid sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1.5">Service &amp; Fellowship Times</label>
                    <textarea name="service_times" rows="3" class="w-full px-3.5 py-2.5 text-sm">{{ old('service_times', $current['service_times']) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1.5">Facebook URL</label>
                    <input type="text" name="social_facebook" value="{{ old('social_facebook', $current['social_facebook']) }}" placeholder="https://facebook.com/..." class="w-full px-3.5 py-2.5 text-sm">
                    <label class="block text-xs font-semibold text-navy mt-3 mb-1.5">Instagram URL</label>
                    <input type="text" name="social_instagram" value="{{ old('social_instagram', $current['social_instagram']) }}" placeholder="https://instagram.com/..." class="w-full px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1.5">YouTube URL</label>
                    <input type="text" name="social_youtube" value="{{ old('social_youtube', $current['social_youtube']) }}" placeholder="https://youtube.com/..." class="w-full px-3.5 py-2.5 text-sm">
                </div>
            </div>
        </div>
    </section>

    <!-- Section 5: Email (SMTP) & SMS API Configuration -->
    <section class="bg-white rounded-2xl border border-navy/10 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-navy/10 bg-offwhite/50 flex items-center justify-between">
            <div>
                <h2 class="font-display font-bold text-base text-navy">Communications: Email (SMTP) &amp; SMS API</h2>
                <p class="text-xs text-slate-blue/70">Configure live email delivery and Ghana/international SMS gateway credentials.</p>
            </div>
            <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold uppercase tracking-wider">Comms</span>
        </div>
        <div class="p-6 space-y-6">
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 pb-6 border-b border-navy/10">
                <div class="sm:col-span-2 lg:col-span-4 text-xs font-bold uppercase tracking-wider text-gold-dark">Email / SMTP Settings</div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1.5">Mailer Driver</label>
                    <select name="mail_mailer" class="w-full px-3.5 py-2.5 text-sm">
                        @foreach(['smtp' => 'SMTP', 'log' => 'Log (Local Testing)', 'sendmail' => 'Sendmail'] as $val => $lbl)
                            <option value="{{ $val }}" @selected(old('mail_mailer', $current['mail_mailer']) === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1.5">SMTP Host</label>
                    <input type="text" name="mail_host" value="{{ old('mail_host', $current['mail_host']) }}" placeholder="smtp.mailtrap.io" class="w-full px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1.5">SMTP Port</label>
                    <input type="number" name="mail_port" value="{{ old('mail_port', $current['mail_port']) }}" placeholder="587" class="w-full px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1.5">Encryption</label>
                    <select name="mail_encryption" class="w-full px-3.5 py-2.5 text-sm">
                        @foreach(['tls' => 'TLS', 'ssl' => 'SSL', 'none' => 'None'] as $val => $lbl)
                            <option value="{{ $val }}" @selected(old('mail_encryption', $current['mail_encryption']) === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1.5">SMTP Username</label>
                    <input type="text" name="mail_username" value="{{ old('mail_username', $current['mail_username']) }}" class="w-full px-3.5 py-2.5 text-sm">
                </div>
                <x-password-input
                    name="mail_password"
                    label="SMTP Password"
                    :placeholder="!empty($current['mail_password']) ? '•••••••• (Saved — leave blank to keep)' : 'Enter password'"
                />
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1.5">From Email</label>
                    <input type="email" name="mail_from_address" value="{{ old('mail_from_address', $current['mail_from_address']) }}" class="w-full px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1.5">From Name</label>
                    <input type="text" name="mail_from_name" value="{{ old('mail_from_name', $current['mail_from_name']) }}" class="w-full px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="sm:col-span-2 lg:col-span-3 flex flex-wrap items-center justify-between gap-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-gold-dark">SMS Gateway API Settings</span>
                    <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                        <input type="checkbox" name="sms_enabled" value="1" @checked(($current['sms_enabled'] ?? '0') == '1') class="sr-only peer">
                        <div class="w-10 h-5 bg-navy/20 peer-checked:bg-gold rounded-full relative transition after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:w-4 after:h-4 after:bg-white after:rounded-full after:transition peer-checked:after:translate-x-5"></div>
                        <span class="text-xs font-semibold text-navy">Enable Live SMS Sending</span>
                    </label>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1.5">SMS Provider</label>
                    <select name="sms_provider" class="w-full px-3.5 py-2.5 text-sm">
                        @foreach(['log' => 'Log Only (Local)', 'arkesel' => 'Arkesel (Ghana)', 'hubtel' => 'Hubtel (Ghana)', 'mnotify' => 'mNotify (Ghana)', 'twilio' => 'Twilio', 'custom_webhook' => 'Custom JSON Webhook'] as $val => $lbl)
                            <option value="{{ $val }}" @selected(old('sms_provider', $current['sms_provider']) === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1.5">Sender ID</label>
                    <input type="text" name="sms_sender_id" value="{{ old('sms_sender_id', $current['sms_sender_id']) }}" maxlength="30" placeholder="LIVINGWORD" class="w-full px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1.5">Custom Endpoint URL (Optional)</label>
                    <input type="url" name="sms_endpoint_url" value="{{ old('sms_endpoint_url', $current['sms_endpoint_url']) }}" placeholder="Override default API URL" class="w-full px-3.5 py-2.5 text-sm">
                </div>
                <x-password-input
                    name="sms_api_key"
                    label="API Key / Client ID"
                    :placeholder="!empty($current['sms_api_key']) ? '•••••••• (Saved — leave blank to keep)' : 'Enter API Key'"
                />
                <x-password-input
                    name="sms_api_secret"
                    label="API Secret / Auth Token (If required)"
                    :placeholder="!empty($current['sms_api_secret']) ? '•••••••• (Saved — leave blank to keep)' : 'Enter Secret'"
                />
            </div>
        </div>
    </section>

    <!-- Section 6: Default SMS & Email Notification Drafts -->
    <section class="bg-white rounded-2xl border border-navy/10 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-navy/10 bg-offwhite/50 flex items-center justify-between">
            <div>
                <h2 class="font-display font-bold text-base text-navy">Default Email &amp; SMS Notification Drafts</h2>
                <p class="text-xs text-slate-blue/70">Editable templates used when sending notifications for Programs/Events and Online Meetings. Available placeholders: <code>{member_name}</code>, <code>{title}</code>, <code>{date}</code>, <code>{venue}</code>, <code>{join_url}</code>.</p>
            </div>
            <span class="px-2.5 py-1 rounded-full bg-gold/15 text-gold-dark text-[11px] font-bold uppercase tracking-wider">Templates</span>
        </div>
        <div class="p-6 grid md:grid-cols-2 gap-6">
            <div class="space-y-3 p-4 rounded-xl bg-offwhite/60 border border-navy/10">
                <div class="text-xs font-bold uppercase tracking-wider text-navy">Events &amp; Programs Draft</div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1">Email Subject</label>
                    <input type="text" name="tpl_event_email_subject" value="{{ old('tpl_event_email_subject', $current['tpl_event_email_subject']) }}" class="w-full px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1">Email Body</label>
                    <textarea name="tpl_event_email_body" rows="4" class="w-full px-3 py-2 text-sm">{{ old('tpl_event_email_body', $current['tpl_event_email_body']) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1">SMS Draft</label>
                    <textarea name="tpl_event_sms_body" rows="2" class="w-full px-3 py-2 text-sm">{{ old('tpl_event_sms_body', $current['tpl_event_sms_body']) }}</textarea>
                </div>
            </div>

            <div class="space-y-3 p-4 rounded-xl bg-offwhite/60 border border-navy/10">
                <div class="text-xs font-bold uppercase tracking-wider text-navy">Online Meetings Draft</div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1">Email Subject</label>
                    <input type="text" name="tpl_meeting_email_subject" value="{{ old('tpl_meeting_email_subject', $current['tpl_meeting_email_subject']) }}" class="w-full px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1">Email Body</label>
                    <textarea name="tpl_meeting_email_body" rows="4" class="w-full px-3 py-2 text-sm">{{ old('tpl_meeting_email_body', $current['tpl_meeting_email_body']) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy mb-1">SMS Draft</label>
                    <textarea name="tpl_meeting_sms_body" rows="2" class="w-full px-3 py-2 text-sm">{{ old('tpl_meeting_sms_body', $current['tpl_meeting_sms_body']) }}</textarea>
                </div>
            </div>
        </div>
    </section>

    <!-- Sticky Save Action Bar -->
    <div class="sticky bottom-4 z-30 bg-[#0B1220]/95 backdrop-blur-md text-white rounded-2xl px-6 py-4 shadow-2xl border border-gold/30 flex flex-wrap items-center justify-between gap-4">
        <div class="text-xs text-white/80">
            Changes apply immediately across the public website and member portal.
        </div>
        <button type="submit" class="inline-flex items-center gap-2 bg-gradient-to-r from-gold to-gold-dark hover:brightness-110 text-white text-sm font-semibold px-7 py-2.5 rounded-xl shadow-md transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>Save All System Settings</span>
        </button>
    </div>
</form>

<!-- Quick Test Dispatchers -->
<div class="mt-2 grid md:grid-cols-2 gap-6">
    <form method="POST" action="{{ route('admin.settings.test-email') }}" class="bg-white rounded-2xl border border-navy/10 p-5 shadow-xs flex items-end gap-3">
        @csrf
        <div class="flex-1">
            <label class="block text-xs font-bold uppercase text-navy mb-1.5">Test Email (SMTP)</label>
            <input type="email" name="test_email" required placeholder="recipient@example.com" class="w-full px-3.5 py-2.5 text-sm">
        </div>
        <button type="submit" class="inline-flex items-center gap-2 bg-navy hover:bg-slate-blue text-white text-xs font-semibold px-4 py-2.5 rounded-lg shrink-0">
            <svg class="w-3.5 h-3.5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            <span>Send Test Email</span>
        </button>
    </form>

    <form method="POST" action="{{ route('admin.settings.test-sms') }}" class="bg-white rounded-2xl border border-navy/10 p-5 shadow-xs flex items-end gap-3">
        @csrf
        <div class="flex-1">
            <label class="block text-xs font-bold uppercase text-navy mb-1.5">Test SMS API</label>
            <input type="text" name="test_phone" required placeholder="+233240000000" class="w-full px-3.5 py-2.5 text-sm">
        </div>
        <button type="submit" class="inline-flex items-center gap-2 bg-navy hover:bg-slate-blue text-white text-xs font-semibold px-4 py-2.5 rounded-lg shrink-0">
            <svg class="w-3.5 h-3.5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
            <span>Send Test SMS</span>
        </button>
    </form>
</div>
@endsection
