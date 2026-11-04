<div class="nfc-manager">
    <style>
        .nfc-manager {
            max-width: 1280px;
            margin: 0 auto;
            padding: 32px 36px 60px;
            color: #172033;
        }

        .nfc-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 28px;
        }

        .nfc-header h1 {
            margin: 0 0 8px;
            font-size: 27px;
            font-weight: 750;
            letter-spacing: -.7px;
        }

        .nfc-header p {
            margin: 0;
            color: #718096;
            font-size: 13px;
        }

        .nfc-btn {
            padding: 11px 17px;
            border: 0;
            border-radius: 9px;
            background: #2563eb;
            color: white;
            font-size: 13px;
            font-weight: 650;
            cursor: pointer;
            white-space: nowrap;
        }

        .nfc-btn:hover {
            background: #1d4ed8;
        }

        .nfc-btn:disabled {
            opacity: .6;
            cursor: wait;
        }

        .nfc-btn-secondary {
            background: #f1f5f9;
            color: #475569;
        }

        .nfc-btn-secondary:hover {
            background: #e2e8f0;
        }

        .nfc-success {
            padding: 14px 18px;
            margin-bottom: 20px;
            background: #ecfdf5;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            color: #166534;
            font-size: 13px;
        }

        .nfc-claim-panel {
            background: white;
            border: 1px solid #dbe5f5;
            border-radius: 14px;
            padding: 24px;
            margin-bottom: 22px;
        }

        .nfc-claim-panel h2 {
            margin: 0 0 6px;
            font-size: 17px;
        }

        .nfc-claim-panel p {
            margin: 0 0 20px;
            color: #718096;
            font-size: 13px;
        }

        .nfc-claim-label {
            display: block;
            margin-bottom: 8px;
            font-size: 12px;
            font-weight: 650;
        }

        .nfc-claim-controls {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .nfc-claim-input {
            width: 100%;
            max-width: 410px;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            font-size: 13px;
        }

        .nfc-claim-input:focus {
            outline: 2px solid #bfdbfe;
            border-color: #2563eb;
        }

        .nfc-error {
            margin-top: 8px;
            color: #dc2626;
            font-size: 12px;
        }

        .nfc-list {
            background: white;
            border: 1px solid #e3e9f2;
            border-radius: 15px;
            overflow: hidden;
        }

        .nfc-list-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 24px;
        }

        .nfc-list-header h2 {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
        }

        .nfc-count {
            background: #eff4ff;
            color: #2563eb;
            border-radius: 20px;
            padding: 6px 11px;
            font-size: 12px;
            font-weight: 650;
        }

        .nfc-table-head,
        .nfc-card-row {
            display: grid;
            grid-template-columns: 2fr 1.5fr 1fr 110px;
            align-items: center;
            gap: 16px;
            padding: 16px 24px;
        }

        .nfc-table-head {
            background: #f8fafc;
            border-top: 1px solid #edf1f6;
            border-bottom: 1px solid #edf1f6;
            color: #8490a3;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .nfc-card-row {
            min-height: 90px;
            border-bottom: 1px solid #edf1f6;
        }

        .nfc-card-row:last-child {
            border-bottom: 0;
        }

        .nfc-card-identity {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
        }

        .nfc-card-icon {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            border-radius: 11px;
            background: #edf3ff;
            color: #2563eb;
            display: grid;
            place-items: center;
            font-size: 12px;
            font-weight: 800;
        }

        .nfc-card-name {
            display: block;
            color: #172033;
            font-size: 13px;
            font-weight: 700;
        }

        .nfc-card-sub {
            display: block;
            margin-top: 5px;
            color: #94a3b8;
            font-size: 11px;
        }

        .nfc-profile {
            color: #475569;
            font-size: 13px;
        }

        .nfc-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            width: fit-content;
        }

        .nfc-status.active {
            background: #e8f8ef;
            color: #15803d;
        }

        .nfc-status.inactive {
            background: #fff3e6;
            color: #b45309;
        }

        .nfc-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .nfc-action {
            color: #2563eb;
            text-decoration: none;
            font-size: 12px;
            font-weight: 650;
        }

        .nfc-action:hover {
            text-decoration: underline;
        }

        .nfc-muted {
            color: #94a3b8;
            font-size: 12px;
        }

        .nfc-empty {
            text-align: center;
            padding: 65px 24px;
        }

        .nfc-empty strong {
            display: block;
            margin-bottom: 8px;
            font-size: 15px;
        }

        .nfc-empty p {
            color: #94a3b8;
            font-size: 13px;
        }

        @media (max-width: 760px) {
            .nfc-manager {
                padding: 24px 16px;
            }

            .nfc-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .nfc-table-head {
                display: none;
            }

            .nfc-card-row {
                grid-template-columns: 1fr 1fr;
                row-gap: 18px;
            }

            .nfc-card-identity {
                grid-column: 1 / -1;
            }

            .nfc-claim-input {
                max-width: none;
            }
        }
    </style>



@php
    $activeAccountId = session('active_account_id');

    if ($activeAccountId === null) {
        $cards = collect();
    } else {
        $cards = auth()->user()
            ->nfcCards()
            ->where(function ($query) use ($activeAccountId) {
                // NFC cards assigned to the current workspace.
                $query->where('account_id', $activeAccountId)

                    // Compatibility for older linked NFC cards.
                    ->orWhere(function ($legacyQuery) use ($activeAccountId) {
                        $legacyQuery
                            ->whereNull('account_id')
                            ->whereNotNull('digital_card_id')
                            ->whereHas('digitalCard', function ($profileQuery) use ($activeAccountId) {
                                $profileQuery->where('account_id', $activeAccountId);
                            });
                    });
            })
            ->with('digitalCard')
            ->latest()
            ->get();
    }
@endphp


    <header class="nfc-header">
        <div>
            <h1>My NFC Cards</h1>
            <p>Manage your claimed physical cards and linked profiles.</p>
        </div>

        <button
            type="button"
            class="nfc-btn"
            wire:click="$toggle('showRegisterForm')"
        >
            + Claim NFC Card
        </button>
    </header>

    @if ($showRegisterForm)
        <section class="nfc-claim-panel">
            <h2>Claim a physical NFC card</h2>
            <p>
                Enter the activation code provided with your card.
            </p>

            <form wire:submit="registerNfcCard">
                <label for="activation-code" class="nfc-claim-label">
                    Activation Code
                </label>

                <div class="nfc-claim-controls">
                    <input
                        id="activation-code"
                        type="text"
                        class="nfc-claim-input"
                        wire:model="activationCode"
                        placeholder="32-character activation code"
                        autocomplete="off"
                        autocapitalize="characters"
                        spellcheck="false"
                        maxlength="100"
                        required
                    >

                    <button
                        type="submit"
                        class="nfc-btn"
                        wire:loading.attr="disabled"
                        wire:target="registerNfcCard"
                    >
                        <span wire:loading.remove wire:target="registerNfcCard">
                            Claim Card
                        </span>
                        <span wire:loading wire:target="registerNfcCard">
                            Verifying...
                        </span>
                    </button>

                    <button
                        type="button"
                        class="nfc-btn nfc-btn-secondary"
                        wire:click="$set('showRegisterForm', false)"
                    >
                        Cancel
                    </button>
                </div>

                @error('activationCode')
                    <div class="nfc-error" role="alert">
                        {{ $message }}
                    </div>
                @enderror
            </form>
        </section>
    @endif

    <section class="nfc-list">
        <div class="nfc-list-header">
            <h2>Your Cards</h2>
            <span class="nfc-count">
                {{ $cards->count() }} Total
            </span>
        </div>

        <div class="nfc-table-head">
            <span>Card</span>
            <span>Linked Profile</span>
            <span>Status</span>
            <span>Action</span>
        </div>

        @forelse ($cards as $card)
            <div
                class="nfc-card-row"
                wire:key="nfc-card-{{ $card->id }}"
            >
                <div class="nfc-card-identity">
                    <div class="nfc-card-icon">NFC</div>

                    <div>
                        <span class="nfc-card-name">
                            {{ $card->label ?: 'NFC Card #' . $card->id }}
                        </span>
                        <span class="nfc-card-sub">
                            Card ID #{{ $card->id }}
                        </span>
                    </div>
                </div>

                <div class="nfc-profile">
                    {{ $card->digitalCard?->display_name ?? 'Not linked' }}
                </div>

                <div>
                    <span class="nfc-status {{ $card->is_active ? 'active' : 'inactive' }}">
                        <span class="nfc-dot"></span>
                        {{ $card->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>

                <div>
                    @if ($card->is_active && $card->digitalCard?->is_active)
                        <a
                            href="{{ route('nfc.redirect', $card->token) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="nfc-action"
                        >
                            Open Profile &rarr;
                        </a>
                    @else
                        <span class="nfc-muted">Not ready</span>
                    @endif

<button
    type="button"
    wire:click="startLinkingProfile({{ $card->id }})"
    class="nfc-action"
    style="
        display: block;
        padding: 0;
        margin-top: 8px;
        background: none;
        border: none;
        cursor: pointer;
    "
>
    {{ $card->digital_card_id ? 'Change Profile' : 'Link Profile' }}
</button>

@if ($card->is_active || $card->digital_card_id)
    <button
        type="button"
        wire:click="toggleNfcStatus({{ $card->id }})"
        wire:loading.attr="disabled"
        wire:target="toggleNfcStatus({{ $card->id }})"
        class="nfc-action"
        style="
            display: block;
            margin-top: 10px;
            padding: 0;
            background: none;
            border: none;
            cursor: pointer;
            color: {{ $card->is_active ? '#dc2626' : '#16a34a' }};
        "
    >
        {{ $card->is_active ? 'Deactivate NFC' : 'Activate NFC' }}
    </button>
@endif

                </div>
            </div>

@if ($linkingNfcCardId === $card->id)
    <div class="nfc-claim-panel" style="
        margin: 0 24px 16px;
        padding: 20px;
        background: #f8fafc;
    ">
        <h2>Link Digital Profile</h2>
        <p>Select the profile for this NFC card.</p>

        <form wire:submit="linkDigitalProfile({{ $card->id }})">
            <div class="nfc-claim-controls">
                <select
                    wire:model="selectedDigitalCardId"
                    class="nfc-claim-input"
                    required
                >
                    <option value="">Select a digital profile</option>

                    @foreach (auth()->user()->digitalCards()->orderBy('display_name')->get() as $profile)
                        <option value="{{ $profile->id }}">
                            {{ $profile->display_name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="nfc-btn">
                    Save Profile
                </button>

                <button
                    type="button"
                    wire:click="cancelLinkingProfile"
                    class="nfc-btn nfc-btn-secondary"
                >
                    Cancel
                </button>
            </div>

            @error('selectedDigitalCardId')
                <div class="nfc-error">{{ $message }}</div>
            @enderror
        </form>
    </div>
@endif

        @empty
            <div class="nfc-empty">
                <strong>No NFC cards yet</strong>
                <p>
                    Claim your first physical card using
                    its activation code.
                </p>
            </div>
        @endforelse
    </section>
</div>
