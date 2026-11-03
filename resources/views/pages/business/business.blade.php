<div class="biz-overview">
    <style>
        .biz-overview {
            max-width: 1320px;
            margin: 0 auto;
            padding: 32px 36px 56px;
            color: #14213b;
        }

        .biz-overview * {
            box-sizing: border-box;
        }

        .biz-hero {
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 24px;
            min-height: 218px;
            padding: 38px 42px;
            border-radius: 20px;
            background: linear-gradient(115deg, #101d3d, #153c95);
            color: white;
        }

        .biz-hero::after {
            content: "";
            position: absolute;
            width: 360px;
            height: 360px;
            right: -70px;
            top: -160px;
            border: 65px solid rgba(255,255,255,.06);
            border-radius: 50%;
            pointer-events: none;
        }

        .biz-hero-content {
            position: relative;
            z-index: 1;
        }

        .biz-kicker {
            font-size: 11px;
            font-weight: 750;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #a9c4ff;
        }

        .biz-hero h1 {
            margin: 14px 0 10px;
            font-size: clamp(25px, 2.5vw, 34px);
            font-weight: 750;
            letter-spacing: -1px;
            line-height: 1.2;
        }

        .biz-hero p {
            color: #c4d4f3;
            font-size: 14px;
            margin: 0;
            line-height: 1.6;
        }

        .biz-hero-action {
            position: relative;
            z-index: 1;
            flex-shrink: 0;
            background: white;
            color: #17409b;
            padding: 13px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: transform .2s, background .2s;
        }

        .biz-hero-action:hover {
            transform: translateY(-2px);
            background: #eaf1ff;
        }

        .biz-section-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin: 30px 0 16px;
        }

        .biz-section-head h2 {
            margin: 0;
            font-size: 18px;
            font-weight: 750;
            letter-spacing: -.4px;
        }

        .biz-section-note {
            font-size: 12px;
            color: #8490a5;
        }

        .biz-stat-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .biz-stat-card {
            background: white;
            border: 1px solid #e6eaf2;
            border-radius: 16px;
            padding: 22px 24px;
            min-height: 155px;
            transition: transform .2s, box-shadow .2s;
        }

        .biz-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(20,40,80,.05);
        }

        .biz-stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .biz-stat-label {
            font-size: 13px;
            font-weight: 550;
            color: #64748b;
        }

        .biz-stat-icon {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: #edf3ff;
            color: #245de0;
            font-size: 18px;
            font-weight: 750;
        }

        .biz-stat-icon.green {
            background: #e8f8f0;
            color: #159765;
        }

        .biz-stat-icon.purple {
            background: #f1edff;
            color: #7854d8;
        }

        .biz-stat-value {
            margin-top: 19px;
            font-size: 35px;
            font-weight: 780;
            line-height: 1;
            letter-spacing: -1.5px;
            font-variant-numeric: tabular-nums;
        }

        .biz-action-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .biz-action-card {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 22px;
            background: white;
            border: 1px solid #e6eaf2;
            border-radius: 15px;
            text-decoration: none;
            color: #14213b;
            transition: border-color .2s, transform .2s;
        }

        .biz-action-card:hover {
            border-color: #9ebaff;
            transform: translateY(-2px);
        }

        .biz-action-icon {
            display: grid;
            place-items: center;
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            border-radius: 13px;
            background: #edf3ff;
            color: #245de0;
            font-size: 23px;
        }

        .biz-action-copy {
            flex: 1;
            min-width: 0;
        }

        .biz-action-copy strong {
            display: block;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .biz-action-copy small {
            display: block;
            color: #77849a;
            font-size: 12px;
            line-height: 1.5;
        }

        .biz-action-arrow {
            color: #8a98ad;
            font-size: 21px;
        }

        .biz-bottom-panel {
            margin-top: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 22px 26px;
            border: 1px solid #e4e9f3;
            border-radius: 15px;
            background: #edf3fc;
        }

        .biz-bottom-panel strong {
            display: block;
            font-size: 14px;
            margin-bottom: 6px;
        }

        .biz-bottom-panel p {
            font-size: 12px;
            color: #64748b;
            margin: 0;
            line-height: 1.6;
        }

        .biz-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            flex-shrink: 0;
            padding: 9px 12px;
            border-radius: 100px;
            background: #dcfce7;
            color: #166534;
            font-size: 12px;
            font-weight: 700;
        }

        .biz-status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #16a34a;
        }

        .biz-empty {
            padding: 30px;
            border: 1px solid #e6eaf2;
            border-radius: 16px;
            background: white;
            color: #64748b;
        }

        @media (max-width: 900px) {
            .biz-stat-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .biz-overview {
                padding: 20px 16px 36px;
            }

            .biz-hero {
                flex-direction: column;
                align-items: flex-start;
                padding: 28px 24px;
            }

            .biz-stat-grid,
            .biz-action-grid {
                grid-template-columns: 1fr;
            }

            .biz-bottom-panel {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    @if ($account)

        <section class="biz-hero">
            <div class="biz-hero-content">
                <div class="biz-kicker">
                    NFC Connect / Business Workspace
                </div>

                <h1>{{ $account->name }}</h1>

                <p>
                    Manage your team, digital identities,
                    and business connections in one place.
                </p>
            </div>

            <a
                href="{{ route('dashboard.digital-cards') }}"
                class="biz-hero-action"
            >
                View Digital Cards &rarr;
            </a>
        </section>

        <div class="biz-section-head">
            <h2>Overview</h2>
            <span class="biz-section-note">
                Company statistics
            </span>
        </div>

        <section class="biz-stat-grid">
            <div class="biz-stat-card">
                <div class="biz-stat-top">
                    <span class="biz-stat-label">
                        Team Members
                    </span>
                    <span class="biz-stat-icon">
                        &#9783;
                    </span>
                </div>

                <div class="biz-stat-value">
                    {{ $employeesCount }}
                </div>
            </div>

            <div class="biz-stat-card">
                <div class="biz-stat-top">
                    <span class="biz-stat-label">
                        Digital Cards
                    </span>
                    <span class="biz-stat-icon purple">
                        &#9672;
                    </span>
                </div>

                <div class="biz-stat-value">
                    {{ $cardsCount }}
                </div>
            </div>

            <div class="biz-stat-card">
                <div class="biz-stat-top">
                    <span class="biz-stat-label">
                        Active Cards
                    </span>
                    <span class="biz-stat-icon green">
                        &#10003;
                    </span>
                </div>

                <div class="biz-stat-value">
                    {{ $activeCardsCount }}
                </div>
            </div>
        </section>

        <div class="biz-section-head">
            <h2>Quick Actions</h2>
            <span class="biz-section-note">
                Manage your workspace
            </span>
        </div>

        <section class="biz-action-grid">
            @if (in_array($account->pivot->role, ['owner', 'admin'], true))
                <a
                    href="{{ route('dashboard.business.team-members') }}"
                    class="biz-action-card"
                >
                    <span class="biz-action-icon">
                        &#9783;
                    </span>

                    <span class="biz-action-copy">
                        <strong>Team Management</strong>
                        <small>
                            Manage employees, roles and invitations.
                        </small>
                    </span>

                    <span class="biz-action-arrow">&rarr;</span>
                </a>
            @endif

            <a
                href="{{ route('dashboard.digital-cards') }}"
                class="biz-action-card"
            >
                <span class="biz-action-icon">
                    &#9672;
                </span>

                <span class="biz-action-copy">
                    <strong>Digital Business Cards</strong>
                    <small>
                        View and manage company digital profiles.
                    </small>
                </span>

                <span class="biz-action-arrow">&rarr;</span>
            </a>
        </section>

        <section class="biz-bottom-panel">
            <div>
                <strong>Your business workspace</strong>
                <p>
                    Your company account is active and
                    ready for team and digital card management.
                </p>
            </div>

            <span class="biz-status">
                <span class="biz-status-dot"></span>
                Active Account
            </span>
        </section>

    @else

        <div class="biz-empty">
            <h2>No Active Business Workspace</h2>
            <p>
                You don't have an active Business Account yet.
                Contact your administrator to get access.
            </p>
        </div>

    @endif
</div>
