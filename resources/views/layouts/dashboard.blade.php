<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | NFC Connect</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Inter, Arial, sans-serif;
            background: #f5f7fb;
            color: #172033;
        }

        .dashboard-shell {
            display: flex;
            min-height: 100vh;
        }

        .dashboard-sidebar {
            width: 250px;
            flex-shrink: 0;
            background: #172033;
            color: white;
            padding: 28px 16px;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 12px 32px;
            font-size: 19px;
            font-weight: 750;
        }

        .sidebar-logo {
            width: 40px;
            height: 40px;
            background: #2563eb;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-weight: bold;
        }

        .sidebar-section-label {
            color: #64748b;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 12px;
            margin-bottom: 8px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 14px;
            margin-bottom: 5px;
            border-radius: 10px;
            color: #a7b4c9;
            text-decoration: none;
            font-size: 14px;
            transition: background 0.2s;
        }

        .sidebar-link:hover {
            background: #263449;
            color: white;
        }

        .sidebar-link.active {
            background: #2563eb;
            color: white;
            font-weight: 600;
        }

        .sidebar-link.disabled {
            opacity: 0.55;
            cursor: default;
        }

        .sidebar-icon {
            font-size: 17px;
            width: 22px;
            text-align: center;
        }

        .dashboard-main {
            flex: 1;
            min-width: 0;
        }

        .dashboard-topbar {
            height: 76px;
            background: white;
            border-bottom: 1px solid #e6eaf0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 36px;
        }

        .topbar-title {
            font-size: 15px;
            font-weight: 650;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: #475569;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #dbeafe;
            color: #2563eb;
            display: grid;
            place-items: center;
            font-weight: 700;
        }

        .dashboard-content {
            min-height: calc(100vh - 76px);
        }

        @media (max-width: 768px) {
            .dashboard-shell {
                flex-direction: column;
            }

            .dashboard-sidebar {
                width: 100%;
                padding: 14px;
            }

            .sidebar-brand {
                padding-bottom: 12px;
            }

            .sidebar-nav {
                display: flex;
                gap: 8px;
                overflow-x: auto;
            }

            .sidebar-section-label {
                display: none;
            }

            .sidebar-link {
                white-space: nowrap;
                margin-bottom: 0;
            }

            .dashboard-topbar {
                height: 64px;
                padding: 0 20px;
            }
        }

.profile-menu {
    position: relative;
}

.profile-trigger {
    display: flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
    list-style: none;
}

.profile-trigger::-webkit-details-marker {
    display: none;
}

.profile-identity {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.profile-identity strong {
    font-size: 13px;
    color: #172033;
}

.profile-identity small {
    font-size: 11px;
    color: #64748b;
}

.profile-dropdown {
    position: absolute;
    top: calc(100% + 15px);
    right: 0;
    width: 240px;
    background: white;
    border: 1px solid #e6eaf0;
    border-radius: 14px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.10);
    padding: 8px;
    z-index: 100;
}

.profile-dropdown-header {
    display: flex;
    flex-direction: column;
    gap: 5px;
    padding: 14px 12px;
    border-bottom: 1px solid #e6eaf0;
    margin-bottom: 6px;
}

.profile-dropdown-header small {
    color: #64748b;
}

.profile-menu-item {
    display: block;
    width: 100%;
    padding: 12px;
    border: none;
    background: transparent;
    text-align: left;
    text-decoration: none;
    color: #334155;
    font: inherit;
    font-size: 13px;
    cursor: pointer;
    border-radius: 8px;
}

.profile-menu-item:hover {
    background: #f1f5f9;
}

.profile-logout {
    color: #dc2626;
}

    </style>
</head>

<body>
    <div class="dashboard-shell">

        <!-- Sidebar -->
        <aside class="dashboard-sidebar">

            <div class="sidebar-brand">
                <div class="sidebar-logo">N</div>
                <span>NFC Connect</span>
            </div>

            <div class="sidebar-section-label">
                WORKSPACE
            </div>

@php
    $sidebarBusiness = auth()->user()
        ->accounts()
        ->whereKey(session('active_account_id'))
        ->where('type', 'business')
        ->where('status', 'active')
        ->first();
@endphp
<nav class="sidebar-nav">

    
<a
    href="{{ $sidebarBusiness ? route('dashboard.business') : route('dashboard') }}"
    class="sidebar-link {{ request()->routeIs('dashboard', 'dashboard.business') ? 'active' : '' }}"
>
    <span class="sidebar-icon">▦</span>
    Overview
</a>

@if (
    $sidebarBusiness &&
    in_array($sidebarBusiness->pivot->role, ['owner', 'admin'], true)
)
    <a
        href="{{ route('dashboard.business.team-members') }}"
        class="sidebar-link {{ request()->routeIs('dashboard.business.team-members') ? 'active' : '' }}"
    >
        <span class="sidebar-icon">♙</span>
        Team Members
    </a>
@endif


    <a
        href="{{ route('dashboard.digital-cards') }}"
        class="sidebar-link {{ request()->routeIs('dashboard.digital-cards') ? 'active' : '' }}"
        @if(request()->routeIs('dashboard.digital-cards')) aria-current="page" @endif
    >
        <span class="sidebar-icon">▤</span>
        Digital Cards
    </a>

    <span class="sidebar-link disabled" title="Coming soon">
        <span class="sidebar-icon">◇</span>
        NFC Cards
    </span>

    <span class="sidebar-link disabled" title="Coming soon">
        <span class="sidebar-icon">↗</span>
        My Links
    </span>

    <span class="sidebar-link disabled" title="Coming soon">
        <span class="sidebar-icon">⚙</span>
        Settings
    </span>

</nav>

        </aside>

        <!-- Main -->
        <div class="dashboard-main">

            <header class="dashboard-topbar">

                <div class="topbar-title">
                    Dashboard
                </div>


@php
    $activeAccounts = auth()->user()
        ->accounts()
        ->where('status', 'active');

    $activeAccount = (clone $activeAccounts)
        ->whereKey(session('active_account_id'))
        ->first();

    $accountCount = (clone $activeAccounts)->count();
@endphp

<div class="topbar-user">
    <details class="profile-menu">
        <summary class="profile-trigger">
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div class="profile-identity">
                <strong>{{ auth()->user()->name }}</strong>
                <small>
                    {{ $activeAccount
                        ? ucfirst($activeAccount->type) . ' Account'
                        : 'No workspace selected' }}
                </small>
            </div>

            <span>⌄</span>
        </summary>

        <div class="profile-dropdown">
            <div class="profile-dropdown-header">
                <strong>{{ auth()->user()->name }}</strong>
                <small>
                    {{ $activeAccount?->name ?? 'No active workspace' }}
                </small>
            </div>

            @if ($accountCount > 1)
                <a href="{{ route('dashboard.select-workspace') }}"
                   class="profile-menu-item">
                    ⇄ Switch Account
                </a>
            @endif

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                        class="profile-menu-item profile-logout">
                    ↪ Sign Out
                </button>
            </form>
        </div>
    </details>
</div>


            </header>

            <main class="dashboard-content">
                {{ $slot }}
            </main>

        </div>

    </div>

    @livewireScripts
</body>
</html>
