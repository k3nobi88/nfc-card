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

            
<nav class="sidebar-nav">

    <a
        href="{{ route('dashboard') }}"
        class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
        @if(request()->routeIs('dashboard')) aria-current="page" @endif
    >
        <span class="sidebar-icon">▦</span>
        Overview
    </a>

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

                <div class="topbar-user">
                    <span>{{ auth()->user()->name }}</span>

                    <div class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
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
