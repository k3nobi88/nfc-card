<div class="ov2">
    <style>
        .ov2 { color: #1b2925; }
        .ov2-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 20px; margin-bottom: 27px; }
        .ov2-eyebrow { font-size: 10px; font-weight: 850; text-transform: uppercase; letter-spacing: 1.5px; color: #14806a; margin-bottom: 9px; }
        .ov2-greeting { font-size: clamp(26px, 2.5vw, 37px); line-height: 1.22; font-weight: 800; letter-spacing: -1.55px; margin: 0 0 8px; }
        .ov2-subtitle { color: #88958e; font-size: 13px; margin: 0; line-height: 1.6; }
        .ov2-date { white-space: nowrap; border: 1px solid #e5ebe4; background: #fff; padding: 12px 14px; border-radius: 12px; color: #6f8076; font-size: 12px; font-weight: 650; }
        .ov2-date svg { display: inline-block; vertical-align: -3px; margin-right: 6px; width: 16px; height: 16px; }
        .ov2-metrics { display: grid; grid-template-columns: repeat(4,minmax(0,1fr)); gap: 15px; margin-bottom: 18px; }
        .ov2-metric { min-width: 0; min-height: 171px; background: #fff; border: 1px solid #e8ece7; border-radius: 19px; padding: 23px 22px 21px; position: relative; overflow: hidden; box-shadow: 0 5px 20px rgba(13,57,38,.019); }
        .ov2-metric-top { display: flex; justify-content: space-between; align-items: flex-start; }
        .ov2-metric-icon { width: 39px; height: 39px; display: grid; place-items: center; border-radius: 12px; background: #eff5ef; color: #1d6752; }
        .ov2-metric-icon svg { width: 20px; height: 20px; stroke-width: 1.8; }
        .ov2-metric-tag { font-size: 10px; font-weight: 750; color: #598673; background: #eef7ee; border-radius: 999px; padding: 6px 9px; }
        .ov2-metric-number { font-size: 35px; font-weight: 850; line-height: 1.1; letter-spacing: -1.6px; margin-top: 22px; font-variant-numeric: tabular-nums; }
        .ov2-metric-label { font-size: 12px; font-weight: 650; margin-top: 6px; color: #819087; }
        .ov2-feature { border: none; background: linear-gradient(127deg,#06473e 0%,#0b6955 95%); color: #fff; }
        .ov2-feature::before { content: ''; position: absolute; width: 220px; height: 220px; border: 1px solid rgba(255,255,255,.11); border-radius: 50%; right: -90px; top: -115px; }
        .ov2-feature::after { content: ''; position: absolute; width: 200px; height: 200px; border: 1px solid rgba(255,255,255,.10); border-radius: 50%; right: -124px; top: -60px; }
        .ov2-feature .ov2-metric-icon { background: rgba(255,255,255,.15); color: #fff; }
        .ov2-feature .ov2-metric-tag { background: #f97657; color: #fff; }
        .ov2-feature .ov2-metric-label { color: #bfe3d4; }
        .ov2-analytics { display: grid; grid-template-columns: 1.08fr 1fr; gap: 17px; margin-bottom: 18px; }
        .ov2-panel { min-width: 0; border-radius: 19px; padding: 23px 25px; background: #fff; border: 1px solid #e8ece7; box-shadow: 0 5px 20px rgba(13,57,38,.019); }
        .ov2-panel-head { display: flex; justify-content: space-between; gap: 12px; align-items: center; margin-bottom: 20px; }
        .ov2-panel-title { font-size: 15px; font-weight: 800; letter-spacing: -.4px; margin: 0 0 5px; }
        .ov2-panel-sub { color: #93a19a; font-size: 11px; margin: 0; }
        .ov2-label-pill { background: #f4f7f3; border: 1px solid #edf1ec; color: #809088; padding: 7px 10px; border-radius: 999px; font-size: 10px; font-weight: 750; white-space: nowrap; }
        .ov2-inventory-body { display: flex; align-items: center; gap: 27px; justify-content: space-evenly; padding: 3px 0 6px; }
        .ov2-ring { position: relative; width: 159px; height: 159px; flex: 0 0 159px; border-radius: 50%; display: grid; place-items: center; }
        .ov2-ring::before { content: ''; position: absolute; inset: 19px; background: #fff; border-radius: 50%; }
        .ov2-ring-center { position: relative; z-index: 1; text-align: center; }
        .ov2-ring-value { display: block; font-size: 31px; letter-spacing: -1px; font-weight: 850; line-height: 1.2; }
        .ov2-ring-caption { display: block; font-size: 10px; color: #899891; font-weight: 650; margin-top: 3px; }
        .ov2-legend { flex: 1; max-width: 230px; }
        .ov2-legend-row { display: flex; justify-content: space-between; align-items: center; gap: 10px; padding: 13px 0; border-bottom: 1px solid #f0f3ee; }
        .ov2-legend-row:last-child { border-bottom: 0; }
        .ov2-legend-label { display: flex; gap: 9px; align-items: center; font-size: 12px; font-weight: 650; color: #7d8c84; }
        .ov2-dot { width: 9px; height: 9px; border-radius: 50%; flex: 0 0 9px; }
        .ov2-legend-num { font-size: 16px; font-weight: 850; }
        .ov2-health { background: linear-gradient(135deg,#fff 45%,#f9fcf8 100%); }
        .ov2-health-head { display: flex; gap: 20px; align-items: center; margin-top: 6px; margin-bottom: 17px; }
        .ov2-health-number { color: #0c5747; font-size: 44px; font-weight: 850; letter-spacing: -2px; line-height: 1; }
        .ov2-health-label { color: #7a8e83; font-size: 12px; line-height: 1.55; }
        .ov2-progress { height: 12px; background: #e9eee8; border-radius: 999px; overflow: hidden; margin: 17px 0 18px; }
        .ov2-progress-fill { height: 100%; border-radius: 999px; background: linear-gradient(90deg,#0b5a49,#43b089); }
        .ov2-health-grid { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 12px; }
        .ov2-health-tile { border-radius: 13px; padding: 13px 15px; background: #f4f8f3; }
        .ov2-health-tile:last-child { background: #fff7f1; }
        .ov2-health-tile span { display: block; font-size: 11px; color: #8b9b91; }
        .ov2-health-tile strong { display: block; margin-top: 6px; font-size: 21px; font-weight: 850; color: #184f41; }
        .ov2-health-tile:last-child strong { color: #c77948; }
        .ov2-table-panel { padding: 22px 0 0; overflow: hidden; }
        .ov2-table-panel .ov2-panel-head { padding: 0 25px; margin-bottom: 19px; }
        .ov2-view-link { color: #0b5e4b; font-size: 12px; text-decoration: none; font-weight: 800; white-space: nowrap; }
        .ov2-view-link:hover { text-decoration: underline; }
        .ov2-table-scroll { overflow-x: auto; }
        .ov2-table { border-collapse: collapse; width: 100%; min-width: 660px; }
        .ov2-table th { text-align: left; padding: 13px 25px; background: #f8faf7; color: #98a49d; font-size: 10px; font-weight: 850; text-transform: uppercase; letter-spacing: .7px; }
        .ov2-table td { padding: 15px 25px; border-top: 1px solid #f0f3ef; color: #617469; font-size: 12px; }
        .ov2-cardcell { display: flex; gap: 11px; align-items: center; }
        .ov2-cardicon { width: 33px; height: 33px; flex: 0 0 33px; display: grid; place-items: center; background: #e9f2ec; border-radius: 9px; color: #0b6049; }
        .ov2-cardicon svg { width: 17px; height: 17px; }
        .ov2-cardname { color: #223b30; font-size: 12px; font-weight: 750; }
        .ov2-cardid { display: block; margin-top: 2px; color: #a1aaa4; font-size: 10px; }
        .ov2-badge { display: inline-block; font-size: 10px; font-weight: 800; padding: 6px 10px; border-radius: 999px; }
        .ov2-badge-green { background: #e7f5e9; color: #17744e; }
        .ov2-badge-orange { background: #fff2e9; color: #bd7444; }
        .ov2-badge-gray { background: #f0f2ef; color: #849087; }
        .ov2-empty { padding: 30px 25px; color: #94a39a; font-size: 13px; }
        .ov2-smallnote { color: #9caaa1; font-size: 10px; padding: 12px 25px; border-top: 1px solid #f0f3ef; }
        @media (max-width: 1200px) { .ov2-metrics { grid-template-columns: repeat(2,minmax(0,1fr)); } .ov2-analytics { grid-template-columns: 1fr; } }
        @media (max-width: 640px) { .ov2-head { display: block; } .ov2-date { display: inline-block; margin-top: 14px; } .ov2-metrics { gap: 11px; } .ov2-metric { padding: 18px; min-height: 154px; } .ov2-metric-number { font-size: 30px; } .ov2-panel { padding: 19px; } .ov2-inventory-body { gap: 15px; } .ov2-ring { width: 124px; height: 124px; flex-basis: 124px; } .ov2-ring::before { inset: 16px; } .ov2-ring-value { font-size: 25px; } .ov2-legend-row { padding: 10px 0; } .ov2-table-panel { padding-left: 0; padding-right: 0; } }

.ov2-clickable {
    display: block;
    text-decoration: none;
    color: inherit;
    cursor: pointer;
}

.ov2-clickable,
.ov2-quick-actions a {
    transition: transform .2s ease, box-shadow .2s ease;
}

.ov2-clickable:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 28px rgba(6, 78, 67, .15);
}

.ov2-quick-actions {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 18px;
}

.ov2-quick-actions a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 15px;
    background: white;
    border: 1px solid #e8ece7;
    border-radius: 14px;
    color: #194d40;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
}

.ov2-quick-actions a:hover {
    background: #f0f8f2;
    border-color: #c9e3d5;
    transform: translateY(-3px);
}

.ov2-quick-actions a span {
    font-size: 17px;
    color: #168166;
}

.ov2-quick-actions a strong {
    margin-left: auto;
    font-size: 15px;
}

.ov2-cardlink {
    display: inline-block;
    color: #153e31;
    text-decoration: none;
    font-weight: 750;
}

.ov2-cardlink:hover {
    color: #0a8a68;
    text-decoration: underline;
}

.ov2-clickable:focus-visible,
.ov2-quick-actions a:focus-visible,
.ov2-cardlink:focus-visible {
    outline: 3px solid #83cbb2;
    outline-offset: 3px;
}

@media (max-width: 1100px) {
    .ov2-quick-actions {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .ov2-quick-actions {
        grid-template-columns: 1fr;
    }
}

@media (prefers-reduced-motion: reduce) {
    .ov2-clickable,
    .ov2-quick-actions a {
        transition: none;
    }
}

/* ==========================================
   NFC CONNECT — OBSIDIAN LIME
   SUPER ADMIN OVERVIEW V2
   ========================================== */

.ov2 {
    color: #171B25;
}

/* Heading */
.ov2 .ov2-eyebrow {
    color: #2957D4;
}

.ov2 .ov2-greeting {
    color: #171B25;
}

.ov2 .ov2-subtitle {
    color: #647084;
}

.ov2 .ov2-date {
    background: #FFFFFF;
    border-color: #E2E7EF;
    color: #536074;
}

/* KPI cards */
.ov2 .ov2-metric,
.ov2 .ov2-panel {
    border-color: #E2E7EF;
    box-shadow: 0 8px 28px rgba(23,27,37,.035);
}

.ov2 .ov2-metric-number {
    color: #171B25;
}

.ov2 .ov2-metric-label {
    color: #536074;
}

.ov2 .ov2-metric-icon {
    background: #E8EEFF;
    color: #2957D4;
}

.ov2 .ov2-metric-tag {
    background: #F4F6FA;
    color: #536074;
}

/* First KPI — Obsidian */
.ov2 .ov2-feature {
    background: linear-gradient(
        135deg,
        #171B25,
        #303747
    );
    border-color: #303747;
    color: #FFFFFF;
}

.ov2 .ov2-feature .ov2-metric-number {
    color: #FFFFFF;
}

.ov2 .ov2-feature .ov2-metric-label {
    color: #B6BECD;
}

.ov2 .ov2-feature .ov2-metric-icon {
    background: rgba(216,250,83,.12);
    color: #D8FA53;
}

.ov2 .ov2-feature .ov2-metric-tag {
    background: #D8FA53;
    color: #171B25;
}

.ov2 .ov2-feature::before,
.ov2 .ov2-feature::after {
    border-color: rgba(216,250,83,.18);
}

/* Second KPI — Voltage Lime */
.ov2 .ov2-metric:nth-child(2) {
    background: #D8FA53;
    border-color: #D8FA53;
}

.ov2 .ov2-metric:nth-child(2) .ov2-metric-icon,
.ov2 .ov2-metric:nth-child(2) .ov2-metric-tag {
    background: rgba(23,27,37,.09);
    color: #171B25;
}

/* Fourth KPI — Electric Blue tint */
.ov2 .ov2-metric:nth-child(4) {
    background: #E8EEFF;
    border-color: #D9E3FF;
}

/* Quick actions */
.ov2 .ov2-quick-actions a {
    background: #FFFFFF;
    border-color: #E2E7EF;
    color: #171B25;
}

.ov2 .ov2-quick-actions a:hover {
    background: #F4F6FA;
    border-color: #BFC9D8;
}

.ov2 .ov2-quick-actions a span {
    color: #2957D4;
}

/* Analytics panels */
.ov2 .ov2-panel-title {
    color: #171B25;
}

.ov2 .ov2-panel-sub,
.ov2 .ov2-ring-caption,
.ov2 .ov2-legend-label {
    color: #647084;
}

.ov2 .ov2-label-pill {
    background: #F4F6FA;
    border-color: #E2E7EF;
    color: #536074;
}

.ov2 .ov2-ring-value,
.ov2 .ov2-legend-num {
    color: #171B25;
}

/* Activation status */
.ov2 .ov2-health {
    background: #FFFFFF;
}

.ov2 .ov2-health-number {
    color: #171B25;
}

.ov2 .ov2-health-label {
    color: #647084;
}

.ov2 .ov2-progress {
    background: #E8EBF2;
}

.ov2 .ov2-progress-fill {
    background: linear-gradient(
        90deg,
        #5078F7,
        #2957D4
    );
}

.ov2 .ov2-health-tile {
    background: #E8EEFF;
}

.ov2 .ov2-health-tile:last-child {
    background: #FFF1D6;
}

.ov2 .ov2-health-tile strong {
    color: #171B25;
}

.ov2 .ov2-health-tile:last-child strong {
    color: #9A5800;
}

/* Recent NFC cards table */
.ov2 .ov2-table th {
    background: #F4F6FA;
    color: #647084;
}

.ov2 .ov2-table td {
    border-top-color: #E2E7EF;
    color: #536074;
}

.ov2 .ov2-cardicon {
    background: #E8EEFF;
    color: #2957D4;
}

.ov2 .ov2-cardname {
    color: #171B25;
}

.ov2 .ov2-cardlink,
.ov2 .ov2-view-link {
    color: #2957D4;
}

.ov2 .ov2-badge-green {
    background: #E3F8E9;
    color: #166C4E;
}

.ov2 .ov2-badge-orange {
    background: #FFF1D6;
    color: #9A5800;
}

.ov2 .ov2-badge-gray {
    background: #E8EBF2;
    color: #303747;
}

/* Interaction */
.ov2 .ov2-clickable:hover {
    box-shadow: 0 14px 32px rgba(23,27,37,.13);
}

.ov2 .ov2-clickable:focus-visible,
.ov2 .ov2-quick-actions a:focus-visible,
.ov2 .ov2-cardlink:focus-visible {
    outline: 3px solid #5078F7;
    outline-offset: 3px;
}

    </style>

    @php
        $stats = $this->stats;
        $claimedPct = $stats['nfc_cards'] > 0 ? round($stats['claimed'] / $stats['nfc_cards'] * 100) : 0;
        $activePct = $stats['nfc_cards'] > 0 ? round($stats['active'] / $stats['nfc_cards'] * 100) : 0;
        $firstName = explode(' ', trim(auth()->user()?->name ?? 'Admin'))[0];
    @endphp

    <section class="ov2-head">
        <div>
            <div class="ov2-eyebrow">Your platform at a glance</div>

<h1 class="ov2-greeting">
    Welcome back, {{ $firstName }}<span style="color:#D8FA53">.</span>
</h1>

            <p class="ov2-subtitle">Manage cards, monitor activation and keep NFC Connect running smoothly.</p>
        </div>
        <span class="ov2-date"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>{{ now()->format('d M Y') }}</span>
    </section>

    <section class="ov2-metrics" aria-label="Platform statistics">

<a
    href="{{ route('super-admin.nfc-inventory') }}"
    class="ov2-metric ov2-feature ov2-clickable"
    aria-label="View physical NFC card inventory"
>

            <div class="ov2-metric-top">
                <span class="ov2-metric-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M7 15h4"/></svg></span>
                <span class="ov2-metric-tag">NFC</span>
            </div>
            <div class="ov2-metric-number">{{ number_format($stats['nfc_cards']) }}</div>
            <div class="ov2-metric-label">Physical NFC Cards</div>
</a>
        <div class="ov2-metric">
            <div class="ov2-metric-top"><span class="ov2-metric-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></span><span class="ov2-metric-tag">Users</span></div>
            <div class="ov2-metric-number">{{ number_format($stats['users']) }}</div>
            <div class="ov2-metric-label">Registered Users</div>
        </div>
        <div class="ov2-metric">
            <div class="ov2-metric-top"><span class="ov2-metric-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M9 8h1m4 0h1M9 12h1m4 0h1M9 16h6"/></svg></span><span class="ov2-metric-tag">Accounts</span></div>
            <div class="ov2-metric-number">{{ number_format($stats['workspaces']) }}</div>
            <div class="ov2-metric-label">Workspaces</div>
        </div>
        <div class="ov2-metric">
            <div class="ov2-metric-top"><span class="ov2-metric-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M5.5 17a3.5 3.5 0 0 1 7 0M15 9h3m-3 4h3"/></svg></span><span class="ov2-metric-tag">Profiles</span></div>
            <div class="ov2-metric-number">{{ number_format($stats['digital_cards']) }}</div>
            <div class="ov2-metric-label">Digital Profiles</div>
        </div>
    </section>

<nav class="ov2-quick-actions" aria-label="Quick inventory actions">
    <a href="{{ route('super-admin.nfc-inventory', ['status' => 'claimed']) }}">
        <span>✓</span>
        Claimed Cards
        <strong>{{ $stats['claimed'] }}</strong>
    </a>

    <a href="{{ route('super-admin.nfc-inventory', ['status' => 'unclaimed']) }}">
        <span>○</span>
        Unclaimed Cards
        <strong>{{ $stats['unclaimed'] }}</strong>
    </a>

    <a href="{{ route('super-admin.nfc-inventory', ['status' => 'active']) }}">
        <span>↗</span>
        Active Cards
        <strong>{{ $stats['active'] }}</strong>
    </a>

    <a href="{{ route('super-admin.nfc-inventory', ['status' => 'inactive']) }}">
        <span>−</span>
        Inactive Cards
        <strong>{{ $stats['inactive'] }}</strong>
    </a>
</nav>

    <section class="ov2-analytics" aria-label="NFC card analytics">
        <div class="ov2-panel">
            <div class="ov2-panel-head"><div><h2 class="ov2-panel-title">NFC inventory distribution</h2><p class="ov2-panel-sub">Ownership breakdown of physical cards</p></div><span class="ov2-label-pill">All time</span></div>
            <div class="ov2-inventory-body">
                <div class="ov2-ring" role="img" aria-label="{{ $claimedPct }} percent of NFC cards claimed" style="background:conic-gradient(#2957D4 {{ $claimedPct }}%, #E8EBF2 0)"><div class="ov2-ring-center"><span class="ov2-ring-value">{{ $claimedPct }}%</span><span class="ov2-ring-caption">Claimed</span></div></div>
                <div class="ov2-legend">
                    <div class="ov2-legend-row"><div class="ov2-legend-label"><span class="ov2-dot" style="background:#2957D4"></span>Claimed cards</div><strong class="ov2-legend-num">{{ $stats['claimed'] }}</strong></div>
                    <div class="ov2-legend-row"><div class="ov2-legend-label"><span class="ov2-dot" style="background:#E8EBF2"></span>Unclaimed cards</div><strong class="ov2-legend-num">{{ $stats['unclaimed'] }}</strong></div>
                    <div class="ov2-legend-row"><div class="ov2-legend-label"><span class="ov2-dot" style="background:#D8FA53"></span>Total cards</div><strong class="ov2-legend-num">{{ $stats['nfc_cards'] }}</strong></div>
                </div>
            </div>
        </div>

        <div class="ov2-panel ov2-health">
            <div class="ov2-panel-head"><div><h2 class="ov2-panel-title">Activation status</h2><p class="ov2-panel-sub">Current active vs inactive NFC cards</p></div><span class="ov2-label-pill">Live data</span></div>
            <div class="ov2-health-head"><span class="ov2-health-number">{{ $activePct }}%</span><span class="ov2-health-label">of all NFC cards are<br>marked as active</span></div>
            <div class="ov2-progress" role="progressbar" aria-valuenow="{{ $activePct }}" aria-valuemin="0" aria-valuemax="100" aria-label="Active NFC cards"><div class="ov2-progress-fill" style="width:{{ $activePct }}%"></div></div>
            <div class="ov2-health-grid"><div class="ov2-health-tile"><span>Active cards</span><strong>{{ $stats['active'] }}</strong></div><div class="ov2-health-tile"><span>Inactive cards</span><strong>{{ $stats['inactive'] }}</strong></div></div>
        </div>
    </section>

    <section class="ov2-panel ov2-table-panel" aria-label="Recent NFC cards">
        <div class="ov2-panel-head"><div><h2 class="ov2-panel-title">Recent NFC cards</h2><p class="ov2-panel-sub">Latest records added to your inventory</p></div><a class="ov2-view-link" href="{{ route('super-admin.nfc-inventory') }}">View inventory →</a></div>
        <div class="ov2-table-scroll"><table class="ov2-table"><thead><tr><th>Card</th><th>Owner</th><th>Claim status</th><th>Activation</th><th>Created</th></tr></thead><tbody>
            @forelse ($this->recentNfcCards as $card)
                <tr>
                    <td><div class="ov2-cardcell"><span class="ov2-cardicon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M7 15h4"/></svg></span><div>
<a
    class="ov2-cardname ov2-cardlink"
    href="{{ route('super-admin.nfc-inventory', ['card' => $card->id]) }}"
>
    {{ $card->label ?: 'Unnamed NFC Card' }}
</a>
<span class="ov2-cardid">Card #{{ $card->id }}</span></div></div></td>
                    <td>{{ $card->user?->name ?? 'Not assigned' }}</td>
                    <td><span class="ov2-badge {{ $card->claimed_at ? 'ov2-badge-green' : 'ov2-badge-gray' }}">{{ $card->claimed_at ? 'Claimed' : 'Unclaimed' }}</span></td>

<td>
    @php
        $needsReview = $card->is_active && is_null($card->claimed_at);
    @endphp

    <span class="ov2-badge {{
        $needsReview
            ? 'ov2-badge-orange'
            : ($card->is_active ? 'ov2-badge-green' : 'ov2-badge-gray')
    }}">
        {{
            $needsReview
                ? 'Needs Review'
                : ($card->is_active ? 'Active' : 'Inactive')
        }}
    </span>
</td>

                    <td>{{ $card->created_at?->format('d M Y') ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="ov2-empty">No NFC cards yet. Provision one from NFC Inventory to get started.</td></tr>
            @endforelse
        </tbody></table></div>
        <div class="ov2-smallnote">Statistics reflect current database records. Activation and claim status are tracked separately.</div>
    </section>
</div>
