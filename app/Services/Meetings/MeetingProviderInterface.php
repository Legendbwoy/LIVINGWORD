<?php

namespace App\Services\Meetings;

use App\Models\Meeting;
use App\Models\User;

interface MeetingProviderInterface
{
    public function createRoomIdentifier(string $title): string;

    public function generateJoinUrl(Meeting $meeting, User $user): string;
}
