@extends('layouts.portal')
@section('title', 'Programs & Gallery — LIVINGWORD CHRISTIAN FELLOWSHIP')
@section('header', 'Programs, Events & Past Program Gallery')
@section('sidebar')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="bg-white rounded-2xl border border-navy/10 p-6 shadow-sm mb-6">
    <h2 class="font-display font-bold text-lg text-navy mb-4">Create Program / Event</h2>
    <form method="POST" action="{{ route('admin.programs.store') }}" class="grid sm:grid-cols-3 gap-4">
        @csrf
        <input type="text" name="title" required placeholder="Program Title" class="sm:col-span-2 rounded-lg border border-navy/20 px-3 py-2 text-sm">
        <select name="category" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
            <option value="conference">Conference</option>
            <option value="worship">Worship Service</option>
            <option value="retreat">Retreat</option>
            <option value="outreach">Outreach</option>
            <option value="bible_study">Bible Study</option>
        </select>
        <select name="event_type" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
            <option value="physical">Physical</option>
            <option value="hybrid">Hybrid</option>
            <option value="online">Online</option>
        </select>
        <input type="text" name="venue" placeholder="Venue" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
        <input type="datetime-local" name="starts_at" required class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
        <select name="status" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
            <option value="registration_open">Registration Open</option>
            <option value="published">Published</option>
            <option value="completed">Completed</option>
            <option value="draft">Draft</option>
        </select>
        <input type="number" name="registration_capacity" placeholder="Capacity (optional)" class="rounded-lg border border-navy/20 px-3 py-2 text-sm">
        <label class="inline-flex items-center gap-2 text-xs text-slate-blue">
            <input type="checkbox" name="registration_required" value="1" class="rounded">
            <span>Require Registration</span>
        </label>
        <textarea name="description" rows="2" placeholder="Program description" class="sm:col-span-3 rounded-lg border border-navy/20 px-3 py-2 text-sm"></textarea>
        <button type="submit" class="bg-navy text-white text-sm font-semibold px-5 py-2.5 rounded-lg">Create Program</button>
    </form>
</div>

<div class="space-y-4">
    @foreach($programs as $p)
        <div class="bg-white rounded-2xl border border-navy/10 p-5 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <div class="text-xs font-bold uppercase text-gold-dark">{{ $p->category }} • {{ $p->starts_at->timezone('Africa/Accra')->format('M j, Y g:i A') }}</div>
                    <h3 class="font-display font-bold text-lg text-navy">{{ $p->title }}</h3>
                    <div class="text-xs text-slate-blue/70">{{ $p->registrations_count }} registered • {{ $p->media_count }} gallery photos • Status: <strong>{{ $p->status }}</strong></div>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <form method="POST" action="{{ route('admin.programs.destroy', $p) }}" onsubmit="return confirm('Delete this program?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-semibold text-red-700 hover:underline">Delete</button>
                    </form>
                </div>
            </div>

            <!-- Multi-Photo Drag & Drop Gallery Upload -->
            <form method="POST" action="{{ route('admin.programs.media', $p) }}" enctype="multipart/form-data"
                  class="mt-4 p-4 rounded-xl border-2 border-dashed border-navy/20 bg-offwhite/70 hover:border-gold transition dropzone-form">
                @csrf
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <label class="flex-1 cursor-pointer text-xs text-slate-blue">
                        <span class="font-bold text-navy">Drag &amp; drop multiple photos here</span> or <span class="text-gold-dark font-semibold underline">browse files</span>
                        <span class="block text-[11px] text-slate-blue/70 mt-0.5 dropzone-status">Supports multiple JPG, PNG, WebP images</span>
                        <input type="file" name="photos[]" accept="image/*" multiple class="hidden dropzone-input">
                    </label>
                    <input type="text" name="caption" placeholder="Shared caption (optional)" class="text-xs border border-navy/20 rounded-lg px-2.5 py-1.5 bg-white w-44">
                    <button type="submit" class="bg-gold hover:bg-gold-dark text-white text-xs font-semibold px-4 py-2 rounded-lg">Upload Photos</button>
                </div>
            </form>

            @if($p->media->isNotEmpty())
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach($p->media as $m)
                        <div class="relative group w-20 h-14 rounded-lg overflow-hidden border border-navy/15">
                            <img src="{{ str_starts_with($m->file_path, 'http') ? $m->file_path : asset('storage/' . $m->file_path) }}" alt="{{ $m->caption }}" class="w-full h-full object-cover">
                            <form method="POST" action="{{ route('admin.programs.media.destroy', $m) }}" class="absolute top-0.5 right-0.5">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-5 h-5 rounded-full bg-red-600 text-white text-xs leading-none flex items-center justify-center opacity-85 hover:opacity-100" title="Remove photo">&times;</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
            <details class="mt-3 pt-3 border-t border-navy/10">
                <summary class="text-xs font-semibold text-navy cursor-pointer">Edit Program</summary>
                <form method="POST" action="{{ route('admin.programs.update', $p) }}" class="grid sm:grid-cols-3 gap-3 mt-3">
                    @csrf
                    @method('PUT')
                    <input type="text" name="title" value="{{ $p->title }}" required class="rounded border border-navy/20 px-2 py-1.5 text-xs">
                    <input type="text" name="category" value="{{ $p->category }}" required class="rounded border border-navy/20 px-2 py-1.5 text-xs">
                    <select name="event_type" class="rounded border border-navy/20 px-2 py-1.5 text-xs">
                        @foreach(['physical', 'hybrid', 'online'] as $et)
                            <option value="{{ $et }}" @selected($p->event_type === $et)>{{ ucfirst($et) }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="venue" value="{{ $p->venue }}" placeholder="Venue" class="rounded border border-navy/20 px-2 py-1.5 text-xs">
                    <input type="datetime-local" name="starts_at" value="{{ $p->starts_at->format('Y-m-d\TH:i') }}" required class="rounded border border-navy/20 px-2 py-1.5 text-xs">
                    <select name="status" class="rounded border border-navy/20 px-2 py-1.5 text-xs">
                        @foreach(['draft', 'published', 'registration_open', 'completed', 'archived', 'cancelled'] as $st)
                            <option value="{{ $st }}" @selected($p->status === $st)>{{ ucfirst(str_replace('_', ' ', $st)) }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="bg-navy text-white text-xs font-semibold px-4 py-1.5 rounded w-fit">Update Program</button>
                </form>
            </details>

            <details class="mt-2 pt-2 border-t border-navy/10">
                <summary class="text-xs font-semibold text-gold-dark cursor-pointer">Send Email / SMS Notification Draft</summary>
                @php
                    $pVars = [
                        '{title}' => $p->title,
                        '{date}' => $p->starts_at->timezone('Africa/Accra')->format('D, M j, Y g:i A'),
                        '{venue}' => $p->venue ?? 'Online',
                    ];
                @endphp
                <form method="POST" action="{{ route('admin.programs.notify', $p) }}" class="grid gap-3 mt-3 bg-offwhite/70 p-4 rounded-xl border border-navy/10">
                    @csrf
                    <div class="flex flex-wrap items-center gap-3">
                        <label class="text-xs font-semibold text-navy">Channel:</label>
                        <select name="channel" class="px-3 py-1.5 text-xs">
                            <option value="both">Email &amp; SMS</option>
                            <option value="email">Email Only</option>
                            <option value="sms">SMS Only</option>
                        </select>
                    </div>
                    <input type="text" name="email_subject" value="{{ strtr($siteSettings['tpl_event_email_subject'], $pVars) }}" placeholder="Email Subject" class="px-3 py-2 text-xs">
                    <textarea name="email_body" rows="3" placeholder="Email Message" class="px-3 py-2 text-xs">{{ strtr($siteSettings['tpl_event_email_body'], $pVars) }}</textarea>
                    <textarea name="sms_body" rows="2" placeholder="SMS Message" class="px-3 py-2 text-xs">{{ strtr($siteSettings['tpl_event_sms_body'], $pVars) }}</textarea>
                    <button type="submit" class="inline-flex items-center gap-1.5 bg-gold hover:bg-gold-dark text-white text-xs font-semibold px-4 py-2 rounded-lg w-fit">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        <span>Send Notification</span>
                    </button>
                </form>
            </details>
        </div>
    @endforeach
</div>
<script>
document.querySelectorAll('.dropzone-form').forEach(form => {
    const input = form.querySelector('.dropzone-input');
    const status = form.querySelector('.dropzone-status');
    input.addEventListener('change', () => {
        status.textContent = input.files.length ? `${input.files.length} file(s) selected for upload` : 'Supports multiple JPG, PNG, WebP images';
    });
    form.addEventListener('dragover', e => { e.preventDefault(); form.classList.add('border-gold', 'bg-gold/5'); });
    form.addEventListener('dragleave', () => form.classList.remove('border-gold', 'bg-gold/5'));
    form.addEventListener('drop', e => {
        e.preventDefault();
        form.classList.remove('border-gold', 'bg-gold/5');
        if (e.dataTransfer.files.length) {
            input.files = e.dataTransfer.files;
            status.textContent = `${input.files.length} file(s) ready to upload`;
        }
    });
});
</script>
@endsection
