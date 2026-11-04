<?php

use App\Services\NfcCardClaimService;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::dashboard')] class extends Component
{
    public bool $showRegisterForm = false;

    public string $selectedDigitalCardId = '';

    public ?int $linkingNfcCardId = null;

    public string $activationCode = '';

    public function registerNfcCard(): void
    {
        $this->validate([
            'activationCode' => [
                'required',
                'string',
                'max:100',
            ],
        ]);

        // Limit claim attempts for each authenticated user.
        $key = 'nfc-claim:'.auth()->id();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError(
                'activationCode',
                'Too many attempts. Please try again later.'
            );

            return;
        }

        RateLimiter::hit($key, 60);

        $activeAccountId = session('active_account_id');

        if (! $activeAccountId) {
            $this->addError(
                'activationCode',
                'Please select a workspace before claiming an NFC card.'
            );

            return;
        }

        try {
            app(NfcCardClaimService::class)->claim(
                auth()->user(),
                $this->activationCode,
                (int) $activeAccountId
            );


        } catch (ValidationException $e) {
            $message = $e->errors()['activation_code'][0]
                ?? $e->errors()['account_id'][0]
                ?? 'Unable to claim NFC card.';

            $this->addError('activationCode', $message);

            $this->dispatch(
                'toast',
                type: 'error',
                message: $message
            );

            return;
        }



        $this->reset(
            'activationCode',
            'selectedDigitalCardId',
            'showRegisterForm'
        );

        session()->flash(
            'success',
            'NFC card claimed successfully.'
        );
    }

    public function linkDigitalProfile(int $nfcCardId): void
    {
        $this->validate([
            'selectedDigitalCardId' => [
                'required',
                'integer',
            ],
        ]);

        // Only access NFC cards owned by this user.
        $nfcCard = auth()->user()
            ->nfcCards()
            ->findOrFail($nfcCardId);

        // Prevent relinking an NFC card from another workspace.

        $linkedAccountId = $nfcCard->account_id ?? $nfcCard->digitalCard?->account_id;

        if ($linkedAccountId !== null) {
            $activeAccountId = session('active_account_id');

            abort_unless(
                $activeAccountId !== null
                && (int) $linkedAccountId === (int) $activeAccountId
                && auth()->user()
                    ->accounts()
                    ->whereKey($linkedAccountId)
                    ->where('status', 'active')
                    ->exists(),
                404
            );
        }

        // Only allow digital profiles owned by this user.

        $activeAccount = auth()->user()
            ->accounts()
            ->whereKey(session('active_account_id'))
            ->where('status', 'active')
            ->firstOrFail();

        $digitalCard = $activeAccount
            ->digitalCards()
            ->where('user_id', auth()->id())
            ->findOrFail((int) $this->selectedDigitalCardId);

        // Link the digital profile.
        // Activation remains a separate step.
        $nfcCard->update([
            'digital_card_id' => $digitalCard->id,
        ]);

        $this->reset('selectedDigitalCardId', 'linkingNfcCardId');

        $this->dispatch(
            'toast',
            type: 'success',
            message: 'Digital profile linked successfully.'
        );

    }

    public function startLinkingProfile(int $nfcCardId): void
    {
        $card = auth()->user()
            ->nfcCards()
            ->findOrFail($nfcCardId);

        // Prevent access to NFC cards linked to another workspace.

        $linkedAccountId = $card->account_id ?? $card->digitalCard?->account_id;

        if ($linkedAccountId !== null) {
            $activeAccountId = session('active_account_id');

            abort_unless(
                $activeAccountId !== null
                && (int) $linkedAccountId === (int) $activeAccountId
                && auth()->user()
                    ->accounts()
                    ->whereKey($linkedAccountId)
                    ->where('status', 'active')
                    ->exists(),
                404
            );
        }

        $this->linkingNfcCardId = $card->id;

        $this->selectedDigitalCardId = $card->digital_card_id
            ? (string) $card->digital_card_id
            : '';
    }

    public function cancelLinkingProfile(): void
    {
        $this->linkingNfcCardId = null;
        $this->selectedDigitalCardId = '';
    }

    public function toggleNfcStatus(int $nfcCardId): void
    {
        // Only allow users to manage their own NFC cards.
        $nfcCard = auth()->user()
            ->nfcCards()
            ->findOrFail($nfcCardId);

        // Prevent managing NFC cards linked to another workspace.

        $linkedAccountId = $nfcCard->account_id ?? $nfcCard->digitalCard?->account_id;

        if ($linkedAccountId !== null) {
            $activeAccountId = session('active_account_id');

            abort_unless(
                $activeAccountId !== null
                && (int) $linkedAccountId === (int) $activeAccountId
                && auth()->user()
                    ->accounts()
                    ->whereKey($linkedAccountId)
                    ->exists(),
                404
            );
        }

        // Deactivation is always allowed for the owner.
        if ($nfcCard->is_active) {
            $nfcCard->update([
                'is_active' => false,
            ]);

            $this->dispatch(
                'toast',
                type: 'success',
                message: 'NFC card deactivated successfully.'
            );

            return;
        }

        // Activation requires an active, owned digital profile.
        $profile = $nfcCard->digitalCard;

        if (
            ! $profile
            || $profile->user_id !== auth()->id()
            || ! $profile->is_active
        ) {
            throw ValidationException::withMessages([
                'nfcCard' => 'Please link an active digital profile before activating this NFC card.',
            ]);
        }

        // Prevent activating an NFC card with a profile from another workspace.
        if (
            $nfcCard->account_id !== null
            && (int) $profile->account_id !== (int) $nfcCard->account_id
        ) {
            throw ValidationException::withMessages([
                'nfcCard' => 'Cannot activate NFC card because the linked profile belongs to a different workspace.',
            ]);
        }

        // Workspace-linked profiles require an active membership.
        if ($profile->account_id !== null) {
            $hasActiveWorkspace = auth()->user()
                ->accounts()
                ->whereKey($profile->account_id)
                ->where('status', 'active')
                ->exists();

            if (! $hasActiveWorkspace) {
                throw ValidationException::withMessages([
                    'nfcCard' => 'Cannot activate NFC card because the linked workspace is inactive or inaccessible.',
                ]);
            }
        }

        // Activate NFC card.
        $nfcCard->update([
            'is_active' => true,
        ]);

        $this->dispatch(
            'toast',
            type: 'success',
            message: 'NFC card activated successfully.'
        );
    }
};
