<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Official Receipt {{ $receipt->receipt_number }} — {{ $siteSettings['ministry_name'] }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; }
        }
    </style>
</head>
<body class="bg-offwhite text-navy antialiased p-6 sm:p-10">
    <div class="max-w-2xl mx-auto">
        <div class="no-print flex justify-between items-center mb-6">
            <a href="{{ url()->previous() }}" class="text-sm font-semibold text-navy hover:text-gold">&larr; Back</a>
            <button type="button" onclick="window.print()" class="bg-navy hover:bg-slate-blue text-white text-sm font-semibold px-5 py-2.5 rounded-lg shadow-sm">
                Print / Save as PDF
            </button>
        </div>

        <div class="bg-white rounded-2xl border border-navy/15 p-8 sm:p-10 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-4 pb-6 border-b border-navy/10">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('storage/site-branding/livingword-logo-stacked.png') }}" alt="{{ $siteSettings['ministry_name'] }}" class="h-16 w-auto object-contain">
                    <div>
                        <div class="font-display font-extrabold text-lg text-navy">{{ $siteSettings['ministry_name'] }}</div>
                        <div class="text-xs text-gold-dark uppercase tracking-widest">{{ $siteSettings['ministry_slogan'] }}</div>
                        <div class="text-xs text-slate-blue/70 mt-0.5">{{ $siteSettings['contact_address'] }}</div>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-xs font-bold uppercase tracking-widest text-gold-dark">Official Giving Receipt</div>
                    <div class="font-mono font-bold text-base text-navy mt-1">{{ $receipt->receipt_number }}</div>
                    <div class="text-xs text-slate-blue/70">Issued {{ $receipt->issued_at->timezone('Africa/Accra')->format('M j, Y') }}</div>
                </div>
            </div>

            <div class="py-6 space-y-4 text-sm">
                <div class="flex justify-between py-2 border-b border-navy/10">
                    <span class="text-slate-blue/75">Received From</span>
                    <span class="font-bold text-navy">{{ $receipt->issued_to }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-navy/10">
                    <span class="text-slate-blue/75">Category</span>
                    <span class="font-semibold text-navy">{{ $payment->category?->name }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-navy/10">
                    <span class="text-slate-blue/75">Payment Method</span>
                    <span class="uppercase font-medium">{{ str_replace('_', ' ', $payment->payment_method) }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-navy/10">
                    <span class="text-slate-blue/75">Transaction Reference</span>
                    <span class="font-mono text-xs">{{ $payment->reference }}</span>
                </div>
                <div class="flex justify-between py-4 bg-offwhite px-4 rounded-xl border border-navy/10 items-center">
                    <span class="font-bold text-navy uppercase text-xs tracking-wider">Amount Received</span>
                    <span class="font-display font-extrabold text-2xl text-navy">{{ $payment->amount_formatted }}</span>
                </div>
            </div>

            <div class="pt-4 border-t border-navy/10 text-xs text-slate-blue/70 text-center">
                Thank you for your faithful partnership in advancing the Gospel.
            </div>
        </div>
    </div>
</body>
</html>
