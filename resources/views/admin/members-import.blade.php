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
    <form method="POST" action="{{ route('admin.members.import.preview') }}" enctype="multipart/form-data" class="flex flex-wrap items-center gap-4">
        @csrf
        <input type="file" name="csv_file" accept=".csv,.txt" required class="text-sm border border-navy/20 rounded-lg p-2 bg-offwhite">
        <button type="submit" class="bg-navy text-white text-sm font-semibold px-5 py-2.5 rounded-lg">Preview &amp; Validate</button>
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
