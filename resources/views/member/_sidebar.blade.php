@php
    $links = [
        ['route' => 'member.dashboard', 'label' => 'Dashboard'],
        ['route' => 'member.profile', 'label' => 'My Profile'],
        ['route' => 'member.highlights', 'label' => 'Weekly Highlights'],
        ['route' => 'member.programs', 'label' => 'Programs & Events'],
        ['route' => 'member.sermons', 'label' => 'Sermon Library'],
        ['route' => 'member.meetings', 'label' => 'Online Meetings (Jitsi)'],
        ['route' => 'member.community', 'label' => 'Community Chat'],
        ['route' => 'member.prayer', 'label' => 'Prayer Requests'],
        ['route' => 'member.giving', 'label' => 'My Giving & Receipts'],
        ['route' => 'member.attendance', 'label' => 'My Attendance'],
    ];
@endphp

@foreach($links as $item)
    <a href="{{ route($item['route']) }}"
       class="block px-3 py-2 rounded-lg transition {{ request()->routeIs($item['route'] . '*') ? 'bg-gold text-white font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
        {{ $item['label'] }}
    </a>
@endforeach
