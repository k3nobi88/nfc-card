<div class="digital-cards-page">
    <style>
        .digital-cards-page {
            padding: 36px;
            font-family: Inter, Arial, sans-serif;
            color: #172033;
        }

        .dc-header {
            margin-bottom: 30px;
        }

        .dc-eyebrow {
            color: #2563eb;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .dc-title {
            font-size: 30px;
            font-weight: 750;
            letter-spacing: -1px;
            margin: 0 0 8px;
        }

        .dc-subtitle {
            font-size: 14px;
            color: #64748b;
            line-height: 1.6;
        }

        .dc-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

/* Personal Workspace - Header Alignment */
.dc-personal-header {
    max-width: 900px;
    margin: 0 auto 30px;
}

.dc-personal-header .dc-eyebrow {
    margin-bottom: 12px;
}

.dc-personal-header .dc-title {
    font-size: 32px;
    letter-spacing: -1.2px;
    margin-bottom: 10px;
}

.dc-personal-header .dc-subtitle {
    font-size: 14px;
    color: #64748b;
}

/* Premium Personal Digital Card Layout */
.dc-personal-grid {
    grid-template-columns: minmax(0, 1fr);
    max-width: 900px;
    margin: 0 auto;
}

.dc-personal-grid .dc-card {
    padding: 36px;
    border: 1px solid #dbe5f5;
    border-radius: 22px;
    background: linear-gradient(
        135deg,
        #ffffff 65%,
        #eff6ff 100%
    );
    box-shadow: 0 12px 36px rgba(15, 23, 42, 0.05);
}

        .dc-card {
            background: #ffffff;
            border: 1px solid #e6eaf0;
            border-radius: 16px;
            padding: 26px;
        }

/* Personal Workspace - Compact Actions */
.dc-personal-grid .dc-card > div[style*="margin-top: 12px"] {
    display: inline-block;
    margin-right: 10px;
    vertical-align: middle;
}

.dc-personal-grid .dc-view-btn {
    margin-right: 10px;
    margin-bottom: 12px;
}

.dc-personal-grid .dc-cancel-button {
    padding: 12px 16px;
    font-size: 13px;
    border-radius: 10px;
    transition: background 0.2s;
}

.dc-personal-grid .dc-cancel-button:hover {
    background: #f1f5f9;
}

/* Personal Workspace - Premium Profile Identity */
.dc-personal-grid .dc-avatar {
    width: 76px;
    height: 76px;
    border-radius: 20px;
    font-size: 30px;
    background: linear-gradient(135deg, #dbeafe, #bfdbfe);
    color: #2563eb;
    box-shadow: 0 8px 24px rgba(37, 99, 235, 0.12);
}

.dc-personal-grid .dc-card-top {
    margin-bottom: 20px;
}

.dc-personal-grid .dc-name {
    font-size: 28px;
    letter-spacing: -0.8px;
    margin-bottom: 8px;
}

.dc-personal-grid .dc-role {
    font-size: 14px;
    margin-bottom: 16px;
}

.dc-personal-grid .dc-slug {
    display: inline-flex;
    padding: 9px 14px;
    border-radius: 9px;
    background: #eff6ff;
    color: #2563eb;
    font-size: 13px;
    font-weight: 600;
}

/* Personal Workspace - Premium Stats */
.dc-personal-grid .dc-details {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 26px;
}

.dc-personal-grid .dc-details > div {
    background: #f4f7fc;
    border: 1px solid #e6edf7;
    border-radius: 14px;
    padding: 20px;
    transition: all 0.2s ease;
}

.dc-personal-grid .dc-details > div:hover {
    background: #eff6ff;
    border-color: #bfdbfe;
    transform: translateY(-2px);
}

.dc-personal-grid .dc-detail-label {
    font-size: 12px;
    color: #64748b;
    margin-bottom: 12px;
}

.dc-personal-grid .dc-detail-value {
    font-size: 26px;
    font-weight: 750;
    color: #172033;
    letter-spacing: -0.7px;
}

@media (max-width: 600px) {
    .dc-personal-grid .dc-details {
        grid-template-columns: 1fr;
    }
}

        .dc-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 22px;
        }

        .dc-avatar {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            background: #dbeafe;
            color: #2563eb;
            border-radius: 14px;
            font-size: 22px;
            font-weight: 750;
        }

        .dc-status {
            display: inline-flex;
            align-items: center;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 650;
        }

        .dc-status.active {
            background: #dcfce7;
            color: #15803d;
        }

        .dc-status.inactive {
            background: #f1f5f9;
            color: #64748b;
        }

        .dc-name {
            font-size: 19px;
            font-weight: 750;
            margin: 0 0 6px;
        }

        .dc-role {
            font-size: 13px;
            color: #64748b;
            margin: 0 0 12px;
        }

        .dc-slug {
            font-size: 12px;
            color: #2563eb;
            overflow-wrap: anywhere;
        }

        .dc-divider {
            height: 1px;
            background: #e6eaf0;
            margin: 24px 0;
        }

        .dc-details {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 24px;
        }

        .dc-detail-label {
            font-size: 11px;
            color: #94a3b8;
            margin-bottom: 5px;
        }

        .dc-detail-value {
            font-size: 14px;
            font-weight: 700;
        }

        .dc-view-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #2563eb;
            color: #ffffff;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 650;
        }

        .dc-private-note {
            font-size: 12px;
            color: #64748b;
        }

        .dc-empty {
            padding: 50px 24px;
            background: #ffffff;
            border: 1px solid #e6eaf0;
            border-radius: 16px;
            text-align: center;
        }

        .dc-empty h2 {
            font-size: 18px;
            margin-bottom: 8px;
        }

        .dc-empty p {
            font-size: 13px;
            color: #64748b;
        }

        @media (max-width: 900px) {
            .dc-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .digital-cards-page {
                padding: 24px 16px;
            }

            .dc-title {
                font-size: 25px;
            }
        }
    </style>


@php
    // Get the selected workspace only if the user belongs to it.
    $activeAccount = auth()->user()
        ->accounts()
        ->whereKey(session('active_account_id'))
        ->where('status', 'active')
        ->first();

    $cards = collect();

    if ($activeAccount) {
        $role = $activeAccount->pivot->role;

        // Personal workspace: owner only.
        // Business workspace: members of the selected company.
        $canView = (
            $activeAccount->type === 'personal'
            && $role === 'owner'
        ) || (
            $activeAccount->type === 'business'
            && in_array($role, ['owner', 'admin', 'employee'], true)
        );

        if ($canView) {
            $query = $activeAccount
                ->digitalCards()
                ->withCount([
                    'socialLinks',
                    'customLinks',
                    'nfcCards',
                ])
                ->latest();

            // Employees can only view their own cards.
            if (
                $activeAccount->type === 'business'
                && $role === 'employee'
            ) {
                $query->where('user_id', auth()->id());
            }

            $cards = $query->get();
        }
    }
@endphp


    <div class="dc-header {{ $activeAccount?->type === 'personal' ? 'dc-personal-header' : '' }}">
        <div class="dc-eyebrow">Your Workspace</div>

        <h1 class="dc-title">My Digital Cards</h1>

        <p class="dc-subtitle">
            View and manage your digital business card profiles.
        </p>
    </div>


<style>
    .dc-create-toolbar {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 24px;
    }

    .dc-create-button {
        padding: 12px 20px;
        border: none;
        border-radius: 10px;
        background: #2563eb;
        color: white;
        font-size: 13px;
        font-weight: 650;
        cursor: pointer;
    }

    .dc-create-form {
        background: #ffffff;
        border: 1px solid #e6eaf0;
        border-radius: 16px;
        padding: 26px;
        margin-bottom: 24px;
    }

    .dc-form-title {
        margin: 0 0 20px;
        font-size: 18px;
        font-weight: 700;
    }

    .dc-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .dc-form-field label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .dc-form-input {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #dfe5ee;
        border-radius: 10px;
        font-size: 14px;
        box-sizing: border-box;
    }

    .dc-form-input:focus {
        outline: none;
        border-color: #2563eb;
    }

    .dc-form-error {
        margin-top: 6px;
        color: #dc2626;
        font-size: 12px;
    }

    .dc-form-actions {
        display: flex;
        gap: 10px;
        margin-top: 24px;
    }

    .dc-cancel-button {
        padding: 12px 20px;
        border: 1px solid #dfe5ee;
        border-radius: 10px;
        background: white;
        cursor: pointer;
    }

    .dc-success {
        background: #dcfce7;
        color: #166534;
        padding: 14px 18px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    @media (max-width: 768px) {
        .dc-form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

@if (session()->has('success'))
    <div class="dc-success" role="status">
        {{ session('success') }}
    </div>
@endif


@if (session()->has('error'))
    <div
        role="alert"
        style="
            background: #fee2e2;
            color: #991b1b;
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
        "
    >
        {{ session('error') }}
    </div>
@endif


@if ($activeAccount && ($activeAccount->type !== 'personal' || $cards->isEmpty()))
    <div class="dc-create-toolbar">
        <button
            type="button"
            class="dc-create-button"
            wire:click="$toggle('showCreateForm')"
        >
            {{ $showCreateForm ? 'Close Form' : '+ Create Digital Card' }}
        </button>
    </div>
@endif


@if ($showCreateForm && $activeAccount && ($activeAccount->type !== 'personal' || $cards->isEmpty()))
    <section class="dc-create-form">

        <h2 class="dc-form-title">
            Create New Digital Card
        </h2>

        <form wire:submit="createCard">

            <div class="dc-form-grid">

                <div class="dc-form-field">
                    <label for="displayName">
                        Display Name *
                    </label>

                    <input
                        id="displayName"
                        type="text"
                        class="dc-form-input"
                        placeholder="e.g. John Doe"
                        wire:model="displayName"
                        required
                    >

                    @error('displayName')
                        <div class="dc-form-error">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="dc-form-field">
                    <label for="slug">
                        Profile URL Slug *
                    </label>

                    <input
                        id="slug"
                        type="text"
                        class="dc-form-input"
                        placeholder="e.g. john-doe"
                        wire:model="slug"
                        required
                    >

                    @error('slug')
                        <div class="dc-form-error">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="dc-form-field">
                    <label for="jobTitle">
                        Job Title
                    </label>

                    <input
                        id="jobTitle"
                        type="text"
                        class="dc-form-input"
                        placeholder="e.g. Software Developer"
                        wire:model="jobTitle"
                    >

                    @error('jobTitle')
                        <div class="dc-form-error">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="dc-form-field">
                    <label for="company">
                        Company
                    </label>

                    <input
                        id="company"
                        type="text"
                        class="dc-form-input"
                        placeholder="e.g. My Company"
                        wire:model="company"
                    >

                    @error('company')
                        <div class="dc-form-error">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

            </div>

            <div class="dc-form-actions">
                <button
                    type="submit"
                    class="dc-create-button"
                    wire:loading.attr="disabled"
                    wire:target="createCard"
                >
                    <span wire:loading.remove wire:target="createCard">
                        Create Card
                    </span>

                    <span wire:loading wire:target="createCard">
                        Creating...
                    </span>
                </button>

                <button
                    type="button"
                    class="dc-cancel-button"
                    wire:click="$set('showCreateForm', false)"
                >
                    Cancel
                </button>
            </div>

        </form>
    </section>
@endif


@if ($editingCardId !== null)
    <section class="dc-create-form" wire:key="edit-card-form">

        <h2 class="dc-form-title">
            Edit Digital Card
        </h2>

        <form wire:submit="updateCard">

            <div class="dc-form-grid">

                <div class="dc-form-field">
                    <label for="editDisplayName">
                        Display Name *
                    </label>

                    <input
                        id="editDisplayName"
                        type="text"
                        class="dc-form-input"
                        wire:model="editDisplayName"
                        required
                    >

                    @error('editDisplayName')
                        <div class="dc-form-error">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="dc-form-field">
                    <label for="editSlug">
                        Profile URL Slug *
                    </label>

                    <input
                        id="editSlug"
                        type="text"
                        class="dc-form-input"
                        wire:model="editSlug"
                        required
                    >

                    @error('editSlug')
                        <div class="dc-form-error">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="dc-form-field">
                    <label for="editJobTitle">
                        Job Title
                    </label>

                    <input
                        id="editJobTitle"
                        type="text"
                        class="dc-form-input"
                        wire:model="editJobTitle"
                    >

                    @error('editJobTitle')
                        <div class="dc-form-error">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="dc-form-field">
                    <label for="editCompany">
                        Company
                    </label>

                    <input
                        id="editCompany"
                        type="text"
                        class="dc-form-input"
                        wire:model="editCompany"
                    >

                    @error('editCompany')
                        <div class="dc-form-error">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

            </div>

            <div class="dc-form-actions">
                <button
                    type="submit"
                    class="dc-create-button"
                    wire:loading.attr="disabled"
                    wire:target="updateCard"
                >
                    <span wire:loading.remove wire:target="updateCard">
                        Save Changes
                    </span>

                    <span wire:loading wire:target="updateCard">
                        Saving...
                    </span>
                </button>

                <button
                    type="button"
                    class="dc-cancel-button"
                    wire:click="cancelEdit"
                >
                    Cancel
                </button>
            </div>

        </form>
    </section>
@endif


    @if ($cards->isEmpty())
        <div class="dc-empty">
            <h2>No digital cards yet</h2>

            <p>
                Your digital business cards will appear here
                once you create them.
            </p>
        </div>
    @else
        <div class="dc-grid {{ $activeAccount?->type === 'personal' ? 'dc-personal-grid' : '' }}">
            @foreach ($cards as $card)
                <article class="dc-card" wire:key="digital-card-{{ $card->id }}">
                    <div class="dc-card-top">
                        <div class="dc-avatar">
                            {{ strtoupper(substr($card->display_name, 0, 1)) }}
                        </div>

                        @if ($card->is_active)
                            <span class="dc-status active">Active</span>
                        @else
                            <span class="dc-status inactive">Inactive</span>
                        @endif
                    </div>

                    <h2 class="dc-name">
                        {{ $card->display_name }}
                    </h2>

                    <p class="dc-role">
                        {{ $card->job_title ?: 'No job title' }}

                        @if ($card->company)
                            · {{ $card->company }}
                        @endif
                    </p>

                    <div class="dc-slug">
                        /cards/{{ $card->slug }}
                    </div>

                    <div class="dc-divider"></div>

                    <div class="dc-details">
                        <div>
                            <div class="dc-detail-label">Social Links</div>
                            <div class="dc-detail-value">
                                {{ $card->social_links_count }}
                            </div>
                        </div>

                        <div>
                            <div class="dc-detail-label">Custom Links</div>
                            <div class="dc-detail-value">
                                {{ $card->custom_links_count }}
                            </div>
                        </div>

                        <div>
                            <div class="dc-detail-label">Linked NFC Cards</div>
                            <div class="dc-detail-value">
                                {{ $card->nfc_cards_count }}
                            </div>
                        </div>
                    </div>

                    @if ($card->is_active)
                        <a
                            href="{{ route('cards.show', $card->slug) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="dc-view-btn"
                        >
                            ↗ View Public Profile
                        </a>
                    @else
                        <p class="dc-private-note">
                            This profile is currently inactive.
                        </p>
                    @endif

<div style="margin-top: 12px;">
    <button
        type="button"
        class="dc-cancel-button"
        wire:click="startEdit({{ $card->id }})"
    >
        ✎ Edit Profile
    </button>
</div>


<!-- Activate / Deactivate Digital Card -->
<div style="margin-top: 12px;">
    <button
        type="button"
        class="dc-cancel-button"
        wire:click="toggleCardStatus({{ $card->id }})"
        wire:confirm="Are you sure you want to change this card's status?"
        style="color: {{ $card->is_active ? '#dc2626' : '#15803d' }};"
    >
        @if ($card->is_active)
            Deactivate Card
        @else
            Activate Card
        @endif
    </button>
</div>


<!-- Delete Digital Card -->
<div style="margin-top: 12px;">
    <button
        type="button"
        class="dc-cancel-button"
        wire:click="deleteCard({{ $card->id }})"
        wire:confirm="Are you sure you want to permanently delete this digital card? This action cannot be undone."
        wire:loading.attr="disabled"
        wire:target="deleteCard({{ $card->id }})"
        style="color: #dc2626;"
    >
        Delete Card
    </button>
</div>


                </article>
            @endforeach
        </div>
    @endif
</div>
