@props(['records', 'label'])

@if ($records->hasPages())
    <nav class="admin-directory-pagination" aria-label="{{ $label }}">
        <span>
            @if ($records->count())
                {{ $records->firstItem() }}–{{ $records->lastItem() }} of {{ $records->total() }}
            @else
                Page {{ $records->currentPage() }}
            @endif
        </span>
        <div>
            @if ($records->currentPage() > $records->lastPage())
                <button type="button" wire:click="setPage(1)" wire:loading.attr="disabled">First page</button>
            @else
                <button type="button" wire:click="previousPage" wire:loading.attr="disabled" @disabled($records->onFirstPage())>Previous</button>
                <button type="button" wire:click="nextPage" wire:loading.attr="disabled" @disabled(! $records->hasMorePages())>Next</button>
            @endif
        </div>
    </nav>
@endif
