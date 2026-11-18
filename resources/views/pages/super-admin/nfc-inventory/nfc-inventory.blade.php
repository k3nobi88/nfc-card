<div class="inventory-page">
    <style>
        .inventory-page {
            color: #172033;
            font-family: Inter, Arial, sans-serif;
        }

        .inventory-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 28px;
        }

        .inventory-eyebrow {
            color: #2563eb;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .inventory-title {
            font-size: 30px;
            font-weight: 750;
            letter-spacing: -1px;
            margin: 0 0 8px;
        }

        .inventory-subtitle {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
            margin: 0;
        }

        .inventory-stats {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 26px;
        }

        .inventory-stat {
            background: white;
            border: 1px solid #e6eaf0;
            border-radius: 15px;
            padding: 22px;
            min-width: 0;
        }

        .inventory-stat-number {
            font-size: 30px;
            font-weight: 750;
            letter-spacing: -1px;
            margin-bottom: 8px;
        }

        .inventory-stat-label {
            color: #64748b;
            font-size: 12px;
            font-weight: 500;
        }

        .inventory-panel {
            background: white;
            border: 1px solid #e6eaf0;
            border-radius: 16px;
            overflow: hidden;
        }

        .inventory-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            padding: 24px;
            border-bottom: 1px solid #e6eaf0;
        }

        .inventory-panel-title {
            font-size: 17px;
            font-weight: 700;
            margin: 0 0 5px;
        }

        .inventory-panel-description {
            font-size: 12px;
            color: #64748b;
            margin: 0;
        }

        .inventory-controls {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .inventory-input,
        .inventory-select {
            border: 1px solid #dfe5ee;
            background: white;
            border-radius: 10px;
            padding: 11px 13px;
            color: #334155;
            font: inherit;
            font-size: 13px;
            outline: none;
        }

        .inventory-input {
            width: 240px;
            max-width: 100%;
        }

        .inventory-input:focus,
        .inventory-select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px #dbeafe;
        }

        .inventory-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .inventory-table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
            text-align: left;
        }

        .inventory-table th {
            background: #f8fafc;
            color: #64748b;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 15px 20px;
        }

        .inventory-table td {
            border-top: 1px solid #f1f5f9;
            padding: 17px 20px;
            font-size: 13px;
            vertical-align: middle;
        }

        .inventory-table tbody tr:hover {
            background: #fafcff;
        }

        .inventory-card-name {
            font-weight: 700;
            color: #172033;
        }

        .inventory-secondary {
            color: #94a3b8;
            font-size: 12px;
            margin-top: 4px;
        }

        .inventory-badge {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: 6px 11px;
            font-size: 11px;
            font-weight: 700;
        }

        .inventory-badge-green {
            background: #dcfce7;
            color: #166534;
        }

        .inventory-badge-orange {
            background: #fef3c7;
            color: #92400e;
        }

        .inventory-badge-blue {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .inventory-badge-gray {
            background: #f1f5f9;
            color: #64748b;
        }

        .inventory-empty {
            text-align: center;
            padding: 55px 20px !important;
            color: #64748b;
        }

        .inventory-pagination {
            padding: 20px 24px;
            border-top: 1px solid #e6eaf0;
        }

        .inventory-note {
            margin-top: 18px;
            color: #64748b;
            font-size: 12px;
            line-height: 1.6;
        }

        @media (max-width: 1100px) {
            .inventory-stats {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .inventory-heading {
                flex-direction: column;
            }

            .inventory-title {
                font-size: 25px;
            }

            .inventory-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .inventory-toolbar {
                padding: 18px;
            }

            .inventory-controls,
            .inventory-input,
            .inventory-select {
                width: 100%;
            }
        }

.inventory-provision {
    background: #fff;
    border: 1px solid #e6eaf0;
    border-radius: 16px;
    padding: 26px;
    margin-bottom: 26px;
}

.inventory-provision h2 {
    margin: 0 0 8px;
    font-size: 18px;
    font-weight: 700;
}

.inventory-provision p {
    margin: 0 0 20px;
    font-size: 13px;
    color: #64748b;
    line-height: 1.6;
}

.inventory-provision-form {
    display: flex;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 12px;
}

.inventory-provision-field {
    flex: 1;
    min-width: 220px;
}

.inventory-provision-input {
    width: 100%;
    border: 1px solid #dfe5ee;
    border-radius: 10px;
    padding: 12px 14px;
    font: inherit;
    font-size: 13px;
}

.inventory-provision-button {
    padding: 12px 20px;
    border: 0;
    border-radius: 10px;
    background: #2563eb;
    color: white;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
}

.inventory-provision-button:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.inventory-error {
    margin-top: 8px;
    color: #dc2626;
    font-size: 12px;
}

.inventory-result {
    margin-top: 22px;
    padding: 22px;
    border: 1px solid #cbd5e1;
    border-radius: 12px;
    background: #f8fafc;
}

.inventory-result-title {
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 14px;
}

.inventory-result-label {
    display: block;
    margin: 14px 0 6px;
    color: #64748b;
    font-size: 12px;
    font-weight: 600;
}

.inventory-result-value {
    display: block;
    width: 100%;
    padding: 12px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    background: white;
    overflow-wrap: anywhere;
    font-family: monospace;
    font-size: 13px;
    user-select: all;
}

.inventory-result-warning {
    margin-top: 18px;
    font-size: 12px;
    color: #92400e;
    line-height: 1.6;
}

.inventory-dismiss {
    margin-top: 18px;
    padding: 10px 16px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    background: white;
    cursor: pointer;
    font-weight: 600;
}

/* NFC Card Details */
.inventory-view-button {
    padding: 9px 14px;
    border: 1px solid #dce8e2;
    border-radius: 9px;
    background: #f0f7f2;
    color: #075548;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    white-space: nowrap;
}

.inventory-view-button:hover {
    background: #dceee4;
}

.nfc-drawer-overlay {
    position: fixed;
    inset: 0;
    z-index: 1000;
    display: flex;
    justify-content: flex-end;
    background: rgba(13, 32, 28, 0.42);
}

.nfc-drawer {
    width: min(480px, 100%);
    height: 100%;
    background: #ffffff;
    box-shadow: -15px 0 60px rgba(0, 0, 0, 0.12);
    overflow-y: auto;
    animation: nfcDrawerIn .22s ease-out;
}

@keyframes nfcDrawerIn {
    from {
        transform: translateX(30px);
        opacity: .7;
    }

    to {
        transform: translateX(0);
        opacity: 1;
    }
}

.nfc-drawer-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    padding: 28px;
    border-bottom: 1px solid #edf0ed;
}

.nfc-drawer-eyebrow {
    color: #18806c;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1px;
    margin-bottom: 9px;
}

.nfc-drawer-title {
    font-size: 24px;
    font-weight: 800;
    letter-spacing: -.8px;
    margin: 0;
    color: #142b25;
    overflow-wrap: anywhere;
}

.nfc-drawer-close {
    width: 36px;
    height: 36px;
    flex-shrink: 0;
    border: 1px solid #e6ebe7;
    border-radius: 10px;
    background: #f7f9f7;
    cursor: pointer;
    font-size: 20px;
    color: #475569;
}

.nfc-drawer-body {
    padding: 26px 28px 36px;
}

.nfc-preview-card {
    position: relative;
    min-height: 175px;
    padding: 24px;
    border-radius: 18px;
    background: linear-gradient(135deg, #063c34, #087560);
    color: #ffffff;
    overflow: hidden;
    margin-bottom: 24px;
}

.nfc-preview-card::after {
    content: "";
    position: absolute;
    right: -55px;
    top: -75px;
    width: 220px;
    height: 220px;
    border: 1px solid rgba(255,255,255,.15);
    border-radius: 50%;
}

.nfc-preview-brand {
    font-size: 14px;
    font-weight: 800;
    letter-spacing: .2px;
}

.nfc-preview-bottom {
    position: relative;
    z-index: 1;
    margin-top: 55px;
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 12px;
}

.nfc-preview-number {
    font-size: 13px;
    opacity: .85;
}

.nfc-detail-section {
    margin-top: 28px;
}

.nfc-detail-section h3 {
    font-size: 15px;
    font-weight: 800;
    margin: 0 0 16px;
    color: #172b28;
}

.nfc-detail-row {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding: 13px 0;
    border-bottom: 1px solid #eef1ee;
    font-size: 13px;
}

.nfc-detail-row span:first-child {
    color: #82918b;
}

.nfc-detail-row strong {
    text-align: right;
    color: #172b28;
    overflow-wrap: anywhere;
}

.nfc-url-input {
    width: 100%;
    padding: 12px;
    border: 1px solid #dce8e2;
    border-radius: 10px;
    background: #f8faf8;
    color: #285449;
    font-family: monospace;
    font-size: 12px;
}

.nfc-copy-button {
    margin-top: 10px;
    width: 100%;
    padding: 12px;
    border: 0;
    border-radius: 10px;
    background: #075548;
    color: white;
    font-weight: 750;
    cursor: pointer;
}

.nfc-progress-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 11px 0;
    font-size: 13px;
    color: #374c45;
}

.nfc-progress-indicator {
    width: 26px;
    height: 26px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    border-radius: 50%;
    background: #e9eee9;
    color: #80918a;
    font-size: 12px;
    font-weight: 800;
}

.nfc-progress-indicator.complete {
    background: #ddf3e6;
    color: #08764e;
}

.nfc-warning {
    margin-top: 22px;
    padding: 15px;
    border-radius: 11px;
    background: #fff5e9;
    color: #95601c;
    font-size: 12px;
    line-height: 1.6;
}

@media (max-width: 640px) {
    .nfc-drawer-header,
    .nfc-drawer-body {
        padding-left: 20px;
        padding-right: 20px;
    }
}

/* Interactive Inventory Filters */
.inventory-quick-filters {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 16px 24px;
    background: #fff;
    border-bottom: 1px solid #edf0ed;
}

.inventory-filter-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.inventory-filter-chip {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    border: 1px solid #e4eae6;
    border-radius: 999px;
    padding: 9px 14px;
    background: #f7f9f7;
    color: #657b72;
    font-family: inherit;
    font-size: 12px;
    font-weight: 650;
    cursor: pointer;
    transition:
        background .2s ease,
        color .2s ease,
        transform .2s ease,
        box-shadow .2s ease;
}

.inventory-filter-chip span {
    padding: 3px 7px;
    border-radius: 999px;
    background: rgba(0,0,0,.055);
    font-size: 11px;
}

.inventory-filter-chip:hover {
    color: #075548;
    background: #eaf4ed;
    transform: translateY(-2px);
}

.inventory-filter-chip.selected {
    background: #075548;
    color: #fff;
    border-color: #075548;
    box-shadow: 0 5px 14px rgba(7,85,72,.15);
}

.inventory-filter-chip.selected span {
    background: rgba(255,255,255,.17);
}

.inventory-filter-chip:focus-visible,
.inventory-view-button:focus-visible,
.nfc-copy-button:focus-visible {
    outline: 3px solid #92d6bd;
    outline-offset: 2px;
}

.inventory-updating {
    color: #087560;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
}

/* Subtle interactive motion */
.inventory-stat {
    transition:
        transform .22s ease,
        box-shadow .22s ease,
        border-color .22s ease;
}

.inventory-stat:hover {
    transform: translateY(-4px);
    border-color: #d5e6db;
    box-shadow: 0 12px 28px rgba(9,61,46,.07);
}

.inventory-table tbody tr {
    transition: background .18s ease;
}

.inventory-table tbody tr:hover {
    background: #f0f8f3;
}

.inventory-view-button,
.inventory-provision-button,
.nfc-copy-button {
    transition:
        transform .18s ease,
        background .18s ease,
        box-shadow .18s ease;
}

.inventory-view-button:hover,
.inventory-provision-button:hover,
.nfc-copy-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(5,77,61,.14);
}

.inventory-view-button:active,
.inventory-provision-button:active,
.nfc-copy-button:active,
.inventory-filter-chip:active {
    transform: scale(.97);
}

@media (prefers-reduced-motion: reduce) {
    .inventory-stat,
    .inventory-filter-chip,
    .inventory-table tbody tr,
    .inventory-view-button,
    .inventory-provision-button,
    .nfc-copy-button {
        transition: none;
        transform: none;
    }
}

@media (max-width: 640px) {
    .inventory-quick-filters {
        padding: 14px;
        align-items: flex-start;
        flex-direction: column;
    }

.inventory-filter-feedback {
    display: flex;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
}

.inventory-clear-button {
    border: 0;
    border-radius: 9px;
    background: #eaf3ed;
    color: #075548;
    padding: 10px 14px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: background .2s ease;
}

.inventory-clear-button:hover {
    background: #d7eadf;
}

.inventory-clear-button:focus-visible {
    outline: 3px solid #92d6bd;
    outline-offset: 2px;
}

.inventory-empty-icon {
    font-size: 36px;
    color: #0b6855;
    margin-bottom: 14px;
}

.inventory-empty strong {
    display: block;
    color: #172b28;
    font-size: 16px;
    margin-bottom: 8px;
}

.inventory-empty p {
    color: #82918b;
    margin: 0 0 18px;
    font-size: 13px;
}

@media (prefers-reduced-motion: reduce) {
    .inventory-clear-button {
        transition: none;
    }
}

}

    </style>

    @php
        $stats = $this->stats;
    @endphp

    <header class="inventory-heading">
        <div>
            <div class="inventory-eyebrow">
                Platform Administration
            </div>

            <h1 class="inventory-title">
                NFC Inventory
            </h1>

            <p class="inventory-subtitle">
                Monitor and manage physical NFC cards
                across the NFC Connect platform.
            </p>
        </div>
    </header>


<section class="inventory-provision">
    <h2>Provision New NFC Card</h2>

    <p>
        Generate a new physical NFC card record with
        a unique NFC token and activation code.
    </p>

    <form
        wire:submit="provisionCard"
        class="inventory-provision-form"
    >
        <div class="inventory-provision-field">
            <input
                type="text"
                wire:model="newCardLabel"
                class="inventory-provision-input"
                placeholder="Card label (optional)"
                aria-label="New NFC card label"
                maxlength="100"
            >

            @error('newCardLabel')
                <div class="inventory-error">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <button
            type="submit"
            class="inventory-provision-button"
            wire:loading.attr="disabled"
            wire:target="provisionCard"
        >
            <span wire:loading.remove wire:target="provisionCard">
                + Provision NFC Card
            </span>

            <span wire:loading wire:target="provisionCard">
                Provisioning...
            </span>
        </button>
    </form>

    @if ($lastActivationCode !== null)
        <div class="inventory-result" role="status">
            <div class="inventory-result-title">
                NFC Card Provisioned Successfully
            </div>

            <span class="inventory-result-label">
                Card ID
            </span>

            <div class="inventory-result-value">
                #{{ $lastCardId }}
            </div>

            <span class="inventory-result-label">
                NFC Redirect Path
            </span>

            <div class="inventory-result-value">
                {{ $lastNfcPath }}
            </div>

            <span class="inventory-result-label">
                Activation Code
            </span>

            <div class="inventory-result-value">
                {{ $lastActivationCode }}
            </div>

            <div class="inventory-result-warning">
                Important: Save the activation code securely.
                It cannot be retrieved from the database.

                Do not write the activation code onto the
                physical NFC tag. Only write the NFC URL.
            </div>

            <button
                type="button"
                class="inventory-dismiss"
                wire:click="dismissProvisionResult"
            >
                I've Saved the Code — Dismiss
            </button>
        </div>
    @endif
</section>

    <section class="inventory-stats">
        <div class="inventory-stat">
            <div class="inventory-stat-number">
                {{ number_format($stats['total']) }}
            </div>
            <div class="inventory-stat-label">
                Total NFC Cards
            </div>
        </div>

        <div class="inventory-stat">
            <div class="inventory-stat-number">
                {{ number_format($stats['claimed']) }}
            </div>
            <div class="inventory-stat-label">
                Claimed Cards
            </div>
        </div>

        <div class="inventory-stat">
            <div class="inventory-stat-number">
                {{ number_format($stats['unclaimed']) }}
            </div>
            <div class="inventory-stat-label">
                Unclaimed Cards
            </div>
        </div>

        <div class="inventory-stat">
            <div class="inventory-stat-number">
                {{ number_format($stats['active']) }}
            </div>
            <div class="inventory-stat-label">
                Active Cards
            </div>
        </div>

        <div class="inventory-stat">
            <div class="inventory-stat-number">
                {{ number_format($stats['inactive']) }}
            </div>
            <div class="inventory-stat-label">
                Inactive Cards
            </div>
        </div>
    </section>

    <section class="inventory-panel">
        <div class="inventory-toolbar">
            <div>
                <h2 class="inventory-panel-title">
                    Physical NFC Cards
                </h2>

                <p class="inventory-panel-description">
                    Search, filter and review card inventory.
                </p>
            </div>

            <div class="inventory-controls">
                <input
                    type="search"
                    class="inventory-input"
                    placeholder="Search ID, label or owner..."
                    aria-label="Search NFC cards"
                    wire:model.live.debounce.400ms="search"
                >

                <select
                    class="inventory-select"
                    aria-label="Filter NFC card status"
                    wire:model.live="status"
                >
                    <option value="all">All Cards</option>
                    <option value="claimed">Claimed</option>
                    <option value="unclaimed">Unclaimed</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
        </div>

<div class="inventory-quick-filters">
    <div class="inventory-filter-buttons">
        <button
            type="button"
            class="inventory-filter-chip {{ $status === 'all' ? 'selected' : '' }}"
            wire:click="$set('status', 'all')"
            aria-pressed="{{ $status === 'all' ? 'true' : 'false' }}"
        >
            All Cards
            <span>{{ $stats['total'] }}</span>
        </button>

        <button
            type="button"
            class="inventory-filter-chip {{ $status === 'claimed' ? 'selected' : '' }}"
            wire:click="$set('status', 'claimed')"
            aria-pressed="{{ $status === 'claimed' ? 'true' : 'false' }}"
        >
            Claimed
            <span>{{ $stats['claimed'] }}</span>
        </button>

        <button
            type="button"
            class="inventory-filter-chip {{ $status === 'unclaimed' ? 'selected' : '' }}"
            wire:click="$set('status', 'unclaimed')"
            aria-pressed="{{ $status === 'unclaimed' ? 'true' : 'false' }}"
        >
            Unclaimed
            <span>{{ $stats['unclaimed'] }}</span>
        </button>

        <button
            type="button"
            class="inventory-filter-chip {{ $status === 'active' ? 'selected' : '' }}"
            wire:click="$set('status', 'active')"
            aria-pressed="{{ $status === 'active' ? 'true' : 'false' }}"
        >
            Active
            <span>{{ $stats['active'] }}</span>
        </button>

        <button
            type="button"
            class="inventory-filter-chip {{ $status === 'inactive' ? 'selected' : '' }}"
            wire:click="$set('status', 'inactive')"
            aria-pressed="{{ $status === 'inactive' ? 'true' : 'false' }}"
        >
            Inactive
            <span>{{ $stats['inactive'] }}</span>
        </button>
    </div>


<div class="inventory-filter-feedback">
    @if ($search !== '' || $status !== 'all')
        <button
            type="button"
            class="inventory-clear-button"
            wire:click="clearFilters"
        >
            × Clear filters
        </button>
    @endif

    <span
        class="inventory-updating"
        wire:loading.delay
        wire:target="search,status,clearFilters"
        role="status"
    >
        Updating results...
    </span>
</div>

</div>

        <div class="inventory-table-wrap">
            <table class="inventory-table">
                <thead>
                    <tr>
                        <th>Card</th>
                        <th>Owner</th>
                        <th>Linked Profile</th>
                        <th>Claim Status</th>
                        <th>Activation</th>
                        <th>Created</th>
                        <th>Details</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($this->cards as $card)
                        <tr wire:key="inventory-card-{{ $card->id }}">
                            <td>
                                <div class="inventory-card-name">
                                    {{ $card->label ?: 'Unnamed NFC Card' }}
                                </div>

                                <div class="inventory-secondary">
                                    Card #{{ $card->id }}
                                </div>
                            </td>

                            <td>
                                @if ($card->user)
                                    <div class="inventory-card-name">
                                        {{ $card->user->name }}
                                    </div>

                                    <div class="inventory-secondary">
                                        {{ $card->user->email }}
                                    </div>
                                @else
                                    <span class="inventory-secondary">
                                        Not assigned
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ $card->digitalCard?->display_name ?? 'Not linked' }}
                            </td>

                            <td>
                                @if ($card->claimed_at)
                                    <span class="inventory-badge inventory-badge-blue">
                                        Claimed
                                    </span>
                                @else
                                    <span class="inventory-badge inventory-badge-gray">
                                        Unclaimed
                                    </span>
                                @endif
                            </td>

                            <td>

@if ($card->is_active && ! $card->claimed_at)
    <span class="inventory-badge inventory-badge-orange">
        Needs Review
    </span>
@elseif ($card->is_active)
    <span class="inventory-badge inventory-badge-green">
        Active
    </span>
@else
    <span class="inventory-badge inventory-badge-gray">
        Inactive
    </span>
@endif

                            </td>

                            <td>
                                {{ $card->created_at?->format('d M Y') ?? '-' }}
                            </td>

<td>
    <button
        type="button"
        class="inventory-view-button"
        wire:click="openCard({{ $card->id }})"
    >
        View Details
    </button>
</td>

                        </tr>
                    @empty
                        <tr>

<td colspan="7" class="inventory-empty">
    <div class="inventory-empty-icon">⌕</div>

    <strong>No NFC cards found</strong>

    <p>
        No cards match your current search or filter.
        Try adjusting your criteria.
    </p>

    <button
        type="button"
        class="inventory-clear-button"
        wire:click="clearFilters"
    >
        Show all NFC cards
    </button>
</td>

                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="inventory-pagination">
            {{ $this->cards->links() }}
        </div>
    </section>

    <p class="inventory-note">
        Inventory data is retrieved from the NFC Connect database.
        Manage your NFC inventory, review card details, and provision new cards from this dashboard.
    </p>

@php
    $selectedCard = $this->selectedCard;
@endphp

@if ($selectedCard)
    <div
        class="nfc-drawer-overlay"
        wire:click.self="closeCard"
        x-on:keydown.escape.window="$wire.closeCard()"
    >
        <aside
            class="nfc-drawer"
            role="dialog"
            aria-modal="true"
            aria-labelledby="nfc-card-detail-title"
        >
            <div class="nfc-drawer-header">
                <div>
                    <div class="nfc-drawer-eyebrow">
                        NFC CARD DETAILS
                    </div>

                    <h2
                        class="nfc-drawer-title"
                        id="nfc-card-detail-title"
                    >
                        {{ $selectedCard->label ?: 'Unnamed NFC Card' }}
                    </h2>
                </div>

                <button
                    type="button"
                    class="nfc-drawer-close"
                    wire:click="closeCard"
                    aria-label="Close card details"
                >
                    ×
                </button>
            </div>

            <div class="nfc-drawer-body">
                <div class="nfc-preview-card">
                    <div class="nfc-preview-brand">
                        NFC Connect
                    </div>

                    <div class="nfc-preview-bottom">
                        <div>
                            <div style="font-size:11px;opacity:.7;margin-bottom:5px">
                                PHYSICAL NFC CARD
                            </div>

                            <div style="font-weight:750">
                                {{ $selectedCard->label ?: 'NFC Card' }}
                            </div>
                        </div>

                        <div class="nfc-preview-number">
                            #{{ $selectedCard->id }}
                        </div>
                    </div>
                </div>

                <section class="nfc-detail-section">
                    <h3>Card Information</h3>

                    <div class="nfc-detail-row">
                        <span>Card ID</span>
                        <strong>#{{ $selectedCard->id }}</strong>
                    </div>

                    <div class="nfc-detail-row">
                        <span>Owner</span>
                        <strong>
                            {{ $selectedCard->user?->name ?? 'Not assigned' }}
                        </strong>
                    </div>

                    <div class="nfc-detail-row">
                        <span>Digital Profile</span>
                        <strong>
                            {{ $selectedCard->digitalCard?->display_name ?? 'Not linked' }}
                        </strong>
                    </div>

                    <div class="nfc-detail-row">
                        <span>Claim Status</span>
                        <strong>
                            {{ $selectedCard->claimed_at ? 'Claimed' : 'Unclaimed' }}
                        </strong>
                    </div>

                    <div class="nfc-detail-row">
                        <span>Activation</span>
                        <strong>
                            {{ $selectedCard->is_active ? 'Active' : 'Inactive' }}
                        </strong>
                    </div>

                    <div class="nfc-detail-row">
                        <span>Created</span>
                        <strong>
                            {{ $selectedCard->created_at?->format('d M Y') ?? '-' }}
                        </strong>
                    </div>
                </section>

                <section class="nfc-detail-section">
                    <h3>NFC Redirect URL</h3>

                    <div x-data="{ copied: false }">
                        <input
                            x-ref="nfcUrl"
                            class="nfc-url-input"
                            type="text"
                            readonly
                            aria-label="NFC redirect URL"
                            value="{{ route('nfc.redirect', ['token' => $selectedCard->token]) }}"
                        >

                        <button
                            type="button"
                            class="nfc-copy-button"
                            x-on:click="
                                navigator.clipboard.writeText($refs.nfcUrl.value)
                                    .then(() => { copied = true })
                                    .catch(() => {
                                        copied = false;
                                        $refs.nfcUrl.select();
                                    })
                            "
                        >
                            <span x-show="!copied">Copy NFC URL</span>
                            <span x-show="copied" x-cloak>Copied!</span>
                        </button>
                    </div>
                </section>

@if (
    !$selectedCard->claimed_at &&
    $selectedCard->user_id === null &&
    !$selectedCard->is_active &&
    $selectedCard->activation_code_hash !== null
)
    <section class="nfc-detail-section">
        <h3>Send Activation Email</h3>

        <p style="font-size:13px;color:#64748b;line-height:1.6;">
            Send a secure activation link to the customer.
            The link expires after 14 days.
        </p>

        <form wire:submit="sendActivationInvitation">

            <label
                for="nfc-invitation-email"
                style="display:block;margin:16px 0 8px;font-size:13px;font-weight:600;"
            >
                Customer Email
            </label>

            <input
                id="nfc-invitation-email"
                type="email"
                wire:model="invitationEmail"
                class="inventory-input"
                placeholder="customer@example.com"
                autocomplete="off"
                required
                style="width:100%;margin-bottom:12px;"
            >

            @error('invitationEmail')
                <p style="color:#dc2626;font-size:12px;">
                    {{ $message }}
                </p>
            @enderror

            <button
                type="submit"
                class="inventory-provision-button"
                wire:loading.attr="disabled"
                wire:target="sendActivationInvitation"
                style="width:100%;"
            >
                <span
                    wire:loading.remove
                    wire:target="sendActivationInvitation"
                >
                    Send Activation Email
                </span>

                <span
                    wire:loading
                    wire:target="sendActivationInvitation"
                >
                    Sending...
                </span>
            </button>
        </form>
    </section>
@endif

                <section class="nfc-detail-section">
                    <h3>Activation Progress</h3>

                    @php
                        $progress = [
                            ['label' => 'Card provisioned', 'done' => true],
                            ['label' => 'Claimed by customer', 'done' => $selectedCard->claimed_at !== null],
                            ['label' => 'Digital profile linked', 'done' => $selectedCard->digital_card_id !== null],
                            [
                                'label' => 'Card activated',
                                'done' => $selectedCard->is_active
                                    && $selectedCard->claimed_at !== null
                                    && $selectedCard->digital_card_id !== null,
                            ],
                        ];
                    @endphp

                    @foreach ($progress as $step)
                        <div class="nfc-progress-item">
                            <span class="nfc-progress-indicator {{ $step['done'] ? 'complete' : '' }}">
                                {{ $step['done'] ? '✓' : '○' }}
                            </span>

                            {{ $step['label'] }}
                        </div>
                    @endforeach
                </section>

                @if ($selectedCard->is_active && ! $selectedCard->claimed_at)
                    <div class="nfc-warning">
                        This card has an inconsistent legacy status:
                        Active but unclaimed. It requires administrative
                        review before use.
                    </div>
                @elseif (! $selectedCard->claimed_at)
                    <div class="nfc-warning">
                        This card has not been claimed yet.
                        The customer will need its activation code
                        before linking and activating it.
                    </div>
                @endif
            </div>
        </aside>
    </div>
@endif

</div>
