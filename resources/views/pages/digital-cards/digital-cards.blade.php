<div class="dcx-page" x-data="{ filter: 'all', copiedId: null }">
    <style>
        .dcx-page { --ink:#17352d;--forest:#075548;--deep:#053e35;--mint:#e9f3ec;--muted:#72877e;--line:#e6ece7; color:var(--ink);padding:34px 36px 56px;max-width:1540px;margin:0 auto;font-family:Inter,Arial,sans-serif }
        .dcx-page * { box-sizing:border-box }
        .dcx-page [x-cloak] { display:none !important }
        .dcx-eyebrow { margin:0 0 10px;font-size:11px;font-weight:800;letter-spacing:1.6px;text-transform:uppercase;color:#087863 }
        .dcx-header { display:flex;align-items:center;justify-content:space-between;gap:18px;margin-bottom:25px }
        .dcx-title { font-size:clamp(27px,3.3vw,39px);letter-spacing:-1.45px;line-height:1.15;margin:0 0 10px;font-weight:800 }
        .dcx-subtitle { color:var(--muted);font-size:14px;line-height:1.65;margin:0 }
        .dcx-primary { display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:44px;padding:12px 18px;border-radius:12px;border:1px solid var(--forest);background:var(--forest);color:white;font:700 12px/1.2 Inter,Arial,sans-serif;text-decoration:none;cursor:pointer;transition:transform .18s,background .18s,border-color .18s }
        .dcx-primary:hover { background:#08715d;transform:translateY(-2px) }
        .dcx-primary:disabled,.dcx-secondary:disabled,.dcx-danger:disabled { opacity:.5;cursor:wait;transform:none }
        .dcx-secondary { display:inline-flex;align-items:center;justify-content:center;gap:7px;min-height:42px;padding:11px 15px;border-radius:11px;border:1px solid #dce7df;background:#fff;color:var(--forest);font:700 12px/1.2 Inter,Arial,sans-serif;text-decoration:none;cursor:pointer;transition:transform .18s,border-color .18s,background .18s }
        .dcx-secondary:hover { background:#f0f7f1;border-color:#bdd6c8;transform:translateY(-2px) }
        .dcx-danger { display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:42px;padding:11px 14px;border-radius:11px;border:1px solid #f2dbd9;background:#fff;color:#be5044;font:700 12px/1.2 Inter,Arial,sans-serif;cursor:pointer;transition:background .18s,transform .18s }
        .dcx-danger:hover { background:#fff2ef;transform:translateY(-2px) }
        .dcx-primary:focus-visible,.dcx-secondary:focus-visible,.dcx-danger:focus-visible,.dcx-tab:focus-visible,.dcx-input:focus-visible { outline:3px solid #90d5b7;outline-offset:3px }
        .dcx-metrics { display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:15px;margin-bottom:22px }
        .dcx-metric { display:flex;gap:13px;align-items:center;background:#fff;border:1px solid var(--line);border-radius:18px;padding:18px 20px;min-height:100px }
        .dcx-metric-icon { display:grid;place-items:center;width:44px;height:44px;flex:none;background:#eaf3ec;color:#08735d;border-radius:13px }
        .dcx-metric strong { display:block;font-size:27px;letter-spacing:-.9px;line-height:1.1;font-variant-numeric:tabular-nums }
        .dcx-metric small { display:block;margin-top:6px;font-size:12px;color:var(--muted) }
        .dcx-toolbar { display:flex;align-items:center;justify-content:space-between;gap:18px;margin:0 0 18px }
        .dcx-toolbar-title { margin:0;font-size:17px;font-weight:800;letter-spacing:-.3px }
        .dcx-toolbar-description { margin:5px 0 0;color:var(--muted);font-size:12px }
        .dcx-tabs { display:flex;gap:7px;flex-wrap:wrap }
        .dcx-tab { border:1px solid #e0e9e1;background:#fff;color:#71857c;border-radius:999px;padding:9px 14px;font:700 12px Inter,Arial,sans-serif;cursor:pointer;transition:background .18s,color .18s }
        .dcx-tab:hover { color:var(--forest);background:#f2f8f3 }
        .dcx-tab.active { color:#fff;background:var(--forest);border-color:var(--forest) }
        .dcx-grid { display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:19px;align-items:start }
        .dcx-grid.single { grid-template-columns:minmax(0,1fr) }
        .dcx-profile { border:1px solid var(--line);border-radius:21px;overflow:hidden;background:#fff;min-width:0;box-shadow:0 5px 20px rgba(13,55,42,.025);animation:dcx-in .35s ease both }
        .dcx-profile:nth-child(2) { animation-delay:65ms }.dcx-profile:nth-child(3) { animation-delay:110ms }
        .dcx-showcase { min-height:205px;position:relative;overflow:hidden;padding:24px 26px;background:linear-gradient(120deg,#053d34,#087863);color:#fff;display:flex;flex-direction:column;justify-content:space-between;isolation:isolate }
        .dcx-showcase::after { content:"";position:absolute;width:290px;height:290px;border:1px solid rgba(255,255,255,.13);border-radius:50%;right:-90px;top:-155px;box-shadow:0 0 0 58px rgba(255,255,255,.025);pointer-events:none;z-index:-1 }
        .dcx-showcase-top { display:flex;align-items:center;justify-content:space-between;gap:12px }
        .dcx-brand { font-weight:800;font-size:15px;letter-spacing:-.3px }
        .dcx-brand span { color:#ff795d }
        .dcx-chip { border:1px solid rgba(255,255,255,.22);border-radius:999px;padding:6px 10px;background:rgba(255,255,255,.12);font-size:11px;font-weight:650;white-space:nowrap }
        .dcx-showcase-name { font-size:clamp(21px,2.5vw,30px);font-weight:760;line-height:1.2;letter-spacing:-.85px;overflow-wrap:anywhere;margin:0 0 7px }
        .dcx-showcase-sub { font-size:12px;line-height:1.6;color:#cceadf;margin:0;overflow-wrap:anywhere }
        .dcx-showcase-path { margin-top:13px;font-size:11px;opacity:.8;overflow-wrap:anywhere }
        .dcx-body { padding:23px 25px 25px }
        .dcx-status-row { display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:17px }
        .dcx-label { font-size:11px;font-weight:800;letter-spacing:.9px;text-transform:uppercase;color:#8a9991 }
        .dcx-status { display:inline-flex;align-items:center;gap:7px;border-radius:999px;padding:7px 11px;background:#fff4e8;color:#a15b22;font-size:11px;font-weight:750 }
        .dcx-status.live { background:#e1f4e7;color:#087451 }.dcx-status.paused { background:#eff1ef;color:#748179 }
        .dcx-dot { width:7px;height:7px;border-radius:50%;background:currentColor }
        .dcx-counts { display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:9px;margin-bottom:16px }
        .dcx-count { background:#f6f8f5;border:1px solid #edf0ec;border-radius:12px;padding:13px 12px;min-width:0 }
        .dcx-count strong { display:block;font-size:21px;font-variant-numeric:tabular-nums }
        .dcx-count small { display:block;color:var(--muted);font-size:10px;margin-top:4px;line-height:1.4 }
        .dcx-help { display:flex;gap:9px;align-items:flex-start;color:#71877b;font-size:12px;line-height:1.5;margin-bottom:17px;min-height:35px }
        .dcx-help svg { flex:none;margin-top:1px }
        .dcx-actions { display:flex;gap:9px;flex-wrap:wrap }
        .dcx-divider { height:1px;background:#edf0ed;margin:18px 0 }
        .dcx-tools { display:flex;gap:8px;flex-wrap:wrap }
        .dcx-form { background:#fff;border:1px solid #dce9df;border-radius:20px;padding:24px;margin:0 0 20px;box-shadow:0 12px 30px rgba(6,78,67,.035);animation:dcx-in .25s ease both }
        .dcx-form.inline { margin:19px 0 0;background:#f9fbf9;box-shadow:none;padding:20px }
        .dcx-form h2,.dcx-form h3 { margin:0 0 7px;font-size:18px;font-weight:800;letter-spacing:-.35px }
        .dcx-form p { margin:0 0 19px;color:var(--muted);font-size:12px;line-height:1.5 }
        .dcx-form-grid { display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px }
        .dcx-field label { display:block;color:#355449;font-weight:700;font-size:12px;margin-bottom:8px }
        .dcx-input { width:100%;border:1px solid #dce6df;border-radius:11px;background:#fff;padding:12px 13px;min-height:44px;font:500 13px Inter,Arial,sans-serif;color:#142f27;transition:border-color .16s,box-shadow .16s }
        .dcx-input:focus { outline:none;border-color:#279679;box-shadow:0 0 0 3px rgba(47,151,121,.11) }
        .dcx-error { margin-top:6px;color:#b84a3f;font-size:11px }
        .dcx-form-actions { display:flex;flex-wrap:wrap;gap:9px;margin-top:20px }
        .dcx-alert { border-radius:12px;padding:13px 15px;margin-bottom:18px;font-size:12px;line-height:1.5 }
        .dcx-alert.success { color:#156748;background:#e8f6ec;border:1px solid #cfe9d7 }
        .dcx-alert.error { color:#a43e35;background:#fff0ee;border:1px solid #f4d7d1 }
        .dcx-empty { padding:58px 24px;text-align:center;background:#fff;border:1px dashed #d6e5d9;border-radius:20px }
        .dcx-empty-icon { display:grid;place-items:center;width:62px;height:62px;margin:0 auto 15px;border-radius:18px;background:#e6f2eb;color:var(--forest) }
        .dcx-empty h2 { font-size:20px;letter-spacing:-.4px;margin:0 0 8px }
        .dcx-empty p { font-size:13px;color:var(--muted);max-width:420px;margin:0 auto 18px;line-height:1.65 }
        .dcx-footnote { margin:24px 0 0;font-size:11px;color:#82988c;line-height:1.6 }
        .dcx-soft-link { color:var(--forest);font-size:12px;font-weight:750;text-decoration:none }
        .dcx-soft-link:hover { text-decoration:underline }
        .dcx-action-loading { color:#08735d;font-size:12px;font-weight:700;margin:0 0 14px }
        @keyframes dcx-in { from { opacity:0;transform:translateY(9px) } to { opacity:1;transform:translateY(0) } }
        @media (min-width:1200px) { .dcx-grid.single .dcx-profile { display:grid;grid-template-columns:minmax(0,1.1fr) minmax(0,1fr) } .dcx-grid.single .dcx-showcase { min-height:375px;padding:31px 34px } .dcx-grid.single .dcx-body { padding:28px 29px } }
        @media (max-width:1160px) { .dcx-grid { grid-template-columns:1fr } .dcx-metrics { gap:10px } }
        @media (max-width:750px) { .dcx-page { padding:24px 16px 36px } .dcx-header { align-items:flex-start;flex-direction:column } .dcx-metrics { grid-template-columns:1fr } .dcx-toolbar { align-items:flex-start;flex-direction:column } .dcx-form-grid { grid-template-columns:1fr } .dcx-body { padding:19px } .dcx-showcase { padding:22px } .dcx-counts { gap:6px } .dcx-count { padding:11px 8px } }
        @media (prefers-reduced-motion:reduce) { .dcx-page *, .dcx-page *::before,.dcx-page *::after { animation:none !important;transition:none !important } }

/* NFC Connect — Obsidian Lime Digital Profiles */

.dcx-page {
    --ink: #171B25;
    --forest: #171B25;
    --deep: #171B25;
    --mint: #B2F0DC;
    --muted: #647084;
    --line: #E2E7EF;
    color: var(--ink);
}

.dcx-eyebrow {
    color: #2957D4;
}

.dcx-title {
    color: #171B25;
}

.dcx-subtitle,
.dcx-toolbar-description,
.dcx-footnote {
    color: #647084;
}

/* Statistics */
.dcx-metric {
    border-color: #E2E7EF;
    border-radius: 18px;
    box-shadow: 0 6px 20px rgba(23,27,37,.025);
}

.dcx-metric:nth-child(2) {
    background: #D8FA53;
    border-color: #D8FA53;
}

.dcx-metric-icon {
    background: #E8EEFF;
    color: #2957D4;
}

.dcx-metric:nth-child(2) .dcx-metric-icon {
    background: rgba(23,27,37,.09);
    color: #171B25;
}

/* Filters */
.dcx-tab {
    color: #647084;
    border-color: #E2E7EF;
}

.dcx-tab:hover {
    background: #F4F6FA;
    color: #171B25;
}

.dcx-tab.active {
    color: #171B25;
    background: #D8FA53;
    border-color: #D8FA53;
}

/* Profile showcase */
.dcx-profile {
    border-color: #E2E7EF;
    box-shadow: 0 8px 28px rgba(23,27,37,.04);
}

.dcx-showcase {
    background:
        radial-gradient(
            circle at 95% 10%,
            rgba(216,250,83,.15),
            transparent 38%
        ),
        linear-gradient(135deg,#171B25,#303747);
}

.dcx-showcase::after {
    border-color: rgba(216,250,83,.25);
    box-shadow: 0 0 0 58px rgba(216,250,83,.035);
}

.dcx-brand span {
    color: #D8FA53;
}

.dcx-showcase-sub,
.dcx-showcase-path {
    color: #B6BECD;
}

.dcx-chip {
    color: #F5F7FA;
    border-color: rgba(216,250,83,.3);
}

/* Profile information */
.dcx-count {
    background: #F4F6FA;
    border-color: #E2E7EF;
}

.dcx-label,
.dcx-help {
    color: #647084;
}

.dcx-status.live {
    background: #E3F8E9;
    color: #166C4E;
}

.dcx-status.paused {
    background: #E8EBF2;
    color: #303747;
}

/* Buttons */
.dcx-primary {
    background: #D8FA53;
    border-color: #D8FA53;
    color: #171B25;
}

.dcx-primary:hover {
    background: #C6ED35;
    border-color: #C6ED35;
    color: #171B25;
}

.dcx-secondary {
    background: #FFFFFF;
    border-color: #E2E7EF;
    color: #171B25;
}

.dcx-secondary:hover {
    background: #F4F6FA;
    border-color: #BFC9D8;
}

.dcx-danger {
    color: #B62B41;
    border-color: #F4CBD3;
}

.dcx-primary:focus-visible,
.dcx-secondary:focus-visible,
.dcx-danger:focus-visible,
.dcx-tab:focus-visible,
.dcx-input:focus-visible {
    outline: 3px solid #5078F7;
    outline-offset: 3px;
}

/* Forms */
.dcx-form {
    border-color: #E2E7EF;
}

.dcx-form.inline {
    background: #F4F6FA;
}

.dcx-field label {
    color: #303747;
}

.dcx-input {
    border-color: #E2E7EF;
    color: #171B25;
}

.dcx-input:focus {
    border-color: #5078F7;
    box-shadow: 0 0 0 3px rgba(80,120,247,.12);
}

.dcx-soft-link,
.dcx-action-loading {
    color: #2957D4;
}

.dcx-empty-icon {
    background: #E8EEFF;
    color: #2957D4;
}

    </style>

    @php
        // Keep the same workspace ownership rules as the original page.
        $activeAccount = auth()->user()->accounts()
            ->whereKey(session('active_account_id'))
            ->where('status', 'active')
            ->first();
        $cards = collect();
        $canView = false;
        if ($activeAccount) {
            $role = $activeAccount->pivot->role;
            $canView = ($activeAccount->type === 'personal' && $role === 'owner')
                || ($activeAccount->type === 'business' && in_array($role, ['owner', 'admin', 'employee'], true));
            if ($canView) {
                $query = $activeAccount->digitalCards()
                    ->withCount(['socialLinks', 'customLinks', 'nfcCards'])
                    ->latest();
                if ($activeAccount->type === 'business' && $role === 'employee') {
                    $query->where('user_id', auth()->id());
                }
                $cards = $query->get();
            }
        }
        // An enabled card is NOT necessarily a publicly reachable profile.
        // Use the same public access scope as the public card controller.
        $liveProfileIds = $cards->isEmpty() ? [] : \App\Models\DigitalCard::query()
            ->publiclyAccessible()
            ->whereIn('id', $cards->pluck('id')->all())
            ->pluck('id')->map(fn ($id) => (int) $id)->all();
        $liveCount = count($liveProfileIds);
        $enabledCount = $cards->where('is_active', true)->count();
        $canCreate = $canView && ($activeAccount->type !== 'personal' || $cards->isEmpty());
    @endphp

    <header class="dcx-header">
        <div>
            <p class="dcx-eyebrow">NFC Connect / {{ $activeAccount?->type === 'business' ? 'Business' : 'Personal' }} Identity</p>
            <h1 class="dcx-title">Digital profiles<span style="color:#D8FA53">.</span></h1>
            <p class="dcx-subtitle">Manage the people and connections behind your NFC cards.</p>
        </div>
        @if ($canCreate)
            <button type="button" class="dcx-primary" wire:click="$toggle('showCreateForm')" wire:loading.attr="disabled" wire:target="showCreateForm">
                <span aria-hidden="true">+</span> {{ $showCreateForm ? 'Close form' : 'Create digital profile' }}
            </button>
        @elseif (! $activeAccount)
            <a href="{{ route('dashboard.select-workspace') }}" class="dcx-primary">Choose workspace <span aria-hidden="true">&rarr;</span></a>
        @endif
    </header>

    @if (session()->has('success'))
        <div class="dcx-alert success" role="status">{{ session('success') }}</div>
    @endif
    @if (session()->has('error'))
        <div class="dcx-alert error" role="alert">{{ session('error') }}</div>
    @endif

    @if (! $activeAccount)
        <div class="dcx-empty">
            <div class="dcx-empty-icon" aria-hidden="true">&#9776;</div>
            <h2>Select a workspace first</h2>
            <p>Choose your personal or business workspace to view its digital profiles and manage NFC connections.</p>
            <a href="{{ route('dashboard.select-workspace') }}" class="dcx-primary">Select workspace <span aria-hidden="true">&rarr;</span></a>
        </div>
    @elseif (! $canView)
        <div class="dcx-empty">
            <h2>Access not available</h2>
            <p>You do not have permission to manage digital profiles in the current workspace.</p>
        </div>
    @else
        <section class="dcx-metrics" aria-label="Digital profile statistics">
            <div class="dcx-metric">
                <span class="dcx-metric-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="3" y="4" width="18" height="16" rx="3"/><circle cx="9" cy="11" r="2"/><path d="M6 17c.5-1.7 1.5-2.5 3-2.5s2.5.8 3 2.5M15 9h4M15 13h4"/></svg></span>
                <span><strong>{{ $cards->count() }}</strong><small>Digital profiles</small></span>
            </div>
            <div class="dcx-metric">
                <span class="dcx-metric-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg></span>
                <span><strong>{{ $enabledCount }}</strong><small>Enabled profiles</small></span>
            </div>
            <div class="dcx-metric">
                <span class="dcx-metric-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M8 16a5 5 0 0 1 8 0M5 12a10 10 0 0 1 14 0M12 20h.01"/><circle cx="12" cy="12" r="10"/></svg></span>
                <span><strong>{{ $liveCount }}</strong><small>Live &amp; shareable</small></span>
            </div>
        </section>

        @if ($canCreate && $showCreateForm)
            <section class="dcx-form" aria-label="Create a digital profile" wire:key="create-digital-profile-form">
                <h2>Create a digital profile</h2>
                <p>Set up a digital identity first. You can link an NFC card after creation.</p>
                <form wire:submit="createCard">
                    <div class="dcx-form-grid">
                        <div class="dcx-field"><label for="dcx-create-name">Display name *</label><input id="dcx-create-name" class="dcx-input" type="text" maxlength="150" autocomplete="name" placeholder="e.g. John Doe" wire:model="displayName" required>@error('displayName')<div class="dcx-error">{{ $message }}</div>@enderror</div>
                        <div class="dcx-field"><label for="dcx-create-slug">Profile URL slug *</label><input id="dcx-create-slug" class="dcx-input" type="text" maxlength="100" placeholder="e.g. john-doe" wire:model="slug" required>@error('slug')<div class="dcx-error">{{ $message }}</div>@enderror</div>
                        <div class="dcx-field"><label for="dcx-create-job">Job title</label><input id="dcx-create-job" class="dcx-input" type="text" maxlength="150" placeholder="e.g. Software Developer" wire:model="jobTitle">@error('jobTitle')<div class="dcx-error">{{ $message }}</div>@enderror</div>
                        <div class="dcx-field"><label for="dcx-create-company">Company</label><input id="dcx-create-company" class="dcx-input" type="text" maxlength="150" placeholder="e.g. My Company" wire:model="company">@error('company')<div class="dcx-error">{{ $message }}</div>@enderror</div>
                    </div>
                    <div class="dcx-form-actions">
                        <button type="submit" class="dcx-primary" wire:loading.attr="disabled" wire:target="createCard"><span wire:loading.remove wire:target="createCard">Create profile</span><span wire:loading wire:target="createCard">Creating...</span></button>
                        <button type="button" class="dcx-secondary" wire:click="$set('showCreateForm', false)">Cancel</button>
                    </div>
                </form>
            </section>
        @endif

        <div class="dcx-toolbar">
            <div>
                <h2 class="dcx-toolbar-title">Your profiles</h2>
                <p class="dcx-toolbar-description">{{ $activeAccount->name }} &middot; {{ $cards->count() }} {{ \Illuminate\Support\Str::plural('profile', $cards->count()) }}</p>
            </div>
            @if ($cards->isNotEmpty())
                <div class="dcx-tabs" role="group" aria-label="Filter profiles">
                    <button type="button" class="dcx-tab" :class="filter === 'all' ? 'active' : ''" :aria-pressed="filter === 'all'" x-on:click="filter = 'all'">All ({{ $cards->count() }})</button>
                    <button type="button" class="dcx-tab" :class="filter === 'live' ? 'active' : ''" :aria-pressed="filter === 'live'" x-on:click="filter = 'live'">Live ({{ $liveCount }})</button>
                    <button type="button" class="dcx-tab" :class="filter === 'setup' ? 'active' : ''" :aria-pressed="filter === 'setup'" x-on:click="filter = 'setup'">Needs setup ({{ $cards->count() - $liveCount }})</button>
                </div>
            @endif
        </div>

        @if ($cards->isEmpty())
            <div class="dcx-empty">
                <div class="dcx-empty-icon" aria-hidden="true">&#9671;</div>
                <h2>No digital profiles yet</h2>
                <p>Create your first profile and customise its name, profession and digital links. You can share your profile using a QR code or link. A physical NFC card is optional.</p>
                @if ($canCreate)
                    <button type="button" class="dcx-primary" wire:click="$set('showCreateForm', true)">Create your first profile <span aria-hidden="true">&rarr;</span></button>
                @endif
            </div>
        @else
            <div class="dcx-grid {{ $activeAccount->type === 'personal' ? 'single' : '' }}">
                @foreach ($cards as $card)
                    @php $isLive = in_array((int) $card->id, $liveProfileIds, true); @endphp
                    <article class="dcx-profile" wire:key="digital-card-{{ $card->id }}" x-show="filter === 'all' || (filter === 'live' && {{ $isLive ? 'true' : 'false' }}) || (filter === 'setup' && {{ $isLive ? 'false' : 'true' }})" x-cloak>
                        <div class="dcx-showcase">
                            <div class="dcx-showcase-top">
                                <div class="dcx-brand">NFC Connect<span>.</span></div>
                                <span class="dcx-chip">{{ $activeAccount->type === 'business' ? 'Business identity' : 'Personal identity' }}</span>
                            </div>
                            <div>
                                <h3 class="dcx-showcase-name">{{ $card->display_name }}</h3>
                                <p class="dcx-showcase-sub">{{ $card->job_title ?: 'Your digital business profile' }}@if ($card->company) &middot; {{ $card->company }} @endif</p>
                                <div class="dcx-showcase-path">/cards/{{ $card->slug }}</div>
                            </div>
                        </div>
                        <div class="dcx-body">
                            <div class="dcx-status-row">
                                <span class="dcx-label">Profile #{{ $card->id }}</span>
                                @if ($isLive)
                                    <span class="dcx-status live"><span class="dcx-dot"></span>Live &amp; shareable</span>
                                @elseif (! $card->is_active)
                                    <span class="dcx-status paused"><span class="dcx-dot"></span>Profile disabled</span>
                                @else
                                    <span class="dcx-status"><span class="dcx-dot"></span>Profile unavailable</span>
                                @endif
                            </div>
                            <div class="dcx-counts">
                                <div class="dcx-count"><strong>{{ $card->social_links_count }}</strong><small>Social links</small></div>
                                <div class="dcx-count"><strong>{{ $card->custom_links_count }}</strong><small>Custom links</small></div>
                                <div class="dcx-count"><strong>{{ $card->nfc_cards_count }}</strong><small>Linked NFC cards</small></div>
                            </div>
                            <div class="dcx-help">
                                <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/></svg>
                                @if ($isLive)
                                    <span>Your profile is live! Share it using your QR code or profile link.</span>
                                @elseif (! $card->is_active)
                                    <span>This profile is disabled. Enable it to make it shareable again.</span>
                                @else
                                    <span>This profile is not publicly accessible. Please check its status.</span>
                                @endif
                            </div>
                            <div class="dcx-actions">
                                @if ($isLive)
                                    <a href="{{ route('cards.show', ['slug' => $card->slug]) }}" target="_blank" rel="noopener noreferrer" class="dcx-primary">View live profile <span aria-hidden="true">&#8599;</span></a>
                                    <button type="button" class="dcx-secondary" data-copy-url="{{ route('cards.show', ['slug' => $card->slug]) }}" x-on:click="navigator.clipboard.writeText($el.dataset.copyUrl).then(() => { copiedId = {{ $card->id }} }).catch(() => { copiedId = -{{ $card->id }} })"><span x-show="copiedId !== {{ $card->id }}" x-cloak>Copy link</span><span x-show="copiedId === {{ $card->id }}" x-cloak>Copied!</span></button>
                                @else
                                    <a href="{{ route('dashboard.nfc-cards') }}" class="dcx-primary">Manage NFC setup <span aria-hidden="true">&rarr;</span></a>
                                @endif
                            </div>
                            <div class="dcx-divider"></div>
                            <div class="dcx-tools">
                                @can('update', $card)
                                    <a class="dcx-secondary" href="{{ route('dashboard.digital-cards.edit', ['card' => $card->id]) }}">Edit profile</a>
                                    <button type="button" class="dcx-secondary" wire:click="toggleCardStatus({{ $card->id }})" wire:confirm="Are you sure you want to change this profile's status?" wire:loading.attr="disabled" wire:target="toggleCardStatus({{ $card->id }})">{{ $card->is_active ? 'Disable profile' : 'Enable profile' }}</button>
                                @endcan
                                @can('delete', $card)
                                    <button type="button" class="dcx-danger" wire:click="deleteCard({{ $card->id }})" wire:confirm="Permanently delete this digital profile? This cannot be undone." wire:loading.attr="disabled" wire:target="deleteCard({{ $card->id }})">Delete</button>
                                @endcan
                            </div>
                            @if ($editingCardId === $card->id)
                                <section class="dcx-form inline" wire:key="edit-digital-card-form-{{ $card->id }}">
                                    <h3>Edit digital profile</h3>
                                    <p>Update the information shown on your digital business card.</p>
                                    <form wire:submit="updateCard">
                                        <div class="dcx-form-grid">
                                            <div class="dcx-field"><label for="dcx-edit-name">Display name *</label><input id="dcx-edit-name" class="dcx-input" maxlength="150" type="text" wire:model="editDisplayName" required>@error('editDisplayName')<div class="dcx-error">{{ $message }}</div>@enderror</div>
                                            <div class="dcx-field"><label for="dcx-edit-slug">Profile URL slug *</label><input id="dcx-edit-slug" class="dcx-input" maxlength="100" type="text" wire:model="editSlug" required>@error('editSlug')<div class="dcx-error">{{ $message }}</div>@enderror</div>
                                            <div class="dcx-field"><label for="dcx-edit-job">Job title</label><input id="dcx-edit-job" class="dcx-input" maxlength="150" type="text" wire:model="editJobTitle">@error('editJobTitle')<div class="dcx-error">{{ $message }}</div>@enderror</div>
                                            <div class="dcx-field"><label for="dcx-edit-company">Company</label><input id="dcx-edit-company" class="dcx-input" maxlength="150" type="text" wire:model="editCompany">@error('editCompany')<div class="dcx-error">{{ $message }}</div>@enderror</div>
                                        </div>
                                        <div class="dcx-form-actions">
                                            <button type="submit" class="dcx-primary" wire:loading.attr="disabled" wire:target="updateCard"><span wire:loading.remove wire:target="updateCard">Save changes</span><span wire:loading wire:target="updateCard">Saving...</span></button>
                                            <button type="button" class="dcx-secondary" wire:click="cancelEdit">Cancel</button>
                                        </div>
                                    </form>
                                </section>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="dcx-empty" x-show="(filter === 'live' && {{ $liveCount === 0 ? 'true' : 'false' }}) || (filter === 'setup' && {{ $cards->count() === $liveCount ? 'true' : 'false' }})" x-cloak style="margin-top:15px;padding:28px">
                <h2>No profiles in this filter</h2><p>Switch back to All to see the rest of your profiles.</p>
                <button type="button" class="dcx-secondary" x-on:click="filter='all'">Show all profiles</button>
            </div>
        @endif
        <p class="dcx-footnote">Profile status and public availability are separate. A physical NFC card is optional. Active profiles can be shared using a QR code or link. Workspace permissions still apply.</p>
    @endif
</div>
