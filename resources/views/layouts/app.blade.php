<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>StudyZen — @yield('title')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background-color: #F8FAFC; }

        /* Sidebar fixe */
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            overflow-y: auto;
        }

        /* Décale le contenu */
        .main-content { margin-left: 260px; }

        /* Lien actif sidebar */
        .nav-link.active {
            background: linear-gradient(135deg, #0d6efd, #198754) !important;
            color: white !important;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(13,110,253,0.3);
        }

        /* Hover sidebar */
        .nav-link:hover {
            background-color: #EFF6FF !important;
            color: #0d6efd !important;
            border-radius: 10px;
        }

        /* Logo icon */
        .logo-icon {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, #0d6efd, #198754);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 17px;
            flex-shrink: 0;
        }

        /* Avatar */
        .avatar {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, #0d6efd, #198754);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 14px;
            flex-shrink: 0;
        }

        /* Topbar sticky */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 50;
        }

        /* Badges priorité */
        .badge-urgent {
            background: #FEE2E2;
            color: #dc3545;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-normal {
            background: #FEF3C7;
            color: #d97706;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-calm {
            background: #DCFCE7;
            color: #198754;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
    </style>

    @yield('styles')
</head>
<body>

    <!-- ===== SIDEBAR ===== -->
    <div class="sidebar bg-white border-end d-flex flex-column p-3">

        {{-- Logo --}}
        <div class="d-flex align-items-center gap-2 pb-3 mb-2 border-bottom">
            <div class="logo-icon">
                <i class="fas fa-book-open"></i>
            </div>
            <div>
                <div class="fw-bold" style="font-size:18px; color:#0f172a;">StudyZen</div>
                <div class="text-muted" style="font-size:11px;">Study Smart, Stay Zen</div>
            </div>
        </div>

        {{-- Menu --}}
        <ul class="nav flex-column flex-grow-1">

            {{-- Section : Main Menu --}}
            <li class="nav-item">
                <span class="text-uppercase text-muted fw-semibold px-3 py-2 d-block"
                      style="font-size:11px; letter-spacing:1px;">
                    Main Menu
                </span>
            </li>

            <li class="nav-item">
                <a href="{{ route('dashboard') }}"
                   class="nav-link d-flex align-items-center gap-2 px-3 py-2 text-secondary
                          {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-th-large fa-fw"></i>
                    Dashboard
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('matieres.index') }}"
                   class="nav-link d-flex align-items-center gap-2 px-3 py-2 text-secondary
                          {{ request()->routeIs('matieres.*') ? 'active' : '' }}">
                    <i class="fas fa-book fa-fw"></i>
                    My Subjects
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('examens.index') }}"
                   class="nav-link d-flex align-items-center gap-2 px-3 py-2 text-secondary
                          {{ request()->routeIs('examens.*') ? 'active' : '' }}">
                    <i class="fas fa-calendar-alt fa-fw"></i>
                    My Exams
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('planning.index') }}"
                   class="nav-link d-flex align-items-center gap-2 px-3 py-2 text-secondary
                          {{ request()->routeIs('planning.*') ? 'active' : '' }}">
                    <i class="fas fa-brain fa-fw"></i>
                    Study Plan
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('ia.chatbot') }}"
                   class="nav-link d-flex align-items-center gap-2 px-3 py-2 text-secondary
                          {{ request()->routeIs('ia.*') ? 'active' : '' }}">
                    <i class="fas fa-robot fa-fw"></i>
                    AI Assistant
                </a>
            </li>

            {{-- Section : Tools --}}
            <li class="nav-item mt-2">
                <span class="text-uppercase text-muted fw-semibold px-3 py-2 d-block"
                      style="font-size:11px; letter-spacing:1px;">
                    Tools
                </span>
            </li>

            <li class="nav-item">
                <a href="{{ route('pomodoro.index') }}"
                   class="nav-link d-flex align-items-center gap-2 px-3 py-2 text-secondary
                          {{ request()->routeIs('pomodoro.*') ? 'active' : '' }}">
                    <i class="fas fa-clock fa-fw"></i>
                    Pomodoro
                </a>
            </li>

            {{-- Section : Admin --}}
            @if(auth()->user()->isAdmin())
            <li class="nav-item mt-2">
                <span class="text-uppercase text-muted fw-semibold px-3 py-2 d-block"
                      style="font-size:11px; letter-spacing:1px;">
                    Administration
                </span>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}"
                   class="nav-link d-flex align-items-center gap-2 px-3 py-2 text-secondary
                          {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                    <i class="fas fa-shield-alt fa-fw"></i>
                    Admin Panel
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.users') }}"
                   class="nav-link d-flex align-items-center gap-2 px-3 py-2 text-secondary
                          {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                    <i class="fas fa-users fa-fw"></i>
                    Manage Users
                </a>
            </li>
            @endif

        </ul>

        {{-- Footer : user + logout --}}
        <div class="border-top pt-3 mt-auto">
            <div class="d-flex align-items-center gap-2 p-2 rounded-3 bg-light">

                <div class="avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>

                <div class="flex-grow-1 overflow-hidden">
                    <div class="fw-semibold text-truncate" style="font-size:13px;">
                        {{ Auth::user()->name }}
                    </div>
                    <div class="text-muted" style="font-size:11px;">
                        {{ Auth::user()->isAdmin() ? '🛡️ Admin' : '🎓 Student' }}
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="btn btn-sm btn-outline-danger border-0"
                            style="width:32px; height:32px; padding:0;"
                            title="Logout">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>

            </div>
        </div>
    </div>

    <!-- ===== MAIN CONTENT ===== -->
    <div class="main-content">

        {{-- Topbar --}}
        <div class="topbar bg-white border-bottom px-4 py-3 d-flex align-items-center gap-3">

            <div class="me-auto">
                <h6 class="mb-0 fw-semibold">
                    @if(now()->hour < 12)
                        Good morning
                    @elseif(now()->hour < 18)
                        Good afternoon
                    @else
                        Good evening
                    @endif
                    , {{ Auth::user()->name }}! 👋
                </h6>
                <small class="text-muted">
                    {{ now()->format('l, F d, Y') }}
                </small>
            </div>

            {{-- Notification bell --}}
            <button class="btn btn-light border rounded-3" style="width:38px; height:38px; padding:0;">
                <i class="fas fa-bell text-secondary"></i>
            </button>

            {{-- Avatar --}}
            <div class="avatar">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>

        </div>

        {{-- Alerts --}}
        <div class="px-4 pt-3">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 rounded-3 border-0">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 rounded-3 border-0">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>

        {{-- Page Content --}}
        <div class="p-4">
            @yield('content')
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')

</body>
</html>