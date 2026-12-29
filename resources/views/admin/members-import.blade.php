@extends('layouts.portal')
@section('title', 'Bulk Member Import — LIVINGWORD CHRISTIAN FELLOWSHIP')
@section('header', 'Bulk Member CSV Import')
@section('sidebar')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="bg-white rounded-2xl border border-navy/10 p-6 shadow-sm mb-6">
    <h2 class="font-display font-bold text-lg text-navy mb-2">Upload Existing Member Register (CSV)</h2>
    <p class="text-xs text-slate-blue/80 mb-4">
        Required columns: <code>first_name, last_name, phone</code>. Optional: <code>member_number, middle_name, gender, date_of_birth, email, address, date_joined, department</code>. Duplicates are detected automatically before commit.
    </p>
    <form method="POST" action="{{ route('admin.members.import.preview') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <label class="flex flex-wrap items-center justify-between gap-4 p-5 rounded-xl border-2 border-dashed border-navy/20 bg-offwhite/60 hover:border-gold hover:bg-gold/5 transition cursor-pointer">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-white border border-navy/10 flex items-center justify-center text-gold-dark shrink-0 shadow-xs">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div>
                    <div class="text-sm font-bold text-navy">Click to select CSV / TXT member register</div>
                    <div id="csv-file-name" class="text-xs text-slate-blue/70 mt-0.5">UTF-8 CSV up to 5MB</div>
                </div>
            </div>
            <input type="file" name="csv_file" accept=".csv,.txt" required class="hidden" onchange="document.getElementById('csv-file-name').textContent = this.files[0]?.name || 'UTF-8 CSV up to 5MB'">
            <span class="px-4 py-2 rounded-lg bg-white border border-navy/15 text-xs font-semibold text-navy shadow-xs">Browse CSV</span>
        </label>
        <button type="submit" class="inline-flex items-center gap-2 bg-navy hover:bg-slate-blue text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition">
            <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
            <span>Preview &amp; Validate</span>
        </button>
    </form>
</div>

@if($preview)
    <div class="bg-white rounded-2xl border border-navy/10 p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
            <div class="flex gap-4 text-xs font-bold uppercase">
                <span>Total: {{ $preview['summary']['total'] }}</span>
                <span class="text-emerald-700">Valid: {{ $preview['summary']['valid'] }}</span>
                <span class="text-amber-700">Duplicates: {{ $preview['summary']['duplicate'] }}</span>
                <span class="text-red-700">Invalid: {{ $preview['summary']['invalid'] }}</span>
            </div>
            @if($preview['summary']['valid'] > 0)
                <form method="POST" action="{{ route('admin.members.import.commit') }}">
                    @csrf
                    <button type="submit" class="bg-gold hover:bg-gold-dark text-white text-sm font-semibold px-5 py-2 rounded-lg">
                        Commit {{ $preview['summary']['valid'] }} Valid Record(s)
                    </button>
                </form>
            @endif
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-offwhite text-navy uppercase">
                    <tr>
                        <th class="px-3 py-2">Name</th>
                        <th class="px-3 py-2">Phone</th>
                        <th class="px-3 py-2">Email</th>
                        <th class="px-3 py-2">Status</th>
                        <th class="px-3 py-2">Notes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-navy/10">
                    @foreach($preview['rows'] as $row)
                        <tr>
                            <td class="px-3 py-2 font-semibold">{{ $row['first_name'] }} {{ $row['last_name'] }}</td>
                            <td class="px-3 py-2">{{ $row['phone'] }}</td>
                            <td class="px-3 py-2">{{ $row['email'] }}</td>
                            <td class="px-3 py-2 uppercase font-bold">{{ $row['import_status'] }}</td>
                            <td class="px-3 py-2 text-red-700">{{ implode('; ', $row['errors']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
