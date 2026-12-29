@extends('layouts.portal')
@section('title', 'Programs & Events — ' . $siteSettings['ministry_name'])
@section('header', 'Programs & Events')
@section('sidebar')
    @include('member._sidebar')
@endsection

@section('content')
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($upcoming as $program)
        <div class="bg-white rounded-2xl border border-navy/10 border-t-[3px] border-t-gold p-6 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between text-xs font-semibold uppercase text-gold-dark mb-2">
                    <span>{{ str_replace('_', ' ', $program->category) }}</span>
                    <span class="px-2 py-0.5 rounded bg-navy text-white text-[10px]">{{ strtoupper($program->event_type) }}</span>
                </div>
                <h2 class="font-display font-bold text-lg text-navy mb-2">{{ $program->title }}</h2>
                <p class="text-sm text-slate-blue/80 mb-4 line-clamp-3">{{ $program->description }}</p>
                <div class="text-xs text-slate-blue space-y-1">
                    <div><strong>Starts:</strong> {{ $program->starts_at->timezone('Africa/Accra')->format('D, M j, Y • g:i A') }}</div>
                    <div><strong>Venue:</strong> {{ $program->venue ?? 'Online' }}</div>
                </div>
            </div>
            <div class="mt-5 pt-4 border-t border-navy/10">
                @if(in_array($program->id, $myRegistrations))
                    <span class="inline-flex w-full justify-center bg-emerald-100 text-emerald-800 text-xs font-bold py-2.5 rounded-lg">Registered</span>
                @elseif($program->registration_required && auth()->user()->member)
                    <form method="POST" action="{{ route('member.programs.register', $program) }}">
                        @csrf
                        <button type="submit" class="w-full bg-gold hover:bg-gold-dark text-white text-xs font-semibold py-2.5 rounded-lg transition">Register Now</button>
                    </form>
                @else
                    <a href="{{ route('programs.show', $program->slug) }}" class="inline-flex w-full justify-center bg-navy text-white text-xs font-semibold py-2.5 rounded-lg">View Details</a>
                @endif
            </div>
        </div>
    @empty
        <div class="col-span-full bg-white p-8 rounded-2xl border border-navy/10 text-center text-slate-blue/70">No upcoming programs scheduled.</div>
    @endforelse
</div>
@endsection
