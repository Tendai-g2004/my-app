<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') - SmartGate</title>

    <!-- Figtree typography and icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Charts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <style>
        :root {
            --bg: #eef1f0;
            --surface: #fafbfa;
            --white: #ffffff;
            --line: #dde3e1;
            --ink: #26302f;
            --muted: #6f7c7a;
            --subtle: #929d9a;
            --accent: #4f6f6a;
            --accent-dark: #3e5c57;
            --soft: #e1ebe8;

            --granted: #4f7a63;
            --granted-bg: #e2eee7;
            --denied: #9a5252;
            --denied-bg: #f4e3e1;
            --review: #9a7a3c;
            --review-bg: #f3ecd9;

            --sidebar-width: 248px;

            /* Compatibility with existing page styles */
            --sidebar-bg: #fafbfa;
            --sidebar-hover: #edf2f0;
            --sidebar-active: #e1ebe8;
            --main-bg: #eef1f0;
            --card-bg: #ffffff;
            --border-color: #dde3e1;
            --text-primary: #26302f;
            --text-secondary: #6f7c7a;
            --text-muted: #929d9a;
            --blue-accent: #4f6f6a;
            --blue-hover: #3e5c57;
            --green-status: #4f7a63;
            --red-status: #9a5252;
            --orange-status: #9a7a3c;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Figtree', sans-serif;
        }

        body {
            min-height: 100vh;
            background: var(--bg);
            color: var(--ink);
            display: flex;
            font-size: 14px;
            -webkit-font-smoothing: antialiased;
        }

        button, input, select, textarea {
            font: inherit;
        }

        a {
            color: inherit;
        }

        /* Sidebar */

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 100;
            width: var(--sidebar-width);
            background: var(--surface);
            border-right: 1px solid var(--line);
            display: flex;
            flex-direction: column;
            transition: transform .25s ease;
        }

        .sidebar-brand {
            min-height: 82px;
            padding: 18px 22px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid var(--line);
        }

        .sidebar-brand-icon {
            width: 39px;
            height: 39px;
            flex-shrink: 0;
            border-radius: 10px;
            background: var(--accent);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .sidebar-brand-title {
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -.5px;
            color: var(--ink);
        }

        .sidebar-brand-subtitle {
            color: var(--muted);
            font-size: 11px;
            margin-top: 2px;
        }

        .sidebar-brand-badge {
            margin-left: auto;
            padding: 4px 7px;
            border: 1px solid var(--line);
            border-radius: 5px;
            color: var(--muted);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .08em;
        }

        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 20px 13px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .sidebar-section-title {
            padding: 13px 11px 7px;
            color: var(--subtle);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .11em;
            text-transform: uppercase;
        }

        .nav-item {
            min-height: 42px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 7px;
            text-decoration: none;
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
            transition: background .18s ease, color .18s ease;
        }

        .nav-item i {
            width: 18px;
            text-align: center;
            font-size: 15px;
            color: var(--subtle);
        }

        .nav-item:hover {
            background: var(--sidebar-hover);
            color: var(--ink);
        }

        .nav-item.active {
            background: var(--soft);
            color: var(--accent-dark);
            font-weight: 700;
        }

        .nav-item.active i {
            color: var(--accent);
        }

        .sidebar-footer {
            padding: 15px;
            border-top: 1px solid var(--line);
        }

        .system-status-card {
            padding: 11px;
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f0f4f2;
            border: 1px solid var(--line);
            border-radius: 7px;
        }

        .status-dot-pulse {
            width: 8px;
            height: 8px;
            flex-shrink: 0;
            border-radius: 50%;
            background: var(--accent);
        }

        /* Main page */

        .app-main {
            width: calc(100% - var(--sidebar-width));
            min-height: 100vh;
            margin-left: var(--sidebar-width);
            display: flex;
            flex-direction: column;
        }

        .top-navbar {
            min-height: 67px;
            padding: 0 30px;
            position: sticky;
            top: 0;
            z-index: 90;
            background: rgba(250, 251, 250, .96);
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .navbar-left,
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .page-header-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--ink);
            letter-spacing: -.2px;
        }

        .mobile-menu-toggle {
            display: none;
            border: 0;
            background: transparent;
            color: var(--ink);
            cursor: pointer;
            font-size: 19px;
        }

        .quick-scan-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 13px;
            background: var(--accent);
            border: 1px solid var(--accent);
            border-radius: 6px;
            color: white;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            transition: background .2s ease;
        }

        .quick-scan-btn:hover {
            background: var(--accent-dark);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-left: 17px;
            border-left: 1px solid var(--line);
        }

        .user-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--soft);
            color: var(--accent-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 800;
        }

        .user-info {
            line-height: 1.35;
        }

        .user-name {
            color: var(--ink);
            font-size: 12px;
            font-weight: 700;
        }

        .user-role {
            color: var(--muted);
            font-size: 10px;
        }

        .navbar-logout-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 11px;
            border: 1px solid var(--line);
            border-radius: 6px;
            background: var(--white);
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: all .2s ease;
        }

        .navbar-logout-btn:hover {
            background: var(--denied-bg);
            border-color: #e6c9c6;
            color: var(--denied);
        }

        .sidebar-logout-btn {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 12px;
            border: 1px solid transparent;
            border-radius: 7px;
            background: transparent;
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            text-align: left;
        }

        .sidebar-logout-btn:hover {
            background: var(--denied-bg);
            color: var(--denied);
        }

        /* Content */

        .content-body {
            flex: 1;
            width: 100%;
            max-width: 1800px;
            margin: 0 auto;
            padding: 27px 30px 35px;
        }

        /* Alerts */

        .alert {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 15px;
            margin-bottom: 18px;
            border: 1px solid var(--line);
            border-radius: 7px;
            font-size: 13px;
        }

        .alert-success {
            background: var(--granted-bg);
            color: var(--granted);
            border-color: #cbded1;
        }

        .alert-error, .alert-danger {
            background: var(--denied-bg);
            color: var(--denied);
            border-color: #e6c9c6;
        }

        .alert-warning {
            background: var(--review-bg);
            color: var(--review);
            border-color: #e7dcc0;
        }

        .alert-info {
            background: var(--soft);
            color: var(--accent-dark);
            border-color: #cbdcd7;
        }

        /* Shared cards */

        .card {
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 20px;
            box-shadow: none;
        }

        .card-header {
            min-height: 54px;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            border-bottom: 1px solid var(--line);
        }

        .card-title {
            display: flex;
            align-items: center;
            gap: 9px;
            color: var(--ink);
            font-size: 13px;
            font-weight: 700;
        }

        .card-title i {
            color: var(--accent);
        }

        .card-body {
            padding: 18px;
        }

        /* Tables */

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table.sg-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        table.sg-table th {
            padding: 11px 15px;
            background: #f5f7f6;
            border-bottom: 1px solid var(--line);
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .07em;
            white-space: nowrap;
        }

        table.sg-table td {
            padding: 13px 15px;
            border-bottom: 1px solid #edf0ef;
            color: var(--ink);
            font-size: 12px;
            vertical-align: middle;
        }

        table.sg-table tr:last-child td {
            border-bottom: 0;
        }

        table.sg-table tr:hover td {
            background: #fafcfb;
        }

        /* Status badges */

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 8px;
            border-radius: 5px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge-granted,
        .badge-active,
        .badge-online,
        .badge-success {
            background: var(--granted-bg);
            color: var(--granted);
        }

        .badge-denied,
        .badge-inactive,
        .badge-offline,
        .badge-danger {
            background: var(--denied-bg);
            color: var(--denied);
        }

        .badge-review,
        .badge-warning {
            background: var(--review-bg);
            color: var(--review);
        }

        .badge-info {
            background: var(--soft);
            color: var(--accent-dark);
        }

        .plate-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 8px;
            border: 1px solid #cbd4d1;
            border-radius: 5px;
            background: #f6f8f7;
            color: var(--ink);
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .6px;
        }

        /* Form controls */

        .form-label {
            display: block;
            margin-bottom: 6px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
        }

        .form-control,
        .form-select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--line);
            border-radius: 6px;
            outline: none;
            background: var(--white);
            color: var(--ink);
            font-size: 13px;
            transition: border-color .2s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 2px rgba(79, 111, 106, .10);
        }

        /* Buttons */

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 14px;
            border: 1px solid transparent;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: background .2s ease, color .2s ease;
        }

        .btn-primary {
            background: var(--accent);
            color: white;
        }

        .btn-primary:hover {
            background: var(--accent-dark);
        }

        .btn-secondary {
            background: white;
            border-color: var(--line);
            color: var(--muted);
        }

        .btn-secondary:hover {
            background: #f3f6f4;
            color: var(--ink);
        }

        .btn-success {
            background: var(--granted);
            color: white;
        }

        .btn-danger {
            background: var(--denied);
            color: white;
        }

        .btn-sm {
            padding: 6px 10px;
            font-size: 11px;
        }

        /* Responsive layout */

        @media (max-width: 1100px) {
            :root {
                --sidebar-width: 225px;
            }

            .content-body {
                padding: 22px;
            }

            .top-navbar {
                padding: 0 22px;
            }
        }

        @media (max-width: 850px) {
            .sidebar {
                transform: translateX(-100%);
                box-shadow: 8px 0 25px rgba(30, 45, 40, .08);
            }

            .sidebar.mobile-open {
                transform: translateX(0);
            }

            .app-main {
                width: 100%;
                margin-left: 0;
            }

            .mobile-menu-toggle {
                display: block;
            }
        }

        @media (max-width: 600px) {
            .top-navbar {
                min-height: 60px;
                padding: 0 14px;
            }

            .content-body {
                padding: 17px 13px 25px;
            }

            .navbar-right {
                gap: 8px;
            }

            .quick-scan-btn {
                padding: 8px 10px;
            }

            .quick-scan-btn span,
            .user-info,
            .navbar-logout-btn span {
                display: none;
            }

            .user-profile {
                padding-left: 9px;
                gap: 7px;
            }

            .navbar-logout-btn {
                padding: 8px 9px;
            }

            .page-header-title {
                font-size: 14px;
            }
        }

        /* Dark sidebar with yellow tab text (all pages) */

        .sidebar {
            background: #293331;
            border-right: 1px solid #35413e;
        }

        .sidebar-brand {
            border-bottom-color: #35413e;
        }

        .sidebar-brand-icon {
            background: #4f6f6a;
        }

        .sidebar-brand-title {
            color: #f4f7f5;
        }

        .sidebar-brand-subtitle {
            color: #a9b8b2;
        }

        .sidebar-brand-badge {
            background: #405650;
            border-color: #4d655e;
            color: #d5e5df;
        }

        .sidebar-section-title {
            color: #8fa19a;
        }

        .nav-item {
            color: #f2c94c;
            border-left: 3px solid transparent;
        }

        .nav-item i {
            color: #f2c94c;
        }

        .nav-item:hover {
            background: #35413e;
            color: #ffe08a;
        }

        .nav-item:hover i {
            color: #ffe08a;
        }

        .nav-item.active {
            background: #405650;
            border-left-color: #f2c94c;
            color: #ffd75e;
            font-weight: 800;
        }

        .nav-item.active i {
            color: #ffd75e;
        }

        .sidebar-logout-btn {
            color: #f2c94c;
        }

        .sidebar-logout-btn i {
            color: #f2c94c;
        }

        .sidebar-logout-btn:hover {
            background: #4a3535;
            color: #ffb4a8;
        }

        .sidebar-footer {
            border-top-color: #35413e;
        }

        .system-status-card {
            background: #35413e;
            border-color: #43524e;
        }

        .system-status-card div[style*="color:var(--ink)"] {
            color: #f4f7f5 !important;
        }

        .system-status-card div[style*="color:var(--muted)"] {
            color: #a9b8b2 !important;
        }

        .status-dot-pulse {
            background: #4ade80;
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar" id="appSidebar">

        <div class="sidebar-brand">
            <div class="sidebar-brand-icon">
                <i class="fa-solid fa-shield-halved"></i>
            </div>

            <div>
                <div class="sidebar-brand-title">SmartGate</div>
                <div class="sidebar-brand-subtitle">Vehicle Access Control</div>
            </div>

            <span class="sidebar-brand-badge">AI</span>
        </div>

        <nav class="sidebar-nav">

            <div class="sidebar-section-title">Operations</div>

            <a href="{{ route('dashboard') }}"
               class="nav-item {{ request()->routeIs('dashboard*') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge-high"></i>
                <span>Overview</span>
            </a>

            <a href="{{ route('logs.index') }}"
               class="nav-item {{ request()->routeIs('logs*') ? 'active' : '' }}">
                <i class="fa-solid fa-list-check"></i>
                <span>Access Log</span>
            </a>

            <div class="sidebar-section-title">Management</div>

            <a href="{{ route('vehicles.index') }}"
               class="nav-item {{ request()->routeIs('vehicles*') ? 'active' : '' }}">
                <i class="fa-solid fa-car-side"></i>
                <span>Vehicles</span>
            </a>

            <a href="{{ route('gates.index') }}"
               class="nav-item {{ request()->routeIs('gates*') ? 'active' : '' }}">
                <i class="fa-solid fa-torii-gate"></i>
                <span>Gates</span>
            </a>

            <a href="{{ route('reports.index') }}"
               class="nav-item {{ request()->routeIs('reports*') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-line"></i>
                <span>Reports</span>
            </a>

            <div class="sidebar-section-title">Account</div>

            <a href="{{ route('terms.index') }}"
               class="nav-item {{ request()->routeIs('terms.index') ? 'active' : '' }}">
                <i class="fa-solid fa-file-contract"></i>
                <span>Terms &amp; Conditions</span>
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sidebar-logout-btn">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    <span>Log out</span>
                </button>
            </form>

        </nav>

        <div class="sidebar-footer">
            <div class="system-status-card">
                <div class="status-dot-pulse"></div>
                <div>
                    <div style="font-size:11px;font-weight:700;color:var(--ink);">
                        SmartGate Control Centre
                    </div>
                    <div style="font-size:10px;color:var(--muted);margin-top:3px;">
                        Vehicle access management
                    </div>
                </div>
            </div>
        </div>

    </aside>

    <!-- Main application -->
    <div class="app-main">

        <header class="top-navbar">

            <div class="navbar-left">
                <button class="mobile-menu-toggle"
                        id="menuToggle"
                        type="button"
                        aria-label="Toggle navigation">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <div class="page-header-title">
                    @yield('page-title', 'Security Control Centre')
                </div>
            </div>

            <div class="navbar-right">

                <div class="user-profile">

                    <div class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>

                    <div class="user-info">
                        <div class="user-name">
                            {{ auth()->user()->name ?? 'Administrator' }}
                        </div>
                        <div class="user-role">System Administrator</div>
                    </div>

                </div>

            </div>

        </header>

        <main class="content-body">

            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>{{ session('warning') }}</span>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info">
                    <i class="fa-solid fa-circle-info"></i>
                    <span>{{ session('info') }}</span>
                </div>
            @endif

            @yield('content')

        </main>

    </div>

    <script>
        const menuToggle = document.getElementById('menuToggle');
        const appSidebar = document.getElementById('appSidebar');

        menuToggle?.addEventListener('click', function () {
            appSidebar?.classList.toggle('mobile-open');
        });

        document.addEventListener('click', function (event) {
            if (
                window.innerWidth <= 850 &&
                appSidebar &&
                menuToggle &&
                !appSidebar.contains(event.target) &&
                !menuToggle.contains(event.target)
            ) {
                appSidebar.classList.remove('mobile-open');
            }
        });

        // Refresh pages restored from browser cache after navigation.
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>

    @stack('scripts')

</body>
</html>