<div class="workspace-select-page">
    <style>
        .workspace-select-page {
            padding: 48px 36px;
            max-width: 1050px;
            margin: 0 auto;
            font-family: Inter, Arial, sans-serif;
            color: #172033;
        }

        .ws-eyebrow {
            color: #2563eb;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
        }

        .ws-title {
            font-size: 32px;
            font-weight: 750;
            letter-spacing: -1px;
            margin: 12px 0;
        }

        .ws-subtitle {
            font-size: 14px;
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 34px;
        }

        .ws-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .ws-card {
            background: white;
            border: 1px solid #e6eaf0;
            border-radius: 18px;
            padding: 28px;
            text-align: left;
            cursor: pointer;
            transition: border-color .2s, transform .2s;
            width: 100%;
            color: inherit;
        }

        .ws-card:hover {
            border-color: #2563eb;
            transform: translateY(-2px);
        }

        .ws-card:focus-visible {
            outline: 3px solid #93c5fd;
            outline-offset: 2px;
        }

        .ws-icon {
            width: 54px;
            height: 54px;
            border-radius: 14px;
            background: #eff6ff;
            color: #2563eb;
            display: grid;
            place-items: center;
            font-size: 24px;
            margin-bottom: 22px;
        }

        .ws-name {
            font-size: 19px;
            font-weight: 750;
            margin-bottom: 8px;
        }

        .ws-type {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 22px;
        }

        .ws-action {
            color: #2563eb;
            font-size: 13px;
            font-weight: 700;
        }

        .ws-empty {
            background: white;
            padding: 30px;
            border: 1px solid #e6eaf0;
            border-radius: 16px;
            color: #64748b;
        }

        @media (max-width: 768px) {
            .workspace-select-page {
                padding: 28px 16px;
            }

            .ws-grid {
                grid-template-columns: 1fr;
            }

            .ws-title {
                font-size: 26px;
            }
        }
    </style>

    <div class="ws-eyebrow">NFC Connect Workspace</div>

    <h1 class="ws-title">Choose your workspace</h1>

    <p class="ws-subtitle">
        Select the account you want to manage.
        You can switch between your workspaces later.
    </p>

    @if ($accounts->isEmpty())
        <div class="ws-empty">
            No active workspace found.
            Please contact your administrator.
        </div>
    @else
        <div class="ws-grid">
            @foreach ($accounts as $account)
                <button
                    type="button"
                    class="ws-card"
                    wire:key="workspace-{{ $account->id }}"
                    wire:click="selectWorkspace({{ $account->id }})"
                    wire:loading.attr="disabled"
                >
                    <div class="ws-icon">
                        {{ $account->type === 'business' ? '▦' : '◉' }}
                    </div>

                    <div class="ws-name">
                        {{ $account->name }}
                    </div>

                    <div class="ws-type">
                        {{ $account->type === 'business'
                            ? 'Business Workspace'
                            : 'Personal Workspace' }}
                    </div>

                    <div class="ws-action">
                        Open Workspace →
                    </div>
                </button>
            @endforeach
        </div>
    @endif
</div>
