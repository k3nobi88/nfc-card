<div class="admin-directory">
    <header class="admin-directory-heading">
        <h1>Workspaces</h1>
        <p>Review personal and business workspaces and their members.</p>
    </header>

    <section class="admin-directory-panel" aria-label="Workspace directory">
        <div class="admin-directory-toolbar">
            <label>
                Search workspaces
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="Workspace name">
            </label>
            <label>
                Type
                <select wire:model.live="type">
                    <option value="">All types</option>
                    @foreach ($this->types as $option)
                        <option value="{{ $option }}">{{ Str::headline($option) }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                Status
                <select wire:model.live="status">
                    <option value="">All statuses</option>
                    @foreach ($this->statuses as $option)
                        <option value="{{ $option }}">{{ Str::headline($option) }}</option>
                    @endforeach
                </select>
            </label>
        </div>

        <p class="admin-directory-loading" role="status" wire:loading.block>Loading workspaces…</p>

        @php($workspaces = $this->workspaces)
        @if ($workspaces->isNotEmpty())
            <table class="admin-directory-table" role="table" aria-label="Workspaces">
                <thead role="rowgroup">
                    <tr role="row">
                        <th scope="col" role="columnheader">Workspace</th>
                        <th scope="col" role="columnheader">Type</th>
                        <th scope="col" role="columnheader">Status</th>
                        <th scope="col" role="columnheader">Members</th>
                    </tr>
                </thead>
                <tbody role="rowgroup">
                    @foreach ($workspaces as $workspace)
                        <tr role="row" wire:key="workspace-{{ $workspace->id }}">
                            <td role="cell" class="admin-directory-identity">
                                <a href="{{ route('super-admin.workspaces.show', $workspace->id) }}">{{ $workspace->name }}</a>
                            </td>
                            <td role="cell">
                                <span class="admin-directory-mobile-label" aria-hidden="true">Type</span>
                                {{ Str::headline($workspace->type) }}
                            </td>
                            <td role="cell">
                                <span class="admin-directory-mobile-label" aria-hidden="true">Status</span>
                                <span @class(['admin-directory-badge', 'is-positive' => $workspace->status === 'active'])>{{ Str::headline($workspace->status) }}</span>
                            </td>
                            <td role="cell">
                                <span class="admin-directory-mobile-label" aria-hidden="true">Members</span>
                                {{ $workspace->users_count }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="admin-directory-empty" role="status">
                @if ($workspaces->total())
                    <p>This page has no workspaces.</p>
                @elseif (trim($search) !== '' || $type !== '' || $status !== '')
                    <p>No workspaces match your search or filters.</p>
                    <span>Try another name or change the type or status filter.</span>
                @else
                    <p>No workspaces have been created yet.</p>
                @endif
            </div>
        @endif

        <x-admin-directory.pagination :records="$workspaces" label="Workspace pages" />
    </section>
</div>
