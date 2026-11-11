<?php

use App\Models\NfcCard;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::dashboard')] class extends Component
{
    public function with(): array
    {
        // Only resolve an active business workspace through verified membership.
        $account = auth()->user()
            ->accounts()
            ->whereKey(session('active_account_id'))
            ->where('type', 'business')
            ->where('status', 'active')
            ->first();

        if (! $account) {
            return [
                'account' => null,
                'employeesCount' => 0,
                'cardsCount' => 0,
                'activeCardsCount' => 0,
                'nfcCardsCount' => 0,
                'claimedNfcCount' => 0,
                'activatedNfcCount' => 0,
                'recentProfiles' => collect(),
                'recentNfcCards' => collect(),
                'isBusinessManager' => false,
            ];
        }

        $isBusinessManager = in_array(
            $account->pivot?->role,
            ['owner', 'admin'],
            true
        );

        $companyNfcCards = NfcCard::query()
            ->where('account_id', $account->id);

        // Team managers may view company-wide records. Employees see only
        // their own recent records, consistent with existing access rules.
        $recentProfiles = $account->digitalCards();
        $recentNfcCards = NfcCard::query()
            ->where('account_id', $account->id);

        if (! $isBusinessManager) {
            $recentProfiles->where('user_id', auth()->id());
            $recentNfcCards->where('user_id', auth()->id());
        }

        return [
            'account' => $account,
            'employeesCount' => $account->users()->count(),
            'cardsCount' => $account->digitalCards()->count(),
            // This is a count of enabled digital profiles, NOT activated NFC.
            'activeCardsCount' => $account->digitalCards()
                ->where('is_active', true)
                ->count(),
            'nfcCardsCount' => (clone $companyNfcCards)->count(),
            'claimedNfcCount' => (clone $companyNfcCards)
                ->whereNotNull('claimed_at')
                ->count(),
            // Count only claimed, linked, active cards tied to a valid
            // active digital profile within this very same workspace.
            'activatedNfcCount' => (clone $companyNfcCards)
                ->where('is_active', true)
                ->whereNotNull('claimed_at')
                ->whereNotNull('user_id')
                ->whereNotNull('digital_card_id')
                ->whereHas('digitalCard', function ($query) use ($account) {
                    $query->where('account_id', $account->id)
                        ->where('is_active', true);
                })
                ->count(),
            'recentProfiles' => $recentProfiles
                ->orderByDesc('id')
                ->limit(4)
                ->get(['id', 'display_name', 'slug', 'is_active', 'user_id']),
            'recentNfcCards' => $recentNfcCards
                ->orderByDesc('id')
                ->limit(3)
                ->get(['id', 'label', 'claimed_at', 'is_active', 'digital_card_id', 'user_id']),
            'isBusinessManager' => $isBusinessManager,
        ];
    }
};
