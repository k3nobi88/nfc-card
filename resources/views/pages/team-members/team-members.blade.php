<div class="team-page">
    <style>
        .team-page {
            padding: 36px;
            color: #172033;
        }

        .team-heading {
            margin-bottom: 30px;
        }

        .team-eyebrow {
            color: #2563eb;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .team-title {
            font-size: 30px;
            font-weight: 750;
            margin: 10px 0;
        }

        .team-subtitle {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
        }

        .team-card {
            background: white;
            border: 1px solid #e6eaf0;
            border-radius: 16px;
            overflow: hidden;
        }

        .team-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 24px;
            border-bottom: 1px solid #e6eaf0;
        }

        .team-card-header h2 {
            margin: 0;
            font-size: 18px;
        }

        .team-count {
            color: #64748b;
            font-size: 13px;
        }

        .team-table-wrapper {
            overflow-x: auto;
        }

        .team-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .team-table th {
            background: #f8fafc;
            color: #64748b;
            font-size: 12px;
            font-weight: 650;
            padding: 16px 24px;
        }

        .team-table td {
            padding: 18px 24px;
            border-top: 1px solid #f1f5f9;
            font-size: 14px;
        }

        .team-member {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .team-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #dbeafe;
            color: #2563eb;
            display: grid;
            place-items: center;
            font-weight: 700;
            flex-shrink: 0;
        }

        .team-role {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 12px;
            font-weight: 650;
            text-transform: capitalize;
        }

        .team-empty {
            padding: 40px 24px;
            text-align: center;
            color: #64748b;
        }

        @media (max-width: 768px) {
            .team-page {
                padding: 24px 16px;
            }

            .team-card-header {
                padding: 20px;
            }

            .team-table th,
            .team-table td {
                padding: 16px;
            }
        }

.team-invite-card {
    background: #fff;
    border: 1px solid #e6eaf0;
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 24px;
}

.team-invite-title {
    font-size: 18px;
    font-weight: 700;
    margin: 0 0 8px;
}

.team-invite-description {
    color: #64748b;
    font-size: 14px;
    margin: 0 0 24px;
}

.team-invite-grid {
    display: grid;
    grid-template-columns: 1fr 200px;
    gap: 16px;
    margin-bottom: 20px;
}

.team-field label {
    display: block;
    font-size: 13px;
    font-weight: 650;
    margin-bottom: 8px;
}

.team-input {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid #dbe1ea;
    border-radius: 10px;
    font-size: 14px;
    background: #fff;
}

.team-input:focus {
    outline: 2px solid #bfdbfe;
    border-color: #0056ff;
}

.team-invite-button {
    background: #0056ff;
    color: #fff;
    padding: 12px 20px;
    border: none;
    border-radius: 10px;
    font-weight: 650;
    cursor: pointer;
}

.team-invite-button:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.team-error {
    color: #dc2626;
    font-size: 12px;
    margin-top: 6px;
}

.team-success {
    padding: 14px 16px;
    background: #ecfdf5;
    color: #047857;
    border-radius: 10px;
    margin-bottom: 20px;
    font-size: 14px;
}

@media (max-width: 768px) {
    .team-invite-grid {
        grid-template-columns: 1fr;
    }
}

.team-pending-card {
    margin-top: 24px;
    background: #ffffff;
    border: 1px solid #e6eaf0;
    border-radius: 16px;
    overflow: hidden;
}

.team-pending-status {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    background: #fffbeb;
    color: #b45309;
    font-size: 12px;
    font-weight: 650;
}

.team-pending-email {
    font-weight: 600;
    overflow-wrap: anywhere;
}

.team-pending-expiry {
    color: #64748b;
    font-size: 13px;
}

.team-revoke-button {
    padding: 8px 14px;
    background: #fff;
    color: #dc2626;
    border: 1px solid #fecaca;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}

.team-revoke-button:hover {
    background: #fef2f2;
}

.team-revoke-button:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

/* NFC Connect — Premium Team Management Polish */

.team-page {
    --team-green: #075548;
    --team-ink: #15352d;
    --team-muted: #73877f;
    --team-border: #e1e9e3;

    max-width: 1540px;
    margin: 0 auto;
    padding: 32px 36px 48px;
    color: var(--team-ink);
    font-family: Inter, ui-sans-serif, system-ui, sans-serif;
}

.team-eyebrow {
    color: #087661;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.4px;
}

.team-title {
    color: var(--team-ink);
    font-size: clamp(28px, 3vw, 38px);
    font-weight: 820;
    letter-spacing: -1.3px;
}

.team-subtitle,
.team-invite-description,
.team-count {
    color: var(--team-muted);
}

.team-card,
.team-pending-card,
.team-invite-card {
    border: 1px solid var(--team-border);
    border-radius: 20px;
    background: #fff;
    box-shadow: 0 7px 25px rgba(27, 54, 40, .025);
}

.team-invite-title,
.team-card-header h2 {
    color: var(--team-ink);
    font-weight: 800;
    letter-spacing: -.4px;
}

.team-input {
    min-height: 48px;
    border: 1px solid #d7e5dc;
    border-radius: 11px;
    color: var(--team-ink);
    transition: border-color .2s, box-shadow .2s;
}

.team-input:focus {
    outline: none;
    border-color: var(--team-green);
    box-shadow: 0 0 0 3px rgba(7, 85, 72, .1);
}

.team-invite-button {
    min-height: 46px;
    padding: 12px 20px;
    border-radius: 11px;
    background: var(--team-green);
    color: #fff;
    font-size: 13px;
    font-weight: 750;
    transition: background .2s, transform .2s;
}

.team-invite-button:hover:not(:disabled) {
    background: #08715f;
    transform: translateY(-1px);
}

.team-invite-button:focus-visible,
.team-revoke-button:focus-visible {
    outline: 3px solid #83cbb2;
    outline-offset: 3px;
}

.team-avatar {
    background: #e8f3ec;
    color: var(--team-green);
    font-weight: 800;
}

.team-role {
    background: #e4f4e9;
    color: #086748;
    font-weight: 750;
}

.team-table th {
    background: #f8faf7;
    color: #80958a;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: .5px;
}

.team-table td {
    border-top-color: #edf2ee;
    color: var(--team-ink);
}

.team-table tbody tr:hover {
    background: #fafcf9;
}

.team-pending-status {
    background: #fff2e8;
    color: #a45e27;
}

@media (max-width: 768px) {
    .team-page {
        padding: 23px 16px 40px;
    }

    .team-invite-card {
        padding: 20px;
    }

    .team-card-header {
        gap: 12px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .team-invite-button,
    .team-input {
        transition: none;
    }
}

    </style>

    <header class="team-heading">
        <div class="team-eyebrow">
            Business Workspace
        </div>

        <h1 class="team-title">
            Team Members
        </h1>

        <p class="team-subtitle">
            Manage members of {{ $account->name }}.
        </p>
    </header>

@if (session('success'))
    <div class="team-success" role="status">
        {{ session('success') }}
    </div>
@endif

<div class="team-invite-card">
    <h2 class="team-invite-title">
        Invite Team Member
    </h2>

    <p class="team-invite-description">
        Invite employees or administrators to join
        {{ $account->name }}.
    </p>

    <form wire:submit="inviteMember">
        <div class="team-invite-grid">

            <div class="team-field">
                <label for="inviteEmail">
                    Email Address
                </label>

                <input
                    id="inviteEmail"
                    type="email"
                    class="team-input"
                    placeholder="employee@company.com"
                    wire:model="inviteEmail"
                    autocomplete="email"
                    required
                >

                @error('inviteEmail')
                    <div class="team-error">
                        {{ $message }}
                    </div>
                @enderror

                @error('email')
                    <div class="team-error">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="team-field">
                <label for="inviteRole">
                    Assign Role
                </label>

                <select
                    id="inviteRole"
                    class="team-input"
                    wire:model="inviteRole"
                >
                    <option value="employee">
                        Employee
                    </option>

                    @if ($account->pivot->role === 'owner')
                        <option value="admin">
                            Admin
                        </option>
                    @endif
                </select>

                @error('role')
                    <div class="team-error">
                        {{ $message }}
                    </div>
                @enderror
            </div>

        </div>

        <button
            type="submit"
            class="team-invite-button"
            wire:loading.attr="disabled"
            wire:target="inviteMember"
        >
            <span wire:loading.remove wire:target="inviteMember">
                Send Invitation
            </span>

            <span wire:loading wire:target="inviteMember">
                Sending...
            </span>
        </button>
    </form>
</div>

    <div class="team-card">
        <div class="team-card-header">
            <h2>Company Team</h2>

            <span class="team-count">

{{ $members->count() }} {{ \Illuminate\Support\Str::plural('Member', $members->count()) }}

            </span>
        </div>

        <div class="team-table-wrapper">
            <table class="team-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($members as $member)
                        <tr wire:key="team-member-{{ $member->id }}">
                            <td>
                                <div class="team-member">
                                    <div class="team-avatar">
                                        {{ strtoupper(substr($member->name, 0, 1)) }}
                                    </div>

                                    <strong>{{ $member->name }}</strong>
                                </div>
                            </td>

                            <td>{{ $member->email }}</td>
<td>
    @if (
        $account->pivot->role === 'owner'
        && $member->pivot->role !== 'owner'
    )
        <select
            class="team-input"
            style="max-width: 140px;"
            wire:change="changeMemberRole({{ $member->id }}, $event.target.value)"
            wire:confirm="Are you sure you want to change this member's role?"
            wire:loading.attr="disabled"
            wire:target="changeMemberRole"
        >
            <option
                value="employee"
                @selected($member->pivot->role === 'employee')
            >
                Employee
            </option>

            <option
                value="admin"
                @selected($member->pivot->role === 'admin')
            >
                Admin
            </option>
        </select>
    @else
        <span class="team-role">
            {{ ucfirst($member->pivot->role) }}
        </span>
    @endif
</td>

<td>
    @if (
        $account->pivot->role === 'owner'
        && $member->pivot->role !== 'owner'
    )
        <button
            type="button"
            class="team-revoke-button"
            wire:click="removeTeamMember({{ $member->id }})"
            wire:confirm="Are you sure you want to remove this member from the company?"
            wire:loading.attr="disabled"
            wire:target="removeTeamMember"
        >
            Remove
        </button>
    @else
        <span style="color: #94a3b8;">—</span>
    @endif
</td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="team-empty">
                                No team members found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

<div class="team-pending-card">
    <div class="team-card-header">
        <h2>Pending Invitations</h2>

        <span class="team-count">
            {{ $pendingInvitations->count() }} Pending
        </span>
    </div>

    <div class="team-table-wrapper">
        <table class="team-table">
            <thead>
                <tr>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Expires At</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($pendingInvitations as $invitation)
                    <tr wire:key="invitation-{{ $invitation->id }}">
                        <td>{{ $invitation->email }}</td>
                        <td>{{ ucfirst($invitation->role) }}</td>
                        <td>
                            {{ $invitation->expires_at->format('d M Y, h:i A') }}
                        </td>
                        <td>
                            <span class="team-pending-status">
                                Pending
                            </span>
                        </td>

<td>
    <button
        type="button"
        class="team-revoke-button"
        wire:click="revokeInvitation({{ $invitation->id }})"
        wire:confirm="Are you sure you want to revoke this invitation?"
        wire:loading.attr="disabled"
        wire:target="revokeInvitation"
    >
        Revoke
    </button>
</td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="team-empty">
                            No pending invitations.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</div>
