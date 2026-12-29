<?php

namespace App\Services\Membership;

use App\Models\AuditLog;
use App\Models\Invitation;
use App\Models\Member;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class InvitationService
{
    /**
     * Create a 72-hour one-time invitation and return the plain token alongside the Invitation model.
     *
     * @return array{invitation: Invitation, plain_token: string}
     */
    public function createForMember(Member $member, ?int $createdBy = null): array
    {
        // Revoke any previous pending invitations for this member
        Invitation::where('member_id', $member->id)
            ->whereNull('accepted_at')
            ->whereNull('revoked_at')
            ->update(['revoked_at' => now()]);

        $plainToken = Str::random(48);

        $invitation = Invitation::create([
            'member_id' => $member->id,
            'token_hash' => hash('sha256', $plainToken),
            'expires_at' => now()->addHours(72),
            'created_by' => $createdBy ?? auth()->id(),
        ]);

        AuditLog::record('invitation.created', $invitation, ['member_id' => $member->id]);

        return ['invitation' => $invitation, 'plain_token' => $plainToken];
    }

    public function findValidByToken(string $plainToken): ?Invitation
    {
        $hash = hash('sha256', $plainToken);

        $invitation = Invitation::with('member')->where('token_hash', $hash)->first();

        if (!$invitation || !$invitation->isValid()) {
            return null;
        }

        return $invitation;
    }

    public function activate(Invitation $invitation, string $password): User
    {
        return DB::transaction(function () use ($invitation, $password) {
            $member = $invitation->member;

            $user = User::create([
                'name' => $member->full_name,
                'email' => $member->email,
                'phone' => $member->phone,
                'password' => Hash::make($password),
                'status' => 'active',
                'email_verified_at' => now(),
            ]);

            $user->assignRole('Member');

            $member->update(['user_id' => $user->id]);

            $invitation->update(['accepted_at' => now()]);

            AuditLog::record('invitation.accepted', $invitation, ['user_id' => $user->id, 'member_id' => $member->id]);

            return $user;
        });
    }

    public function revoke(Invitation $invitation): void
    {
        $invitation->update(['revoked_at' => now()]);
        AuditLog::record('invitation.revoked', $invitation, ['member_id' => $invitation->member_id]);
    }
}
