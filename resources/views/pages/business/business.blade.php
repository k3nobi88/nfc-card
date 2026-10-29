<div class="business-page">
    <style>
        .business-page {
            padding: 36px;
            color: #172033;
        }

        .business-heading {
            margin-bottom: 30px;
        }

        .business-eyebrow {
            color: #2563eb;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .business-title {
            margin: 10px 0;
            font-size: 30px;
            font-weight: 750;
        }

        .business-subtitle {
            color: #64748b;
            font-size: 14px;
        }

        .business-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .business-stat {
            background: white;
            border: 1px solid #e6eaf0;
            border-radius: 16px;
            padding: 28px;
        }

        .business-stat-value {
            font-size: 36px;
            font-weight: 750;
        }

        .business-stat-label {
            color: #64748b;
            margin-top: 10px;
            font-size: 14px;
        }

        .business-empty {
            background: white;
            border: 1px solid #e6eaf0;
            border-radius: 16px;
            padding: 32px;
            color: #64748b;
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            .business-page {
                padding: 24px 16px;
            }

            .business-stats {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <header class="business-heading">
        <div class="business-eyebrow">
            Business Workspace
        </div>

        <h1 class="business-title">
            {{ $account?->name ?? 'Business Portal' }}
        </h1>

        <p class="business-subtitle">
            Manage your company's digital business cards.
        </p>
    </header>

    @if ($account)
        <div class="business-stats">
            <div class="business-stat">
                <div class="business-stat-value">
                    {{ $employeesCount }}
                </div>

                <div class="business-stat-label">
                    Total Team Members
                </div>
            </div>

            <div class="business-stat">
                <div class="business-stat-value">
                    {{ $cardsCount }}
                </div>

                <div class="business-stat-label">
                    Total Digital Cards
                </div>
            </div>
        </div>
    @else
        <div class="business-empty">
            You don't have an active Business Account yet.
            Contact your administrator to get access.
        </div>
    @endif
</div>
