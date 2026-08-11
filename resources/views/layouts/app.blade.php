<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') · SmartIT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            @php($tenant = app(\App\Services\TenantService::class)->current() ?? auth()->user()?->company)
            <a class="brand" href="{{ route('dashboard') }}" style="border-left: 4px solid {{ $tenant?->brand_color ?? '#1d4ed8' }}; padding-left: 0.75rem;">
                <span class="brand-mark">{{ strtoupper(str($tenant?->name ?? 'SmartIT')->substr(0, 1)) }}</span>
                <span><strong>{{ $tenant?->name ?? 'SmartIT' }}</strong><small>{{ $tenant ? 'Customer Portal' : 'Service Desk' }}</small></span>
            </a>
            <div class="sidebar-label">Workspace</div>
            @auth
            <nav class="sidebar-nav">
                @can('dashboard.view')
                    <a class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><span class="nav-icon">⌂</span>Dashboard</a>
                @endcan
                @canany(['tickets.view', 'tickets.view-own'])
                    <a class="sidebar-link {{ request()->routeIs('tickets.*') ? 'active' : '' }}" href="{{ route('tickets.index') }}"><span class="nav-icon">▤</span>Tickets</a>
                @endcanany
                @canany(['assets.view', 'assets.manage'])
                    <a class="sidebar-link {{ request()->routeIs('assets.*') ? 'active' : '' }}" href="{{ route('assets.index') }}"><span class="nav-icon">▣</span>Assets</a>
                @endcanany
                @can('agents.view')
                    <a class="sidebar-link {{ request()->routeIs('agents.*') ? 'active' : '' }}" href="{{ route('agents.index') }}"><span class="nav-icon">◉</span>Agents</a>
                @endcan
                @canany(['software.view', 'software.manage'])
                    <a class="sidebar-link {{ request()->routeIs('software.*') ? 'active' : '' }}" href="{{ route('software.index') }}"><span class="nav-icon">▥</span>Software Inventory</a>
                @endcanany
                @can('hardware.view')
                    <a class="sidebar-link {{ request()->routeIs('hardware.*') ? 'active' : '' }}" href="{{ route('hardware.index') }}"><span class="nav-icon">▱</span>Hardware Inventory</a>
                @endcan
                @canany(['automation.view', 'automation.manage'])
                    <a class="sidebar-link {{ request()->routeIs('automation-rules.*') ? 'active' : '' }}" href="{{ route('automation-rules.index') }}"><span class="nav-icon">◇</span>Automation Rules</a>
                @endcanany
                @can('reports.view')
                    <a class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}"><span class="nav-icon">◫</span>Reports</a>
                @endcan
                @can('reports.view')
                    <a class="sidebar-link {{ request()->routeIs('microsoft.*') ? 'active' : '' }}" href="{{ route('microsoft.dashboard') }}"><span class="nav-icon">🟦</span>Microsoft 365</a>
                @endcan
            </nav>
            <div class="sidebar-label mt-4">Administration</div>
            <nav class="sidebar-nav">
                @can('users.manage')
                    <a class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}"><span class="nav-icon">♙</span>Users</a>
                @endcan
                @can('settings.manage')
                    <a class="sidebar-link {{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.index') }}"><span class="nav-icon">⚙</span>Settings</a>
                @endcan
            </nav>
            @endauth
            <div class="sidebar-footer"><span class="status-dot"></span>All systems operational</div>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <button class="mobile-menu" type="button" aria-label="Open navigation">☰</button>
                <div class="breadcrumbs"><span>Workspace</span><b>/</b><strong>@yield('title', 'Dashboard')</strong></div>
                @php($notificationUser = auth()->user() ?: \App\Models\User::first())
                @php($unreadNotifications = $notificationUser?->unreadNotifications()->latest()->take(5)->get() ?? collect())
                <form class="topbar-search" method="GET" action="{{ url()->current() }}">
                    <input name="q" placeholder="Search tickets, assets, agents..." value="{{ request('q') }}" />
                </form>
                <div class="topbar-actions">
                    <div class="notification-menu">
                        <a class="icon-button" aria-label="Notifications" href="{{ route('notifications.index') }}">♧
                            @if($unreadNotifications->count())
                                <span class="notification-dot"></span>
                                <span class="notification-count">{{ $notificationUser->unreadNotifications()->count() > 99 ? '99+' : $notificationUser->unreadNotifications()->count() }}</span>
                            @endif
                        </a>
                        <div class="notification-dropdown">
                            @forelse($unreadNotifications as $notification)
                                <a href="{{ route('notifications.read', $notification->id) }}">
                                    <strong>{{ $notification->data['subject'] ?? $notification->type }}</strong>
                                    <small>{{ \Illuminate\Support\Str::limit($notification->data['message'] ?? '', 70) }}</small>
                                </a>
                            @empty
                                <span class="notification-empty">No new notifications</span>
                            @endforelse
                            <a class="notification-view-all" href="{{ route('notifications.index') }}">View all notifications →</a>
                        </div>
                    </div>
                    <div class="user-chip"><span class="avatar">AD</span><span class="d-none d-sm-inline">Admin User</span><span class="chevron">⌄</span></div>
                </div>
            </header>
            <div class="content-wrap">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
