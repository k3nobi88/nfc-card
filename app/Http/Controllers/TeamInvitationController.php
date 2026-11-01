<?php

namespace App\Http\Controllers;

use App\Models\TeamInvitation;
use App\Services\TeamInvitationAcceptanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeamInvitationController extends Controller
{
    public function show(Request $request, string $token): View
    {
        $invitation = TeamInvitation::query()
            ->with('account')
            ->where('token_hash', hash('sha256', $token))
            ->firstOrFail();

        // Reject expired, revoked, or already accepted invitations.
        abort_unless($invitation->isPending(), 404);

        // Reject invitations from inactive or non-business accounts.
        abort_unless(
            $invitation->account
            && $invitation->account->type === 'business'
            && $invitation->account->status === 'active',
            404
        );

        // Only the invited email can view the invitation.
        $invitedEmail = strtolower(trim($invitation->email));
        $userEmail = strtolower(trim($request->user()->email));

        abort_unless(
            hash_equals($invitedEmail, $userEmail),
            403
        );

        return view('team-invitations.show', [
            'invitation' => $invitation,
            'token' => $token,
        ]);
    }

    public function accept(
        Request $request,
        string $token,
        TeamInvitationAcceptanceService $service
    ): RedirectResponse {
        // The service validates the token, email, account,
        // expiry, verification, and membership.
        $account = $service->accept(
            $token,
            $request->user()
        );

        // Switch to the newly joined business workspace.
        $request->session()->put(
            'active_account_id',
            $account->id
        );

        return redirect()
            ->route('dashboard.business')
            ->with(
                'success',
                'You have successfully joined ' . $account->name . '!'
            );
    }
}
