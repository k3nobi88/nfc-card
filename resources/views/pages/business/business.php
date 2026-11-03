<?php

use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::dashboard')] class extends Component
{
    public function with(): array
    {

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
            ];
        }

        return [
            'account' => $account,
            'employeesCount' => $account->users()->count(),
            'cardsCount' => $account->digitalCards()->count(),
            'activeCardsCount' => $account->digitalCards()
                ->where('is_active', true)
                ->count(),
        ];
    }
};