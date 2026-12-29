@extends('layouts.portal')
@section('title', 'Community Chat — LIVINGWORD CHRISTIAN FELLOWSHIP')
@section('header', 'Members Community & Chat')
@section('sidebar')
    @include('member._sidebar')
@endsection

@section('content')
<div class="grid lg:grid-cols-12 gap-6 min-h-[580px]">
    <!-- Conversations List -->
    <div class="lg:col-span-4 bg-white rounded-2xl border border-navy/10 p-4 flex flex-col justify-between shadow-sm">
        <div>
            <h3 class="font-display font-bold text-sm uppercase tracking-wider text-navy mb-3 px-2">Fellowship Channels</h3>
            <div class="space-y-1">
                @foreach($conversations as $conv)
                    <a href="{{ route('member.community', $conv) }}"
                       class="block px-3 py-2.5 rounded-xl text-sm transition {{ $conversation && $conversation->id === $conv->id ? 'bg-navy text-white font-semibold' : 'hover:bg-offwhite text-navy' }}">
                        <div class="flex items-center justify-between">
                            <span>{{ $conv->title ?? 'Conversation' }}</span>
                            <span class="text-[10px] uppercase px-1.5 py-0.5 rounded {{ $conversation && $conversation->id === $conv->id ? 'bg-gold text-white' : 'bg-navy/10 text-navy' }}">{{ $conv->type }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        @if(auth()->user()->member && $membersList->isNotEmpty())
            <form method="POST" action="{{ route('member.community.direct') }}" class="mt-6 pt-4 border-t border-navy/10 space-y-2">
                @csrf
                <label class="block text-xs font-bold uppercase text-slate-blue">Direct Message a Member</label>
                <div class="flex gap-2">
                    <select name="recipient_member_id" class="flex-1 rounded-lg border border-navy/20 text-xs px-2.5 py-2">
                        @foreach($membersList as $m)
                            <option value="{{ $m->id }}">{{ $m->full_name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="bg-gold text-white text-xs font-semibold px-3 py-2 rounded-lg">Chat</button>
                </div>
            </form>
        @endif
    </div>

    <!-- Active Message Feed -->
    <div class="lg:col-span-8 bg-white rounded-2xl border border-navy/10 flex flex-col shadow-sm overflow-hidden">
        @if($conversation)
            <div class="px-6 py-4 border-b border-navy/10 bg-offwhite flex items-center justify-between">
                <div>
                    <h2 class="font-display font-bold text-lg text-navy">{{ $conversation->title }}</h2>
                    <div class="text-xs text-slate-blue/70 uppercase">{{ $conversation->type }} Channel</div>
                </div>
            </div>

            <div id="chat-messages-feed" class="flex-1 p-6 space-y-4 overflow-y-auto max-h-[420px]">
                @forelse($messages as $msg)
                    <div class="flex flex-col {{ $msg->sender_user_id === auth()->id() ? 'items-end' : 'items-start' }}">
                        <div class="text-[11px] text-slate-blue/70 mb-1">
                            <strong>{{ $msg->sender->name }}</strong> • {{ $msg->created_at->timezone('Africa/Accra')->format('M j, g:i A') }}
                        </div>
                        <div class="max-w-lg rounded-2xl px-4 py-2.5 text-sm {{ $msg->sender_user_id === auth()->id() ? 'bg-navy text-white' : ($msg->message_type === 'announcement' ? 'bg-gold/15 border border-gold/40 text-navy' : 'bg-offwhite text-navy') }}">
                            {{ $msg->body }}
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-blue/60 text-center py-10">No messages yet. Start the fellowship!</p>
                @endforelse
            </div>

            <form method="POST" action="{{ route('member.community.send', $conversation) }}" class="p-4 border-t border-navy/10 bg-offwhite flex gap-3">
                @csrf
                <input type="text" name="body" required placeholder="Write a message to {{ $conversation->title }}..."
                       class="flex-1 rounded-xl border border-navy/20 bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-gold">
                <button type="submit" class="inline-flex items-center gap-1.5 bg-gold hover:bg-gold-dark text-white font-semibold px-5 py-2.5 rounded-xl text-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    <span>Send</span>
                </button>
            </form>
            <script>
                (function () {
                    const feed = document.getElementById('chat-messages-feed');
                    if (feed) feed.scrollTop = feed.scrollHeight;
                    setInterval(async () => {
                        try {
                            const res = await fetch('{{ route('member.community.messages', $conversation) }}', { headers: { 'Accept': 'application/json' } });
                            if (!res.ok) return;
                            const data = await res.json();
                            if (!data.messages || data.messages.length === 0) return;
                            const atBottom = feed.scrollHeight - feed.scrollTop - feed.clientHeight < 60;
                            feed.innerHTML = data.messages.map(m => {
                                const align = m.is_mine ? 'items-end' : 'items-start';
                                const bubble = m.is_mine ? 'bg-navy text-white' : (m.message_type === 'announcement' ? 'bg-gold/15 border border-gold/40 text-navy' : 'bg-offwhite text-navy');
                                const div = document.createElement('div');
                                div.textContent = m.body;
                                return `<div class="flex flex-col ${align}"><div class="text-[11px] text-slate-blue/70 mb-1"><strong>${m.sender_name}</strong> • ${m.time}</div><div class="max-w-lg rounded-2xl px-4 py-2.5 text-sm ${bubble}">${div.innerHTML}</div></div>`;
                            }).join('');
                            if (atBottom) feed.scrollTop = feed.scrollHeight;
                        } catch (e) {}
                    }, 4000);
                })();
            </script>
        @else
            <div class="p-10 text-center text-slate-blue/70">Select a conversation to begin chatting.</div>
        @endif
    </div>
</div>
@endsection
