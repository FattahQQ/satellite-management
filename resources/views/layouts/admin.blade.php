<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Satellite Management') }} - @yield('title')</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('adminlte/css/adminlte.min.css') }}">

    <style>
        :root {
            --d-bg: #091224;
            --d-bg2: #0c1830;
            --d-card: #101f3c;
            --d-card2: #14264a;
            --d-line: rgba(255, 255, 255, .08);
            --d-ink: #eaf1ff;
            --d-muted: #8fa3c4;
            --d-blue: #2f86ff;
            --d-cyan: #38bdf8;
            --d-teal: #2dd4bf;
            --d-amber: #fbbf24;
            --d-coral: #fb7185;
            --mc-sidebar-top: #091124;
            --mc-sidebar-bottom: #101b38;
            --mc-border-dark: rgba(148, 163, 184, 0.14);
            --mc-text-muted-dark: #64748b;
            --mc-cyan: #38bdf8;
        }

        html, body {
            background-color: var(--d-bg) !important;
            color: var(--d-ink);
            overflow-x: hidden;
        }

        .wrapper {
            background-color: var(--d-bg) !important;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Navbar atas */
        .main-header.navbar {
            background-color: var(--d-bg2) !important;
            border-bottom: 1px solid var(--d-line) !important;
            box-shadow: 0 2px 12px rgba(2, 6, 23, 0.35);
            z-index: 1034;
        }

        .main-header .nav-link,
        .main-header .navbar-nav .nav-link {
            color: var(--d-muted) !important;
        }

        .main-header .nav-link:hover {
            color: var(--d-ink) !important;
        }

        .main-header .dropdown-menu {
            background-color: var(--d-card) !important;
            border: 1px solid var(--d-line) !important;
            box-shadow: 0 12px 28px rgba(2, 6, 23, 0.55);
        }

        .main-header .dropdown-item {
            color: var(--d-ink) !important;
        }

        .main-header .dropdown-item:hover {
            background-color: rgba(56, 189, 248, 0.12) !important;
            color: #ffffff !important;
        }

        .main-header .dropdown-divider {
            border-top-color: var(--d-line) !important;
        }

        /* Sidebar tema Mission Control */
        .main-sidebar.sidebar-mission-control {
            background: linear-gradient(180deg, var(--mc-sidebar-top) 0%, var(--mc-sidebar-bottom) 100%) !important;
            border-right: 1px solid var(--mc-border-dark);
            box-shadow: 4px 0 24px rgba(2, 6, 23, 0.45) !important;
            z-index: 1038;
        }

        .sidebar-mission-control .brand-link {
            background: rgba(15, 23, 42, 0.65);
            border-bottom: 1px solid var(--mc-border-dark) !important;
            padding: 0.9rem 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .mc-brand-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: linear-gradient(135deg, rgba(56, 189, 248, 0.22), rgba(37, 99, 235, 0.32));
            border: 1px solid rgba(56, 189, 248, 0.45);
            color: var(--mc-cyan);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 14px rgba(56, 189, 248, 0.22);
            flex-shrink: 0;
        }

        .mc-brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.15;
        }

        .mc-brand-title {
            font-weight: 700 !important;
            font-size: 0.98rem;
            color: #f8fafc;
            letter-spacing: 0.25px;
        }

        .mc-brand-sub {
            font-size: 0.66rem;
            color: #7dd3fc;
            letter-spacing: 0.85px;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .sidebar-mission-control .user-panel {
            border-bottom: 1px solid var(--mc-border-dark) !important;
            padding-bottom: 0.9rem !important;
            margin-bottom: 0.75rem !important;
        }

        .mc-avatar {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: rgba(30, 41, 59, 0.95);
            border: 1px solid rgba(148, 163, 184, 0.25);
            color: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            flex-shrink: 0;
        }

        .mc-online-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background-color: #22c55e;
            box-shadow: 0 0 8px #22c55e;
            display: inline-block;
            margin-right: 5px;
        }

        .sidebar-mission-control .nav-header {
            color: var(--mc-text-muted-dark) !important;
            font-size: 0.68rem !important;
            font-weight: 700 !important;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            padding: 0.85rem 1rem 0.35rem !important;
        }

        .sidebar-mission-control .nav-sidebar > .nav-item {
            margin-bottom: 4px;
        }

        .sidebar-mission-control .nav-sidebar .nav-link {
            color: #cbd5e1 !important;
            border-radius: 10px !important;
            padding: 0.58rem 0.85rem !important;
            transition: all 0.2s ease;
            position: relative;
            border: 1px solid transparent;
        }

        .sidebar-mission-control .nav-sidebar .nav-link .nav-icon {
            color: #94a3b8;
            margin-right: 6px;
            transition: transform 0.2s ease, color 0.2s ease;
        }

        .sidebar-mission-control .nav-sidebar .nav-link:hover {
            background: rgba(56, 189, 248, 0.08) !important;
            color: #ffffff !important;
            border-color: rgba(56, 189, 248, 0.18);
            transform: translateX(3px);
        }

        .sidebar-mission-control .nav-sidebar .nav-link:hover .nav-icon {
            color: var(--mc-cyan);
            transform: scale(1.06);
        }

        .sidebar-mission-control .nav-sidebar .nav-link.active {
            background: linear-gradient(90deg, rgba(37, 99, 235, 0.36) 0%, rgba(14, 165, 233, 0.18) 100%) !important;
            color: #ffffff !important;
            font-weight: 600;
            border-color: rgba(56, 189, 248, 0.42) !important;
            box-shadow: 0 4px 16px rgba(14, 165, 233, 0.18) !important;
        }

        .sidebar-mission-control .nav-sidebar .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 20%;
            height: 60%;
            width: 3.5px;
            border-radius: 0 4px 4px 0;
            background: var(--mc-cyan);
            box-shadow: 0 0 10px var(--mc-cyan);
        }

        .sidebar-mission-control .nav-sidebar .nav-link.active .nav-icon {
            color: var(--mc-cyan) !important;
        }

        .mc-badge-live {
            background: rgba(239, 68, 68, 0.18);
            color: #fca5a5;
            border: 1px solid rgba(248, 113, 113, 0.45);
            font-size: 0.64rem;
            letter-spacing: 0.6px;
            padding: 3px 7px;
            border-radius: 999px;
            font-weight: 700;
        }

        .mc-badge-aos {
            background: rgba(14, 165, 233, 0.18);
            color: #7dd3fc;
            border: 1px solid rgba(56, 189, 248, 0.42);
            font-size: 0.64rem;
            letter-spacing: 0.5px;
            padding: 3px 7px;
            border-radius: 999px;
            font-weight: 700;
        }

        /* Area konten, header, alert, dan footer */
        .content-wrapper {
            background-color: var(--d-bg) !important;
            color: var(--d-ink);
        }

        .content-header h1,
        .content-header .m-0 {
            font-weight: 700;
            color: var(--d-ink) !important;
            letter-spacing: -0.2px;
        }

        .content-header .breadcrumb {
            background: transparent;
            margin-bottom: 0;
        }

        .content-header .breadcrumb-item,
        .content-header .breadcrumb-item a,
        .content-header .breadcrumb-item.active {
            color: var(--d-muted) !important;
        }

        .content-header .breadcrumb-item a:hover {
            color: var(--d-cyan) !important;
        }

        .alert {
            border: 0;
            border-radius: 10px;
            box-shadow: 0 4px 14px rgba(2, 6, 23, 0.25);
        }

        .main-footer {
            background-color: var(--d-bg2) !important;
            border-top: 1px solid var(--d-line) !important;
            color: var(--d-muted) !important;
        }

        .main-footer a {
            color: var(--d-cyan);
        }
    </style>

    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <nav class="main-header navbar navbar-expand">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('dashboard') }}" class="nav-link">Home</a>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                    <i class="fas fa-expand-arrows-alt"></i>
                </a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link" data-toggle="dropdown" href="#">
                    <i class="far fa-user"></i> {{ Auth::user()->name }}
                </a>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                    <a href="{{ route('profile.edit') }}" class="dropdown-item">
                        <i class="fas fa-user mr-2"></i> Profile
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('logout') }}" class="dropdown-item"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </div>
            </li>
        </ul>
    </nav>

    <aside class="main-sidebar sidebar-mission-control elevation-4">
        <a href="{{ route('dashboard') }}" class="brand-link">
            <span class="mc-brand-icon">
                <i class="fas fa-satellite"></i>
            </span>
            <span class="mc-brand-text">
                <span class="mc-brand-title">Satellite System</span>
                <span class="mc-brand-sub">Orbital Telemetry</span>
            </span>
        </a>

        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
                <div class="mc-avatar">
                    <i class="fas fa-user-astronaut"></i>
                </div>
                <div class="info ml-2">
                    <a href="{{ route('profile.edit') }}" class="d-block text-white font-weight-bold">{{ Auth::user()->name }}</a>
                    <small class="d-flex align-items-center mt-1" style="color: #94a3b8;">
                        <span class="mc-online-dot"></span>
                        {{ ucfirst(Auth::user()->role) }}
                    </small>
                </div>
            </div>

            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header">SATELLITE MANAGEMENT</li>

                    <li class="nav-item">
                        <a href="{{ route('satellites.index') }}" class="nav-link {{ request()->routeIs('satellites.*') && !request()->routeIs('satellites.live') && !request()->routeIs('satellites.pass-prediction') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-satellite"></i>
                            <p>Satellites</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('satellites.live') }}" class="nav-link {{ request()->routeIs('satellites.live') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-globe-asia"></i>
                            <p>
                                Global Tracking
                                <span class="right badge mc-badge-live">LIVE</span>
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('satellites.pass-prediction') }}" class="nav-link {{ request()->routeIs('satellites.pass-prediction') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-calendar-alt"></i>
                            <p>
                                Pass Prediction
                                <span class="right badge mc-badge-aos">AOS/LOS</span>
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('ground-stations.index') }}" class="nav-link {{ request()->routeIs('ground-stations.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-broadcast-tower"></i>
                            <p>Ground Stations</p>
                        </a>
                    </li>

                    <li class="nav-header">REPORTS</li>

                    <li class="nav-item">
                        <a href="{{ route('statistics') }}" class="nav-link {{ request()->routeIs('statistics') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-chart-bar"></i>
                            <p>Statistics</p>
                        </a>
                    </li>

                    @if(Auth::user()->role === 'admin')
                        <li class="nav-header">ADMINISTRATION</li>

                        <li class="nav-item">
                            <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-users-cog"></i>
                                <p>Users</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('activity-logs.index') }}" class="nav-link {{ request()->routeIs('activity-logs.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-history"></i>
                                <p>Activity Logs</p>
                            </a>
                        </li>
                    @endif
                </ul>
            </nav>
        </div>
    </aside>

    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">@yield('page-title')</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            @yield('breadcrumb')
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle mr-1"></i> {{ session('warning') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @yield('content')
            </div>
        </section>
    </div>

    <footer class="main-footer">
        <strong>Copyright &copy; 2026 <a href="#">BRIN Satellite Team</a>.</strong>
        All rights reserved.
        <div class="float-right d-none d-sm-inline-block">
            <b>Version</b> 1.0.0
        </div>
    </footer>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('adminlte/js/adminlte.min.js') }}"></script>

@stack('scripts')
</body>
</html>