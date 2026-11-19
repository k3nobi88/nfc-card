<?php

namespace App\Http\Controllers;

use App\Models\NfcActivationInvitation;
use App\Services\NfcActivationInvitationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class NfcInvitationController extends Controller
{
    public function __invoke(Request $request, string $token): Response|RedirectResponse
    {
        $invitation = NfcActivationInvitation::query()
            ->with('nfcCard')
            ->where('token_hash', hash('sha256', $token))
            ->where('expires_at', '>', now())
            ->whereNull('claimed_at')
            ->firstOrFail();

        $card = $invitation->nfcCard;

        abort_unless(
            $card
            && $card->user_id === null
            && $card->claimed_at === null
            && ! $card->is_active
            && $card->activation_code_hash !== null,
            404
        );

        abort_unless(
            strcasecmp(
                trim($request->user()->email),
                $invitation->recipient_email
            ) === 0,
            403,
            'This activation link belongs to another email address.'
        );

if (! $request->user()->hasVerifiedEmail()) {
    $request->session()->put(
        'url.intended',
        $request->fullUrl()
    );

    return redirect()->route('verification.notice');
}

        $accountId = $request->session()->get('active_account_id');

        $activeAccount = $accountId
            ? $request->user()
                ->accounts()
                ->whereKey($accountId)
                ->where('status', 'active')
                ->first()
            : null;

if ($activeAccount === null) {
    $request->session()->put(
        'url.intended',
        route('nfc.invitation.show', [
            'token' => $token,
        ])
    );
}

        return response()
            ->view('nfc.invitation', [
                'invitation' => $invitation,
                'card' => $card,
                'activeAccount' => $activeAccount,
                'token' => $token,
            ])
            ->header('Cache-Control', 'no-store')
            ->header('Referrer-Policy', 'no-referrer');
    }

    public function claim(
        Request $request,
        NfcActivationInvitationService $service,
        string $token
    ): RedirectResponse {
        $accountId = $request->session()->get('active_account_id');

        if (! $accountId) {
            return back()->withErrors([
                'account_id' => 'Please select a workspace first.',
            ]);
        }

        $service->claim(
            $token,
            $request->user(),
            (int) $accountId
        );

        return redirect()
            ->route('dashboard.nfc-cards')
            ->with(
                'success',
                'NFC card claimed successfully. Link a digital profile to activate it.'
            );
    }
}
