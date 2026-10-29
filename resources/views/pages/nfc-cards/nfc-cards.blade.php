<div>
    <style>
        .nfc-page {
            max-width: 1200px;
            margin: 0 auto;
        }

        .nfc-page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 28px;
        }

        .nfc-page-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #172033;
            margin: 0 0 8px;
        }

        .nfc-page-header p {
            color: #64748b;
            font-size: 14px;
            margin: 0;
        }

        .nfc-summary {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 24px;
        }

        .nfc-summary-label {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .nfc-summary-number {
            font-size: 32px;
            font-weight: 700;
            color: #172033;
        }

        .nfc-list-section {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
        }

        .nfc-list-section h2 {
            font-size: 18px;
            color: #172033;
            margin: 0 0 10px;
        }

        .nfc-list-section p {
            font-size: 14px;
            color: #64748b;
            margin: 0;
        }

        @media (max-width: 640px) {
            .nfc-page-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>

    <div class="nfc-page">

        <!-- Page Header -->
        <div class="nfc-page-header">
            <div>
                <h1>My NFC Cards</h1>
                <p>
                    Manage your physical NFC cards
                    and linked digital profiles.
                </p>
            </div>
        </div>

        
<!-- Register NFC Card Button -->
<div style="margin-bottom: 20px;">
    <button
        type="button"
        wire:click="$toggle('showRegisterForm')"
        style="
            background: #2563eb;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        "
    >
        + Register NFC Card
    </button>
</div>

<!-- Success Message -->
@if (session()->has('success'))
    <div style="
        background: #dcfce7;
        color: #166534;
        padding: 14px 18px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 14px;
    ">
        {{ session('success') }}
    </div>
@endif

<!-- Register NFC Card Form -->
@if ($showRegisterForm)
    <div style="
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
    ">
        <h2 style="margin: 0 0 8px; color: #172033;">
            Register New NFC Card
        </h2>

        <p style="color: #64748b; font-size: 14px; margin-bottom: 20px;">
            Register a new NFC card and optionally link it to a digital profile.
        </p>

        <form wire:submit="registerNfcCard">

            <label
                for="digital-card-id"
                style="display: block; margin-bottom: 8px; font-weight: 600;"
            >
                Linked Digital Profile
            </label>

            <select
                id="digital-card-id"
                wire:model="selectedDigitalCardId"
                style="
                    width: 100%;
                    padding: 12px;
                    border: 1px solid #cbd5e1;
                    border-radius: 8px;
                    margin-bottom: 20px;
                    background: white;
                "
            >
                <option value="">No Profile (Link Later)</option>

                @foreach (auth()->user()->digitalCards()->orderBy('display_name')->get() as $profile)
                    <option value="{{ $profile->id }}">
                        {{ $profile->display_name }}
                    </option>
                @endforeach
            </select>

            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    wire:target="registerNfcCard"
                    style="
                        background: #2563eb;
                        color: white;
                        border: none;
                        border-radius: 8px;
                        padding: 12px 20px;
                        cursor: pointer;
                    "
                >
                    Register Card
                </button>

                <button
                    type="button"
                    wire:click="$set('showRegisterForm', false)"
                    style="
                        background: white;
                        color: #334155;
                        border: 1px solid #cbd5e1;
                        border-radius: 8px;
                        padding: 12px 20px;
                        cursor: pointer;
                    "
                >
                    Cancel
                </button>
            </div>

        </form>
    </div>
@endif


        <!-- Summary -->
        <div class="nfc-summary">
            <div class="nfc-summary-label">
                Total NFC Cards
            </div>

            <div class="nfc-summary-number">
                {{ auth()->user()->nfcCards()->count() }}
            </div>
        </div>

        
<!-- NFC Cards Listing -->
<div class="nfc-list-section">
    <h2>Your NFC Cards</h2>

    @php
        $nfcCards = auth()->user()
            ->nfcCards()
            ->with('digitalCard')
            ->latest()
            ->get();
    @endphp

    @forelse ($nfcCards as $card)
        <div style="
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
            margin-top: 16px;
        ">

            <div style="
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 12px;
                margin-bottom: 16px;
            ">
                <strong style="color: #172033; font-size: 16px;">
                    NFC Card #{{ $card->id }}
                </strong>

                <span style="
                    background: {{ $card->is_active ? '#dcfce7' : '#fee2e2' }};
                    color: {{ $card->is_active ? '#15803d' : '#b91c1c' }};
                    padding: 6px 12px;
                    border-radius: 20px;
                    font-size: 12px;
                    font-weight: 600;
                ">
                    {{ $card->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>

            <div style="margin-bottom: 12px;">
                <p style="font-size: 12px; margin-bottom: 4px;">
                    Linked Digital Profile
                </p>

                <strong style="font-size: 14px; color: #172033;">
                    {{ $card->digitalCard?->display_name ?? 'Not Linked' }}
                </strong>
            </div>

            <div style="margin-bottom: 12px;">
                <p style="font-size: 12px; margin-bottom: 4px;">
                    NFC Token
                </p>

                <code style="font-size: 13px; color: #334155;">
                    ••••••••{{ substr($card->token, -8) }}
                </code>
            </div>

            <a
                href="{{ url('/n/' . $card->token) }}"
                target="_blank"
                rel="noopener noreferrer"
                style="
                    display: inline-block;
                    margin-top: 8px;
                    padding: 10px 16px;
                    background: #2563eb;
                    color: white;
                    border-radius: 8px;
                    text-decoration: none;
                    font-size: 13px;
                    font-weight: 600;
                "
            >
                Test NFC URL ↗
            </a>

        </div>
    @empty
        <p style="margin-top: 16px;">
            You haven't registered any NFC cards yet.
        </p>
    @endforelse

</div>


    </div>
</div>
