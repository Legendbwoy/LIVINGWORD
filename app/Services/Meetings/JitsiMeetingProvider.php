<?php

namespace App\Services\Meetings;

use App\Models\Meeting;
use App\Models\User;
use Illuminate\Support\Str;

class JitsiMeetingProvider implements MeetingProviderInterface
{
    public function createRoomIdentifier(string $title): string
    {
        $slug = Str::slug(Str::limit($title, 30, ''));
        $entropy = Str::lower(Str::random(12));

        return "livingword-{$slug}-{$entropy}";
    }

    public function generateJoinUrl(Meeting $meeting, User $user): string
    {
        $domain = rtrim(app(\App\Services\Settings\SiteSettingsService::class)->get('jitsi_domain', config('services.jitsi.domain', 'https://meet.jit.si')), '/');

        return "{$domain}/{$meeting->provider_room_id}";
    }
}
