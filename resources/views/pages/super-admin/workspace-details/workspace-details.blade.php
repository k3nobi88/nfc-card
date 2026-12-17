<div class="admin-directory">
    @php
        $workspace = $this->workspace;
        $members = $this->members;
    @endphp

    <a class="admin-directory-back" href="{{ route('super-admin.workspaces.index') }}">← Back to workspaces</a>
    <header class="admin-directory-heading">
        <h1>{{ $workspace->name }}</h1>
        <dl class="admin-directory-facts">
            <div>
                <dt>Type</dt>
                <dd>{{ Str::headline($workspace->type) }}</dd>
            </div>
            <div>
                <dt>Status</dt>
                <dd><span @class(['admin-directory-badge', 'is-positive' => $workspace->status === 'active'])>{{ Str::headline($workspace->status) }}</span></dd>
            </div>
        </dl>
    </header>

    <section class="admin-directory-panel" aria-labelledby="workspace-members">
        <h2 class="admin-directory-panel-heading" id="workspace-members">Members ({{ $members->total() }})</h2>
        <p class="admin-directory-loading" role="status" wire:loading.block>Loading members…</p>
        @if ($members->isNotEmpty())
            <table class="admin-directory-table" role="table" aria-labelledby="workspace-members">
                <thead role="rowgroup">
                    <tr role="row">
                        <th scope="col" role="columnheader">Member</th>
                        <th scope="col" role="columnheader">Role</th>
                    </tr>
                </thead>
                <tbody role="rowgroup">
                    @foreach ($members as $member)
                        <tr role="row" wire:key="member-{{ $member->id }}">
                            <td role="cell" class="admin-directory-identity">
                                <strong>{{ $member->name }}</strong>
                                <span>{{ $member->email }}</span>
                            </td>
                            <td role="cell">
                                <span class="admin-directory-mobile-label" aria-hidden="true">Role</span>{{ Str::headline($member->pivot->role) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="admin-directory-empty" role="status">
                <p>{{ $members->total() ? 'This page has no members.' : 'This workspace has no members.' }}</p>
            </div>
        @endif
        <x-admin-directory.pagination :records="$members" label="Workspace member pages" />
    </section>
</div>
