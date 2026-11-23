<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard | NFC Connect</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        :root {
            --nc-forest: #075548;
            --nc-forest-dark: #043d34;
            --nc-forest-soft: #e8f3ec;
            --nc-orange: #ff7655;
            --nc-text: #18352e;
            --nc-muted: #778b83;
            --nc-border: #e6ece7;
            --nc-background: #f5f6f2;
            --nc-surface: #ffffff;
            --nc-shadow: 0 18px 45px rgba(24, 53, 46, .055);
        }

        *, *::before, *::after { box-sizing: border-box; }
        [x-cloak] { display: none !important; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            color: var(--nc-text);
            background: #e8ede7;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        button, input, select { font: inherit; }
        a, button { -webkit-tap-highlight-color: transparent; }
        a:focus-visible, button:focus-visible, summary:focus-visible {
            outline: 3px solid #92cdb5;
            outline-offset: 3px;
        }

        .dashboard-shell {
            display: flex;
            min-height: calc(100vh - 36px);
            max-width: 1750px;
            margin: 18px auto;
            background: var(--nc-background);
            border-radius: 27px;
            box-shadow: 0 25px 70px rgba(15, 42, 32, .07);
            overflow: clip;
        }
        .dashboard-sidebar {
            position: relative;
            display: flex;
            flex-direction: column;
            flex: 0 0 238px;
            width: 238px;
            padding: 30px 17px 20px;
            background: #fff;
            border-right: 1px solid var(--nc-border);
            z-index: 35;
        }
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 4px 10px;
            margin-bottom: 43px;
            color: var(--nc-text);
            text-decoration: none;
        }
        .sidebar-logo {
            display: grid;
            place-items: center;
            width: 44px;
            height: 44px;
            flex: 0 0 44px;
            border-radius: 14px;
            background: var(--nc-orange);
            box-shadow: 0 9px 19px rgba(255, 118, 85, .17);
            color: white;
            font-size: 23px;
            font-weight: 800;
        }
        .sidebar-brand-title { display: block; font-size: 17px; font-weight: 800; letter-spacing: -.65px; line-height: 1.2; }
        .sidebar-brand-subtitle { display: block; margin-top: 5px; color: #8b9e95; font-size: 10px; font-weight: 700; letter-spacing: .7px; }
        .sidebar-section-label {
            margin: 0 11px 13px;
            color: #96a79f;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.35px;
            text-transform: uppercase;
        }
        .sidebar-nav { display: flex; flex-direction: column; gap: 6px; }
        .sidebar-link {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 46px;
            padding: 12px 14px;
            border-radius: 13px;
            color: #71847b;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: background .2s ease, color .2s ease, transform .22s ease, box-shadow .22s ease;
        }
        .sidebar-link:hover { color: var(--nc-forest); background: #eff6f0; transform: translateX(3px); }
        .sidebar-link.active {
            color: white;
            background: var(--nc-forest);
            box-shadow: 0 8px 19px rgba(7, 85, 72, .13);
        }
        .sidebar-link.active:hover { color: white; background: #076350; transform: translateX(0); }
        .sidebar-icon { flex: 0 0 21px; width: 21px; height: 21px; display: grid; place-items: center; }
        .sidebar-icon svg { width: 19px; height: 19px; display: block; stroke-width: 1.8; }
        .sidebar-label { flex: 1; }
        .sidebar-link.active .sidebar-nav-arrow { opacity: .85; transform: translateX(0); }
        .sidebar-nav-arrow { opacity: 0; transform: translateX(-4px); transition: opacity .2s, transform .2s; font-size: 16px; }
        .sidebar-link:hover .sidebar-nav-arrow { opacity: .7; transform: translateX(0); }
        .sidebar-divider { height: 1px; background: var(--nc-border); margin: 18px 8px; }
        .sidebar-flex-fill { flex: 1; min-height: 28px; }
        .sidebar-workspace {
            border: 1px solid #deebe1;
            border-radius: 17px;
            padding: 17px;
            background: linear-gradient(150deg, #f5faf6, #eaf3eb);
            margin-bottom: 16px;
        }
        .sidebar-workspace-eyebrow { color: #788f81; font-size: 10px; font-weight: 800; letter-spacing: .9px; text-transform: uppercase; }
        .sidebar-workspace-title { color: var(--nc-forest); font-size: 13px; font-weight: 800; margin: 9px 0 6px; overflow-wrap: anywhere; }
        .sidebar-workspace-caption { color: #758a7c; font-size: 11px; line-height: 1.55; }
        .sidebar-footer { padding-top: 12px; border-top: 1px solid var(--nc-border); }
        .sidebar-logout { width: 100%; border: 0; background: transparent; text-align: left; cursor: pointer; }
        .sidebar-logout:hover { color: #b34134; background: #fff1ed; }

        .dashboard-main { min-width: 0; flex: 1; display: flex; flex-direction: column; }
        .dashboard-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            min-height: 89px;
            padding: 17px 33px;
            background: rgba(255, 255, 255, .97);
            border-bottom: 1px solid var(--nc-border);
        }
        .topbar-left { display: flex; align-items: center; gap: 13px; min-width: 0; }
        .topbar-symbol { display: grid; place-items: center; width: 43px; height: 43px; flex: 0 0 43px; border-radius: 13px; background: var(--nc-forest-soft); color: var(--nc-forest); }
        .topbar-symbol svg { width: 20px; height: 20px; stroke-width: 1.75; }
        .topbar-eyebrow { display: block; color: #90a198; font-size: 11px; margin-bottom: 5px; }
        .topbar-title { font-size: 15px; font-weight: 800; letter-spacing: -.3px; color: var(--nc-text); }
        .topbar-actions { display: flex; align-items: center; gap: 11px; }
        .topbar-workspace-pill {
            display: flex; align-items: center; gap: 7px;
            padding: 10px 13px;
            border: 1px solid #e3ede6;
            border-radius: 999px;
            color: #507569;
            background: #f7faf7;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }
        .topbar-workspace-dot { width: 7px; height: 7px; background: #23ae7c; border-radius: 50%; }
        .topbar-admin-link { color: var(--nc-forest); text-decoration: none; font-size: 11px; font-weight: 700; white-space: nowrap; padding: 10px 12px; border-radius: 10px; }
        .topbar-admin-link:hover { background: var(--nc-forest-soft); }
        .profile-menu { position: relative; }
        .profile-trigger {
            display: flex;
            align-items: center;
            gap: 9px;
            cursor: pointer;
            padding: 5px 11px 5px 5px;
            list-style: none;
            border: 1px solid var(--nc-border);
            border-radius: 999px;
            background: white;
            min-width: 0;
            transition: border-color .2s, box-shadow .2s, transform .2s;
        }
        .profile-trigger::-webkit-details-marker { display: none; }
        .profile-trigger:hover { border-color: #c6dacf; box-shadow: 0 6px 20px rgba(17, 68, 50, .06); transform: translateY(-1px); }
        .user-avatar { display: grid; place-items: center; width: 36px; height: 36px; flex: 0 0 36px; border-radius: 50%; background: var(--nc-forest); color: white; font-size: 13px; font-weight: 800; }
        .profile-identity { display: flex; flex-direction: column; gap: 3px; min-width: 0; text-align: left; }
        .profile-identity strong { max-width: 160px; overflow: hidden; white-space: nowrap; text-overflow: ellipsis; font-size: 12px; font-weight: 800; color: var(--nc-text); }
        .profile-identity small { color: #94a39b; font-size: 10px; }
        .profile-chevron { display: flex; color: #83958a; transition: transform .25s; }
        .profile-chevron svg { width: 14px; height: 14px; }
        .profile-menu[open] .profile-chevron { transform: rotate(180deg); }
        .profile-dropdown {
            position: absolute; top: calc(100% + 12px); right: 0;
            width: 255px; z-index: 65;
            background: white; border: 1px solid var(--nc-border); border-radius: 17px;
            box-shadow: 0 20px 60px rgba(20, 55, 42, .16);
            padding: 9px;
            transform-origin: top right;
            animation: profileEnter .22s cubic-bezier(.2,.8,.2,1) both;
        }
        .profile-dropdown-header { padding: 14px 13px; border-bottom: 1px solid var(--nc-border); margin-bottom: 6px; }
        .profile-dropdown-header strong { display: block; font-size: 13px; font-weight: 800; }
        .profile-dropdown-header small { display: block; margin-top: 5px; color: var(--nc-muted); font-size: 11px; overflow-wrap: anywhere; }
        .profile-menu-item { display: flex; align-items: center; gap: 10px; width: 100%; padding: 12px; border: 0; border-radius: 10px; background: transparent; color: #425f53; text-decoration: none; text-align: left; font-size: 12px; font-weight: 700; cursor: pointer; }
        .profile-menu-item:hover { background: #edf5ef; color: var(--nc-forest); }
        .profile-logout { color: #bb5b4b; }
        .profile-logout:hover { color: #a93e32; background: #fff0eb; }
        .profile-menu-item svg { width: 16px; height: 16px; }

        .dashboard-content {
            min-height: calc(100vh - 125px);
            background: var(--nc-background);
            animation: contentEnter .42s cubic-bezier(.16,1,.3,1) both;
        }
        .dashboard-content > * { min-width: 0; }
        .dashboard-content a, .dashboard-content button { transition-duration: .2s; }
        .dashboard-content button:active { transform: scale(.985); }
        .dashboard-content .nfc-interactive-card { transition: transform .25s ease, box-shadow .25s ease; }
        .dashboard-content .nfc-interactive-card:hover { transform: translateY(-4px); box-shadow: var(--nc-shadow); }
        .mobile-menu-button { display: none; width: 42px; height: 42px; border: 1px solid var(--nc-border); border-radius: 12px; background: white; color: var(--nc-forest); cursor: pointer; place-items: center; }
        .mobile-menu-button svg { width: 20px; height: 20px; }
        .mobile-backdrop { display: none; }

        .nc-toast-host { position: fixed; right: 23px; bottom: 23px; z-index: 10000; width: min(390px, calc(100vw - 30px)); pointer-events: none; }
        .nc-toast-card { display: flex; align-items: flex-start; gap: 12px; padding: 16px; border: 1px solid #dce8df; border-radius: 15px; background: white; box-shadow: 0 15px 45px rgba(18, 60, 43, .15); pointer-events: auto; }
        .nc-toast-dot { width: 10px; height: 10px; flex: 0 0 10px; margin-top: 6px; border-radius: 50%; background: #2563eb; }
        .nc-toast-dot.success { background: #15a879; }
        .nc-toast-dot.error { background: #e35a4a; }
        .nc-toast-title { font-weight: 800; font-size: 13px; color: #19372c; }
        .nc-toast-message { margin-top: 5px; font-size: 12px; line-height: 1.5; color: #73867b; overflow-wrap: anywhere; }
        .nc-toast-close { border: 0; background: transparent; color: #80968a; cursor: pointer; font-size: 20px; padding: 0 3px; }
        .nc-toast-close:hover { color: #34584a; }

        @keyframes contentEnter { from { opacity: .55; transform: translateY(13px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes profileEnter { from { opacity: 0; transform: translateY(-7px) scale(.985); } to { opacity: 1; transform: translateY(0) scale(1); } }
        @keyframes navEnter { from { opacity: 0; transform: translateX(-9px); } to { opacity: 1; transform: translateX(0); } }
        .sidebar-nav .sidebar-link { animation: navEnter .34s cubic-bezier(.16,1,.3,1) both; }
        .sidebar-nav .sidebar-link:nth-child(1) { animation-delay: .06s; }
        .sidebar-nav .sidebar-link:nth-child(2) { animation-delay: .11s; }
        .sidebar-nav .sidebar-link:nth-child(3) { animation-delay: .16s; }
        .sidebar-nav .sidebar-link:nth-child(4) { animation-delay: .21s; }

        @media (max-width: 1120px) {
            .dashboard-shell { margin: 0; border-radius: 0; min-height: 100vh; }
            .dashboard-sidebar { flex-basis: 218px; width: 218px; }
            .dashboard-topbar { padding: 16px 22px; }
            .topbar-workspace-pill { display: none; }
        }
        @media (max-width: 760px) {
            .dashboard-shell { display: block; overflow: visible; }
            .dashboard-sidebar {
                position: fixed; top: 0; left: 0; bottom: 0; width: min(285px, 86vw);
                padding: 25px 17px 20px; z-index: 200;
                box-shadow: 14px 0 44px rgba(20, 49, 39, .12);
                transform: translateX(-110%);
                transition: transform .27s cubic-bezier(.2,.8,.2,1);
            }
            .dashboard-sidebar.mobile-open { transform: translateX(0); }
            .mobile-backdrop { display: block; position: fixed; inset: 0; background: rgba(13, 35, 27, .42); z-index: 190; }
            .mobile-menu-button { display: grid; }
            .dashboard-topbar { min-height: 75px; padding: 12px 16px; }
            .topbar-symbol { display: none; }
            .topbar-eyebrow { font-size: 10px; }
            .topbar-title { font-size: 13px; }
            .profile-trigger { padding-right: 5px; }
            .profile-identity, .profile-chevron { display: none; }
            .topbar-admin-link { display: none; }
            .profile-dropdown { right: 0; }
            .dashboard-content { min-height: calc(100vh - 75px); }
            .sidebar-brand { margin-bottom: 24px; }
        }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
            .dashboard-content, .sidebar-nav .sidebar-link { transform: none !important; }
        }

/* NFC Connect — Obsidian Lime UI v1 */

:root {
    --nfc-primary: #D8FA53;
    --nfc-secondary: #5078F7;
    --nfc-accent: #B2F0DC;
    --nfc-obsidian: #171B25;
    --nfc-background: #F4F6FA;
    --nfc-surface: #FFFFFF;

    --nc-text: #171B25;
    --nc-muted: #647084;
    --nc-border: #E2E7EF;
    --nc-background: #F4F6FA;
}

body {
    background: #E8EDF3;
}

.dashboard-sidebar {
    background: var(--nfc-obsidian);
    border-right-color: #303747;
}

.sidebar-brand,
.sidebar-brand-title {
    color: #F5F7FA;
}

.sidebar-logo {
    background: var(--nfc-primary);
    color: var(--nfc-obsidian);
    box-shadow: none;
}

.sidebar-brand-subtitle,
.sidebar-section-label {
    color: #B6BECD;
}

.sidebar-link {
    color: #B6BECD;
}

.sidebar-link:hover {
    background: #303747;
    color: #FFFFFF;
    transform: none;
}

.sidebar-link.active,
.sidebar-link.active:hover {
    background: var(--nfc-primary);
    color: var(--nfc-obsidian);
    box-shadow: none;
    transform: none;
}

.sidebar-divider {
    background: #303747;
}

.sidebar-workspace {
    background: #252A38;
    border-color: #303747;
}

.sidebar-workspace-title {
    color: #F5F7FA;
}

.sidebar-workspace-eyebrow,
.sidebar-workspace-caption {
    color: #B6BECD;
}

.sidebar-footer {
    border-top-color: #303747;
}

.sidebar-logout:hover {
    color: #FFB4C0;
    background: #303747;
}

/* Obsidian Lime — Topbar Polish */

.dashboard-topbar {
    background: #FFFFFF;
    border-bottom: 1px solid #E2E7EF;
}

.topbar-symbol {
    background: #F0F6DB;
    color: #171B25;
}

.topbar-eyebrow {
    color: #647084;
}

.topbar-title {
    color: #171B25;
}

.topbar-workspace-pill {
    background: #F4F6FA;
    border-color: #E2E7EF;
    color: #303747;
}

.topbar-admin-link {
    color: #2957D4;
}

.topbar-admin-link:hover {
    background: #E8EEFF;
}

.user-avatar {
    background: #171B25;
    color: #D8FA53;
}

.profile-trigger:hover {
    border-color: #BFC9D8;
    box-shadow: 0 6px 20px rgba(23,27,37,.07);
}

.profile-menu-item {
    color: #303747;
}

.profile-menu-item:hover {
    background: #F4F6FA;
    color: #171B25;
}

.mobile-menu-button {
    color: #171B25;
}

    </style>
</head>
<body>
@php
    $activeAccountsQuery = auth()->user()->accounts()->where('status', 'active');
    $activeAccount = (clone $activeAccountsQuery)
        ->whereKey(session('active_account_id'))
        ->first();
    $accountCount = (clone $activeAccountsQuery)->count();
    $sidebarBusiness = ($activeAccount && $activeAccount->type === 'business') ? $activeAccount : null;
    $isTeamManager = $sidebarBusiness && in_array($sidebarBusiness->pivot->role, ['owner', 'admin'], true);
    $overviewRoute = $sidebarBusiness ? 'dashboard.business' : 'dashboard';
    $pageTitle = match (true) {
        request()->routeIs('dashboard.digital-cards', 'dashboard.digital-cards.edit') => 'Digital Cards',
        request()->routeIs('dashboard.nfc-cards') => 'My NFC Cards',
        request()->routeIs('dashboard.business.team-members') => 'Team Members',
        request()->routeIs('dashboard.select-workspace') => 'Switch Workspace',
        default => 'Dashboard Overview',
    };
@endphp

<div class="dashboard-shell" x-data="{ mobileNavOpen: false }" @keydown.escape.window="mobileNavOpen = false">
    <div class="mobile-backdrop" x-show="mobileNavOpen" x-transition.opacity @click="mobileNavOpen = false" x-cloak></div>

    <aside id="customer-navigation" class="dashboard-sidebar" :class="{ 'mobile-open': mobileNavOpen }" aria-label="Customer navigation">
        <a href="{{ route($overviewRoute) }}" class="sidebar-brand" @click="mobileNavOpen = false">
            <div class="sidebar-logo" aria-hidden="true">N</div>
            <div>
                <span class="sidebar-brand-title">NFC Connect<span style="color:#D8FA53">.</span></span>
                <span class="sidebar-brand-subtitle">CUSTOMER WORKSPACE</span>
            </div>
        </a>

        <p class="sidebar-section-label">Main Menu</p>
        <nav class="sidebar-nav" aria-label="Main menu">
            <a href="{{ route($overviewRoute) }}"
               class="sidebar-link {{ request()->routeIs('dashboard', 'dashboard.business') ? 'active' : '' }}"
               @if(request()->routeIs('dashboard', 'dashboard.business')) aria-current="page" @endif
               @click="mobileNavOpen = false">
                <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg></span>
                <span class="sidebar-label">Overview</span><span class="sidebar-nav-arrow" aria-hidden="true">›</span>
            </a>
            @if ($isTeamManager)
                <a href="{{ route('dashboard.business.team-members') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard.business.team-members') ? 'active' : '' }}"
                   @if(request()->routeIs('dashboard.business.team-members')) aria-current="page" @endif
                   @click="mobileNavOpen = false">
                    <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
                    <span class="sidebar-label">Team Members</span><span class="sidebar-nav-arrow" aria-hidden="true">›</span>
                </a>
            @endif
            <a href="{{ route('dashboard.digital-cards') }}"
               class="sidebar-link {{ request()->routeIs('dashboard.digital-cards', 'dashboard.digital-cards.edit') ? 'active' : '' }}"
               @if(request()->routeIs('dashboard.digital-cards', 'dashboard.digital-cards.edit')) aria-current="page" @endif
               @click="mobileNavOpen = false">
                <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="3"/><circle cx="8" cy="11" r="2"/><path d="M5 17c.5-2 1.5-3 3-3s2.5 1 3 3"/><path d="M14 9h5M14 13h5"/></svg></span>
                <span class="sidebar-label">Digital Cards</span><span class="sidebar-nav-arrow" aria-hidden="true">›</span>
            </a>
            <a href="{{ route('dashboard.nfc-cards') }}"
               class="sidebar-link {{ request()->routeIs('dashboard.nfc-cards') ? 'active' : '' }}"
               @if(request()->routeIs('dashboard.nfc-cards')) aria-current="page" @endif
               @click="mobileNavOpen = false">
                <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="3" width="14" height="18" rx="3"/><path d="M10 9a4 4 0 0 1 0 6M13 7a7 7 0 0 1 0 10"/></svg></span>
                <span class="sidebar-label">My NFC Cards</span><span class="sidebar-nav-arrow" aria-hidden="true">›</span>
            </a>
        </nav>

        <div class="sidebar-flex-fill"></div>

        <section class="sidebar-workspace" aria-label="Current workspace">
            <span class="sidebar-workspace-eyebrow">Current workspace</span>
            <div class="sidebar-workspace-title">{{ $activeAccount?->name ?? 'Choose a workspace' }}</div>
            <div class="sidebar-workspace-caption">
                {{ $activeAccount ? ($activeAccount->type === 'business' ? 'Business account' : 'Personal account') : 'Select an account to manage your cards.' }}
            </div>
            @if ($accountCount > 1)
                <a href="{{ route('dashboard.select-workspace') }}" style="display:inline-block;margin-top:12px;color:#D8FA53;font-size:11px;font-weight:800;text-decoration:none;">Switch workspace &rarr;</a>
            @endif
        </section>
        <div class="sidebar-footer">
            @if (auth()->user()->is_super_admin === true)
                <a href="{{ route('super-admin.dashboard') }}" class="sidebar-link">
                    <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4Z"/><path d="M9 12l2 2 4-4"/></svg></span>
                    <span class="sidebar-label">Super Admin</span>
                </a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-link sidebar-logout">
                    <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M10 17l5-5-5-5"/><path d="M15 12H3"/><path d="M12 3h6a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3h-6"/></svg></span>
                    <span class="sidebar-label">Sign Out</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="dashboard-main">
        <header class="dashboard-topbar">
            <div class="topbar-left">
                <button type="button" class="mobile-menu-button" :aria-label="mobileNavOpen ? 'Close navigation' : 'Open navigation'" aria-controls="customer-navigation" :aria-expanded="mobileNavOpen.toString()" @click="mobileNavOpen = !mobileNavOpen">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
                <div class="topbar-symbol" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg></div>
                <div>
                    <span class="topbar-eyebrow">NFC Connect / {{ $activeAccount ? ($activeAccount->type === 'business' ? 'Business' : 'Personal') : 'Workspace' }}</span>
                    <div class="topbar-title">{{ $pageTitle }}</div>
                </div>
            </div>
            <div class="topbar-actions">
                @if ($activeAccount)
                    <span class="topbar-workspace-pill"><span class="topbar-workspace-dot"></span>{{ $activeAccount->type === 'business' ? 'Business workspace' : 'Personal workspace' }}</span>
                @endif
                @if (auth()->user()->is_super_admin === true)
                    <a href="{{ route('super-admin.dashboard') }}" class="topbar-admin-link">Admin console</a>
                @endif
                <details class="profile-menu" @click.outside="$el.open = false" @keydown.escape.window="$el.open = false">
                    <summary class="profile-trigger">
                        <span class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="profile-identity"><strong>{{ auth()->user()->name }}</strong><small>{{ $activeAccount?->name ?? 'No workspace selected' }}</small></span>
                        <span class="profile-chevron" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="m5 9 7 7 7-7"/></svg></span>
                    </summary>
                    <div class="profile-dropdown">
                        <div class="profile-dropdown-header">
                            <strong>{{ auth()->user()->name }}</strong>
                            <small>{{ auth()->user()->email }}</small>
                        </div>
                        @if ($accountCount > 1)
                            <a class="profile-menu-item" href="{{ route('dashboard.select-workspace') }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M4 7h16M4 7l3-3M4 7l3 3M20 17H4M20 17l-3-3m3 3-3 3"/></svg>
                                Switch workspace
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="profile-menu-item profile-logout">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M10 17l5-5-5-5M15 12H3M12 3h6a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3h-6"/></svg>
                                Sign out
                            </button>
                        </form>
                    </div>
                </details>
            </div>
        </header>

        <main class="dashboard-content" id="main-content">{{ $slot }}</main>
    </div>
</div>

<!-- Preserve the existing Livewire toast event contract: dispatch('toast', type: ..., message: ...) -->
<div class="nc-toast-host" x-data="toastSystem()"
     x-init="
         @if (session('success'))
             show({ type: 'success', message: @js(session('success')) });
         @endif
         @if (session('error'))
             show({ type: 'error', message: @js(session('error')) });
         @endif
     "
     x-on:toast.window="show($event.detail)"
     aria-live="polite">
    <template x-for="toast in toasts" :key="toast.id">
        <div x-show="toast.visible" x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-3 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 translate-y-2"
             class="nc-toast-card">
            <span class="nc-toast-dot" :class="toast.type" aria-hidden="true"></span>
            <div style="flex:1;min-width:0;">
                <div class="nc-toast-title" x-text="toast.title"></div>
                <div class="nc-toast-message" x-text="toast.message"></div>
            </div>
            <button type="button" class="nc-toast-close" @click="remove(toast.id)" aria-label="Dismiss notification">&times;</button>
        </div>
    </template>
</div>

<script>
    function toastSystem() {
        return {
            toasts: [],
            show(detail) {
                const id = Date.now() + Math.random();
                const toast = {
                    id,
                    type: detail.type ?? 'info',
                    title: detail.title ?? this.defaultTitle(detail.type ?? 'info'),
                    message: detail.message ?? '',
                    visible: true
                };
                this.toasts.push(toast);
                setTimeout(() => this.remove(id), 4000);
            },
            remove(id) {
                const toast = this.toasts.find(t => t.id === id);
                if (!toast) return;
                toast.visible = false;
                setTimeout(() => { this.toasts = this.toasts.filter(t => t.id !== id); }, 220);
            },
            defaultTitle(type) {
                if (type === 'success') return 'Success';
                if (type === 'error') return 'Error';
                return 'Notice';
            }
        };
    }
</script>
@livewireScripts
</body>
</html>
