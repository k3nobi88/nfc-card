<?php

use App\Livewire\SuperAdminPage;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\WithPagination;

new class extends SuperAdminPage
{
    use WithPagination;

    #[Url]
    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function customers(): LengthAwarePaginator
    {
        $search = trim($this->search);

        return User::query()
            ->select('id', 'name', 'email', 'email_verified_at', 'created_at')
            ->where('is_super_admin', false)
            ->when($search !== '', fn (Builder $query) => $query->where(
                fn (Builder $match) => $match->whereLike('name', "%{$search}%")
                    ->orWhereLike('email', "%{$search}%")
            ))
            ->withCount('accounts')
            ->orderByDesc('id')
            ->paginate(15);
    }
};
