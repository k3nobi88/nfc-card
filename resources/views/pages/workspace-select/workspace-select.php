<?php

use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::dashboard')] class extends Component
{
    public function with(): array
    {
        return [
            'accounts' => auth()->user()
                ->accounts()
                ->where('status', 'active')
                ->orderBy('type')
                ->orderBy('name')
                ->get(),
        ];
    }

    public function selectWorkspace(int $accountId)
    {
        // Only allow accounts belonging to the logged-in user
        $account = auth()->user()
            ->accounts()
            ->where('status', 'active')
            ->whereKey($accountId)
            ->firstOrFail();

        // Remember the selected workspace
        session()->put('active_account_id', $account->id);

        // Redirect based on account type
        if ($account->type === 'business') {
            return $this->redirect(
                route('dashboard.business'),
                navigate: true
            );
        }

        return $this->redirect(
            route('dashboard'),
            navigate: true
        );
    }
};
