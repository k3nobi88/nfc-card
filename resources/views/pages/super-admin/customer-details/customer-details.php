<?php

use App\Livewire\SuperAdminPage;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\WithPagination;

new class extends SuperAdminPage
{
    use WithPagination;

    #[Locked]
    public int $customerId;

    #[Computed]
    public function customer(): User
    {
        return User::query()
            ->select('id', 'name', 'email', 'email_verified_at', 'created_at')
            ->where('is_super_admin', false)
            ->findOrFail($this->customerId);
    }

    #[Computed]
    public function memberships(): LengthAwarePaginator
    {
        return $this->customer->accounts()
            ->orderBy('accounts.name')
            ->orderBy('accounts.id')
            ->paginate(15, ['accounts.id', 'accounts.name', 'accounts.type']);
    }
};
