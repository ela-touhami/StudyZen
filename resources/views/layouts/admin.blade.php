<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>StudyZen Admin — @yield('title')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'Inter', sans-serif; box-sizing: border-box; }

        body {
            background: #f8fafc;
            color: #1e293b;
            margin: 0;
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .admin-sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            overflow-y: auto;
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
        }

        /* Logo */
        .admin-logo-zone {
            padding: 20px;
            border-bottom: 1px solid #f1f5f9;
        }

        .admin-logo-inner {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #2563EB, #27AE60);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 17px;
            flex-shrink: 0;
        }

        .admin-logo-text .brand {
            font-size: 16px;
            font-weight: 800;
            color: #1e293b;
        }

        .admin-logo-text .tagline {
            font-size: 10px;
            color: #2563EB;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* Admin Badge */
        .admin-badge-zone {
            margin: 14px 16px;
            padding: 9px 13px;
            background: #fff5f5;
            border: 1px solid #fecaca;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .admin-badge-zone .badge-icon {
            width: 28px;
            height: 28px;
            background: #fee2e2;
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #dc2626;
            font-size: 12px;
        }

        .admin-badge-zone .badge-text {
            font-size: 11px;
            color: #dc2626;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        /* Nav */
        .admin-nav {
            flex: 1;
            padding: 8px 12px;
            list-style: none;
            margin: 0;
        }

        .admin-nav .nav-section-title {
            font-size: 10px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            padding: 12px 10px 5px;
            display: block;
        }

        .admin-nav .admin-nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 13px;
            border-radius: 9px;
            color: #64748b;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
            margin-bottom: 2px;
        }

        .admin-nav .admin-nav-link:hover {
            background: #f1f5f9;
            color: #1e293b;
        }

        .admin-nav .admin-nav-link.active {
            background: linear-gradient(135deg, #2563EB15, #27AE6010);
            color: #2563EB;
            border: 1px solid #2563EB20;
            font-weight: 600;
        }

        .admin-nav .admin-nav-link.active .nav-icon {
            color: #2563EB;
        }

        .admin-nav .nav-icon {
            width: 18px;
            text-align: center;
            font-size: 14px;
            flex-shrink: 0;
        }

        .admin-nav .nav-divider {
            height: 1px;
            background: #f1f5f9;
            margin: 8px 0;
        }

        /* Footer */
        .admin-footer-zone {
            padding: 14px;
            border-top: 1px solid #f1f5f9;
        }

        .admin-user-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            background: #f8fafc;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
        }

        .admin-avatar {
            width: 34px;
            height: 34px;
            background: linear-gradient(135deg, #2563EB, #27AE60);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 13px;
            flex-shrink: 0;
        }

        .admin-user-info .name {
            font-size: 13px;
            font-weight: 600;
            color: #1e293b;
        }

        .admin-user-info .role {
            font-size: 10px;
            color: #dc2626;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .admin-logout-btn {
            margin-left: auto;
            width: 30px;
            height: 30px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            background: white;
            cursor: pointer;
            transition: all 0.2s;
            flex-shrink: 0;
        }

        .admin-logout-btn:hover {
            background: #fee2e2;
            color: #dc2626;
            border-color: #fecaca;
        }

        /* ===== MAIN ===== */
        .admin-main {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Topbar */
        .admin-topbar {
            position: sticky;
            top: 0;
            z-index: 50;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e2e8f0;
            padding: 14px 28px;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .admin-topbar .page-title-zone h6 {
            font-size: 15px;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }

        .admin-topbar .page-title-zone small {
            font-size: 12px;
            color: #94a3b8;
        }

        .admin-topbar .topbar-actions {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .topbar-btn {
            height: 36px;
            padding: 0 14px;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            color: #64748b;
            background: white;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
        }

        .topbar-btn:hover {
            background: #eff6ff;
            color: #2563EB;
            border-color: #bfdbfe;
        }

        .live-indicator {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            color: #16a34a;
        }

        .live-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #22c55e;
            animation: pulse-green 1.5s ease-in-out infinite;
        }

        @keyframes pulse-green {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.8); }
        }

        /* ===== CONTENT ===== */
        .admin-content {
            padding: 28px;
            flex: 1;
        }

        /* Alerts */
        .admin-alert-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #16a34a;
            border-radius: 12px;
            padding: 12px 18px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .admin-alert-danger {
            background: #fff5f5;
            border: 1px solid #fecaca;
            color: #dc2626;
            border-radius: 12px;
            padding: 12px 18px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        /* Cards */
        .admin-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        }

        .admin-card-header {
            padding: 16px 22px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .admin-card-header h5 {
            font-size: 15px;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }

        .admin-card-body {
            padding: 22px;
        }

        /* Stat Cards */
        .stat-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 22px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }

        .stat-card .stat-label {
            font-size: 11px;
            font-weight: 600;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 10px;
        }

        .stat-card .stat-value {
            font-size: 32px;
            font-weight: 800;
            color: #1e293b;
            margin: 0;
            line-height: 1;
        }

        .stat-card .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        /* Tables */
        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }

        .admin-table thead th {
            background: #f8fafc;
            color: #94a3b8;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            padding: 12px 16px;
            border-bottom: 1px solid #e2e8f0;
        }

        .admin-table tbody tr {
            border-bottom: 1px solid #f1f5f9;
            transition: background 0.15s;
        }

        .admin-table tbody tr:hover {
            background: #f8fafc;
        }

        .admin-table tbody td {
            padding: 14px 16px;
            color: #475569;
            font-size: 14px;
        }

        /* Badges */
        .badge-admin-active {
            background: #f0fdf4;
            color: #16a34a;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            border: 1px solid #bbf7d0;
        }

        .badge-admin-danger {
            background: #fff5f5;
            color: #dc2626;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            border: 1px solid #fecaca;
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: #f8fafc; }
        ::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
    </style>

    @yield('styles')
</head>
<body>

    <!-- SIDEBAR -->
    <div class="admin-sidebar">

        <div class="admin-logo-zone">
            <div class="admin-logo-inner">
                <div class="admin-logo-icon">
                    <i class="fas fa-book-open"></i>
                </div>
                <div class="admin-logo-text">
                    <div class="brand">StudyZen</div>
                    <div class="tagline">Admin Panel</div>
                </div>
            </div>
        </div>

        <div class="admin-badge-zone">
            <div class="badge-icon">
                <i class="fas fa-crown"></i>
            </div>
            <span class="badge-text">Administration</span>
        </div>

        <ul class="admin-nav">

            <span class="nav-section-title">Vue d'ensemble</span>

            <li>
                <a href="{{ route('admin.dashboard') }}"
                   class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-gauge-high nav-icon"></i>
                    Tableau de bord
                </a>
            </li>

            <li>
                <a href="{{ route('admin.users') }}"
                   class="admin-nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                    <i class="fas fa-users nav-icon"></i>
                    Gestion des utilisateurs
                </a>
            </li>

            <div class="nav-divider"></div>
            <span class="nav-section-title">Statistiques</span>

            <li>
                <a href="{{ route('admin.dashboard') }}" class="admin-nav-link">
                    <i class="fas fa-chart-bar nav-icon"></i>
                    Analytiques
                </a>
            </li>

            <li>
                <a href="{{ route('admin.examens') }}"
                   class="admin-nav-link {{ request()->routeIs('admin.examens*') ? 'active' : '' }}">
                    <i class="fas fa-calendar-alt nav-icon"></i>
                    Examens
                </a>
            </li>

        </ul>

        <div class="admin-footer-zone">
            <div class="admin-user-card">
                <div class="admin-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="admin-user-info">
                    <div class="name">{{ Auth::user()->name }}</div>
                    <div class="role">🛡️ Administrateur</div>
                </div>
                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="admin-logout-btn" title="Se déconnecter">
                        <i class="fas fa-sign-out-alt" style="font-size:12px;"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- MAIN -->
    <div class="admin-main">

        <div class="admin-topbar">
            <div class="page-title-zone">
                <h6>@yield('page-title', 'Admin Panel')</h6>
                <small>{{ now()->format('l d F Y') }}</small>
            </div>
        </div>

        <div style="padding: 16px 28px 0;">
            @if(session('success'))
                <div class="admin-alert-success">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                    <button onclick="this.parentElement.remove()"
                            style="margin-left:auto; background:none; border:none; color:inherit; cursor:pointer; font-size:16px;">×</button>
                </div>
            @endif
            @if(session('error'))
                <div class="admin-alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ session('error') }}
                    <button onclick="this.parentElement.remove()"
                            style="margin-left:auto; background:none; border:none; color:inherit; cursor:pointer; font-size:16px;">×</button>
                </div>
            @endif
        </div>

        <div class="admin-content">
            @yield('content')
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')

</body>
</html>