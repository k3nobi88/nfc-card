<div class="nc-home">
    <style>
        .nc-home {
            --nh-ink: #142c27;
            --nh-green: #075548;
            --nh-teal: #0b7763;
            --nh-muted: #738780;
            --nh-line: #e5ebe6;
            --nh-surface: #ffffff;
            color: var(--nh-ink);
            padding: 30px 34px 46px;
            font-family: Inter, ui-sans-serif, system-ui, Arial, sans-serif;
            max-width: 1640px;
            margin: 0 auto;
        }
        .nc-home *, .nc-home *::before, .nc-home *::after { box-sizing: border-box; }
        .nh-reveal { animation: nh-enter .55s both cubic-bezier(.18,.75,.2,1); animation-delay: var(--nh-delay, 0ms); }
        @keyframes nh-enter { from { opacity: 0; transform: translateY(17px); } to { opacity: 1; transform: translateY(0); } }
        .nh-eyebrow { color: #08715f; font-size: 11px; font-weight: 800; letter-spacing: 1.4px; text-transform: uppercase; }
        .nh-heading { display: flex; justify-content: space-between; align-items: center; gap: 18px; margin-bottom: 25px; }
        .nh-title { font-size: clamp(28px, 3vw, 39px); line-height: 1.16; letter-spacing: -1.45px; margin: 9px 0 10px; font-weight: 800; }
        .nh-subtitle { color: var(--nh-muted); font-size: 13px; line-height: 1.65; margin: 0; }
        .nh-pill { display: inline-flex; align-items: center; gap: 7px; background: #eef5ef; border: 1px solid #dfece3; color: #205c4c; padding: 10px 13px; border-radius: 999px; font-size: 11px; font-weight: 700; flex-shrink: 0; }
        .nh-dot { width: 7px; height: 7px; background: #1fb58a; border-radius: 50%; }
        .nh-card { background: var(--nh-surface); border: 1px solid var(--nh-line); border-radius: 19px; box-shadow: 0 7px 25px rgba(27, 54, 40, .025); }
        .nh-action { display: inline-flex; justify-content: center; align-items: center; gap: 9px; min-height: 44px; padding: 12px 16px; border-radius: 12px; border: 1px solid #dbe6df; background: #fff; color: var(--nh-green); text-decoration: none; font: inherit; font-size: 12px; font-weight: 750; cursor: pointer; transition: transform .2s, background .2s, box-shadow .2s; }
        .nh-action:hover { transform: translateY(-2px); background: #f0f7f3; box-shadow: 0 8px 20px rgba(12,75,52,.08); }
        .nh-action:active { transform: scale(.98); }
        .nh-action-primary { background: #075548; border-color: #075548; color: #fff; }
        .nh-action-primary:hover { background: #0a6e5c; color: #fff; }
        .nh-action:focus-visible, .nh-metric:focus-visible, .nh-link:focus-visible, .nh-profile-link:focus-visible { outline: 3px solid #95cfb5; outline-offset: 3px; }
        .nh-noselection { display: grid; grid-template-columns: 72px minmax(0,1fr); gap: 22px; align-items: center; padding: 34px; }
        .nh-noselection-icon { width: 65px; height: 65px; display: grid; place-items: center; border-radius: 18px; background: #e9f4eb; color: var(--nh-green); }
        .nh-noselection h2 { font-size: 21px; letter-spacing: -.55px; margin: 0 0 8px; }
        .nh-noselection p { color: var(--nh-muted); font-size: 13px; line-height: 1.7; margin: 0 0 19px; }
        .nh-workspace-notice { display: flex; justify-content: space-between; gap: 12px; align-items: center; padding: 13px 17px; background: #edf7f0; border: 1px solid #d8e9dd; border-radius: 12px; margin-bottom: 17px; font-size: 12px; color: #22584b; }
        .nh-main-grid { display: grid; grid-template-columns: minmax(0,1.43fr) minmax(280px,.87fr); gap: 17px; }
        .nh-hero { position: relative; isolation: isolate; overflow: hidden; border-radius: 20px; padding: 29px; min-height: 315px; color: #fff; background: linear-gradient(125deg, #063e35 0%, #075a4c 58%, #098b71 100%); }
        .nh-hero::before { content: ''; position: absolute; width: 355px; height: 355px; top: -215px; right: -75px; border-radius: 50%; border: 1px solid rgba(255,255,255,.18); box-shadow: 0 0 0 62px rgba(255,255,255,.03), 0 0 0 132px rgba(255,255,255,.025); z-index: -1; }
        .nh-hero-top { display: flex; gap: 14px; align-items: center; justify-content: space-between; }
        .nh-hero-kicker { font-size: 10px; font-weight: 800; letter-spacing: 1.4px; text-transform: uppercase; color: #c4eee1; }
        .nh-status { display: inline-flex; align-items: center; gap: 7px; padding: 7px 11px; border-radius: 100px; font-size: 10px; font-weight: 750; background: rgba(255,255,255,.13); border: 1px solid rgba(255,255,255,.17); color: #fff; }
        .nh-hero h2 { font-size: clamp(23px, 3vw, 34px); line-height: 1.19; letter-spacing: -1px; margin: 25px 0 9px; max-width: 580px; overflow-wrap: anywhere; }
        .nh-hero-desc { font-size: 13px; color: #c0e7da; line-height: 1.7; max-width: 500px; }
        .nh-hero-bottom { display: flex; flex-wrap: wrap; gap: 11px; align-items: center; margin-top: 26px; }
        .nh-hero-button { background: white; color: #064d42; border: 0; }
        .nh-hero-button:hover { background: #e9f5ed; }
        .nh-ghost-link { display: inline-flex; align-items: center; padding: 12px; color: #fff; text-decoration: none; font-size: 12px; font-weight: 700; border-radius: 9px; transition: background .2s; }
        .nh-ghost-link:hover { background: rgba(255,255,255,.1); }
        .nh-identity-card { margin-top: 24px; margin-bottom: -1px; max-width: 370px; min-height: 162px; background: linear-gradient(130deg, rgba(255,255,255,.18), rgba(255,255,255,.07)); border: 1px solid rgba(255,255,255,.21); backdrop-filter: blur(8px); border-radius: 17px; padding: 19px 21px; transform-style: preserve-3d; transition: transform .2s ease, box-shadow .2s ease; box-shadow: 0 12px 24px rgba(0,0,0,.06); }
        .nh-id-top { display: flex; align-items: center; justify-content: space-between; font-size: 13px; font-weight: 800; letter-spacing: -.2px; }
        .nh-id-mark { font-size: 21px; opacity: .8; font-weight: 400; }
        .nh-id-bottom { margin-top: 41px; }
        .nh-id-name { font-size: 17px; font-weight: 800; overflow-wrap: anywhere; }
        .nh-id-slug { font-size: 11px; color: #c1e6da; margin-top: 4px; overflow-wrap: anywhere; }
        .nh-progress { padding: 25px; display: flex; flex-direction: column; }
        .nh-section-kicker { font-size: 10px; text-transform: uppercase; letter-spacing: 1.2px; font-weight: 800; color: #0d7e68; }
        .nh-progress h2 { margin: 9px 0 6px; font-size: 19px; letter-spacing: -.5px; }
        .nh-progress-sub { margin: 0; font-size: 12px; color: var(--nh-muted); line-height: 1.6; }
        .nh-progress-score { display: flex; justify-content: space-between; align-items: end; gap: 10px; margin: 23px 0 10px; }
        .nh-progress-score strong { font-size: 28px; letter-spacing: -.8px; }
        .nh-progress-score span { font-size: 11px; color: var(--nh-muted); }
        .nh-progress-track { width: 100%; height: 8px; background: #e8eee8; border-radius: 999px; overflow: hidden; }
        .nh-progress-fill { height: 100%; width: var(--progress,0%); border-radius: inherit; background: linear-gradient(90deg,#075548,#29aa86); animation: nh-progress-fill 1s .25s both cubic-bezier(.2,.8,.2,1); transform-origin: left; }
        @keyframes nh-progress-fill { from { transform: scaleX(0); } to { transform: scaleX(1); } }
        .nh-steps { margin-top: 18px; display: grid; gap: 11px; }
        .nh-step { display: flex; align-items: center; gap: 11px; color: #788980; font-size: 12px; }
        .nh-step-icon { display: grid; place-items: center; width: 25px; height: 25px; border-radius: 50%; font-size: 11px; background: #eef1ee; color: #96a59c; flex-shrink: 0; }
        .nh-step.done { color: #254f43; font-weight: 700; }
        .nh-step.done .nh-step-icon { background: #def3e6; color: #0b8a61; }
        .nh-metrics { display: grid; grid-template-columns: repeat(3,minmax(0,1fr)); gap: 15px; margin-top: 16px; }
        .nh-metric { padding: 20px 22px; min-width: 0; text-decoration: none; color: inherit; display: block; transition: transform .22s, border-color .22s, box-shadow .22s; }
        .nh-metric:hover { transform: translateY(-5px); border-color: #cfe3d6; box-shadow: 0 14px 28px rgba(15,77,53,.07); }
        .nh-metric-top { display: flex; align-items: center; justify-content: space-between; gap: 6px; }
        .nh-metric-icon { display: grid; place-items: center; width: 41px; height: 41px; background: #eaf4ed; color: #08745c; border-radius: 13px; }
        .nh-metric-arrow { color: #8ca59b; font-size: 19px; transition: transform .2s; }
        .nh-metric:hover .nh-metric-arrow { transform: translate(2px,-2px); }
        .nh-metric-number { font-size: 32px; line-height: 1; letter-spacing: -1px; font-weight: 800; margin: 20px 0 7px; font-variant-numeric: tabular-nums; }
        .nh-metric-label { color: #647e73; font-size: 12px; }
        .nh-bottom-grid { display: grid; grid-template-columns: minmax(0,1fr) minmax(0,1fr); gap: 16px; margin-top: 17px; }
        .nh-panel { padding: 24px; min-width: 0; }
        .nh-panel-header { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 17px; }
        .nh-panel h2 { margin: 0; font-size: 17px; letter-spacing: -.45px; }
        .nh-panel-copy { color: var(--nh-muted); font-size: 11px; margin-top: 5px; }
        .nh-link { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 14px 12px; border: 1px solid #ecf0ed; border-radius: 12px; text-decoration: none; color: var(--nh-ink); margin-top: 9px; transition: transform .2s, border-color .2s, background .2s; }
        .nh-link:hover { background: #f2f8f4; border-color: #d5e6da; transform: translateX(3px); }
        .nh-link-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
        .nh-link-icon { width: 37px; height: 37px; display: grid; place-items: center; border-radius: 11px; background: #eef5ef; color: #0b6b56; flex-shrink: 0; }
        .nh-link strong { display: block; font-size: 12px; margin-bottom: 4px; }
        .nh-link small { color: var(--nh-muted); font-size: 11px; line-height: 1.45; }
        .nh-link-chevron { color: #648a79; font-size: 17px; }
        .nh-cards-list { display: grid; gap: 9px; }
        .nh-card-item { display: flex; gap: 10px; align-items: center; justify-content: space-between; padding: 13px 12px; border: 1px solid #ecf0ed; border-radius: 12px; }
        .nh-card-item strong { display: block; font-size: 12px; margin-bottom: 4px; overflow-wrap: anywhere; }
        .nh-card-item small { display: block; color: var(--nh-muted); font-size: 11px; }
        .nh-card-tag { font-size: 10px; padding: 7px 9px; border-radius: 99px; background: #f1f3f1; color: #708174; font-weight: 750; white-space: nowrap; }
        .nh-card-tag.ready { background: #e1f4e7; color: #0c7956; }
        .nh-card-tag.warn { background: #fff2e6; color: #a45d26; }
        .nh-empty { font-size: 12px; color: var(--nh-muted); padding: 20px; text-align: center; border: 1px dashed #dce7df; border-radius: 12px; line-height: 1.65; }
        .nh-footer { margin: 17px 4px 0; font-size: 11px; color: #8a9c92; }
        .nh-text-link { color: var(--nh-green); font-size: 11px; font-weight: 800; text-decoration: none; white-space: nowrap; }
        .nh-text-link:hover { text-decoration: underline; }
        @media (max-width: 1150px) { .nh-main-grid { grid-template-columns: 1fr; } .nh-bottom-grid { grid-template-columns: 1fr; } }
        @media (max-width: 700px) { .nc-home { padding: 23px 16px 36px; } .nh-heading { align-items: flex-start; flex-direction: column; } .nh-main-grid, .nh-metrics { grid-template-columns: 1fr; } .nh-hero { padding: 23px; } .nh-noselection { grid-template-columns: 1fr; padding: 22px; } .nh-pill { max-width: 100%; } }
        @media (prefers-reduced-motion: reduce) { .nh-reveal, .nh-progress-fill { animation: none !important; } .nh-action, .nh-metric, .nh-metric-arrow, .nh-identity-card, .nh-link { transition: none !important; } .nh-action:hover, .nh-metric:hover, .nh-link:hover { transform: none !important; } }

/* ==========================================
   NFC CONNECT — OBSIDIAN LIME DASHBOARD V2
   ========================================== */

.nc-home {
    --nh-ink: #171B25;
    --nh-green: #171B25;
    --nh-teal: #5078F7;
    --nh-muted: #647084;
    --nh-line: #E2E7EF;
    --nh-surface: #FFFFFF;
}

/* Typography */
.nc-home .nh-title {
    color: #171B25;
    font-weight: 800;
    letter-spacing: -1.5px;
}

.nc-home .nh-eyebrow,
.nc-home .nh-section-kicker {
    color: #2957D4;
}

.nc-home .nh-subtitle {
    color: #647084;
}

.nc-home .nh-title-accent {
    color: #D8FA53;
    -webkit-text-stroke: 1px #171B25;
}

/* Cards */
.nc-home .nh-card {
    border: 1px solid #E2E7EF;
    background: #FFFFFF;
    border-radius: 18px;
    box-shadow: 0 8px 28px rgba(23,27,37,.035);
}

/* Main hero */
.nc-home .nh-hero {
    background: linear-gradient(
        125deg,
        #171B25 0%,
        #252D3B 70%,
        #323E39 100%
    );
    border: 1px solid #303747;
}

.nc-home .nh-hero::before {
    border-color: rgba(216,250,83,.28);
    box-shadow:
        0 0 0 62px rgba(216,250,83,.045),
        0 0 0 132px rgba(80,120,247,.04);
}

.nc-home .nh-hero-kicker {
    color: #D8FA53;
}

.nc-home .nh-hero-desc,
.nc-home .nh-id-slug {
    color: #B6BECD;
}

.nc-home .nh-identity-card {
    background: linear-gradient(
        135deg,
        #303747,
        #171B25
    );
    border: 1px solid rgba(216,250,83,.28);
    box-shadow: 0 14px 30px rgba(0,0,0,.16);
}

.nc-home .nh-id-mark {
    color: #D8FA53;
}

/* Buttons */
.nc-home .nh-action-primary,
.nc-home .nh-hero-button {
    background: #D8FA53;
    border-color: #D8FA53;
    color: #171B25;
    box-shadow: none;
}

.nc-home .nh-action-primary:hover,
.nc-home .nh-hero-button:hover {
    background: #C6ED35;
    border-color: #C6ED35;
    color: #171B25;
}

.nc-home .nh-ghost-link {
    color: #F5F7FA;
}

.nc-home .nh-action:focus-visible,
.nc-home .nh-metric:focus-visible,
.nc-home .nh-link:focus-visible,
.nc-home .nh-profile-link:focus-visible {
    outline: 3px solid #5078F7;
    outline-offset: 3px;
}

/* Progress */
.nc-home .nh-progress-track {
    background: #E8EBF2;
}

.nc-home .nh-progress-fill {
    background: #171B25;
}

.nc-home .nh-step.done {
    color: #171B25;
}

.nc-home .nh-step.done .nh-step-icon {
    background: #D8FA53;
    color: #171B25;
}

/* KPI cards */
.nc-home .nh-metric {
    transition:
        transform 180ms ease,
        box-shadow 180ms ease;
}

.nc-home .nh-metric:nth-child(2) {
    background: #D8FA53;
    border-color: #D8FA53;
}

.nc-home .nh-metric:nth-child(3) {
    background: #E8EEFF;
    border-color: #E8EEFF;
}

.nc-home .nh-metric-icon {
    background: #E8EEFF;
    color: #2957D4;
}

.nc-home .nh-metric:nth-child(2) .nh-metric-icon {
    background: rgba(23,27,37,.09);
    color: #171B25;
}

.nc-home .nh-metric-label {
    color: #536074;
}

.nc-home .nh-metric-number {
    color: #171B25;
}

/* Quick actions */
.nc-home .nh-link {
    border-color: #E2E7EF;
    color: #171B25;
}

.nc-home .nh-link:hover {
    background: #F4F6FA;
    border-color: #BFC9D8;
}

.nc-home .nh-link-icon {
    background: #E8EEFF;
    color: #2957D4;
}

.nc-home .nh-link-chevron,
.nc-home .nh-text-link {
    color: #2957D4;
}

/* Workspace */
.nc-home .nh-pill {
    background: #FFFFFF;
    border-color: #E2E7EF;
    color: #171B25;
}

.nc-home .nh-workspace-notice {
    background: #E8EEFF;
    border-color: #CBD7FF;
    color: #243E87;
}

/* Responsive */
@media (max-width: 700px) {
    .nc-home .nh-hero {
        padding: 24px;
        border-radius: 18px;
    }

    .nc-home .nh-metric {
        padding: 20px;
    }

    .nc-home .nh-identity-card {
        max-width: 100%;
    }
}

/* Obsidian Lime — Profile Setup Refinement */

.nc-home .nh-progress-next {
    margin-top: auto;
    padding-top: 24px;
}

.nc-home .nh-progress-next-heading {
    display: flex;
    gap: 12px;
    align-items: center;
    padding: 16px;
    background: #F4F6FA;
    border: 1px solid #E2E7EF;
    border-radius: 14px;
    margin-bottom: 12px;
}

.nc-home .nh-progress-next-icon {
    display: grid;
    place-items: center;
    flex: 0 0 38px;
    height: 38px;
    border-radius: 11px;
    background: #D8FA53;
    color: #171B25;
    font-weight: 800;
}

.nc-home .nh-progress-next-heading strong {
    color: #171B25;
    font-size: 13px;
}

.nc-home .nh-progress-next-heading p {
    margin: 5px 0 0;
    color: #647084;
    font-size: 12px;
    line-height: 1.5;
}

.nc-home .nh-progress-next-button {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    min-height: 46px;
    padding: 12px 16px;
    background: #171B25;
    border-radius: 11px;
    color: #FFFFFF;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    transition: background 180ms ease;
}

.nc-home .nh-progress-next-button:hover {
    background: #303747;
}

.nc-home .nh-progress-next-button:focus-visible {
    outline: 3px solid #5078F7;
    outline-offset: 3px;
}

    </style>

    @php
        $account = $this->activeAccount;
        $stats = $this->summary;
        $featured = $this->featuredProfile;
        $publicProfile = $this->publicProfile;
        $firstName = strtok(trim(auth()->user()->name ?? ''), ' ') ?: 'there';

$steps = [
    [
        'text' => 'Create a digital profile',
        'complete' => $stats['profiles'] > 0,
    ],
    [
        'text' => 'Activate and share your digital profile',
        'complete' => $publicProfile !== null,
    ],
];

        $doneSteps = collect($steps)->where('complete', true)->count();
        $completion = (int) round($doneSteps / count($steps) * 100);
    @endphp

    <header class="nh-heading nh-reveal">
        <div>
            <div class="nh-eyebrow">NFC Connect / My Dashboard</div>
            <h1 class="nh-title">
    Welcome back, {{ $firstName }}<span class="nh-title-accent">.</span>
</h1>
            <p class="nh-subtitle">Your digital identity, NFC connections and next steps in one place.</p>
        </div>
        <span class="nh-pill"><span class="nh-dot"></span>{{ $account ? $account->name : 'Choose a workspace to get started' }}</span>
    </header>

    @if (! $account)
        <section class="nh-card nh-noselection nh-reveal" style="--nh-delay:100ms">
            <div class="nh-noselection-icon" aria-hidden="true">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
            </div>
            <div>
                <h2>Choose your workspace to continue</h2>
                <p>Your account can manage personal and business cards. Select a workspace so we can show the correct profiles, NFC cards and activation progress.</p>
                <a class="nh-action nh-action-primary" href="{{ route('dashboard.select-workspace') }}">Select workspace <span aria-hidden="true">→</span></a>
            </div>
        </section>
    @else
        @if ($account->type === 'business')
            <div class="nh-workspace-notice nh-reveal" style="--nh-delay:70ms">
                <span>You're viewing your own cards in a business workspace. Company-wide management is available in Business Overview.</span>
                <a class="nh-text-link" href="{{ route('dashboard.business') }}">Business Overview →</a>
            </div>
        @endif

        <div class="nh-main-grid">
            <section class="nh-hero nh-reveal" style="--nh-delay:90ms" aria-label="My digital identity">
                <div class="nh-hero-top">
                    <div class="nh-hero-kicker">Your digital identity</div>
                    <span class="nh-status"><span class="nh-dot"></span>{{ $publicProfile ? 'Live & ready to share' : 'Setup in progress' }}</span>
                </div>

                <h2>{{ $featured?->display_name ?: 'One tap. Every connection.' }}</h2>
                <div class="nh-hero-desc">
                    @if ($featured)

{{ $publicProfile
    ? 'Your profile is live! Share it using your QR code or profile link.'
    : 'Your profile is not live yet. Enable it to start sharing.' }}

                    @else
                        Create your first digital profile and start sharing using a QR code or link. A physical NFC card is optional.
                    @endif
                </div>

                <div class="nh-identity-card"
                     x-data="{ rx: 0, ry: 0 }"
                     x-on:mousemove="if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) { let r = $el.getBoundingClientRect(); ry = (($event.clientX - r.left) / r.width - .5) * 9; rx = - (($event.clientY - r.top) / r.height - .5) * 7; }"
                     x-on:mouseleave="rx = 0; ry = 0"
                     x-bind:style="`transform: perspective(900px) rotateX(${rx}deg) rotateY(${ry}deg)`">
                    <div class="nh-id-top">NFC Connect<span class="nh-id-mark" aria-hidden="true">◉</span></div>
                    <div class="nh-id-bottom">
                        <div class="nh-id-name">{{ $featured?->display_name ?: auth()->user()->name }}</div>
                        <div class="nh-id-slug">{{ $featured ? '/cards/' . $featured->slug : 'Your digital business card' }}</div>
                    </div>
                </div>

                <div class="nh-hero-bottom">
                    <a class="nh-action nh-hero-button" href="{{ route('dashboard.digital-cards') }}">{{ $featured ? 'Manage my profile' : 'Create my profile' }} <span aria-hidden="true">↗</span></a>


@if ($publicProfile)
    <a class="nh-ghost-link"
       href="{{ route('cards.show', $publicProfile->slug) }}"
       target="_blank"
       rel="noopener noreferrer">
        View live profile ↗
    </a>

    <a class="nh-ghost-link"
       href="{{ route('cards.qrcode', ['slug' => $publicProfile->slug]) }}"
       target="_blank"
       rel="noopener noreferrer">
        View QR Code ↗
    </a>
@else
    <a class="nh-ghost-link"
       href="{{ route('dashboard.digital-cards') }}">
        Set up digital profile →
    </a>
@endif

                </div>
            </section>

            <section class="nh-card nh-progress nh-reveal" style="--nh-delay:160ms" aria-label="NFC setup progress">
                <span class="nh-section-kicker">Digital profile setup</span>
                <h2>Get ready to share</h2>
                <p class="nh-progress-sub">Complete these steps to make your digital profile ready to share. NFC cards are optional.</p>
                <div class="nh-progress-score"><strong>{{ $completion }}%</strong><span>{{ $doneSteps }} of {{ count($steps) }} steps completed</span></div>
                <div class="nh-progress-track" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $completion }}" aria-label="Setup completion">
                    <div class="nh-progress-fill" style="--progress: {{ $completion }}%;"></div>
                </div>
                <div class="nh-steps">
                    @foreach ($steps as $step)
                        <div class="nh-step {{ $step['complete'] ? 'done' : '' }}">
                            <span class="nh-step-icon" aria-hidden="true">{{ $step['complete'] ? '✓' : '○' }}</span>
                            {{ $step['text'] }}
                        </div>
                    @endforeach
                </div>

<div class="nh-progress-next">
    @if ($publicProfile)
        <div class="nh-progress-next-heading">
            <span class="nh-progress-next-icon">✓</span>
            <div>
                <strong>You're ready to connect!</strong>
                <p>Your profile is live and ready to share.</p>
            </div>
        </div>

        <a
            href="{{ route('cards.qrcode', ['slug' => $publicProfile->slug]) }}"
            target="_blank"
            rel="noopener noreferrer"
            class="nh-progress-next-button"
        >
            View & Share QR Code
            <span aria-hidden="true">↗</span>
        </a>
    @else
        <div class="nh-progress-next-heading">
            <span class="nh-progress-next-icon">→</span>
            <div>
                <strong>Keep building your profile</strong>
                <p>Complete your setup to start sharing.</p>
            </div>
        </div>

        <a
            href="{{ route('dashboard.digital-cards') }}"
            class="nh-progress-next-button"
        >
            Continue Setup
            <span aria-hidden="true">→</span>
        </a>
    @endif
</div>

            </section>
        </div>

        @php
            $metrics = [
                ['key' => 'profiles', 'label' => 'Digital profiles', 'url' => route('dashboard.digital-cards'), 'icon' => 'profile'],
                ['key' => 'nfc_cards', 'label' => 'My physical NFC cards', 'url' => route('dashboard.nfc-cards'), 'icon' => 'card'],
                ['key' => 'activated', 'label' => 'Activated NFC cards', 'url' => route('dashboard.nfc-cards'), 'icon' => 'active'],
            ];
        @endphp
        <div class="nh-metrics">
            @foreach ($metrics as $index => $metric)
                <a href="{{ $metric['url'] }}" class="nh-card nh-metric nh-reveal" style="--nh-delay: {{ 200 + $index * 70 }}ms" aria-label="View {{ strtolower($metric['label']) }}">
                    <div class="nh-metric-top">
                        <span class="nh-metric-icon" aria-hidden="true">
                            @if ($metric['icon'] === 'profile')
                                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="3" y="4" width="18" height="16" rx="3"/><circle cx="9" cy="11" r="2"/><path d="M6 17c.4-2 1.4-3 3-3s2.6 1 3 3M15 9h4M15 13h4"/></svg>
                            @elseif ($metric['icon'] === 'card')
                                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="2" y="5" width="20" height="14" rx="3"/><path d="M2 10h20M6 15h5"/></svg>
                            @else
                                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg>
                            @endif
                        </span>
                        <span class="nh-metric-arrow" aria-hidden="true">↗</span>
                    </div>
                    <div class="nh-metric-number"
                         x-data="{ value: {{ (int) $stats[$metric['key']] }}, target: {{ (int) $stats[$metric['key']] }}, init() { if (!this.target || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return; this.value = 0; let start; const step = t => { if (!start) start = t; let p = Math.min((t-start)/850,1); this.value = Math.round(this.target * (1-Math.pow(1-p,3))); if (p < 1) requestAnimationFrame(step); }; requestAnimationFrame(step); } }"
                         x-text="value.toLocaleString()">{{ number_format($stats[$metric['key']]) }}</div>
                    <div class="nh-metric-label">{{ $metric['label'] }}</div>
                </a>
            @endforeach
        </div>

        <div class="nh-bottom-grid">
            <section class="nh-card nh-panel nh-reveal" style="--nh-delay:420ms">
                <div class="nh-panel-header">
                    <div><h2>Quick actions</h2><div class="nh-panel-copy">Everything you need to keep your profile updated</div></div>
                </div>
                <a class="nh-link" href="{{ route('dashboard.digital-cards') }}">
                    <span class="nh-link-left">
<span class="nh-link-icon" aria-hidden="true">
    <svg viewBox="0 0 24 24" width="20" height="20"
         fill="none" stroke="currentColor" stroke-width="1.8"
         stroke-linecap="round" stroke-linejoin="round">
        <rect x="3" y="3" width="18" height="18" rx="4"/>
        <circle cx="9" cy="10" r="2"/>
        <path d="M6 17c.5-2 2-3 3-3s2.5 1 3 3M14 9h4M14 13h4"/>
    </svg>
</span>
<span><strong>Manage digital profile</strong><small>Update your identity, social links and contact details</small></span></span>
                    <span class="nh-link-chevron" aria-hidden="true">→</span>
                </a>
                <a class="nh-link" href="{{ route('dashboard.nfc-cards') }}">
                    <span class="nh-link-left">
<span class="nh-link-icon" aria-hidden="true">
    <svg viewBox="0 0 24 24" width="20" height="20"
         fill="none" stroke="currentColor" stroke-width="1.8"
         stroke-linecap="round" stroke-linejoin="round">
        <rect x="4" y="3" width="16" height="18" rx="3"/>
        <path d="M9 9c2 1.5 2 4.5 0 6"/>
        <path d="M12 7c3 2.5 3 7.5 0 10"/>
    </svg>
</span>
<span><strong>Claim or manage NFC cards</strong><small>Enter activation code, link profile or change status</small></span></span>
                    <span class="nh-link-chevron" aria-hidden="true">→</span>
                </a>
                <a class="nh-link" href="{{ route('dashboard.select-workspace') }}">
                    <span class="nh-link-left"><span class="nh-link-icon" aria-hidden="true">▦</span><span><strong>Switch workspace</strong><small>Move between your personal and business accounts</small></span></span>
                    <span class="nh-link-chevron" aria-hidden="true">→</span>
                </a>
            </section>

            <section class="nh-card nh-panel nh-reveal" style="--nh-delay:490ms">
                <div class="nh-panel-header">
                    <div><h2>My recent NFC cards</h2><div class="nh-panel-copy">Latest cards in this workspace</div></div>
                    <a class="nh-text-link" href="{{ route('dashboard.nfc-cards') }}">View all →</a>
                </div>
                <div class="nh-cards-list">
                    @forelse ($this->recentNfcCards as $card)
                        @php
                            $validActive = $card->is_active && $card->claimed_at !== null && $card->digital_card_id !== null;
                            $legacyWarning = $card->is_active && $card->claimed_at === null;
                        @endphp
                        <div class="nh-card-item">
                            <span style="min-width:0"><strong>{{ $card->label ?: 'Unnamed NFC Card' }}</strong><small>Card #{{ $card->id }}</small></span>
                            <span class="nh-card-tag {{ $validActive ? 'ready' : ($legacyWarning ? 'warn' : '') }}">{{ $legacyWarning ? 'Review status' : ($validActive ? 'Activated' : 'Needs setup') }}</span>
                        </div>
                    @empty
                        <div class="nh-empty">No physical NFC cards yet.<br>NFC cards are optional — you can still share your digital profile using a QR code.</div>
                    @endforelse
                </div>
                @if (! $publicProfile && $stats['profiles'] > 0)
                    <div style="margin-top:16px;color:#758b80;font-size:11px;line-height:1.7">Your profile is not publicly available. Please check that it is enabled in Digital Profiles.</div>
                @endif
            </section>
        </div>
        <p class="nh-footer">Showing your own data for <strong>{{ $account->name }}</strong>. Workspace access and activation status are verified by the application.</p>
    @endif
</div>
