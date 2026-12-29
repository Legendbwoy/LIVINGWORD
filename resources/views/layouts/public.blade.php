<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="{{ $siteSettings['primary_color'] }}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/pwa-icon-192.png') }}">
    <title>@yield('title', $siteSettings['ministry_name'] . ' — ' . $siteSettings['ministry_slogan'])</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,500;0,600;1,400&family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --color-navy: {{ $siteSettings['primary_color'] }};
            --color-gold: {{ $siteSettings['accent_color'] }};
        }
    </style>
</head>
<body class="bg-offwhite text-navy antialiased min-h-screen flex flex-col">
    @if($siteSettings['announcement_enabled'] == '1' && !empty($siteSettings['announcement_text']))
        <!-- Top Dark Announcement Bar -->
        <div id="top-announcement-bar" class="bg-navy text-white/95 text-xs sm:text-sm py-2.5 px-10 text-center font-medium tracking-wide relative border-b border-white/10">
            <a href="{{ $siteSettings['announcement_url'] ?: route('programs') }}" class="hover:text-gold transition inline-flex items-center gap-2">
                <span>{{ $siteSettings['announcement_text'] }}</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
            <button type="button" onclick="document.getElementById('top-announcement-bar').remove()" aria-label="Dismiss announcement"
                    class="absolute right-4 top-1/2 -translate-y-1/2 text-white/60 hover:text-white text-base leading-none px-1">&times;</button>
        </div>
    @endif

    <!-- Main Navigation -->
    <header class="bg-white/95 backdrop-blur-md border-b border-navy/10 sticky top-0 z-40 shadow-[0_1px_12px_rgba(17,29,48,0.04)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-22 sm:h-24 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0 py-1">
                @if(!empty($siteSettings['logo_path']))
                    <img src="{{ str_starts_with($siteSettings['logo_path'], 'images/') ? asset($siteSettings['logo_path']) : asset('storage/' . $siteSettings['logo_path']) }}" alt="{{ $siteSettings['ministry_name'] }}" class="h-16 sm:h-20 w-auto object-contain">
                @else
                    <div class="w-10 h-10 rounded-lg bg-navy flex items-center justify-center border border-gold/50 shadow-sm">
                        <span class="text-gold font-display font-extrabold text-lg tracking-tight">LW</span>
                    </div>
                    <div class="leading-tight">
                        <div class="font-display font-extrabold text-navy text-base tracking-tight">{{ $siteSettings['ministry_short_name'] }}</div>
                        <div class="text-[10px] font-semibold tracking-[0.2em] text-gold uppercase">Ministry • {{ $siteSettings['ministry_slogan'] }}</div>
                    </div>
                @endif
            </a>

            <nav class="hidden lg:flex items-center gap-6 text-[13.5px] font-medium text-slate-blue">
                @php
                    $navItems = [
                        ['route' => 'home', 'label' => 'Home'],
                        ['route' => 'about', 'label' => 'About'],
                        ['route' => 'programs', 'label' => 'Programs'],
                        ['route' => 'themes', 'label' => 'Monthly Theme'],
                        ['route' => 'highlights', 'label' => 'Highlights'],
                        ['route' => 'leaders', 'label' => 'Leaders'],
                        ['route' => 'sermons', 'label' => 'Sermons'],
                        ['route' => 'gallery', 'label' => 'Gallery'],
                        ['route' => 'contact', 'label' => 'Contact'],
                    ];
                @endphp
                @foreach($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       class="py-1 transition {{ request()->routeIs($item['route'] . '*') ? 'text-navy font-semibold border-b-2 border-gold' : 'hover:text-gold' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ auth()->user()->isStaffOrAdmin() ? route('admin.dashboard') : route('member.dashboard') }}"
                       class="inline-flex items-center gap-2 bg-gradient-to-r from-gold to-gold-dark hover:brightness-110 text-white text-sm font-semibold px-5 py-2.5 rounded-lg shadow-sm transition">
                        <span>Portal</span>
                        <span>&rarr;</span>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-2 bg-gradient-to-r from-gold to-gold-dark hover:brightness-110 text-white text-sm font-semibold px-5 py-2.5 rounded-lg shadow-sm transition">
                        <span>Member Login</span>
                        <span>&rarr;</span>
                    </a>
                @endauth
                <button type="button" onclick="document.getElementById('mobile-drawer').classList.remove('hidden')" class="lg:hidden p-2 rounded-lg border border-navy/15 text-navy hover:bg-offwhite" aria-label="Open menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        <!-- Mobile Full-Screen Dark Navy Slide-Over Menu -->
        <div id="mobile-drawer" class="hidden lg:hidden fixed inset-0 z-50 bg-[#0B1220] text-white flex flex-col justify-between p-6 overflow-y-auto">
            <div>
                <div class="flex items-center justify-between pb-6 border-b border-white/10">
                    <img src="{{ asset('images/livingword-logo-stacked.png') }}" alt="{{ $siteSettings['ministry_name'] }}" class="h-10 w-auto bg-white rounded-lg p-1">
                    <button type="button" onclick="document.getElementById('mobile-drawer').classList.add('hidden')" class="p-2 text-white/70 hover:text-white text-2xl leading-none" aria-label="Close menu">&times;</button>
                </div>
                <nav class="mt-6 space-y-1 text-base font-medium">
                    @foreach($navItems as $item)
                        <a href="{{ route($item['route']) }}"
                           class="block px-3 py-3 rounded-lg transition {{ request()->routeIs($item['route'] . '*') ? 'text-gold font-semibold bg-white/5' : 'text-white/85 hover:text-gold hover:bg-white/5' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>
            </div>
            <div class="pt-6 border-t border-white/10 space-y-2.5">
                <button type="button" onclick="document.getElementById('mobile-drawer').classList.add('hidden'); openPwaModal();"
                        class="w-full flex items-center justify-center gap-2 bg-white/10 hover:bg-white/15 border border-white/15 text-white font-semibold py-3 rounded-xl text-sm">
                    <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    <span>Install Mobile App</span>
                </button>
                @auth
                    <a href="{{ auth()->user()->isStaffOrAdmin() ? route('admin.dashboard') : route('member.dashboard') }}"
                       class="block w-full text-center bg-gradient-to-r from-gold to-gold-dark text-white font-semibold py-3.5 rounded-xl shadow-lg">
                        Portal &rarr;
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="block w-full text-center bg-gradient-to-r from-gold to-gold-dark text-white font-semibold py-3.5 rounded-xl shadow-lg">
                        Member Login &rarr;
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        @if(session('success'))
            <div id="toast-success" class="fixed bottom-5 right-5 z-50 max-w-sm bg-[#0B1220] text-white border border-gold/40 px-4 py-3.5 rounded-xl shadow-2xl flex items-center gap-3 text-sm">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 shrink-0"></span>
                <span class="flex-1">{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="text-white/60 hover:text-white text-lg leading-none">&times;</button>
            </div>
            <script>setTimeout(() => document.getElementById('toast-success')?.remove(), 5000);</script>
        @endif
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#0B1220] text-white/80 mt-20 border-t border-gold/25">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
            <div class="sm:col-span-2">
                <div class="flex items-center gap-3.5 mb-4">
                    <img src="{{ asset('images/livingword-logo-stacked.png') }}" alt="{{ $siteSettings['ministry_name'] }}" class="h-12 w-auto rounded-xl bg-white p-1.5 shadow-sm">
                    <div>
                        <div class="font-display font-bold text-white tracking-wide">{{ $siteSettings['ministry_name'] }}</div>
                        <div class="text-xs text-gold tracking-widest uppercase">{{ $siteSettings['ministry_slogan'] }}</div>
                    </div>
                </div>
                <p class="text-sm text-white/70 max-w-md leading-relaxed mb-5">
                    {{ $siteSettings['about_vision'] }}
                </p>
                <div class="flex flex-wrap items-center gap-3 text-xs font-semibold">
                    @if(!empty($siteSettings['social_facebook']))
                        <a href="{{ $siteSettings['social_facebook'] }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-gold text-white transition">Facebook</a>
                    @endif
                    @if(!empty($siteSettings['social_youtube']))
                        <a href="{{ $siteSettings['social_youtube'] }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-gold text-white transition">YouTube</a>
                    @endif
                    @if(!empty($siteSettings['social_instagram']))
                        <a href="{{ $siteSettings['social_instagram'] }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-gold text-white transition">Instagram</a>
                    @endif
                </div>
            </div>
            <div>
                <h4 class="font-display font-bold text-white text-xs uppercase tracking-[0.2em] mb-4 text-gold">Explore</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('about') }}" class="hover:text-gold transition">Our Vision</a></li>
                    <li><a href="{{ route('programs') }}" class="hover:text-gold transition">Programs &amp; Events</a></li>
                    <li><a href="{{ route('themes') }}" class="hover:text-gold transition">Monthly Themes</a></li>
                    <li><a href="{{ route('highlights') }}" class="hover:text-gold transition">Weekly Highlights</a></li>
                    <li><a href="{{ route('sermons') }}" class="hover:text-gold transition">Sermon Library</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-display font-bold text-white text-xs uppercase tracking-[0.2em] mb-4 text-gold">Connect</h4>
                <ul class="space-y-2.5 text-sm text-white/70">
                    <li>{{ $siteSettings['contact_address'] }}</li>
                    <li>{{ $siteSettings['contact_email'] }}</li>
                    <li>{{ $siteSettings['contact_phone'] }}</li>
                    <li class="pt-1"><a href="{{ route('contact') }}" class="text-gold font-semibold hover:underline">Contact &amp; Service Times &rarr;</a></li>
                    <li class="pt-1">
                        <button type="button" onclick="openPwaModal()" class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-lg bg-white/10 hover:bg-gold text-white transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span>Install Mobile App</span>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10 py-5 px-4 text-center text-xs text-white/50">
            &copy; {{ date('Y') }} {{ $siteSettings['ministry_name'] }}. {{ $siteSettings['ministry_slogan'] }} All rights reserved.
        </div>
    </footer>

    <x-pwa-install-modal />
</body>
</html>
