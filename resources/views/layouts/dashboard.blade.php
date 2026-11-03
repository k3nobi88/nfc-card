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

.sidebar-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 22px;
    height: 22px;
    flex-shrink: 0;
}

.sidebar-icon svg {
    width: 19px;
    height: 19px;
    display: block;
}

.sidebar-link {
    gap: 13px;
    font-weight: 500;
}

.sidebar-link.active {
    box-shadow: 0 3px 10px rgba(37, 99, 235, 0.15);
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

    <!-- Overview -->
    <a
        href="{{ $sidebarBusiness ? route('dashboard.business') : route('dashboard') }}"
        class="sidebar-link {{ request()->routeIs('dashboard', 'dashboard.business') ? 'active' : '' }}"
        @if(request()->routeIs('dashboard', 'dashboard.business'))
            aria-current="page"
        @endif
    >
        <span class="sidebar-icon">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                <rect x="14" y="14" width="7" height="7" rx="1.5"/>
            </svg>
        </span>
        <span>Overview</span>
    </a>

    <!-- Team Management -->
    @if (
        $sidebarBusiness &&
        in_array($sidebarBusiness->pivot->role, ['owner', 'admin'], true)
    )
        <a
            href="{{ route('dashboard.business.team-members') }}"
            class="sidebar-link {{ request()->routeIs('dashboard.business.team-members') ? 'active' : '' }}"
            @if(request()->routeIs('dashboard.business.team-members'))
                aria-current="page"
            @endif
        >
            <span class="sidebar-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </span>
            <span>Team Members</span>
        </a>
    @endif

    <!-- Digital Cards -->
    <a
        href="{{ route('dashboard.digital-cards') }}"
        class="sidebar-link {{ request()->routeIs('dashboard.digital-cards') ? 'active' : '' }}"
        @if(request()->routeIs('dashboard.digital-cards'))
            aria-current="page"
        @endif
    >
        <span class="sidebar-icon">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="4" width="20" height="16" rx="3"/>
                <circle cx="8" cy="11" r="2"/>
                <path d="M5 17c.5-2 1.5-3 3-3s2.5 1 3 3"/>
                <path d="M14 9h5"/>
                <path d="M14 13h5"/>
            </svg>
        </span>
        <span>Digital Cards</span>
    </a>

<!-- My NFC Cards -->
<a
    href="{{ route('dashboard.nfc-cards') }}"
    class="sidebar-link {{ request()->routeIs('dashboard.nfc-cards') ? 'active' : '' }}"
    @if(request()->routeIs('dashboard.nfc-cards'))
        aria-current="page"
    @endif
>
    <span class="sidebar-icon">
        <svg viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="1.8"
             stroke-linecap="round" stroke-linejoin="round">
            <rect x="5" y="3" width="14" height="18" rx="3"/>
            <path d="M10 9a4 4 0 0 1 0 6"/>
            <path d="M13 7a7 7 0 0 1 0 10"/>
        </svg>
    </span>
    <span>My NFC Cards</span>
</a>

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

    <div
    x-data="toastSystem()"
    x-init="
        @if (session('success'))
            show({ type: 'success', message: @js(session('success')) })
        @endif

        @if (session('error'))
            show({ type: 'error', message: @js(session('error')) })
        @endif
    "
    x-on:toast.window="show($event.detail)"

style="
    position: fixed;
    bottom: 24px;
    right: 24px;
    z-index: 99999;
    width: min(380px, calc(100vw - 32px));
    pointer-events: none;
"

>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            x-show="toast.visible"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-2"
            class="pointer-events-auto rounded-xl border border-slate-200 bg-white shadow-lg"
        >
            <div class="flex items-start gap-3 p-4">
                <div
                    class="mt-1 h-2.5 w-2.5 rounded-full"
                    :class="{
                        'bg-emerald-500': toast.type === 'success',
                        'bg-red-500': toast.type === 'error',
                        'bg-blue-500': toast.type === 'info'
                    }"
                ></div>

                <div class="flex-1">
                    <p class="text-sm font-semibold text-slate-900" x-text="toast.title"></p>
                    <p class="mt-1 text-sm text-slate-600" x-text="toast.message"></p>
                </div>

                <button
                    type="button"
                    @click="remove(toast.id)"
                    class="text-slate-400 hover:text-slate-700"
                >
                    ✕
                </button>
            </div>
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

                setTimeout(() => {
                    this.remove(id);
                }, 4000);
            },

            remove(id) {
                const toast = this.toasts.find(t => t.id === id);

                if (!toast) return;

                toast.visible = false;

                setTimeout(() => {
                    this.toasts = this.toasts.filter(t => t.id !== id);
                }, 200);
            },

            defaultTitle(type) {
                if (type === 'success') return 'Success';
                if (type === 'error') return 'Error';
                return 'Notice';
            }
        }
    }
</script>
    @livewireScripts
</body>
</html>
