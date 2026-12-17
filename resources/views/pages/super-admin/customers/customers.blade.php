<div class="admin-directory">
    <header class="admin-directory-heading">
        <h1>Customers</h1>
        <p>Review registered customers and their workspace memberships.</p>
    </header>

    <section class="admin-directory-panel" aria-label="Customer directory">
        <div class="admin-directory-toolbar">
            <label>
                Search customers
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="Name or email">
            </label>
        </div>

        <p class="admin-directory-loading" role="status" wire:loading.block>Loading customers…</p>

        @php($customers = $this->customers)
        @if ($customers->isNotEmpty())
            <table class="admin-directory-table" role="table" aria-label="Customers">
                <thead role="rowgroup">
                    <tr role="row">
                        <th scope="col" role="columnheader">Customer</th>
                        <th scope="col" role="columnheader">Email verification</th>
                        <th scope="col" role="columnheader">Registered</th>
                        <th scope="col" role="columnheader">Workspaces</th>
                    </tr>
                </thead>
                <tbody role="rowgroup">
                    @foreach ($customers as $customer)
                        <tr role="row" wire:key="customer-{{ $customer->id }}">
                            <td role="cell" class="admin-directory-identity">
                                <a href="{{ route('super-admin.customers.show', $customer->id) }}">{{ $customer->name }}</a>
                                <span>{{ $customer->email }}</span>
                            </td>
                            <td role="cell">
                                <span class="admin-directory-mobile-label" aria-hidden="true">Email verification</span>
                                <span @class(['admin-directory-badge', 'is-positive' => $customer->hasVerifiedEmail()])>{{ $customer->hasVerifiedEmail() ? 'Verified' : 'Unverified' }}</span>
                            </td>
                            <td role="cell">
                                <span class="admin-directory-mobile-label" aria-hidden="true">Registered</span>
                                <time datetime="{{ $customer->created_at?->toDateString() }}">{{ $customer->created_at?->format('M j, Y') ?? 'Unknown' }}</time>
                            </td>
                            <td role="cell">
                                <span class="admin-directory-mobile-label" aria-hidden="true">Workspaces</span>
                                {{ $customer->accounts_count }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="admin-directory-empty" role="status">
                @if ($customers->total())
                    <p>This page has no customers.</p>
                @elseif (trim($search) !== '')
                    <p>No customers match your search.</p>
                    <span>Try a different name or email address.</span>
                @else
                    <p>No customers have registered yet.</p>
                @endif
            </div>
        @endif

        <x-admin-directory.pagination :records="$customers" label="Customer pages" />
    </section>
</div>
