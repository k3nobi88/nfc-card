<?php

use App\Livewire\SuperAdminPage;
use App\Models\Account;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\WithPagination;

new class extends SuperAdminPage
{
    use WithPagination;

    #[Locked]
    public int $workspaceId;

    #[Computed]
    public function workspace(): Account
    {
        return Account::query()
            ->select('id', 'name', 'type', 'status')
            ->whereIn('type', ['personal', 'business'])
            ->findOrFail($this->workspaceId);
    }

    #[Computed]
    public function members(): LengthAwarePaginator
    {
        return $this->workspace->users()
            ->orderBy('users.name')
            ->orderBy('users.id')
            ->paginate(15, ['users.id', 'users.name', 'users.email']);
    }
};
