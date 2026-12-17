<?php

use App\Livewire\SuperAdminPage;
use App\Models\Account;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\WithPagination;

new class extends SuperAdminPage
{
    use WithPagination;

    private const TYPES = ['personal', 'business'];

    #[Url]
    public string $search = '';

    #[Url]
    public string $type = '';

    #[Url]
    public string $status = '';

    public function updating(string $property): void
    {
        if (in_array($property, ['search', 'type', 'status'], true)) {
            $this->resetPage();
        }
    }

    #[Computed]
    public function types(): array
    {
        return self::TYPES;
    }

    #[Computed]
    public function statuses(): Collection
    {
        return Account::query()
            ->whereIn('type', self::TYPES)
            ->distinct()
            ->orderBy('status')
            ->pluck('status');
    }

    #[Computed]
    public function workspaces(): LengthAwarePaginator
    {
        $search = trim($this->search);

        return Account::query()
            ->select('id', 'name', 'type', 'status')
            ->whereIn('type', self::TYPES)
            ->when($search !== '', fn (Builder $query) => $query->whereLike('name', "%{$search}%"))
            ->when($this->type !== '', fn (Builder $query) => $query->where('type', $this->type))
            ->when($this->status !== '', fn (Builder $query) => $query->where('status', $this->status))
            ->withCount('users')
            ->orderByDesc('id')
            ->paginate(15);
    }
};
