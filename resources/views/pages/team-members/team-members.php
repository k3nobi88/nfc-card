<?php

use App\Mail\TeamInvitationMail;
use App\Services\TeamInvitationService;
use App\Services\TeamMemberManagementService;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

new #[Layout('layouts::dashboard')] class extends Component
{
    public string $inviteEmail = '';

    public string $inviteRole = 'employee';

    public function inviteMember(
        TeamInvitationService $service
    ): void {
        // Always resolve the selected account on the server.
        $account = auth()->user()
            ->accounts()
            ->whereKey(session('active_account_id'))
            ->where('type', 'business')
            ->where('status', 'active')
            ->firstOrFail();

        // Only Owner and Admin can invite.
        abort_unless(
            in_array(
                $account->pivot->role,
                ['owner', 'admin'],
                true
            ),
            403
        );

        // Limit invitation attempts per user and company.
        $key = 'team-invite:' . auth()->id() . ':' . $account->id;

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'inviteEmail' => 'Too many attempts. Please try again later.',
            ]);
        }

        RateLimiter::hit($key, 60);

        $result = $service->create(
            $account,
            auth()->user(),
            $this->inviteEmail,
            $this->inviteRole
        );

        $invitation = $result['invitation'];

        // Create an invitation URL containing the raw token.
        $acceptUrl = route('team-invitations.show', [
            'token' => $result['token'],
        ]);

        Mail::to($invitation->email)->send(
            new TeamInvitationMail(
                $account->name,
                $invitation->role,
                $acceptUrl,
                $invitation->expires_at->format('d M Y, h:i A')
            )
        );

        $this->reset('inviteEmail');
        $this->inviteRole = 'employee';

        session()->flash(
            'success',
            'Team invitation has been sent successfully.'
        );
    }

public function revokeInvitation(int $invitationId): void
{
    $account = auth()->user()
        ->accounts()
        ->whereKey(session('active_account_id'))
        ->where('type', 'business')
        ->where('status', 'active')
        ->firstOrFail();

    // Only Owner and Admin can manage invitations.
    abort_unless(
        in_array(
            $account->pivot->role,
            ['owner', 'admin'],
            true
        ),
        403
    );

    DB::transaction(function () use ($account, $invitationId) {
        // Only find invitations belonging to this company.
        $invitation = $account->teamInvitations()
            ->whereKey($invitationId)
            ->lockForUpdate()
            ->firstOrFail();

        // Only Owner can revoke an Admin invitation.
        abort_if(
            $invitation->role === 'admin'
            && $account->pivot->role !== 'owner',
            403
        );

        if (! $invitation->isPending()) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'invitation' => 'This invitation is no longer pending.',
            ]);
        }

        $invitation->update([
            'revoked_at' => now(),
        ]);
    });

    session()->flash(
        'success',
        'Team invitation has been revoked successfully.'
    );
}

public function changeMemberRole(
    int $memberId,
    string $newRole,
    TeamMemberManagementService $service
): void {
    // Resolve the current company securely.
    $account = auth()->user()
        ->accounts()
        ->whereKey(session('active_account_id'))
        ->where('type', 'business')
        ->where('status', 'active')
        ->firstOrFail();

    // The service checks ownership and permissions.
    $service->updateRole(
        $account,
        auth()->user(),
        $memberId,
        $newRole
    );

    session()->flash(
        'success',
        'Team member role updated successfully.'
    );
}

public function removeTeamMember(
    int $memberId,
    TeamMemberManagementService $service
): void {
    // Resolve the current active business account.
    $account = auth()->user()
        ->accounts()
        ->whereKey(session('active_account_id'))
        ->where('type', 'business')
        ->where('status', 'active')
        ->firstOrFail();

    // Service verifies current Owner permission,
    // company membership and Owner protection.
    $service->removeMember(
        $account,
        auth()->user(),
        $memberId
    );

    session()->flash(
        'success',
        'Team member removed successfully.'
    );
}

    public function with(): array
    {
        $account = auth()->user()
            ->accounts()
            ->whereKey(session('active_account_id'))
            ->where('type', 'business')
            ->where('status', 'active')
            ->firstOrFail();

        abort_unless(
            in_array(
                $account->pivot->role,
                ['owner', 'admin'],
                true
            ),
            403
        );

        $members = $account->users()
            ->orderBy('name')
            ->get();

$pendingInvitations = $account->teamInvitations()
    ->whereNull('accepted_at')
    ->whereNull('revoked_at')
    ->where('expires_at', '>', now())
    ->latest()
    ->get();


return [
    'account' => $account,
    'members' => $members,
    'pendingInvitations' => $pendingInvitations,
];

    }
};
