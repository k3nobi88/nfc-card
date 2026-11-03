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
        $key = 'nfc-claim:' . auth()->id();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError(
                'activationCode',
                'Too many attempts. Please try again later.'
            );

            return;
        }

        RateLimiter::hit($key, 60);

        try {
            app(NfcCardClaimService::class)->claim(
                auth()->user(),
                $this->activationCode
            );
        } catch (ValidationException $e) {
            $this->addError(
                'activationCode',
                $e->errors()['activation_code'][0]
                    ?? 'Invalid activation code.'
            );
$this->dispatch(
    'toast',
    type: 'error',
    message: $e->errors()['activation_code'][0] ?? 'Invalid activation code.'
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

};
