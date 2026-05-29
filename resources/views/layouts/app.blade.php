<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ReportHub') — ReportHub</title>
    <meta name="description" content="Sistem pelaporan digital PKS — ReportHub">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --primary:        #1a6b3a;
            --primary-light:  #2d9659;
            --primary-dark:   #0f4423;
            --accent:         #f59e0b;
            --accent-light:   #fcd34d;
            --bg-dark:        #0d1117;
            --bg-card:        #161b22;
            --bg-sidebar:     #0d1117;
            --border:         #30363d;
            --text-primary:   #e6edf3;
            --text-secondary: #8b949e;
            --text-muted:     #6e7681;
            --success:        #2ea043;
            --danger:         #f85149;
            --warning:        #d29922;
            --info:           #1f6feb;
            --sidebar-width:  260px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-dark);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
        }

        /* ─── Sidebar ─────────────────────────────────── */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
            transition: transform 0.3s ease;
        }

        .sidebar-brand {
            padding: 20px 20px 16px;
            border-bottom: 1px solid var(--border);
        }

        .sidebar-brand .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .sidebar-brand .logo-icon {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: #fff;
            box-shadow: 0 4px 12px rgba(26,107,58,0.4);
        }

        .sidebar-brand .logo-text {
            line-height: 1.2;
        }

        .sidebar-brand .logo-name {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 18px;
            font-weight: 800;
            color: var(--text-primary);
            letter-spacing: -0.3px;
        }

        .sidebar-brand .logo-sub {
            font-size: 11px;
            color: var(--text-muted);
            font-weight: 400;
        }

        .sidebar-nav {
            flex: 1;
            padding: 16px 12px;
            overflow-y: auto;
        }

        .nav-label {
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
            padding: 8px 8px 4px;
            margin-top: 8px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 8px;
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.15s ease;
            margin-bottom: 2px;
        }

        .nav-item:hover {
            background: rgba(255,255,255,0.05);
            color: var(--text-primary);
        }

        .nav-item.active {
            background: rgba(26, 107, 58, 0.2);
            color: var(--primary-light);
            border: 1px solid rgba(26,107,58,0.3);
        }

        .nav-item i {
            width: 18px;
            text-align: center;
            font-size: 15px;
        }

        .sidebar-footer {
            padding: 16px 12px;
            border-top: 1px solid var(--border);
        }

        .user-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            border-radius: 8px;
            background: rgba(255,255,255,0.03);
        }

        .user-avatar {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
        }

        .user-info { flex: 1; min-width: 0; }
        .user-name { font-size: 13px; font-weight: 600; color: var(--text-primary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .user-role { font-size: 11px; color: var(--text-muted); }

        .btn-logout {
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 4px;
            border-radius: 4px;
            transition: color 0.15s;
        }
        .btn-logout:hover { color: var(--danger); }

        /* ─── Main Content ─────────────────────────────── */
        .main-content {
            margin-left: var(--sidebar-width);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .topbar {
            background: var(--bg-card);
            border-bottom: 1px solid var(--border);
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar-title { font-size: 16px; font-weight: 600; color: var(--text-primary); }
        .topbar-breadcrumb { font-size: 12px; color: var(--text-muted); }

        .page-content { padding: 28px; flex: 1; }

        /* ─── Cards ────────────────────────────────────── */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }

        .card-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .card-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--text-primary);
        }

        .card-body { padding: 20px; }

        /* ─── Buttons ──────────────────────────────────── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all 0.15s ease;
            white-space: nowrap;
        }

        .btn-primary {
            background: var(--primary);
            color: #fff;
        }
        .btn-primary:hover { background: var(--primary-light); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(26,107,58,0.3); }

        .btn-accent {
            background: var(--accent);
            color: #000;
        }
        .btn-accent:hover { background: var(--accent-light); }

        .btn-outline {
            background: transparent;
            color: var(--text-primary);
            border: 1px solid var(--border);
        }
        .btn-outline:hover { background: rgba(255,255,255,0.05); border-color: var(--text-muted); }

        .btn-danger {
            background: var(--danger);
            color: #fff;
        }
        .btn-danger:hover { background: #da3633; }

        .btn-sm { padding: 5px 10px; font-size: 12px; }

        /* ─── Alerts ───────────────────────────────────── */
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }
        .alert-success { background: rgba(46,160,67,0.15); border: 1px solid rgba(46,160,67,0.3); color: #3fb950; }
        .alert-danger  { background: rgba(248,81,73,0.15);  border: 1px solid rgba(248,81,73,0.3);  color: #f85149; }
        .alert-warning { background: rgba(210,153,34,0.15); border: 1px solid rgba(210,153,34,0.3); color: #e3b341; }

        /* ─── Form ─────────────────────────────────────── */
        .form-group { margin-bottom: 16px; }
        .form-label { display: block; font-size: 13px; font-weight: 500; color: var(--text-secondary); margin-bottom: 6px; }
        .form-control {
            width: 100%;
            padding: 9px 12px;
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text-primary);
            font-size: 14px;
            font-family: inherit;
            transition: border-color 0.15s;
        }
        .form-control:focus { outline: none; border-color: var(--primary-light); background: rgba(255,255,255,0.06); }
        .form-control::placeholder { color: var(--text-muted); }

        /* ─── Table ────────────────────────────────────── */
        .table-wrap { overflow-x: auto; }
        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        .table th {
            background: rgba(255,255,255,0.04);
            color: var(--text-secondary);
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 10px 12px;
            text-align: center;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }
        .table td {
            padding: 9px 12px;
            border-bottom: 1px solid rgba(48,54,61,0.5);
            color: var(--text-primary);
            text-align: center;
        }
        .table tr:hover td { background: rgba(255,255,255,0.02); }
        .table .text-left { text-align: left; }
        .table .row-total td { background: rgba(26,107,58,0.1); font-weight: 600; color: var(--primary-light); }
        .table .row-header td { background: rgba(255,255,255,0.06); font-weight: 700; color: var(--text-primary); text-transform: uppercase; font-size: 11px; }

        /* ─── Badge ────────────────────────────────────── */
        .badge {
            display: inline-flex;
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }
        .badge-green  { background: rgba(46,160,67,0.2);  color: #3fb950; }
        .badge-red    { background: rgba(248,81,73,0.2);  color: #f85149; }
        .badge-yellow { background: rgba(210,153,34,0.2); color: #e3b341; }
        .badge-blue   { background: rgba(31,111,235,0.2); color: #58a6ff; }

        /* ─── Utilities ─────────────────────────────────── */
        .flex { display: flex; }
        .items-center { align-items: center; }
        .gap-2 { gap: 8px; }
        .gap-3 { gap: 12px; }
        .mb-4 { margin-bottom: 16px; }
        .mb-6 { margin-bottom: 24px; }
        .text-muted { color: var(--text-muted); }
        .text-sm { font-size: 12px; }
        .ml-auto { margin-left: auto; }

        /* ─── Responsive ─────────────────────────────────── */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <a href="{{ route('laporan.harian') }}" class="logo">
                <div class="logo-icon"><i class="fas fa-chart-bar"></i></div>
                <div class="logo-text">
                    <div class="logo-name">ReportHub</div>
                    <div class="logo-sub">Sistem Laporan PKS</div>
                </div>
            </a>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-label">Laporan</div>
            <a href="{{ route('laporan.harian') }}" class="nav-item {{ request()->routeIs('laporan.harian') ? 'active' : '' }}">
                <i class="fas fa-file-alt"></i>
                Laporan Harian PKS
            </a>

            @if(auth()->user()->isAdmin())
            <div class="nav-label">Administrasi</div>
            <a href="{{ route('admin.users') }}" class="nav-item {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                <i class="fas fa-users"></i>
                Kelola Pengguna
            </a>
            @endif
        </nav>

        <div class="sidebar-footer">
            <div class="user-card">
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                <div class="user-info">
                    <div class="user-name">{{ auth()->user()->name }}</div>
                    <div class="user-role">{{ ucfirst(auth()->user()->role) }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-logout" title="Logout">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar">
            <div>
                <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
                <div class="topbar-breadcrumb">@yield('breadcrumb', 'ReportHub')</div>
            </div>
            <div class="flex items-center gap-3">
                @yield('topbar-actions')
            </div>
        </div>

        <div class="page-content">
            @if(session('success'))
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
            @endif

            @yield('content')
        </div>
    </div>

    @stack('scripts')
</body>
</html>
