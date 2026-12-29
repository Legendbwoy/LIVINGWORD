@extends('layouts.portal')
@section('title', 'Giving & Finance — LIVINGWORD CHRISTIAN FELLOWSHIP')
@section('header', 'Giving, Double-Entry Ledger & Receipts (GHS)')
@section('sidebar')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="bg-navy text-white rounded-2xl p-6 mb-6 flex items-center justify-between border border-gold/30">
    <div>
        <div class="text-xs font-bold uppercase text-gold">Total Approved &amp; Posted Giving</div>
        <div class="font-display font-extrabold text-3xl mt-1">GHS {{ number_format($totalApprovedMinor / 100, 2) }}</div>
    </div>
    <div class="text-xs text-white/70">Dual-control approval • Balanced Double-Entry Ledger</div>
</div>

<div class="bg-white rounded-2xl border border-navy/10 p-6 shadow-sm mb-6">
    <h2 class="font-display font-bold text-lg text-navy mb-4">Record Giving / Contribution</h2>
    <form method="POST" action="{{ route('admin.finance.store') }}" class="grid sm:grid-cols-4 gap-4">
        @csrf
        <select name="member_id" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
            <option value="">Anonymous / External Donor</option>
            @foreach($members as $m)
                <option value="{{ $m->id }}">{{ $m->full_name }}</option>
            @endforeach
        </select>
        <select name="category_id" required class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
            @foreach($categories as $c)
                <option value="{{ $c->id }}">{{ $c->name }}</option>
            @endforeach
        </select>
        <select name="payment_method" required class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
            <option value="mobile_money">Mobile Money</option>
            <option value="cash">Cash</option>
            <option value="bank_transfer">Bank Transfer</option>
            <option value="paystack">Paystack</option>
        </select>
        <input type="number" step="0.01" min="0.01" name="amount_ghs" required placeholder="Amount (GHS)" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
        <button type="submit" class="bg-navy text-white text-sm font-semibold px-5 py-2.5 rounded-lg">Record Transaction</button>
    </form>
</div>

<div class="bg-white rounded-2xl border border-navy/10 overflow-x-auto shadow-sm">
    <table class="w-full text-sm text-left">
        <thead class="bg-navy text-white text-xs uppercase">
            <tr>
                <th class="px-4 py-3">Reference</th>
                <th class="px-4 py-3">Donor</th>
                <th class="px-4 py-3">Category</th>
                <th class="px-4 py-3">Amount</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Receipt / Ledger</th>
                <th class="px-4 py-3 text-right">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-navy/10">
            @foreach($payments as $p)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs">{{ $p->reference }}</td>
                    <td class="px-4 py-3">{{ $p->member?->full_name ?? $p->donor_name ?? 'Guest Donor' }}</td>
                    <td class="px-4 py-3">{{ $p->category?->name }}</td>
                    <td class="px-4 py-3 font-bold text-navy">{{ $p->amount_formatted }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded text-xs font-bold uppercase {{ $p->verification_status === 'approved' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $p->verification_status }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-xs font-mono">
                        @if($p->receipt)
                            <a href="{{ route('admin.finance.receipt', $p->receipt) }}" class="text-gold-dark font-semibold hover:underline">
                                {{ $p->receipt->receipt_number }}
                            </a>
                        @else
                            —
                        @endif
                        @if($p->journalEntry)
                            <div class="text-slate-blue/70">{{ $p->journalEntry->reference }} (Balanced)</div>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right space-x-2">
                        @if($p->verification_status !== 'approved')
                            <form method="POST" action="{{ route('admin.finance.approve', $p) }}" class="inline">
                                @csrf
                                <button type="submit" class="bg-gold hover:bg-gold-dark text-white text-xs font-semibold px-3 py-1.5 rounded-md">
                                    Approve &amp; Post
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.finance.destroy', $p) }}" class="inline" onsubmit="return confirm('Delete unapproved transaction?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-700 hover:underline">Delete</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
