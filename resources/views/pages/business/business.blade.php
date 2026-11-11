<div class="biz-v2">
    <style>
        .biz-v2 {
            --bv-forest:#075548; --bv-forest2:#087764; --bv-ink:#152f28;
            --bv-muted:#73877f; --bv-edge:#e4ebe5; --bv-coral:#ff7655;
            font-family:Inter,ui-sans-serif,system-ui,-apple-system,'Segoe UI',Arial,sans-serif;
            max-width:1580px; padding:32px 36px 48px; margin:0 auto; color:var(--bv-ink);
        }
        .biz-v2 *,.biz-v2 *::before,.biz-v2 *::after {box-sizing:border-box}
        .biz-v2 a {color:inherit;text-decoration:none}
        .biz-v2 a:focus-visible {outline:3px solid #83cbb2;outline-offset:4px}
        .bv-entrance {animation:bv-rise .46s cubic-bezier(.18,.72,.25,1) both;animation-delay:var(--bv-delay,0ms)}
        @keyframes bv-rise {from{opacity:0;transform:translateY(13px)}to{opacity:1;transform:translateY(0)}}
        .bv-eyebrow {font-size:11px;font-weight:800;color:#087661;letter-spacing:1.5px;text-transform:uppercase}
        .bv-head {display:flex;align-items:flex-end;justify-content:space-between;gap:12px;margin-bottom:24px}
        .bv-head h1 {font-size:clamp(27px,3vw,38px);line-height:1.12;letter-spacing:-1.6px;margin:10px 0 8px;font-weight:820}
        .bv-head p {margin:0;color:var(--bv-muted);font-size:13px;line-height:1.6}
        .bv-workspace-pill {display:inline-flex;gap:8px;align-items:center;border:1px solid #d8e9df;border-radius:30px;padding:10px 13px;background:#f2f8f3;color:#336b58;font-size:11px;font-weight:750;white-space:nowrap}
        .bv-green-dot {display:inline-block;width:8px;height:8px;border-radius:50%;background:#17ae7b;flex-shrink:0}
        .bv-hero-row {display:grid;grid-template-columns:minmax(0,1.72fr) minmax(275px,.83fr);gap:18px}
        .bv-company-hero {position:relative;overflow:hidden;min-height:310px;display:flex;flex-direction:column;justify-content:space-between;padding:30px 32px;border-radius:23px;background:linear-gradient(117deg,#053e34 0%,#086757 72%,#0b816b 100%);color:white;isolation:isolate}
        .bv-company-hero::before {content:'';position:absolute;width:390px;height:390px;right:-135px;top:-178px;border:1px solid rgba(255,255,255,.2);border-radius:50%;box-shadow:0 0 0 65px rgba(255,255,255,.025),0 0 0 140px rgba(255,255,255,.023);pointer-events:none;z-index:-1}
        .bv-hero-top {display:flex;align-items:center;justify-content:space-between;gap:15px}
        .bv-hero-brand {font-size:11px;letter-spacing:1.2px;font-weight:800;color:#c5e9de}
        .bv-hero-logo {display:grid;place-items:center;flex-shrink:0;width:44px;height:44px;background:rgba(255,255,255,.13);border:1px solid rgba(255,255,255,.17);border-radius:14px}
        .bv-company-hero h2 {font-size:clamp(27px,3.2vw,43px);letter-spacing:-1.5px;line-height:1.13;margin:22px 0 10px;max-width:650px;overflow-wrap:anywhere}
        .bv-company-hero p {font-size:13px;color:#d3eee4;margin:0;line-height:1.6;max-width:540px}
        .bv-hero-actions {margin-top:24px;display:flex;gap:10px;flex-wrap:wrap;align-items:center}
        .bv-button {display:inline-flex;align-items:center;justify-content:center;gap:9px;padding:12px 16px;border-radius:11px;font-size:12px;font-weight:800;transition:transform .2s ease,background .2s ease,border-color .2s ease,box-shadow .2s ease}
        .bv-button:hover {transform:translateY(-2px)}
        .bv-button:active {transform:translateY(0) scale(.98)}
        .bv-button-light {background:white;color:#075548!important;box-shadow:0 6px 16px rgba(0,0,0,.08)}
        .bv-button-light:hover {background:#ecf8f0}
        .bv-button-glass {background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.22);color:white!important}
        .bv-button-glass:hover {background:rgba(255,255,255,.18)}
        .bv-readiness {padding:24px;border:1px solid var(--bv-edge);border-radius:22px;background:white;display:flex;flex-direction:column;justify-content:space-between;min-width:0}
        .bv-panel-kicker {font-weight:800;color:#087661;letter-spacing:1.2px;font-size:10px;text-transform:uppercase}
        .bv-readiness h3 {font-size:19px;letter-spacing:-.5px;margin:10px 0 6px}
        .bv-readiness p {color:var(--bv-muted);font-size:12px;line-height:1.55;margin:0}
        .bv-meter-wrap {display:flex;align-items:center;justify-content:space-between;gap:8px;margin-top:28px}
        .bv-meter-wrap strong {font-size:42px;letter-spacing:-2px;line-height:1;color:var(--bv-forest)}
        .bv-meter-wrap span {font-size:11px;color:var(--bv-muted);text-align:right;line-height:1.5}
        .bv-meter {height:9px;border-radius:100px;background:#e8eee9;overflow:hidden;margin:16px 0 22px}
        .bv-meter-fill {height:100%;width:var(--bv-progress);border-radius:inherit;background:linear-gradient(90deg,#075548,#39b692);transform-origin:left;animation:bv-grow 1s .2s both ease-out}
        @keyframes bv-grow {from{transform:scaleX(0)}to{transform:scaleX(1)}}
        .bv-meter-sub {display:flex;justify-content:space-between;gap:12px;align-items:center;padding-top:14px;border-top:1px solid #e8eee9;font-size:12px;color:#496359}
        .bv-meter-sub strong {font-size:15px;color:#123d32}
        .bv-section-head {margin:28px 0 14px;display:flex;align-items:center;justify-content:space-between;gap:15px}
        .bv-section-head h3 {font-size:17px;letter-spacing:-.45px;margin:0;font-weight:800}
        .bv-section-head span {font-size:11px;color:var(--bv-muted)}
        .bv-metrics {display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px}
        .bv-metric {display:block;background:white;border:1px solid var(--bv-edge);border-radius:18px;padding:19px 20px;min-height:152px;transition:transform .22s ease,border-color .22s ease,box-shadow .22s ease}
        .bv-metric:hover {transform:translateY(-4px);border-color:#c6e4d3;box-shadow:0 12px 26px rgba(15,64,43,.065)}
        .bv-metric-top {display:flex;align-items:center;justify-content:space-between;gap:10px}
        .bv-metric-icon {display:grid;place-items:center;width:40px;height:40px;border-radius:12px;background:#eaf4ee;color:#08715e}
        .bv-metric-icon svg {width:19px;height:19px}
        .bv-metric-arrow {color:#8aa49a;font-size:16px;transition:transform .2s}
        .bv-metric:hover .bv-metric-arrow {transform:translate(2px,-2px)}
        .bv-metric-value {font-size:32px;font-weight:820;letter-spacing:-1px;margin:17px 0 3px;line-height:1}
        .bv-metric-label {font-size:12px;color:var(--bv-muted);line-height:1.4}
        .bv-lower-grid {display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-top:20px}
        .bv-panel {background:white;border:1px solid var(--bv-edge);border-radius:20px;padding:23px;min-width:0}
        .bv-panel-header {display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:16px}
        .bv-panel-header h3 {margin:0;font-size:17px;letter-spacing:-.4px}
        .bv-panel-header p {margin:5px 0 0;color:var(--bv-muted);font-size:11px}
        .bv-panel-link {white-space:nowrap;color:var(--bv-forest)!important;font-size:12px;font-weight:800;transition:transform .18s}
        .bv-panel-link:hover {transform:translateX(2px)}
        .bv-item {display:flex;align-items:center;justify-content:space-between;gap:12px;padding:14px 0;border-bottom:1px solid #edf1ed;transition:background .2s}
        .bv-item:last-child {border-bottom:0}
        .bv-item-main {display:flex;align-items:center;gap:11px;min-width:0}
        .bv-item-avatar {display:grid;place-items:center;background:#eaf4ee;color:var(--bv-forest);border-radius:12px;width:39px;height:39px;flex-shrink:0;font-size:14px;font-weight:800}
        .bv-item-title {font-size:12px;font-weight:750;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:260px}
        .bv-item-sub {color:#8b9a93;font-size:11px;margin-top:4px}
        .bv-badge {display:inline-flex;align-items:center;gap:6px;padding:7px 10px;border-radius:100px;font-size:10px;font-weight:800;white-space:nowrap}
        .bv-badge.green {background:#e6f6eb;color:#076644}
        .bv-badge.gray {background:#f1f4f1;color:#6d8478}
        .bv-badge.orange {background:#fff2e8;color:#a45e27}
        .bv-empty {color:var(--bv-muted);font-size:12px;line-height:1.6;padding:19px 0}
        .bv-actions {display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin-top:16px}
        .bv-action {display:flex;gap:10px;align-items:center;padding:15px;border:1px solid var(--bv-edge);border-radius:14px;background:#fff;min-width:0;transition:transform .2s ease,border-color .2s ease,background .2s ease}
        .bv-action:hover {transform:translateY(-3px);border-color:#c9e5d5;background:#f7faf7}
        .bv-action-mark {width:34px;height:34px;border-radius:10px;flex-shrink:0;display:grid;place-items:center;background:#eaf4ee;color:#08715e}
        .bv-action-copy {min-width:0}
        .bv-action-copy strong {font-size:12px;display:block}
        .bv-action-copy small {font-size:10px;color:var(--bv-muted);display:block;line-height:1.5;margin-top:3px}
        .bv-footer-note {font-size:11px;color:#7e9187;margin:18px 0 0;line-height:1.6}
        .bv-nonbusiness {background:white;border:1px solid var(--bv-edge);border-radius:20px;padding:34px;max-width:750px}
        .bv-nonbusiness h2 {font-size:24px;letter-spacing:-.7px;margin:0 0 12px}
        .bv-nonbusiness p {font-size:13px;color:var(--bv-muted);line-height:1.6}
        @media (max-width:1160px) {.bv-hero-row{grid-template-columns:1.35fr 1fr}.bv-metrics{grid-template-columns:repeat(2,minmax(0,1fr))}.bv-actions{grid-template-columns:repeat(2,minmax(0,1fr))}}
        @media (max-width:880px) {.biz-v2{padding:24px}.bv-hero-row,.bv-lower-grid{grid-template-columns:1fr}}
        @media (max-width:580px) {.biz-v2{padding:20px 16px}.bv-head{align-items:flex-start;flex-direction:column}.bv-workspace-pill{align-self:flex-start}.bv-company-hero{padding:24px;min-height:290px}.bv-company-hero h2{font-size:28px}.bv-metrics,.bv-actions{grid-template-columns:1fr}.bv-panel{padding:18px}}
        @media (prefers-reduced-motion:reduce) {.bv-entrance,.bv-meter-fill{animation:none!important}.bv-metric,.bv-action,.bv-button,.bv-panel-link,.bv-metric-arrow{transition:none!important}.bv-metric:hover,.bv-action:hover,.bv-button:hover{transform:none!important}}
    </style>

    @if ($account)
        @php
            $nfcPercent = $nfcCardsCount > 0 ? (int) round($activatedNfcCount / $nfcCardsCount * 100) : 0;
        @endphp

        <header class="bv-head bv-entrance">
            <div>
                <div class="bv-eyebrow">NFC Connect / Company workspace</div>
                <h1>Good to see you, {{ explode(' ', trim(auth()->user()->name))[0] }}<span style="color:#ff7655">.</span></h1>
                <p>Keep your team, digital profiles and NFC cards connected in one place.</p>
            </div>
            <span class="bv-workspace-pill"><i class="bv-green-dot"></i> Active business workspace</span>
        </header>

        <div class="bv-hero-row">
            <section class="bv-company-hero bv-entrance" style="--bv-delay:60ms" aria-label="Company workspace summary">
                <div class="bv-hero-top">
                    <span class="bv-hero-brand">NFC CONNECT / BUSINESS</span>
                    <span class="bv-hero-logo" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="9" width="16" height="12" rx="2"/><path d="M8 9V5a4 4 0 0 1 8 0v4"/></svg>
                    </span>
                </div>
                <div>
                    <h2>{{ $account->name }}</h2>
                    <p>Your company identity hub. Manage employee profiles, physical NFC connections and team collaboration.</p>
                    <div class="bv-hero-actions">
                        <a class="bv-button bv-button-light" href="{{ route('dashboard.digital-cards') }}">Manage digital profiles <span aria-hidden="true">↗</span></a>
                        @if ($isBusinessManager)
                            <a class="bv-button bv-button-glass" href="{{ route('dashboard.business.team-members') }}">Manage your team <span aria-hidden="true">→</span></a>
                        @else
                            <a class="bv-button bv-button-glass" href="{{ route('dashboard.nfc-cards') }}">My NFC cards <span aria-hidden="true">→</span></a>
                        @endif
                    </div>
                </div>
            </section>

            <section class="bv-readiness bv-entrance" style="--bv-delay:120ms" aria-label="Company NFC activation summary">
                <div>
                    <div class="bv-panel-kicker">Company NFC readiness</div>
                    <h3>Connections in action</h3>
                    <p>Share of physical NFC cards that are claimed, linked and activated with an active profile.</p>
                </div>
                <div>
                    <div class="bv-meter-wrap">
                        <strong>{{ $nfcPercent }}%</strong>
                        <span>{{ $activatedNfcCount }} activated<br>of {{ $nfcCardsCount }} physical cards</span>
                    </div>
                    <div class="bv-meter" role="progressbar" aria-label="Activated NFC cards" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $nfcPercent }}">
                        <div class="bv-meter-fill" style="--bv-progress:{{ $nfcPercent }}%"></div>
                    </div>
                    <div class="bv-meter-sub"><span>Claimed cards</span><strong>{{ $claimedNfcCount }} / {{ $nfcCardsCount }}</strong></div>
                </div>
            </section>
        </div>

        <div class="bv-section-head bv-entrance" style="--bv-delay:140ms">
            <h3>Business overview</h3><span>Live workspace statistics</span>
        </div>

        <section class="bv-metrics" aria-label="Workspace statistics">
            <a class="bv-metric bv-entrance" style="--bv-delay:160ms" href="{{ $isBusinessManager ? route('dashboard.business.team-members') : route('dashboard.business') }}">
                <div class="bv-metric-top"><span class="bv-metric-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="9" cy="8" r="3"/><path d="M3 20v-2a6 6 0 0 1 12 0v2"/><path d="M16 6a3 3 0 0 1 0 6M17 15c2.3.3 4 2 4 4v1"/></svg></span><span class="bv-metric-arrow">↗</span></div>
                <div class="bv-metric-value">{{ $employeesCount }}</div><div class="bv-metric-label">Team members</div>
            </a>
            <a class="bv-metric bv-entrance" style="--bv-delay:210ms" href="{{ route('dashboard.digital-cards') }}">
                <div class="bv-metric-top"><span class="bv-metric-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="3" y="5" width="18" height="14" rx="3"/><circle cx="9" cy="11" r="2"/><path d="M14 10h4M14 14h4"/></svg></span><span class="bv-metric-arrow">↗</span></div>
                <div class="bv-metric-value">{{ $cardsCount }}</div><div class="bv-metric-label">Company digital profiles</div>
            </a>
            <a class="bv-metric bv-entrance" style="--bv-delay:260ms" href="{{ route('dashboard.nfc-cards') }}">
                <div class="bv-metric-top"><span class="bv-metric-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="3" y="4" width="18" height="16" rx="3"/><path d="M8 10a4 4 0 0 1 0 4M12 7a8 8 0 0 1 0 10"/></svg></span><span class="bv-metric-arrow">↗</span></div>
                <div class="bv-metric-value">{{ $nfcCardsCount }}</div><div class="bv-metric-label">Physical NFC cards</div>
            </a>
            <a class="bv-metric bv-entrance" style="--bv-delay:310ms" href="{{ route('dashboard.nfc-cards') }}">
                <div class="bv-metric-top"><span class="bv-metric-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="m5 12 5 5L20 7"/><circle cx="12" cy="12" r="10"/></svg></span><span class="bv-metric-arrow">↗</span></div>
                <div class="bv-metric-value">{{ $activatedNfcCount }}</div><div class="bv-metric-label">Activated NFC cards</div>
            </a>
        </section>

        <div class="bv-lower-grid">
            <section class="bv-panel bv-entrance" style="--bv-delay:340ms">
                <div class="bv-panel-header">
                    <div><h3>{{ $isBusinessManager ? 'Company digital profiles' : 'My digital profiles' }}</h3><p>Most recently created profiles you can access</p></div>
                    <a class="bv-panel-link" href="{{ route('dashboard.digital-cards') }}">View all →</a>
                </div>
                @forelse ($recentProfiles as $profile)
                    <div class="bv-item">
                        <div class="bv-item-main">
                            <span class="bv-item-avatar" aria-hidden="true">{{ strtoupper(mb_substr($profile->display_name ?: 'P', 0, 1)) }}</span>
                            <div style="min-width:0"><div class="bv-item-title">{{ $profile->display_name ?: 'Unnamed profile' }}</div><div class="bv-item-sub">/cards/{{ $profile->slug }}</div></div>
                        </div>
                        <span class="bv-badge {{ $profile->is_active ? 'green' : 'gray' }}">{{ $profile->is_active ? 'Enabled' : 'Disabled' }}</span>
                    </div>
                @empty
                    <div class="bv-empty">No digital profiles yet. Create your first profile from Digital Cards.</div>
                @endforelse
            </section>

            <section class="bv-panel bv-entrance" style="--bv-delay:390ms">
                <div class="bv-panel-header">
                    <div><h3>{{ $isBusinessManager ? 'Recent company NFC cards' : 'My recent NFC cards' }}</h3><p>Card claiming and activation status</p></div>
                    <a class="bv-panel-link" href="{{ route('dashboard.nfc-cards') }}">Manage cards →</a>
                </div>
                @forelse ($recentNfcCards as $nfc)
                    @php
                        $needsReview = $nfc->is_active && $nfc->claimed_at === null;
                        $isActivated = $nfc->is_active && $nfc->claimed_at !== null && $nfc->digital_card_id !== null;
                    @endphp
                    <div class="bv-item">
                        <div class="bv-item-main">
                            <span class="bv-item-avatar" aria-hidden="true">N</span>
                            <div style="min-width:0"><div class="bv-item-title">{{ $nfc->label ?: 'NFC Card' }}</div><div class="bv-item-sub">Card #{{ $nfc->id }}</div></div>
                        </div>
                        <span class="bv-badge {{ $needsReview ? 'orange' : ($isActivated ? 'green' : 'gray') }}">
                            {{ $needsReview ? 'Review status' : ($isActivated ? 'Activated' : ($nfc->claimed_at ? 'Not active' : 'Unclaimed')) }}
                        </span>
                    </div>
                @empty
                    <div class="bv-empty">No NFC cards in this workspace yet. Use My NFC Cards to claim a physical card.</div>
                @endforelse
            </section>
        </div>

        <div class="bv-section-head bv-entrance" style="--bv-delay:410ms"><h3>Quick actions</h3><span>Go straight to what matters</span></div>
        <nav class="bv-actions bv-entrance" style="--bv-delay:450ms" aria-label="Business quick actions">
            @if ($isBusinessManager)
                <a class="bv-action" href="{{ route('dashboard.business.team-members') }}">
                    <span class="bv-action-mark" aria-hidden="true">☷</span>
                    <span class="bv-action-copy"><strong>Manage team</strong><small>Invite employees and manage roles</small></span>
                </a>
            @endif
            <a class="bv-action" href="{{ route('dashboard.digital-cards') }}">
                <span class="bv-action-mark" aria-hidden="true">✦</span>
                <span class="bv-action-copy"><strong>Digital profiles</strong><small>Edit identities and contact links</small></span>
            </a>
            <a class="bv-action" href="{{ route('dashboard.nfc-cards') }}">
                <span class="bv-action-mark" aria-hidden="true">◉</span>
                <span class="bv-action-copy"><strong>Manage NFC cards</strong><small>Claim, link and activate physical cards</small></span>
            </a>
            <a class="bv-action" href="{{ route('dashboard.select-workspace') }}">
                <span class="bv-action-mark" aria-hidden="true">▦</span>
                <span class="bv-action-copy"><strong>Switch workspace</strong><small>Move between personal and company</small></span>
            </a>
        </nav>
        <p class="bv-footer-note">Statistics reflect your active company workspace. An enabled digital profile is not necessarily publicly available until an eligible NFC card has been activated.</p>
    @else
        <section class="bv-nonbusiness bv-entrance">
            <div class="bv-eyebrow">Workspace access</div>
            <h2>No active business workspace selected</h2>
            <p>Choose a business workspace that you have permission to access to view company information.</p>
            <a class="bv-button bv-button-light" href="{{ route('dashboard.select-workspace') }}" style="border:1px solid #dce9df">Choose a workspace →</a>
        </section>
    @endif
</div>
