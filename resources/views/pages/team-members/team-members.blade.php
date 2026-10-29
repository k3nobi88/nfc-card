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

    <div class="team-card">
        <div class="team-card-header">
            <h2>Company Team</h2>

            <span class="team-count">
                {{ $members->count() }} Members
            </span>
        </div>

        <div class="team-table-wrapper">
            <table class="team-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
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
                                <span class="team-role">
                                    {{ $member->pivot->role }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="team-empty">
                                No team members found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
