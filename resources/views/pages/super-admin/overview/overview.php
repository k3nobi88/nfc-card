<?php

use App\Models\Account;
use App\Models\DigitalCard;
use App\Models\NfcCard;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::super-admin')] class extends Component
{
    public function boot(): void
    {
        abort_unless(auth()->user()?->is_super_admin === true, 403);
    }

    #[Computed]
    public function stats(): array
    {
        return [
            'users' => User::count(),
            'workspaces' => Account::count(),
            'digital_cards' => DigitalCard::count(),
            'nfc_cards' => NfcCard::count(),
            'claimed' => NfcCard::whereNotNull('claimed_at')->count(),
            'unclaimed' => NfcCard::whereNull('claimed_at')->count(),
            'active' => NfcCard::where('is_active', true)->count(),
            'inactive' => NfcCard::where('is_active', false)->count(),
        ];
    }

    #[Computed]
    public function recentNfcCards(): Collection
    {
        return NfcCard::query()
            ->with('user:id,name')
            ->orderByDesc('id')
            ->limit(5)
            ->get();
    }
};
