@php
    $links = [
        ['route' => 'admin.dashboard', 'label' => 'Overview & Analytics'],
        ['route' => 'admin.members', 'label' => 'Members & Invitations'],
        ['route' => 'admin.members.import', 'label' => 'Bulk CSV Import'],
        ['route' => 'admin.departments', 'label' => 'Departments & Leaders'],
        ['route' => 'admin.themes', 'label' => 'Monthly Themes'],
        ['route' => 'admin.highlights', 'label' => 'Weekly Highlights'],
        ['route' => 'admin.programs', 'label' => 'Programs & Gallery'],
        ['route' => 'admin.attendance', 'label' => 'Attendance'],
        ['route' => 'admin.sermons', 'label' => 'Sermon Library'],
        ['route' => 'admin.meetings', 'label' => 'Online Meetings (Jitsi)'],
        ['route' => 'admin.prayer', 'label' => 'Prayer Requests'],
        ['route' => 'admin.finance', 'label' => 'Giving & Finance'],
        ['route' => 'admin.announcements', 'label' => 'Announcements'],
        ['route' => 'admin.settings', 'label' => 'System Settings'],
    ];
@endphp

@foreach($links as $item)
    <a href="{{ route($item['route']) }}"
       class="block px-3 py-2 rounded-lg transition {{ request()->routeIs($item['route']) ? 'bg-gold text-white font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
        {{ $item['label'] }}
    </a>
@endforeach
