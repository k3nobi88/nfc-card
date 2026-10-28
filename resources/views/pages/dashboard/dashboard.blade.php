<div class="overview-page">
    <style>
        .overview-page {
            padding: 36px;
            color: #172033;
            font-family: Inter, Arial, sans-serif;
        }

        .overview-eyebrow {
            color: #2563eb;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .overview-title {
            font-size: 30px;
            font-weight: 750;
            letter-spacing: -1px;
            margin: 0 0 8px;
        }

        .overview-subtitle {
            font-size: 14px;
            color: #64748b;
            line-height: 1.6;
            margin: 0;
        }

        .overview-stats {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-top: 32px;
        }

        .overview-stat {
            background: white;
            padding: 26px;
            border: 1px solid #e6eaf0;
            border-radius: 16px;
        }

        .overview-stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .overview-stat-icon {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 12px;
            font-size: 21px;
        }

        .overview-stat-number {
            font-size: 34px;
            font-weight: 750;
            letter-spacing: -1px;
        }

        .overview-stat-label {
            margin-top: 6px;
            color: #64748b;
            font-size: 13px;
        }

        .overview-panel {
            margin-top: 24px;
            background: white;
            padding: 28px;
            border: 1px solid #e6eaf0;
            border-radius: 16px;
        }

        .overview-panel h2 {
            margin: 0 0 8px;
            font-size: 18px;
            font-weight: 700;
        }

        .overview-panel p {
            margin: 0;
            font-size: 13px;
            color: #64748b;
            line-height: 1.6;
        }

        .overview-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 24px;
        }

        .overview-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 650;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid #dfe5ee;
            background: white;
            color: #334155;
        }

        .overview-btn-primary {
            background: #2563eb;
            color: white;
            border-color: #2563eb;
        }

        .overview-btn-danger {
            color: #dc2626;
        }

        @media (max-width: 768px) {
            .overview-page {
                padding: 24px 16px;
            }

            .overview-title {
                font-size: 25px;
            }

            .overview-stats {
                grid-template-columns: 1fr;
                gap: 14px;
            }
        }
    </style>

    <div class="overview-header">
        <div class="overview-eyebrow">
            Workspace Overview
        </div>

        <h1 class="overview-title">
            Welcome back, {{ auth()->user()->name }}!
        </h1>

        <p class="overview-subtitle">
            Here's an overview of your digital identity workspace.
        </p>
    </div>

    <div class="overview-stats">
        <div class="overview-stat">
            <div class="overview-stat-top">
                <div class="overview-stat-icon">▣</div>
                <span style="color: #94a3b8;">↗</span>
            </div>

            <div class="overview-stat-number">
                {{ auth()->user()->digitalCards()->count() }}
            </div>

            <div class="overview-stat-label">
                Digital Business Cards
            </div>
        </div>

        <div class="overview-stat">
            <div class="overview-stat-top">
                <div class="overview-stat-icon">◇</div>
                <span style="color: #94a3b8;">↗</span>
            </div>

            <div class="overview-stat-number">
                {{ auth()->user()->nfcCards()->count() }}
            </div>

            <div class="overview-stat-label">
                Physical NFC Cards
            </div>
        </div>
    </div>

    <section class="overview-panel">
        <h2>Quick Actions</h2>

        <p>
            Access your public digital business card or
            sign out of your workspace.
        </p>

        <div class="overview-actions">
            @php
                $firstCard = auth()->user()
                    ->digitalCards()
                    ->where('is_active', true)
                    ->first();
            @endphp

            @if ($firstCard)
                <a
                    href="{{ route('cards.show', $firstCard->slug) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="overview-btn overview-btn-primary"
                >
                    ↗ View My Digital Card
                </a>
            @endif

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    type="submit"
                    class="overview-btn overview-btn-danger"
                >
                    Sign out
                </button>
            </form>
        </div>
    </section>
</div>
