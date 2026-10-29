<?php

use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::dashboard')] class extends Component
{
    public function with(): array
    {
        // Get the selected Business Workspace
        $account = auth()->user()
            ->accounts()
            ->whereKey(session('active_account_id'))
            ->where('type', 'business')
            ->where('status', 'active')
            ->firstOrFail();

        // Only Owner and Admin can access Team Management
        abort_unless(
            in_array(
                $account->pivot->role,
                ['owner', 'admin'],
                true
            ),
            403
        );

        // Retrieve members from the selected company
        $members = $account->users()
            ->orderBy('name')
            ->get();

        return [
            'account' => $account,
            'members' => $members,
        ];
    }
};
