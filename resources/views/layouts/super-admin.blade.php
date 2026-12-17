<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NFC Connect — Platform Console</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        :root {
            --nc-ink: #1b2925;
            --nc-muted: #81908a;
            --nc-forest: #08483f;
            --nc-cream: #f6f7f3;
            --nc-border: #e7ebe6;
            --nc-coral: #fd7654;
        }
        * { box-sizing: border-box; }
        body { margin: 0; background: #e9ede8; color: var(--nc-ink); font-family: 'Segoe UI', Inter, -apple-system, BlinkMacSystemFont, Arial, sans-serif; -webkit-font-smoothing: antialiased; }
        .nc2-frame { display: flex; max-width: 1650px; min-height: calc(100vh - 36px); margin: 18px auto; overflow: hidden; background: var(--nc-cream); border-radius: 26px; box-shadow: 0 25px 75px rgba(28,46,36,.065); }
        .nc2-sidebar { flex: 0 0 218px; display: flex; flex-direction: column; padding: 27px 17px 21px; background: #fff; border-right: 1px solid var(--nc-border); }
        .nc2-brand { display: flex; align-items: center; gap: 11px; padding: 6px 9px 32px; text-decoration: none; color: var(--nc-ink); }
        .nc2-mark { width: 41px; height: 41px; flex: 0 0 41px; display: grid; place-items: center; border-radius: 13px; color: #fff; background: linear-gradient(135deg,#ff925e,#ef604d); box-shadow: 0 7px 18px rgba(253,118,84,.17); font-size: 22px; font-weight: 800; }
        .nc2-brandname { display: block; font-weight: 800; font-size: 15px; letter-spacing: -.55px; line-height: 1.1; }
        .nc2-brandsub { display: block; color: #84918d; font-size: 10px; margin-top: 6px; letter-spacing: .32px; }
        .nc2-nav-label { padding: 0 13px; margin: 14px 0 12px; color: #a1aaa6; font-size: 10px; font-weight: 800; letter-spacing: 1.15px; text-transform: uppercase; }
        .nc2-links { display: grid; gap: 5px; }
        .nc2-link { display: flex; align-items: center; gap: 12px; min-height: 46px; padding: 11px 13px; border-radius: 13px; text-decoration: none; color: #74817b; font-size: 13px; font-weight: 600; transition: background .15s ease, color .15s ease; }
        .nc2-link svg { flex: 0 0 18px; width: 18px; height: 18px; stroke-width: 1.8; }
        .nc2-link:hover { background: #f2f6f2; color: #0c4e42; }
        .nc2-link.is-active { background: #08483f; color: #fff; box-shadow: 0 8px 19px rgba(8,72,63,.12); }
        .nc2-link.is-active:hover { background: #0c584b; }
        .nc2-link.is-disabled { color: #b9c1bc; pointer-events: none; cursor: default; }
        .nc2-fill { flex: 1; min-height: 50px; }
        .nc2-sidenote { border: 1px solid #dcece2; border-radius: 17px; background: linear-gradient(135deg,#f4faf5,#eaf3eb); padding: 17px 14px; margin-bottom: 19px; }
        .nc2-sidenote-title { display: flex; align-items: center; gap: 7px; color: #185c4b; font-size: 12px; font-weight: 800; margin-bottom: 6px; }
        .nc2-sidenote-title::before { content: ''; width: 7px; height: 7px; background: #21ad79; border-radius: 50%; }
        .nc2-sidenote p { margin: 0; font-size: 11px; line-height: 1.6; color: #768b7e; }
        .nc2-sidebar-bottom { padding-top: 16px; border-top: 1px solid var(--nc-border); }
        .nc2-logout { appearance: none; border: 0; background: transparent; width: 100%; text-align: left; cursor: pointer; font-family: inherit; }
        .nc2-main { flex: 1; min-width: 0; background: var(--nc-cream); }
        .nc2-topbar { min-height: 82px; padding: 19px 31px; background: rgba(255,255,255,.82); border-bottom: 1px solid var(--nc-border); display: flex; justify-content: space-between; align-items: center; gap: 16px; }
        .nc2-top-left { display: flex; align-items: center; gap: 12px; }
        .nc2-top-icon { width: 40px; height: 40px; flex: 0 0 40px; display: grid; place-items: center; background: #e8f3eb; border-radius: 13px; color: var(--nc-forest); }
        .nc2-top-icon svg { width: 19px; height: 19px; stroke-width: 1.9; }
        .nc2-breadcrumb { color: #92a09a; font-size: 11px; margin-bottom: 5px; }
        .nc2-top-title { font-size: 14px; font-weight: 800; color: #182923; }
        .nc2-actions { display: flex; align-items: center; gap: 10px; }
        .nc2-dev { display: inline-flex; align-items: center; gap: 7px; padding: 9px 12px; background: #f4f7f3; border: 1px solid #e9efe8; border-radius: 999px; font-size: 11px; font-weight: 700; color: #587569; }
        .nc2-dev::before { content: ''; width: 6px; height: 6px; background: #38ab7d; border-radius: 50%; }
        .nc2-profile { display: flex; align-items: center; gap: 10px; padding: 5px 12px 5px 5px; border: 1px solid var(--nc-border); border-radius: 999px; background: #fff; }
        .nc2-avatar { width: 35px; height: 35px; display: grid; place-items: center; border-radius: 50%; color: #fff; background: #0a5146; font-weight: 800; font-size: 13px; }
        .nc2-profile-name { font-size: 12px; font-weight: 800; line-height: 1.3; }
        .nc2-profile-role { font-size: 10px; color: #92a09a; margin-top: 3px; }
        .nc2-content { padding: 28px 32px 42px; }

        /* Match the existing NFC Inventory page without changing its Livewire logic. */
        .nc2-content .inventory-eyebrow { color: #23705b; }
        .nc2-content .inventory-title { color: #1b2925; }
        .nc2-content .inventory-stat, .nc2-content .inventory-panel, .nc2-content .inventory-provision { border: 1px solid #e8ece7; border-radius: 18px; box-shadow: 0 5px 17px rgba(15,56,45,.025); }
        .nc2-content .inventory-stat { padding: 24px; }
        .nc2-content .inventory-stat-number { color: #11493e; }
        .nc2-content .inventory-provision-button { background: #0a5145; border-radius: 11px; }
        .nc2-content .inventory-provision-button:hover { background: #0d6756; }
        .nc2-content .inventory-input:focus, .nc2-content .inventory-select:focus { border-color: #0a5145; box-shadow: 0 0 0 3px #dfeee4; }
        .nc2-content .inventory-table th { background: #f8faf6; color: #7d8d85; }
        .nc2-content .inventory-badge-blue { background: #e7f3eb; color: #165b45; }
        .nc2-content .inventory-provision { padding: 27px; }

        @media (max-width: 1100px) { .nc2-frame { margin: 0; border-radius: 0; min-height: 100vh; } .nc2-sidebar { flex-basis: 197px; } .nc2-content { padding: 22px; } }
        @media (max-width: 760px) { .nc2-frame { display: block; } .nc2-sidebar { padding: 14px 15px; border-right: none; border-bottom: 1px solid var(--nc-border); } .nc2-brand { padding: 3px 7px 10px; } .nc2-nav-label, .nc2-fill, .nc2-sidenote, .nc2-sidebar-bottom { display: none; } .nc2-links { display: flex; flex-wrap: wrap; } .nc2-link { min-height: 38px; padding: 8px 12px; } .nc2-link.is-disabled { display: none; } .nc2-topbar { padding: 14px 17px; } .nc2-dev { display: none; } .nc2-content { padding: 19px 15px; } }

/* ==========================================
   NFC CONNECT — OBSIDIAN LIME SUPER ADMIN
   Step 10.9A: Global Layout & Sidebar
   ========================================== */

/* Application shell */
body {
    background: #E8EDF3;
    color: #171B25;
}

.nc2-frame {
    background: #F4F6FA;
    box-shadow: 0 22px 65px rgba(23,27,37,.07);
}

.nc2-main {
    background: #F4F6FA;
}

/* Dark sidebar */
.nc2-sidebar {
    background: #171B25;
    border-right-color: #303747;
}

.nc2-brand {
    color: #FFFFFF;
}

.nc2-mark {
    background: #D8FA53;
    color: #171B25;
    box-shadow: none;
}

.nc2-brandname {
    color: #FFFFFF;
}

.nc2-brandsub,
.nc2-nav-label {
    color: #AEB8C9;
}

/* Navigation */
.nc2-link {
    color: #B6BECD;
}

.nc2-link:hover {
    background: #303747;
    color: #FFFFFF;
}

.nc2-link.is-active,
.nc2-link.is-active:hover {
    background: #D8FA53;
    color: #171B25;
    box-shadow: none;
}

.nc2-link.is-disabled {
    color: #7D8798;
    opacity: .75;
}

/* Development preview */
.nc2-sidenote {
    background: #252A38;
    border-color: #303747;
}

.nc2-sidenote-title {
    color: #F5F7FA;
}

.nc2-sidenote-title::before {
    background: #5078F7;
}

.nc2-sidenote p {
    color: #B6BECD;
}

/* Sidebar footer */
.nc2-sidebar-bottom {
    border-top-color: #303747;
}

.nc2-logout:hover {
    background: #303747;
    color: #FFFFFF;
}

/* Topbar */
.nc2-topbar {
    background: #FFFFFF;
    border-bottom-color: #E2E7EF;
}

.nc2-top-icon {
    background: #F0F6DB;
    color: #171B25;
}

.nc2-breadcrumb {
    color: #647084;
}

.nc2-top-title {
    color: #171B25;
}

/* Development badge */
.nc2-dev {
    background: #F4F6FA;
    border-color: #E2E7EF;
    color: #536074;
}

.nc2-dev::before {
    background: #5078F7;
}

/* Administrator profile */
.nc2-profile {
    border-color: #E2E7EF;
    background: #FFFFFF;
}

.nc2-avatar {
    background: #171B25;
    color: #D8FA53;
}

.nc2-profile-name {
    color: #171B25;
}

.nc2-profile-role {
    color: #647084;
}

/* Keyboard focus */
.nc2-frame a:focus-visible,
.nc2-frame button:focus-visible {
    outline: 3px solid #5078F7;
    outline-offset: 3px;
}

/* Mobile sidebar */
@media (max-width: 760px) {
    .nc2-sidebar {
        background: #171B25;
        border-bottom: 1px solid #303747;
    }

    .nc2-links { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .nc2-links .nc2-link { min-height: 44px; }
}

@media (max-width: 420px) {
    .nc2-topbar { flex-wrap: wrap; }
}

    </style>
</head>
<body>
<div class="nc2-frame">
    <aside class="nc2-sidebar">
        <a href="{{ route('super-admin.dashboard') }}" class="nc2-brand">
            <span class="nc2-mark">N</span>
            <span><span class="nc2-brandname">NFC Connect</span><span class="nc2-brandsub">PLATFORM CONSOLE</span></span>
        </a>

        <div class="nc2-nav-label">Main menu</div>
        <nav class="nc2-links" aria-label="Platform navigation">
            <a href="{{ route('super-admin.dashboard') }}" class="nc2-link {{ request()->routeIs('super-admin.dashboard') ? 'is-active' : '' }}" @if(request()->routeIs('super-admin.dashboard')) aria-current="page" @endif>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.4"/><rect x="14" y="3" width="7" height="7" rx="1.4"/><rect x="3" y="14" width="7" height="7" rx="1.4"/><rect x="14" y="14" width="7" height="7" rx="1.4"/></svg>
                Overview
            </a>
            <a href="{{ route('super-admin.nfc-inventory') }}" class="nc2-link {{ request()->routeIs('super-admin.nfc-inventory') ? 'is-active' : '' }}" @if(request()->routeIs('super-admin.nfc-inventory')) aria-current="page" @endif>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M7 15h4"/></svg>
                NFC Inventory
            </a>
            <a href="{{ route('super-admin.customers.index') }}" @class(['nc2-link', 'is-active' => request()->routeIs('super-admin.customers.*')]) @if(request()->routeIs('super-admin.customers.*')) aria-current="{{ request()->routeIs('super-admin.customers.index') ? 'page' : 'location' }}" @endif>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                Customers
            </a>
            <a href="{{ route('super-admin.workspaces.index') }}" @class(['nc2-link', 'is-active' => request()->routeIs('super-admin.workspaces.*')]) @if(request()->routeIs('super-admin.workspaces.*')) aria-current="{{ request()->routeIs('super-admin.workspaces.index') ? 'page' : 'location' }}" @endif>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M9 8h1m4 0h1M9 12h1m4 0h1M9 16h6"/></svg>
                Workspaces
            </a>
        </nav>

        <div class="nc2-fill"></div>
        <div class="nc2-sidenote"><div class="nc2-sidenote-title">Development preview</div><p>Overview, NFC Inventory, Customers, and Workspaces are available for testing.</p></div>
        <div class="nc2-sidebar-bottom">
            <div class="nc2-nav-label" style="margin-top:0">Navigation</div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nc2-link nc2-logout"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M10 17l5-5-5-5M15 12H3m10-9h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>Sign out</button>
            </form>
        </div>
    </aside>

    <main class="nc2-main">
        <header class="nc2-topbar">
            <div class="nc2-top-left">
                <div class="nc2-top-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3h8v8H3zM13 3h8v5h-8zM13 10h8v11h-8zM3 13h8v8H3z"/></svg></div>
                <div>
                    <div class="nc2-breadcrumb">NFC Connect / Administration</div>
                    <div class="nc2-top-title">{{ match (true) {
                        request()->routeIs('super-admin.nfc-inventory') => 'NFC Inventory',
                        request()->routeIs('super-admin.customers.*') => 'Customers',
                        request()->routeIs('super-admin.workspaces.*') => 'Workspaces',
                        default => 'Platform Overview',
                    } }}</div>
                </div>
            </div>
            <div class="nc2-actions">
                <span class="nc2-dev">Development preview</span>
                <div class="nc2-profile">
                    <span class="nc2-avatar">{{ strtoupper(substr(auth()->user()?->name ?? 'A', 0, 1)) }}</span>
                    <div><div class="nc2-profile-name">{{ auth()->user()?->name ?? 'Admin' }}</div><div class="nc2-profile-role">Super Administrator</div></div>
                </div>
            </div>
        </header>
        <div class="nc2-content">{{ $slot }}</div>
    </main>
</div>
@livewireScripts
</body>
</html>
