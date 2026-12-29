<!-- PWA Install Modal & Mobile Guide -->
<div id="pwa-install-modal" class="hidden fixed inset-0 z-50 bg-black/70 backdrop-blur-xs flex items-end sm:items-center justify-center p-0 sm:p-4" onclick="if(event.target===this)closePwaModal()">
    <div class="bg-white w-full sm:max-w-lg rounded-t-3xl sm:rounded-2xl shadow-2xl border border-navy/10 overflow-hidden animate-in">
        <!-- Modal Header -->
        <div class="bg-[#0B1220] text-white px-6 py-5 flex items-center justify-between gap-4 border-b border-gold/25">
            <div class="flex items-center gap-3.5">
                <img src="{{ asset('images/pwa-icon-192.png') }}" alt="LivingWord App Icon" class="w-12 h-12 rounded-xl bg-white p-1 shadow-sm shrink-0">
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-[0.2em] text-gold">Install Mobile App</div>
                    <h3 class="font-display font-extrabold text-base sm:text-lg leading-tight">{{ $siteSettings['ministry_short_name'] ?? 'LIVINGWORD' }} App</h3>
                    <div class="text-xs text-white/70">{{ $siteSettings['ministry_slogan'] ?? 'Until Men Become!' }}</div>
                </div>
            </div>
            <button type="button" onclick="closePwaModal()" class="text-white/60 hover:text-white text-2xl leading-none px-1" aria-label="Close">&times;</button>
        </div>

        <div class="p-6 space-y-5 max-h-[80vh] overflow-y-auto">
            <!-- Native One-Click Install CTA (Shown when browser supports beforeinstallprompt) -->
            <div id="pwa-native-install-box" class="hidden rounded-xl bg-gold/10 border border-gold/30 p-4 flex items-center justify-between gap-4">
                <div>
                    <div class="text-xs font-bold text-navy uppercase">Ready for Instant Install</div>
                    <div class="text-xs text-slate-blue/80 mt-0.5">Add directly to your home screen with one tap.</div>
                </div>
                <button type="button" id="pwa-native-install-btn" class="inline-flex items-center gap-2 bg-gradient-to-r from-gold to-gold-dark text-white text-xs font-bold px-4 py-2.5 rounded-lg shadow-sm shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span>Install Now</span>
                </button>
            </div>

            <!-- OS Guide Tabs -->
            <div>
                <div class="flex gap-2 border-b border-navy/10 pb-3 mb-4">
                    <button type="button" onclick="switchPwaTab('android')" id="pwa-tab-android" class="pwa-tab-btn px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-navy text-white transition">Android (Chrome)</button>
                    <button type="button" onclick="switchPwaTab('ios')" id="pwa-tab-ios" class="pwa-tab-btn px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-offwhite text-slate-blue hover:bg-navy/10 transition">iPhone / iPad (Safari)</button>
                    <button type="button" onclick="switchPwaTab('desktop')" id="pwa-tab-desktop" class="pwa-tab-btn px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-offwhite text-slate-blue hover:bg-navy/10 transition">Desktop</button>
                </div>

                <!-- Android Instructions -->
                <div id="pwa-panel-android" class="pwa-panel space-y-3 text-sm">
                    <div class="flex items-start gap-3 p-3 rounded-xl bg-offwhite border border-navy/10">
                        <span class="w-6 h-6 rounded-full bg-gold text-white font-bold text-xs flex items-center justify-center shrink-0">1</span>
                        <div><strong>Open Menu:</strong> Tap the <strong>⋮</strong> (three dots) in the top-right corner of Chrome.</div>
                    </div>
                    <div class="flex items-start gap-3 p-3 rounded-xl bg-offwhite border border-navy/10">
                        <span class="w-6 h-6 rounded-full bg-gold text-white font-bold text-xs flex items-center justify-center shrink-0">2</span>
                        <div><strong>Install App:</strong> Tap <strong>"Add to Home screen"</strong> or <strong>"Install app"</strong>.</div>
                    </div>
                    <div class="flex items-start gap-3 p-3 rounded-xl bg-offwhite border border-navy/10">
                        <span class="w-6 h-6 rounded-full bg-gold text-white font-bold text-xs flex items-center justify-center shrink-0">3</span>
                        <div><strong>Confirm:</strong> Tap <strong>Install</strong> — the LivingWord icon will appear on your home screen.</div>
                    </div>
                </div>

                <!-- iOS Instructions -->
                <div id="pwa-panel-ios" class="pwa-panel hidden space-y-3 text-sm">
                    <div class="flex items-start gap-3 p-3 rounded-xl bg-offwhite border border-navy/10">
                        <span class="w-6 h-6 rounded-full bg-gold text-white font-bold text-xs flex items-center justify-center shrink-0">1</span>
                        <div><strong>Open Share Menu:</strong> In <strong>Safari</strong>, tap the <strong>Share</strong> button (square with upward arrow) at the bottom of your screen.</div>
                    </div>
                    <div class="flex items-start gap-3 p-3 rounded-xl bg-offwhite border border-navy/10">
                        <span class="w-6 h-6 rounded-full bg-gold text-white font-bold text-xs flex items-center justify-center shrink-0">2</span>
                        <div><strong>Add to Home Screen:</strong> Scroll down and tap <strong>"Add to Home Screen"</strong>.</div>
                    </div>
                    <div class="flex items-start gap-3 p-3 rounded-xl bg-offwhite border border-navy/10">
                        <span class="w-6 h-6 rounded-full bg-gold text-white font-bold text-xs flex items-center justify-center shrink-0">3</span>
                        <div><strong>Confirm:</strong> Tap <strong>Add</strong> in the top-right corner to launch LivingWord like a native app.</div>
                    </div>
                </div>

                <!-- Desktop Instructions -->
                <div id="pwa-panel-desktop" class="pwa-panel hidden space-y-3 text-sm">
                    <div class="flex items-start gap-3 p-3 rounded-xl bg-offwhite border border-navy/10">
                        <span class="w-6 h-6 rounded-full bg-gold text-white font-bold text-xs flex items-center justify-center shrink-0">1</span>
                        <div><strong>Look at the Address Bar:</strong> In Chrome or Edge, click the <strong>Install icon</strong> on the right side of the URL bar.</div>
                    </div>
                    <div class="flex items-start gap-3 p-3 rounded-xl bg-offwhite border border-navy/10">
                        <span class="w-6 h-6 rounded-full bg-gold text-white font-bold text-xs flex items-center justify-center shrink-0">2</span>
                        <div><strong>Confirm:</strong> Click <strong>Install</strong> to open LivingWord in its own standalone app window.</div>
                    </div>
                </div>
            </div>

            <div class="pt-2 flex items-center justify-between text-xs text-slate-blue/70">
                <span>Works offline-ready for quick access</span>
                <button type="button" onclick="closePwaModal()" class="font-semibold text-navy hover:underline">Got it</button>
            </div>
        </div>
    </div>
</div>

<!-- Subtle Floating Install App Banner (Only when not already installed) -->
<div id="pwa-floating-pill" class="hidden fixed bottom-5 left-5 z-40 bg-[#0B1220] text-white border border-gold/40 rounded-full pl-2 pr-3 py-1.5 shadow-xl flex items-center gap-2.5 text-xs">
    <img src="{{ asset('images/pwa-icon-192.png') }}" alt="App" class="w-7 h-7 rounded-full bg-white p-0.5">
    <button type="button" onclick="openPwaModal()" class="font-semibold hover:text-gold transition">Install Mobile App</button>
    <button type="button" onclick="dismissPwaPill()" class="text-white/50 hover:text-white text-base leading-none pl-1" aria-label="Dismiss">&times;</button>
</div>

<script>
(function () {
    let deferredPrompt = null;

    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('{{ asset('sw.js') }}').catch(() => {});
        });
    }

    const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
    const isIos = /iphone|ipad|ipod/i.test(navigator.userAgent);

    if (!isStandalone && !localStorage.getItem('lw_pwa_dismissed')) {
        setTimeout(() => {
            document.getElementById('pwa-floating-pill')?.classList.remove('hidden');
        }, 2500);
    }

    if (isIos) {
        switchPwaTab('ios');
    }

    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        deferredPrompt = e;
        document.getElementById('pwa-native-install-box')?.classList.remove('hidden');
    });

    document.getElementById('pwa-native-install-btn')?.addEventListener('click', async () => {
        if (!deferredPrompt) return;
        deferredPrompt.prompt();
        await deferredPrompt.userChoice;
        deferredPrompt = null;
        document.getElementById('pwa-native-install-box')?.classList.add('hidden');
        closePwaModal();
    });

    window.openPwaModal = function () {
        document.getElementById('pwa-install-modal')?.classList.remove('hidden');
    };
    window.closePwaModal = function () {
        document.getElementById('pwa-install-modal')?.classList.add('hidden');
    };
    window.dismissPwaPill = function () {
        localStorage.setItem('lw_pwa_dismissed', '1');
        document.getElementById('pwa-floating-pill')?.classList.add('hidden');
    };
    window.switchPwaTab = function (tab) {
        document.querySelectorAll('.pwa-panel').forEach(p => p.classList.add('hidden'));
        document.querySelectorAll('.pwa-tab-btn').forEach(b => {
            b.classList.remove('bg-navy', 'text-white');
            b.classList.add('bg-offwhite', 'text-slate-blue');
        });
        document.getElementById('pwa-panel-' + tab)?.classList.remove('hidden');
        const activeBtn = document.getElementById('pwa-tab-' + tab);
        if (activeBtn) {
            activeBtn.classList.add('bg-navy', 'text-white');
            activeBtn.classList.remove('bg-offwhite', 'text-slate-blue');
        }
    };
})();
</script>
