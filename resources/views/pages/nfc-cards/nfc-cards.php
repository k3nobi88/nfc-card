<?php

use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::dashboard')] class extends Component
{
    public bool $showRegisterForm = false;

    public string $selectedDigitalCardId = '';

    public function registerNfcCard(): void
    {
        $digitalCardId = null;

        // Verify the selected digital profile belongs to this user
        if ($this->selectedDigitalCardId !== '') {
            $digitalCard = auth()->user()
                ->digitalCards()
                ->findOrFail((int) $this->selectedDigitalCardId);

            $digitalCardId = $digitalCard->id;
        }

        // Register a new NFC card
        auth()->user()->nfcCards()->create([
            'digital_card_id' => $digitalCardId,
            'is_active' => true,
        ]);

        // Reset registration form
        $this->selectedDigitalCardId = '';
        $this->showRegisterForm = false;

        session()->flash(
            'success',
            'NFC card registered successfully.'
        );
    }
};
