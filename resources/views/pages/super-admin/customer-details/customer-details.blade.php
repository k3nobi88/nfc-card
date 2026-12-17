<div class="admin-directory">
    @php
        $customer = $this->customer;
        $memberships = $this->memberships;
    @endphp

    <a class="admin-directory-back" href="{{ route('super-admin.customers.index') }}">← Back to customers</a>
    <header class="admin-directory-heading">
        <h1>{{ $customer->name }}</h1>
        <p>{{ $customer->email }}</p>
        <dl class="admin-directory-facts">
            <div>
                <dt>Email verification</dt>
                <dd><span @class(['admin-directory-badge', 'is-positive' => $customer->hasVerifiedEmail()])>{{ $customer->hasVerifiedEmail() ? 'Verified' : 'Unverified' }}</span></dd>
            </div>
            <div>
                <dt>Registered</dt>
                <dd>{{ $customer->created_at?->format('M j, Y') ?? 'Unknown' }}</dd>
            </div>
        </dl>
    </header>

    <section class="admin-directory-panel" aria-labelledby="customer-memberships">
        <h2 class="admin-directory-panel-heading" id="customer-memberships">Workspace memberships ({{ $memberships->total() }})</h2>
        <p class="admin-directory-loading" role="status" wire:loading.block>Loading workspace memberships…</p>
        @if ($memberships->isNotEmpty())
            <table class="admin-directory-table" role="table" aria-labelledby="customer-memberships">
                <thead role="rowgroup">
                    <tr role="row">
                        <th scope="col" role="columnheader">Workspace</th>
                        <th scope="col" role="columnheader">Type</th>
                        <th scope="col" role="columnheader">Role</th>
                    </tr>
                </thead>
                <tbody role="rowgroup">
                    @foreach ($memberships as $workspace)
                        <tr role="row" wire:key="membership-{{ $workspace->id }}">
                            <td role="cell" class="admin-directory-identity">
                                <a href="{{ route('super-admin.workspaces.show', $workspace->id) }}">{{ $workspace->name }}</a>
                            </td>
                            <td role="cell">
                                <span class="admin-directory-mobile-label" aria-hidden="true">Type</span>{{ Str::headline($workspace->type) }}
                            </td>
                            <td role="cell">
                                <span class="admin-directory-mobile-label" aria-hidden="true">Role</span>{{ Str::headline($workspace->pivot->role) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="admin-directory-empty" role="status">
                <p>{{ $memberships->total() ? 'This page has no memberships.' : 'This customer has no workspace memberships.' }}</p>
            </div>
        @endif
        <x-admin-directory.pagination :records="$memberships" label="Workspace membership pages" />
    </section>
</div>
