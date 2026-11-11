<?php

use App\Models\Account;
use App\Models\DigitalCard;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::dashboard')] class extends Component
{
    #[Computed]
    public function activeAccount(): ?Account
    {
        $accountId = session('active_account_id');

        if (! $accountId) {
            return null;
        }

        // Resolve the workspace through the authenticated user's membership.
        // Never trust the session ID without this ownership/membership check.
        return auth()->user()
            ->accounts()
            ->whereKey($accountId)
            ->where('status', 'active')
            ->first();
    }

    #[Computed]
    public function summary(): array
    {
        $account = $this->activeAccount;

        if (! $account) {
            return [
                'profiles' => 0,
                'nfc_cards' => 0,
                'claimed' => 0,
                'linked' => 0,
                'activated' => 0,
            ];
        }

        // Only count this user's resources within the selected workspace.
        $profiles = auth()->user()->digitalCards()
            ->where('account_id', $account->id);

        $nfcCards = auth()->user()->nfcCards()
            ->where('account_id', $account->id);

        return [
            'profiles' => (clone $profiles)->count(),
            'nfc_cards' => (clone $nfcCards)->count(),
            'claimed' => (clone $nfcCards)->whereNotNull('claimed_at')->count(),
            'linked' => (clone $nfcCards)->whereNotNull('claimed_at')
                ->whereNotNull('digital_card_id')->count(),
            // Exclude legacy active-but-unclaimed cards from this count.
            'activated' => (clone $nfcCards)->where('is_active', true)
                ->whereNotNull('claimed_at')
                ->whereNotNull('digital_card_id')->count(),
        ];
    }

    #[Computed]
    public function publicProfile(): ?DigitalCard
    {
        $account = $this->activeAccount;

        if (! $account) {
            return null;
        }

        // Reuse the app's existing public access policy. An active profile
        // alone is not enough; it must have a valid activated NFC link.
        return auth()->user()->digitalCards()
            ->where('account_id', $account->id)
            ->publiclyAccessible()
            ->first();
    }

    #[Computed]
    public function featuredProfile(): ?DigitalCard
    {
        $account = $this->activeAccount;

        if (! $account) {
            return null;
        }

        return $this->publicProfile
            ?? auth()->user()->digitalCards()
                ->where('account_id', $account->id)
                ->orderByDesc('is_active')
                ->orderByDesc('id')
                ->first();
    }

    #[Computed]
    public function recentNfcCards(): Collection
    {
        $account = $this->activeAccount;

        if (! $account) {
            return collect();
        }

        return auth()->user()->nfcCards()
            ->where('account_id', $account->id)
            ->orderByDesc('id')
            ->limit(3)
            ->get();
    }
};
