@extends('layouts.portal')
@section('title', 'My Giving & Receipts — LIVINGWORD CHRISTIAN FELLOWSHIP')
@section('header', 'My Giving History')
@section('sidebar')
    @include('member._sidebar')
@endsection

@section('content')
<div class="bg-white rounded-2xl border border-navy/10 overflow-hidden shadow-sm">
    <table class="w-full text-sm text-left">
        <thead class="bg-navy text-white text-xs uppercase">
            <tr>
                <th class="px-5 py-3.5">Date</th>
                <th class="px-5 py-3.5">Category</th>
                <th class="px-5 py-3.5">Method</th>
                <th class="px-5 py-3.5">Amount</th>
                <th class="px-5 py-3.5">Status</th>
                <th class="px-5 py-3.5">Receipt</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-navy/10">
            @forelse($payments as $p)
                <tr>
                    <td class="px-5 py-3.5">{{ optional($p->received_at)->format('M j, Y') }}</td>
                    <td class="px-5 py-3.5 font-medium">{{ $p->category?->name }}</td>
                    <td class="px-5 py-3.5 uppercase text-xs">{{ str_replace('_', ' ', $p->payment_method) }}</td>
                    <td class="px-5 py-3.5 font-bold text-navy">{{ $p->amount_formatted }}</td>
                    <td class="px-5 py-3.5"><span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-xs uppercase">{{ $p->verification_status }}</span></td>
                    <td class="px-5 py-3.5 font-mono text-xs">
                        @if($p->receipt)
                            <a href="{{ route('member.receipt', $p->receipt) }}" class="text-gold-dark font-semibold hover:underline">
                                {{ $p->receipt->receipt_number }} &rarr;
                            </a>
                        @else
                            Pending
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-5 py-8 text-center text-slate-blue/70">No giving records found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
