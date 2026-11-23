<div class="ws-select-page">
    <style>
        .ws-select-page {
            --ws-ink: #142f28;
            --ws-green: #075548;
            --ws-green-2: #0c7863;
            --ws-muted: #71867c;
            --ws-line: #e4ebe5;
            --ws-orange: #ff795c;
            width: 100%;
            max-width: 1240px;
            margin: 0 auto;
            padding: clamp(26px, 3.5vw, 52px);
            color: var(--ws-ink);
        }
        .ws-select-page *, .ws-select-page *::before, .ws-select-page *::after { box-sizing: border-box; }
        .ws-select-intro { display: flex; justify-content: space-between; align-items: center; gap: 24px; margin-bottom: 30px; animation: ws-rise .48s both; }
        .ws-eyebrow { font-size: 11px; font-weight: 800; letter-spacing: 1.6px; color: var(--ws-green-2); text-transform: uppercase; margin: 0 0 12px; }
        .ws-title { margin: 0; font-size: clamp(29px, 3vw, 42px); line-height: 1.12; font-weight: 800; letter-spacing: -1.8px; }
        .ws-subtitle { font-size: 14px; line-height: 1.75; color: var(--ws-muted); max-width: 620px; margin: 14px 0 0; }
        .ws-intro-mark { width: 76px; height: 76px; flex: none; display: grid; place-items: center; border-radius: 25px; background: #e1efe7; color: var(--ws-green); position: relative; }
        .ws-intro-mark::after { content: ''; position: absolute; width: 92px; height: 92px; border: 1px solid #d6e6dc; border-radius: 30px; }
        .ws-intro-mark svg { width: 34px; height: 34px; }
        .ws-section-head { display: flex; justify-content: space-between; align-items: baseline; gap: 12px; margin-bottom: 16px; }
        .ws-section-title { font-size: 16px; font-weight: 800; letter-spacing: -.3px; margin: 0; }
        .ws-section-count { font-size: 12px; color: var(--ws-muted); }
        .ws-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
        .ws-card {
            appearance: none;
            position: relative;
            isolation: isolate;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            min-height: 310px;
            width: 100%;
            padding: 26px;
            overflow: hidden;
            text-align: left;
            font: inherit;
            color: var(--ws-ink);
            cursor: pointer;
            border: 1px solid var(--ws-line);
            border-radius: 23px;
            background: #fff;
            box-shadow: 0 4px 17px rgba(7, 56, 42, .025);
            animation: ws-rise .55s both;
            transition: transform .28s cubic-bezier(.2,.8,.2,1), box-shadow .28s, border-color .28s, background .28s;
        }
        .ws-card::before {
            content: '';
            position: absolute;
            z-index: -1;
            width: 235px;
            height: 235px;
            top: -132px;
            right: -104px;
            border-radius: 50%;
            border: 1px solid rgba(7,85,72,.13);
            box-shadow: 0 0 0 48px rgba(7,85,72,.018), 0 0 0 105px rgba(7,85,72,.012);
            transition: transform .4s ease;
        }
        .ws-card::after {
            content: '';
            position: absolute;
            z-index: -1;
            inset: -150%;
            background: linear-gradient(115deg, transparent 44%, rgba(24,142,106,.055) 50%, transparent 56%);
            transform: translateX(-35%);
            transition: transform .7s ease;
            pointer-events: none;
        }
        .ws-card:hover { transform: perspective(1200px) translateY(-7px) rotateX(1deg); box-shadow: 0 22px 42px rgba(7, 56, 42, .095); border-color: #b6d7c4; }
        .ws-card:hover::before { transform: translate(-15px, 12px); }
        .ws-card:hover::after { transform: translateX(35%); }
        .ws-card:active { transform: translateY(-2px) scale(.99); }
        .ws-card:focus-visible { outline: 3px solid #75c9a5; outline-offset: 4px; }
        .ws-card:disabled { cursor: wait; }
        .ws-card.is-current { border-color: #8fbda7; background: linear-gradient(138deg, #fff 55%, #f2f9f3); }
        .ws-card[data-kind="business"] .ws-icon { background: #e5f1e8; color: #08614e; }
        .ws-card[data-kind="personal"] .ws-icon { background: #fff0ea; color: #b65339; }
        .ws-card-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; margin-bottom: 40px; }
        .ws-icon { width: 58px; height: 58px; border-radius: 17px; display: grid; place-items: center; }
        .ws-icon svg { width: 28px; height: 28px; }
        .ws-status { display: inline-flex; align-items: center; gap: 7px; border: 1px solid #e1ebe4; border-radius: 999px; background: #f3f8f4; padding: 7px 10px; color: #547668; font-size: 10px; font-weight: 800; white-space: nowrap; }
        .ws-status::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: #43b78e; }
        .ws-status.current { background: #e0f5e7; color: #075548; border-color: #c8e9d4; }
        .ws-name { font-size: clamp(19px,2vw,24px); font-weight: 800; letter-spacing: -.7px; line-height: 1.25; overflow-wrap: anywhere; margin: 0 0 7px; }
        .ws-kind { font-size: 12px; font-weight: 750; letter-spacing: .2px; color: var(--ws-green-2); margin-bottom: 13px; }
        .ws-description { max-width: 360px; font-size: 13px; line-height: 1.65; color: var(--ws-muted); margin: 0 0 28px; }
        .ws-spacer { flex: 1; }
        .ws-card-bottom { padding-top: 17px; border-top: 1px solid #eaf0e9; display: flex; align-items: center; justify-content: space-between; gap: 8px; }
        .ws-action { display: inline-flex; gap: 9px; align-items: center; font-size: 13px; font-weight: 800; color: var(--ws-green); }
        .ws-action svg { width: 17px; height: 17px; transition: transform .25s ease; }
        .ws-card:hover .ws-action svg { transform: translateX(5px); }
        .ws-go { background: #e9f5ed; color: #086048; border-radius: 50%; width: 37px; height: 37px; display: grid; place-items: center; }
        .ws-go svg { width: 18px; height: 18px; }
        .ws-spinner { display: inline-block; width: 14px; height: 14px; border: 2px solid #b4d7c6; border-top-color: #075548; border-radius: 50%; animation: ws-spin .7s linear infinite; vertical-align: middle; margin-right: 7px; }
        .ws-empty { display: flex; align-items: flex-start; gap: 15px; border: 1px solid #eadac9; background: #fffaf4; border-radius: 19px; padding: 24px; color: #8b623f; }
        .ws-empty svg { width: 26px; height: 26px; flex-shrink: 0; }
        .ws-empty strong { display: block; margin-bottom: 5px; color: #764d29; }
        .ws-empty p { margin: 0; font-size: 13px; line-height: 1.65; }
        .ws-foot { display: flex; align-items: center; gap: 12px; margin-top: 22px; padding: 17px 18px; border: 1px solid #e2ebe3; border-radius: 15px; background: rgba(255,255,255,.7); color: #698276; font-size: 12px; line-height: 1.6; animation: ws-rise .65s .1s both; }
        .ws-foot svg { width: 20px; height: 20px; flex-shrink: 0; color: #0d8066; }
        @keyframes ws-rise { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes ws-spin { to { transform: rotate(360deg); } }
        @media (max-width: 820px) { .ws-grid { grid-template-columns: 1fr; } .ws-card { min-height: 275px; } .ws-card-top { margin-bottom: 25px; } }
        @media (max-width: 600px) { .ws-select-page { padding: 24px 16px 36px; } .ws-intro-mark { display: none; } .ws-title { letter-spacing: -.9px; } .ws-card { padding: 22px; border-radius: 19px; } .ws-section-head { flex-wrap: wrap; } }
        @media (prefers-reduced-motion: reduce) {
            .ws-select-page *, .ws-select-page *::before, .ws-select-page *::after { animation: none !important; transition: none !important; }
            .ws-card:hover, .ws-card:active { transform: none; }
        }

/* ========================================
   NFC CONNECT — OBSIDIAN LIME
   WORKSPACE SELECTION V2
   ======================================== */

.ws-select-page {
    --ws-ink: #171B25;
    --ws-green: #171B25;
    --ws-green-2: #2957D4;
    --ws-muted: #647084;
    --ws-line: #E2E7EF;
    --ws-orange: #D8FA53;
}

/* Heading */
.ws-eyebrow {
    color: #2957D4;
}

.ws-title,
.ws-section-title,
.ws-name {
    color: #171B25;
}

.ws-subtitle,
.ws-description,
.ws-section-count {
    color: #647084;
}

/* Workspace cards */
.ws-card {
    background: #FFFFFF;
    border-color: #E2E7EF;
    box-shadow: 0 8px 28px rgba(23,27,37,.04);
}

.ws-card::before {
    border-color: rgba(80,120,247,.18);
    box-shadow:
        0 0 0 48px rgba(80,120,247,.025),
        0 0 0 105px rgba(216,250,83,.025);
}

.ws-card::after {
    background: linear-gradient(
        115deg,
        transparent 44%,
        rgba(80,120,247,.045) 50%,
        transparent 56%
    );
}

.ws-card:hover {
    border-color: #BFC9D8;
    box-shadow: 0 18px 38px rgba(23,27,37,.09);
}

/* Currently selected workspace */
.ws-card.is-current {
    border-color: #D8FA53;
    background: linear-gradient(
        135deg,
        #FFFFFF 55%,
        #F6FBE8
    );
}

/* Workspace type icons */
.ws-card[data-kind="business"] .ws-icon {
    background: #E8EEFF;
    color: #2957D4;
}

.ws-card[data-kind="personal"] .ws-icon {
    background: #F0F6DB;
    color: #171B25;
}

/* Availability badges */
.ws-status {
    background: #F4F6FA;
    border-color: #E2E7EF;
    color: #536074;
}

.ws-status::before {
    background: #5078F7;
}

.ws-status.current {
    background: #D8FA53;
    border-color: #D8FA53;
    color: #171B25;
}

.ws-status.current::before {
    background: #171B25;
}

/* Workspace details */
.ws-kind {
    color: #2957D4;
}

.ws-card-bottom {
    border-top-color: #E2E7EF;
}

.ws-action {
    color: #171B25;
}

.ws-go {
    background: #D8FA53;
    color: #171B25;
}

/* Bottom information */
.ws-foot {
    background: #FFFFFF;
    border-color: #E2E7EF;
    color: #647084;
}

.ws-foot svg {
    color: #2957D4;
}

/* Loading and keyboard accessibility */
.ws-spinner {
    border-color: #D5DCE6;
    border-top-color: #2957D4;
}

.ws-card:focus-visible {
    outline: 3px solid #5078F7;
    outline-offset: 4px;
}

    </style>

    <header class="ws-select-intro">
        <div>
            <p class="ws-eyebrow">NFC Connect / Your workspace</p>
            <h1 class="ws-title">Where would you like to work<span style="color:var(--ws-orange)">?</span></h1>
            <p class="ws-subtitle">Choose the space you want to manage. Your digital profiles, NFC cards and team access stay organised in their own workspace.</p>
        </div>
        <div class="ws-intro-mark" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/>
            </svg>
        </div>
    </header>

    <section aria-labelledby="ws-list-title">
        <div class="ws-section-head">
            <h2 class="ws-section-title" id="ws-list-title">Available workspaces</h2>
            <span class="ws-section-count">{{ $accounts->count() }} {{ $accounts->count() === 1 ? 'workspace' : 'workspaces' }}</span>
        </div>

        @if ($accounts->isEmpty())
            <div class="ws-empty" role="status">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"/><path d="M12 7v6m0 4h.01"/>
                </svg>
                <div>
                    <strong>No active workspace available</strong>
                    <p>Your account does not currently have access to an active workspace. Contact your administrator if you believe this is a mistake.</p>
                </div>
            </div>
        @else
            <div class="ws-grid">
                @foreach ($accounts as $account)
                    @php
                        $isBusiness = $account->type === 'business';
                        $isCurrent = (int) session('active_account_id') === (int) $account->id;
                    @endphp
                    <button
                        type="button"
                        class="ws-card {{ $isCurrent ? 'is-current' : '' }}"
                        style="animation-delay: {{ min($loop->index, 5) * 70 }}ms"
                        data-kind="{{ $isBusiness ? 'business' : 'personal' }}"
                        wire:key="ws-card-{{ $account->id }}"
                        wire:click="selectWorkspace({{ $account->id }})"
                        wire:loading.attr="disabled"
                        wire:target="selectWorkspace({{ $account->id }})"
                        aria-label="{{ $isCurrent ? 'Continue in' : 'Open' }} {{ $account->name }} workspace"
                        aria-pressed="{{ $isCurrent ? 'true' : 'false' }}"
                    >
                        <div class="ws-card-top">
                            <span class="ws-icon" aria-hidden="true">
                                @if ($isBusiness)
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="7" width="18" height="14" rx="2"/><path d="M8 7V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v3M3 13h18M10 13v2h4v-2"/>
                                    </svg>
                                @else
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/>
                                    </svg>
                                @endif
                            </span>
                            <span class="ws-status {{ $isCurrent ? 'current' : '' }}">
                                {{ $isCurrent ? 'Current workspace' : 'Available' }}
                            </span>
                        </div>
                        <h3 class="ws-name">{{ $account->name }}</h3>
                        <div class="ws-kind">{{ $isBusiness ? 'Business Workspace' : 'Personal Workspace' }}</div>
                        <p class="ws-description">
                            {{ $isBusiness
                                ? 'Collaborate with your team and manage company digital identities and NFC cards.'
                                : 'Your personal space for managing your digital identity, links and NFC cards.' }}
                        </p>
                        <div class="ws-spacer"></div>
                        <div class="ws-card-bottom">
                            <span class="ws-action">
                                <span wire:loading.remove wire:target="selectWorkspace({{ $account->id }})">
                                    {{ $isCurrent ? 'Continue to workspace' : 'Open workspace' }}
                                </span>
                                <span wire:loading wire:target="selectWorkspace({{ $account->id }})">
                                    <span class="ws-spinner" aria-hidden="true"></span>Opening workspace...
                                </span>
                                <svg wire:loading.remove wire:target="selectWorkspace({{ $account->id }})" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                            </span>
                            <span class="ws-go" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M8 7h9v9"/></svg>
                            </span>
                        </div>
                    </button>
                @endforeach
            </div>
        @endif
    </section>

    <div class="ws-foot">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 12 2 2 4-4"/><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/></svg>
        Only workspaces you have permission to access are shown. You can switch between them at any time from your account menu.
    </div>
</div>
