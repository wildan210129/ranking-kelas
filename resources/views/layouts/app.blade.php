<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Sistem Ranking Kelas</title>

    <!-- GOOGLE FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

    <style>

        /* =========================
           CSS VARIABLES
        ========================= */

        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --primary-light: #818cf8;
            --primary-bg: rgba(99,102,241,0.08);
            --secondary: #0ea5e9;
            --accent: #f59e0b;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --dark: #0f172a;
            --dark-secondary: #1e293b;
            --text-primary: #0f172a;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;
            --bg-body: #f1f5f9;
            --bg-card: #ffffff;
            --border-color: #e2e8f0;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.04);
            --shadow-md: 0 4px 20px rgba(0,0,0,0.06);
            --shadow-lg: 0 10px 40px rgba(0,0,0,0.08);
            --shadow-xl: 0 20px 60px rgba(0,0,0,0.1);
            --radius-sm: 10px;
            --radius-md: 16px;
            --radius-lg: 24px;
            --radius-xl: 28px;
            --sidebar-width: 280px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* =========================
           RESET & BASE
        ========================= */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-body);
            color: var(--text-primary);
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* =========================
           SIDEBAR
        ========================= */

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: linear-gradient(165deg, #1e1b4b 0%, #312e81 30%, #4338ca 70%, #6366f1 100%);
            padding: 28px 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            z-index: 100;
            overflow-y: auto;
        }

        .sidebar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background:
                radial-gradient(circle at 20% 20%, rgba(255,255,255,0.08) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255,255,255,0.05) 0%, transparent 50%);
            pointer-events: none;
        }

        /* LOGO */

        .logo-area {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 40px;
            position: relative;
            z-index: 1;
        }

        .logo-icon {
            width: 52px;
            height: 52px;
            background: rgba(255,255,255,0.12);
            border-radius: 16px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 26px;
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.1);
            transition: var(--transition);
        }

        .logo-area:hover .logo-icon {
            transform: rotate(-5deg) scale(1.05);
            background: rgba(255,255,255,0.18);
        }

        .logo-title {
            color: white;
            margin: 0;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .logo-subtitle {
            color: rgba(255,255,255,0.55);
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* MENU */

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 6px;
            position: relative;
            z-index: 1;
        }

        .sidebar-label {
            font-size: 11px;
            font-weight: 600;
            color: rgba(255,255,255,0.35);
            text-transform: uppercase;
            letter-spacing: 1.2px;
            padding: 12px 16px 8px;
        }

        .sidebar-link {
            position: relative;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 13px 16px;
            border-radius: 14px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 14.5px;
            font-weight: 500;
            transition: var(--transition);
        }

        .sidebar-link i {
            font-size: 17px;
            min-width: 22px;
            text-align: center;
            transition: var(--transition);
        }

        /* HOVER */

        .sidebar-link:hover {
            background: rgba(255,255,255,0.1);
            color: white;
            transform: translateX(4px);
        }

        .sidebar-link:hover i {
            transform: scale(1.1);
        }

        /* ACTIVE */

        .sidebar-link.active {
            background: white;
            color: var(--primary-dark);
            box-shadow: 0 8px 24px rgba(0,0,0,0.15);
            font-weight: 600;
        }

        .sidebar-link.active i {
            color: var(--primary);
        }

        .sidebar-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 20%;
            width: 4px;
            height: 60%;
            background: var(--primary);
            border-radius: 0 20px 20px 0;
        }

        /* LOGOUT */

        .logout-area {
            margin-top: auto;
            padding-top: 20px;
            position: relative;
            z-index: 1;
        }

        .logout-area::before {
            content: '';
            display: block;
            height: 1px;
            background: rgba(255,255,255,0.1);
            margin-bottom: 16px;
        }

        .logout-btn {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.08);
        }

        .logout-btn:hover {
            background: rgba(239,68,68,0.9) !important;
            color: white !important;
            border-color: transparent;
            transform: translateX(4px);
        }

        /* =========================
           CONTENT AREA
        ========================= */

        .content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            padding: 32px 36px;
        }

        .page-wrapper {
            max-width: 1400px;
            margin: auto;
        }

        /* =========================
           TOPBAR
        ========================= */

        .topbar {
            background: var(--bg-card);
            border-radius: var(--radius-lg);
            padding: 20px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow-md);
            margin-bottom: 28px;
            border: 1px solid var(--border-color);
        }

        .topbar h4 {
            margin: 0;
            font-weight: 800;
            color: var(--text-primary);
            font-size: 20px;
            letter-spacing: -0.3px;
        }

        .topbar p {
            margin: 4px 0 0;
            color: var(--text-secondary);
            font-size: 14px;
        }

        .user-badge {
            display: flex;
            align-items: center;
            gap: 12px;
            background: var(--primary-bg);
            padding: 8px 18px 8px 10px;
            border-radius: 50px;
            transition: var(--transition);
        }

        .user-badge:hover {
            background: rgba(99,102,241,0.14);
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 14px;
        }

        .user-name {
            font-weight: 600;
            font-size: 14px;
            color: var(--primary-dark);
        }

        /* =========================
           CARD
        ========================= */

        .card-custom {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 28px;
            box-shadow: var(--shadow-md);
            margin-bottom: 24px;
            transition: var(--transition);
        }

        .card-custom:hover {
            box-shadow: var(--shadow-lg);
        }

        .card-header-custom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .card-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -0.3px;
        }

        .card-subtitle {
            font-size: 13px;
            color: var(--text-secondary);
            margin-top: 4px;
        }

        /* =========================
           STAT CARDS
        ========================= */

        .stat-card {
            background: var(--bg-card);
            border-radius: var(--radius-lg);
            padding: 24px;
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            top: -30%;
            right: -20%;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            opacity: 0.06;
            transition: var(--transition);
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-xl);
        }

        .stat-card:hover::after {
            transform: scale(1.2);
            opacity: 0.1;
        }

        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 22px;
            margin-bottom: 16px;
            transition: var(--transition);
        }

        .stat-card:hover .stat-icon {
            transform: scale(1.08);
        }

        .bg-blue {
            background: linear-gradient(135deg, rgba(99,102,241,0.12), rgba(99,102,241,0.06));
            color: var(--primary);
        }

        .bg-green {
            background: linear-gradient(135deg, rgba(16,185,129,0.12), rgba(16,185,129,0.06));
            color: var(--success);
        }

        .bg-orange {
            background: linear-gradient(135deg, rgba(245,158,11,0.12), rgba(245,158,11,0.06));
            color: var(--accent);
        }

        .bg-purple {
            background: linear-gradient(135deg, rgba(139,92,246,0.12), rgba(139,92,246,0.06));
            color: #8b5cf6;
        }

        .stat-card h3 {
            font-size: 28px;
            font-weight: 800;
            margin: 0;
            color: var(--text-primary);
            letter-spacing: -0.5px;
        }

        .stat-card p {
            margin-top: 6px;
            color: var(--text-secondary);
            font-weight: 500;
            font-size: 13.5px;
        }

        /* =========================
           TABLE
        ========================= */

        .table-container {
            border-radius: var(--radius-md);
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        .table {
            margin-bottom: 0;
        }

        .table thead {
            background: linear-gradient(135deg, var(--dark), var(--dark-secondary));
            color: white;
        }

        .table thead th {
            border: none;
            padding: 14px 18px;
            font-weight: 600;
            font-size: 13px;
            letter-spacing: 0.3px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 14px 18px;
            vertical-align: middle;
            font-size: 14px;
            color: var(--text-primary);
            border-bottom: 1px solid var(--border-color);
        }

        .table tbody tr {
            transition: var(--transition);
        }

        .table tbody tr:hover {
            background: rgba(99,102,241,0.03);
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        /* =========================
           BADGES
        ========================= */

        .badge {
            font-weight: 600;
            font-size: 12px;
            letter-spacing: 0.2px;
        }

        .badge-rank-1 {
            background: linear-gradient(135deg, #fbbf24, #f59e0b) !important;
            color: #78350f !important;
            padding: 6px 14px !important;
            font-size: 13px !important;
            border-radius: 8px !important;
        }

        .badge-rank-2 {
            background: linear-gradient(135deg, #d1d5db, #9ca3af) !important;
            color: #1f2937 !important;
            padding: 6px 14px !important;
            font-size: 13px !important;
            border-radius: 8px !important;
        }

        .badge-rank-3 {
            background: linear-gradient(135deg, #d97706, #b45309) !important;
            color: white !important;
            padding: 6px 14px !important;
            font-size: 13px !important;
            border-radius: 8px !important;
        }

        .badge-rank-default {
            background: var(--dark) !important;
            color: white !important;
            padding: 6px 14px !important;
            font-size: 13px !important;
            border-radius: 8px !important;
        }

        .badge-nilai {
            background: linear-gradient(135deg, rgba(16,185,129,0.12), rgba(16,185,129,0.06)) !important;
            color: var(--success) !important;
            padding: 6px 14px !important;
            font-size: 13px !important;
            font-weight: 700 !important;
            border-radius: 8px !important;
        }

        /* =========================
           BUTTONS
        ========================= */

        .btn {
            border-radius: var(--radius-sm);
            padding: 10px 20px;
            font-weight: 600;
            font-size: 14px;
            border: none;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn:active {
            transform: scale(0.97);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            box-shadow: 0 4px 14px rgba(99,102,241,0.3);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-dark), #3730a3);
            box-shadow: 0 6px 20px rgba(99,102,241,0.4);
            transform: translateY(-1px);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--success), #059669);
            box-shadow: 0 4px 14px rgba(16,185,129,0.3);
        }

        .btn-success:hover {
            box-shadow: 0 6px 20px rgba(16,185,129,0.4);
            transform: translateY(-1px);
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--danger), #dc2626);
            box-shadow: 0 4px 14px rgba(239,68,68,0.2);
        }

        .btn-danger:hover {
            box-shadow: 0 6px 20px rgba(239,68,68,0.35);
            transform: translateY(-1px);
        }

        .btn-outline-primary {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
            box-shadow: none;
        }

        .btn-outline-primary:hover {
            background: var(--primary);
            color: white;
            box-shadow: 0 4px 14px rgba(99,102,241,0.3);
        }

        .btn-export {
            background: linear-gradient(135deg, var(--success), #059669);
            color: white;
            box-shadow: 0 4px 14px rgba(16,185,129,0.3);
        }

        .btn-export:hover {
            color: white;
            box-shadow: 0 6px 20px rgba(16,185,129,0.4);
            transform: translateY(-1px);
        }

        .btn-sm {
            padding: 7px 12px;
            font-size: 13px;
            border-radius: 8px;
        }

        /* =========================
           FORM
        ========================= */

        .form-control, .form-select {
            border-radius: var(--radius-sm);
            padding: 11px 16px;
            border: 2px solid var(--border-color);
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            transition: var(--transition);
            background: var(--bg-card);
        }

        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 4px rgba(99,102,241,0.1);
            border-color: var(--primary);
        }

        .form-label {
            font-weight: 600;
            font-size: 13px;
            color: var(--text-primary);
            margin-bottom: 6px;
        }

        /* =========================
           TOAST / NOTIFICATION
        ========================= */

        .toast-container {
            position: fixed;
            top: 24px;
            right: 24px;
            z-index: 9999;
        }

        .toast-notification {
            background: white;
            border-radius: 14px;
            padding: 16px 24px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.12);
            display: flex;
            align-items: center;
            gap: 14px;
            animation: slideInRight 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border-left: 4px solid var(--success);
            max-width: 400px;
        }

        .toast-notification.error {
            border-left-color: var(--danger);
        }

        .toast-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .toast-icon.success {
            background: rgba(16,185,129,0.1);
            color: var(--success);
        }

        .toast-icon.error {
            background: rgba(239,68,68,0.1);
            color: var(--danger);
        }

        .toast-message {
            font-size: 14px;
            font-weight: 500;
            color: var(--text-primary);
        }

        .toast-close {
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 4px;
            margin-left: auto;
            font-size: 16px;
            transition: var(--transition);
        }

        .toast-close:hover {
            color: var(--text-primary);
        }

        /* =========================
           EMPTY STATE
        ========================= */

        .empty-state {
            text-align: center;
            padding: 48px 24px;
        }

        .empty-state i {
            font-size: 48px;
            color: var(--text-muted);
            margin-bottom: 16px;
            opacity: 0.4;
        }

        .empty-state h5 {
            color: var(--text-secondary);
            font-weight: 600;
            margin-bottom: 4px;
        }

        .empty-state p {
            color: var(--text-muted);
            font-size: 14px;
        }

        /* =========================
           PAGE HEADER
        ========================= */

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .page-header h2 {
            font-size: 24px;
            font-weight: 800;
            color: var(--text-primary);
            letter-spacing: -0.5px;
            margin: 0;
        }

        .page-header p {
            color: var(--text-secondary);
            font-size: 14px;
            margin: 4px 0 0;
        }

        /* =========================
           ANIMATIONS
        ========================= */

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes fadeInUp {
            from {
                transform: translateY(20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .animate-fadeInUp {
            animation: fadeInUp 0.5s cubic-bezier(0.4, 0, 0.2, 1) both;
        }

        .delay-1 { animation-delay: 0.05s; }
        .delay-2 { animation-delay: 0.1s; }
        .delay-3 { animation-delay: 0.15s; }
        .delay-4 { animation-delay: 0.2s; }
        .delay-5 { animation-delay: 0.25s; }

        /* =========================
           VALIDATION ERRORS
        ========================= */

        .validation-errors {
            background: rgba(239,68,68,0.06);
            border: 1px solid rgba(239,68,68,0.15);
            border-radius: var(--radius-md);
            padding: 16px 20px;
            margin-bottom: 20px;
        }

        .validation-errors ul {
            margin: 0;
            padding-left: 18px;
        }

        .validation-errors li {
            color: var(--danger);
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 4px;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media(max-width: 992px) {

            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 16px;
            }

            .sidebar-menu {
                flex-direction: row;
                flex-wrap: wrap;
                gap: 4px;
            }

            .sidebar-label {
                display: none;
            }

            .sidebar-link span {
                display: none;
            }

            .sidebar-link {
                padding: 10px 14px;
            }

            .logo-area {
                margin-bottom: 16px;
            }

            .content {
                margin-left: 0;
                padding: 20px 16px;
            }

            .logout-area::before {
                display: none;
            }
        }

    </style>

</head>
<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <!-- LOGO -->

    <div>

        <div class="logo-area">

            <div class="logo-icon">
                🏫
            </div>

            <div>

                <h3 class="logo-title">
                    Ranking Kelas
                </h3>

                <small class="logo-subtitle">
                    Admin Panel
                </small>

            </div>

        </div>

        <!-- MENU -->

        <div class="sidebar-label">Menu Utama</div>

        <ul class="sidebar-menu">

            <li>

                <a href="{{ route('home') }}"
                   class="sidebar-link {{ request()->routeIs('home') ? 'active' : '' }}">

                    <i class="fa-solid fa-grid-2"></i>

                    <span>Dashboard</span>

                </a>

            </li>

            <li>

                <a href="{{ route('kelas.index') }}"
                   class="sidebar-link {{ request()->routeIs('kelas.*') ? 'active' : '' }}">

                    <i class="fa-solid fa-school"></i>

                    <span>Data Kelas</span>

                </a>

            </li>

            <li>

                <a href="{{ route('siswa.index') }}"
                   class="sidebar-link {{ request()->routeIs('siswa.*') ? 'active' : '' }}">

                    <i class="fa-solid fa-user-group"></i>

                    <span>Data Siswa</span>

                </a>

            </li>

            <li>

                <a href="{{ route('nilai.index') }}"
                   class="sidebar-link {{ request()->routeIs('nilai.*') ? 'active' : '' }}">

                    <i class="fa-solid fa-chart-line"></i>

                    <span>Input Nilai</span>

                </a>

            </li>

        </ul>

    </div>

    <!-- LOGOUT -->

    <div class="logout-area">

        <form id="logout-form"
              action="{{ route('logout') }}"
              method="POST">

            @csrf

            <a href="#"
               class="sidebar-link logout-btn"
               onclick="event.preventDefault();
               document.getElementById('logout-form').submit();">

                <i class="fa-solid fa-right-from-bracket"></i>

                <span>Logout</span>

            </a>

        </form>

    </div>

</div>

<!-- CONTENT -->

<div class="content">

    <div class="page-wrapper">

        <!-- TOPBAR -->

        <div class="topbar animate-fadeInUp">

            <div>

                <h4>
                    @yield('page-title', 'Dashboard Admin')
                </h4>

                <p>
                    @yield('page-subtitle', 'Selamat datang kembali 👋')
                </p>

            </div>

            <div class="user-badge">

                <div class="user-avatar">
                    {{ strtoupper(substr(Auth::user()?->name ?? 'A', 0, 1)) }}
                </div>

                <span class="user-name">
                    {{ Auth::user()?->name ?? 'Admin' }}
                </span>

            </div>

        </div>

        <!-- TOAST NOTIFICATIONS -->

        @if(session('success'))
        <div class="toast-container" id="toastContainer">
            <div class="toast-notification">
                <div class="toast-icon success">
                    <i class="fa-solid fa-check"></i>
                </div>
                <span class="toast-message">{{ session('success') }}</span>
                <button class="toast-close" onclick="this.parentElement.remove()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>
        @endif

        @if(session('error'))
        <div class="toast-container" id="toastContainer">
            <div class="toast-notification error">
                <div class="toast-icon error">
                    <i class="fa-solid fa-exclamation"></i>
                </div>
                <span class="toast-message">{{ session('error') }}</span>
                <button class="toast-close" onclick="this.parentElement.remove()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>
        @endif

        @if($errors->any())
        <div class="validation-errors animate-fadeInUp">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @yield('content')

    </div>

</div>

<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Auto-dismiss toast after 4 seconds
    setTimeout(function() {
        const toast = document.getElementById('toastContainer');
        if (toast) {
            toast.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(20px)';
            setTimeout(() => toast.remove(), 400);
        }
    }, 4000);
</script>

</body>
</html>