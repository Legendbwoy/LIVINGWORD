<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="{{ $siteSettings['primary_color'] }}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/pwa-icon-192.png') }}">
    <title>@yield('title', 'Portal — LIVINGWORD CHRISTIAN FELLOWSHIP')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,500;1,400&family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --color-navy: {{ $siteSettings['primary_color'] }};
            --color-gold: {{ $siteSettings['accent_color'] }};
        }
    </style>
</head>
<body class="bg-offwhite text-navy antialiased min-h-screen flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-[#0B1220] text-white shrink-0 hidden md:flex flex-col border-r border-gold/20">
        <div class="p-4 border-b border-white/10">
            <a href="{{ route('home') }}" class="flex items-center justify-center bg-white rounded-xl px-3 py-2.5 shadow-sm">
                @if(!empty($siteSettings['logo_path']))
                    <img src="{{ str_starts_with($siteSettings['logo_path'], 'images/') ? asset($siteSettings['logo_path']) : asset('storage/' . $siteSettings['logo_path']) }}" alt="{{ $siteSettings['ministry_name'] }}" class="h-14 w-auto object-contain">
                @else
                    <div class="w-9 h-9 rounded-lg bg-navy flex items-center justify-center text-gold font-display font-extrabold">LW</div>
                    <div>
                        <div class="font-display font-bold text-sm text-navy tracking-wide">{{ $siteSettings['ministry_short_name'] }}</div>
                        <div class="text-[10px] text-gold-dark uppercase tracking-widest">{{ $siteSettings['ministry_slogan'] }}</div>
                    </div>
                @endif
            </a>
        </div>

        <nav class="flex-1 p-4 space-y-1 text-sm overflow-y-auto">
            @yield('sidebar')
        </nav>

        <div class="p-4 border-t border-white/10 text-xs">
            <div class="font-semibold text-white truncate">{{ auth()->user()->name }}</div>
            <div class="text-white/60 truncate mb-3">{{ auth()->user()->roles->pluck('name')->join(', ') }}</div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left text-gold hover:underline font-medium">Sign Out &rarr;</button>
            </form>
        </div>
    </aside>

    <!-- Mobile Portal Drawer -->
    <div id="portal-mobile-drawer" class="hidden md:hidden fixed inset-0 z-50 flex">
        <div class="fixed inset-0 bg-black/60" onclick="document.getElementById('portal-mobile-drawer').classList.add('hidden')"></div>
        <aside class="relative w-72 max-w-[85vw] bg-navy text-white flex flex-col border-r border-gold/20 z-10">
            <div class="p-4 border-b border-white/10 flex items-center justify-between gap-2">
                <a href="{{ route('home') }}" class="flex items-center gap-2 bg-white rounded-lg px-3 py-1.5">
                    @if(!empty($siteSettings['logo_path']))
                        <img src="{{ str_starts_with($siteSettings['logo_path'], 'images/') ? asset($siteSettings['logo_path']) : asset('storage/' . $siteSettings['logo_path']) }}" alt="{{ $siteSettings['ministry_name'] }}" class="h-11 w-auto object-contain">
                    @else
                        <span class="font-display font-bold text-xs text-navy">{{ $siteSettings['ministry_short_name'] }}</span>
                    @endif
                </a>
                <button type="button" onclick="document.getElementById('portal-mobile-drawer').classList.add('hidden')" class="text-white/70 hover:text-white text-2xl leading-none px-1">&times;</button>
            </div>
            <nav class="flex-1 p-4 space-y-1 text-sm overflow-y-auto">
                @yield('sidebar')
            </nav>
            <div class="p-4 border-t border-white/10 text-xs">
                <div class="font-semibold text-white truncate">{{ auth()->user()->name }}</div>
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="text-gold hover:underline font-medium">Sign Out &rarr;</button>
                </form>
            </div>
        </aside>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-navy/10 h-16 px-4 sm:px-6 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="document.getElementById('portal-mobile-drawer').classList.remove('hidden')" class="md:hidden p-2 rounded-lg border border-navy/15 text-navy shrink-0" aria-label="Open navigation">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="font-display font-bold text-navy text-base sm:text-lg truncate">@yield('header', 'Ministry Portal')</div>
            </div>
            <div class="flex items-center gap-3 text-sm">
                <button type="button" onclick="openPwaModal()" class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-lg border border-navy/15 text-navy hover:border-gold transition">
                    <svg class="w-3.5 h-3.5 text-gold-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span>Install App</span>
                </button>
                <a href="{{ route('home') }}" class="text-slate-blue hover:text-gold transition">Public Site</a>
                @if(auth()->user()->isStaffOrAdmin())
                    <span class="text-xs font-semibold px-3 py-1.5 rounded bg-navy text-gold">Admin Console</span>
                @else
                    <span class="text-xs font-semibold px-3 py-1.5 rounded bg-gold/15 text-gold-dark">Member Portal</span>
                @endif
            </div>
        </header>

        <main class="flex-1 p-6 lg:p-8 max-w-7xl w-full mx-auto">
            @if(session('success'))
                <div id="portal-toast-success" class="fixed bottom-5 right-5 z-50 max-w-sm bg-[#0B1220] text-white border border-gold/40 px-4 py-3.5 rounded-xl shadow-2xl flex items-center gap-3 text-sm">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 shrink-0"></span>
                    <span class="flex-1">{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-white/60 hover:text-white text-lg leading-none">&times;</button>
                </div>
                <script>setTimeout(() => document.getElementById('portal-toast-success')?.remove(), 5000);</script>
            @endif
            @if($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <x-pwa-install-modal />
</body>
</html>
