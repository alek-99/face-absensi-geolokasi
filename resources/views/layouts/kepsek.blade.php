<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard Kepsek') | Siafi</title>

    {{-- AdminLTE 4 --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.10.5/dist/css/adminlte.min.css">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

    {{-- Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            font-size: 13px;
        }

        /* SIDEBAR */
        .app-sidebar {
            background: #1e293b !important;
        }

        .sidebar-brand {
            height: 65px;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
        }

        .sidebar-brand .brand-link {
            display: flex;
            align-items: center;
            gap: 12px;
            height: 100%;
            padding: 10px 16px;
            text-decoration: none;
            color: #fff;
            font-size: 14px;
            font-weight: 800;
        }

        .brand-icon {
            width: 68px;
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;

            color: #fff;
            font-size: 20px;
            flex-shrink: 0;
        }



        .brand-subtitle {
            display: block;
            margin-top: 3px;
            color: #94a3b8;
            font-size: 10px;
            font-weight: 400;
        }

        .sidebar-wrapper {
            padding-top: 10px;
        }

        .sidebar-menu .nav-header {
            padding: 15px 16px 8px;
            color: #94a3b8;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .sidebar-menu .nav-link {
            margin: 3px 10px;
            padding: 11px 13px;
            border-radius: 6px;
            color: #cbd5e1;
            font-size: 12px;
            transition: all .2s ease;
        }

        .sidebar-menu .nav-icon {
            margin-right: 8px;
            font-size: 17px;
        }

        .sidebar-menu .nav-link:hover {
            background: rgba(255, 255, 255, .08);
            color: #fff;
        }

        .sidebar-menu .nav-link.active {
            background: #2563eb !important;
            color: #fff !important;
            font-weight: 600;
            box-shadow: 0 3px 8px rgba(37, 99, 235, .25);
        }

        .sidebar-menu .nav-link p {
            margin: 0;
        }

        /* USER PANEL */
        .user-panel-custom {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 10px;
            padding: 15px 5px;
            border-top: 1px solid rgba(255, 255, 255, .1);
        }

        .user-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #dbeafe;
            color: #2563eb;
            font-size: 14px;
            font-weight: 800;
        }

        .user-panel-custom .user-name {
            color: #fff;
            font-size: 11px;
            font-weight: 700;
        }

        .user-panel-custom .user-role {
            color: #94a3b8;
            font-size: 10px;
        }

        /* HEADER */
        .app-header {
            min-height: 57px;
            border-bottom: 1px solid #e9edf3;
        }

        .app-header .nav-link {
            color: #475569;
        }

        .header-title {
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
        }

        .header-subtitle {
            font-size: 10px;
            color: #94a3b8;
        }

        /* MAIN CONTENT */
        .app-main {
            background: #f4f6f9;
        }

        .app-content-header {
            padding: 10px 10px 0;
        }

        .app-content {
            padding: 10px 14px;
        }

        /* LOGOUT BUTTON */
        .logout-form {
            margin: 5px 10px 15px;
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 10px 13px;
            border: none;
            border-radius: 6px;
            background: rgba(239, 68, 68, .10);
            color: #fca5a5;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            text-align: left;
            transition: all .2s ease;
        }

        .logout-btn:hover {
            background: #dc2626;
            color: #fff;
        }

        .logout-btn i {
            font-size: 16px;
        }

        .page-title {
            margin: 0;
            color: #1e293b;
            font-size: 20px;
            font-weight: 700;
        }

        .page-description {
            margin-top: 4px;
            color: #94a3b8;
            font-size: 11px;
        }

        .breadcrumb {
            font-size: 11px;
        }

        /* CARD */
        .card {
            border: 1px solid #e9edf3;
            border-radius: 8px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, .04);
        }

        .card-header {
            padding: 15px 18px;
            background: #fff;
            border-bottom: 1px solid #edf0f5;
        }

        .card-body {
            padding: 18px;
        }

        .card-title {
            font-size: 14px;
            font-weight: 700;
        }

        /* TABLE */
        .table {
            margin-bottom: 0;
            font-size: 12px;
            vertical-align: middle;
        }

        .table thead th {
            padding: 13px;
            background: #f8fafc;
            color: #64748b;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .5px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 13px;
        }

        /* FORM */
        .form-control,
        .form-select {
            border-color: #e2e8f0;
            border-radius: 6px;
            font-size: 12px;
        }

        .btn {
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
        }

        /* STATUS */
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 5px 9px;
            border-radius: 5px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-hadir,
        .status-disetujui {
            background: #dcfce7;
            color: #15803d;
        }

        .status-terlambat,
        .status-pending {
            background: #fef3c7;
            color: #b45309;
        }

        .status-alpha,
        .status-ditolak {
            background: #fee2e2;
            color: #b91c1c;
        }

        .status-izin,
        .status-sakit,
        .status-cuti,
        .status-tugas_luar {
            background: #dbeafe;
            color: #1d4ed8;
        }

        /* EMPTY STATE */
        .loading-state,
        .empty-state {
            padding: 45px 15px;
            text-align: center;
            color: #94a3b8;
        }

        .empty-state i {
            display: block;
            margin-bottom: 10px;
            font-size: 35px;
        }

        /* FOOTER */
        .app-footer {
            border-top: 1px solid #e9edf3;
            background: #fff;
            color: #94a3b8;
            font-size: 11px;
        }

        @media(max-width: 575px) {
            .app-content {
                padding: 15px;
            }

            .app-content-header {
                padding: 15px 15px 0;
            }

            .page-title {
                font-size: 17px;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

    <div class="app-wrapper">

        {{-- =========================================
         HEADER
    ========================================== --}}
        <nav class="app-header navbar navbar-expand bg-body">

            <div class="container-fluid">

                <ul class="navbar-nav align-items-center">

                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"
                            aria-label="Toggle sidebar">

                            <i class="bi bi-list fs-4"></i>

                        </a>
                    </li>

                    <li class="nav-item d-none d-sm-block ms-2">

                        <div>
                            <div class="header-title">
                                @yield('page-title', 'Dashboard')
                            </div>

                            <div class="header-subtitle">
                                Sistem Informasi Monitoring Sekolah
                            </div>
                        </div>

                    </li>

                </ul>

                <ul class="navbar-nav ms-auto align-items-center">

                    <li class="nav-item d-none d-sm-block text-end me-3">

                        <div class="fw-bold" style="font-size:11px">
                            {{ auth()->user()->name ?? 'Kepala Sekolah' }}
                        </div>

                        <div class="text-secondary" style="font-size:10px">
                            {{ now()->translatedFormat('l, d F Y') }}
                        </div>

                    </li>

                    <li class="nav-item">

                        <div class="user-avatar">
                            <i class="bi bi-person-fill"></i>
                        </div>

                    </li>

                </ul>

            </div>

        </nav>

        {{-- =========================================
         SIDEBAR
    ========================================== --}}
        <aside class="app-sidebar shadow" data-bs-theme="dark">

            {{-- BRAND --}}
            <div class="sidebar-brand">

                <a href="{{ route('kepsek.dashboard') }}" class="brand-link">

                    <div class="brand-icon">
                        <img src="{{ asset('storage/images/logo.png') }}" alt="Logo SIAFI" class="brand-image"
                            width="600px">
                    </div>

                    <div>
                        SIAFI

                        <span class="brand-subtitle">
                            Sistem Absensi FaceID
                        </span>
                    </div>

                </a>

            </div>

            {{-- SIDEBAR MENU --}}
            <div class="sidebar-wrapper">

                <nav class="mt-2" aria-label="Menu navigasi utama">

                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu"
                        data-accordion="false">

                        {{-- MENU UTAMA --}}
                        <li class="nav-header">
                            MENU UTAMA
                        </li>

                        <li class="nav-item">

                            <a href="{{ route('kepsek.dashboard') }}"
                                class="nav-link {{ request()->routeIs('kepsek.dashboard') ? 'active' : '' }}">

                                <i class="nav-icon bi bi-grid-1x2"></i>

                                <p>Dashboard</p>

                            </a>

                        </li>

                        {{-- MONITORING --}}
                        <li class="nav-header">
                            MONITORING
                        </li>

                        <li class="nav-item">

                            <a href="{{ route('kepsek.guru') }}"
                                class="nav-link {{ request()->routeIs('kepsek.guru') ? 'active' : '' }}">

                                <i class="nav-icon bi bi-people"></i>

                                <p>Data Guru</p>

                            </a>

                        </li>

                        <li class="nav-item">

                            <a href="{{ route('kepsek.absensiGuru') }}"
                                class="nav-link {{ request()->routeIs('kepsek.absensiGuru') ? 'active' : '' }}">

                                <i class="nav-icon bi bi-calendar-check"></i>

                                <p>Absensi Guru</p>

                            </a>

                        </li>

                        <li class="nav-item">

                            <a href="{{ route('kepsek.cuti') }}"
                                class="nav-link {{ request()->routeIs('kepsek.cuti') ? 'active' : '' }}">

                                <i class="nav-icon bi bi-calendar2-week"></i>

                                <p>Izin dan Cuti</p>

                            </a>

                        </li>

                        <li class="nav-item">

                            <a href="{{ route('kepsek.absensiSiswa') }}"
                                class="nav-link {{ request()->routeIs('kepsek.absensiSiswa') ? 'active' : '' }}">

                                <i class="nav-icon bi bi-person-check"></i>

                                <p>Absensi Siswa</p>

                            </a>

                        </li>

                        {{-- AKTIVITAS --}}
                        <li class="nav-header">
                            AKTIVITAS
                        </li>

                        <li class="nav-item">

                            <a href="{{ route('kepsek.aktivitasGuru') }}"
                                class="nav-link {{ request()->routeIs('kepsek.aktivitasGuru') ? 'active' : '' }}">

                                <i class="nav-icon bi bi-activity"></i>

                                <p>Log Aktivitas Guru</p>

                            </a>

                        </li>

                    </ul>

                </nav>

            </div>
            {{-- LOGOUT --}}
            <div class="logout-form">

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="logout-btn"
                        onclick="return confirm('Apakah Anda yakin ingin keluar dari sistem?')">

                        <i class="bi bi-box-arrow-right"></i>

                        <span>Logout</span>

                    </button>

                </form>

            </div>
            {{-- USER PANEL --}}
            <div class="user-panel-custom">

                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'K', 0, 1)) }}
                </div>

                <div class="overflow-hidden">

                    <div class="user-name text-truncate">
                        {{ auth()->user()->name ?? 'Kepala Sekolah' }}
                    </div>

                    <div class="user-role">
                        Kepala Sekolah
                    </div>

                </div>

            </div>

        </aside>

        {{-- =========================================
         MAIN CONTENT
    ========================================== --}}
        <main class="app-main">

            {{-- PAGE HEADER --}}
            <div class="app-content-header">

                <div class="container-fluid">

                    <div class="row align-items-center">

                        <div class="col-sm-7">



                        </div>

                        <div class="col-sm-5">

                            <ol class="breadcrumb float-sm-end mb-0">

                                <li class="breadcrumb-item">

                                    <a href="{{ route('kepsek.dashboard') }}">
                                        Home
                                    </a>

                                </li>

                                <li class="breadcrumb-item active">
                                    @yield('page-title', 'Dashboard')
                                </li>

                            </ol>

                        </div>

                    </div>

                </div>

            </div>

            {{-- CONTENT --}}
            <div class="app-content">

                <div class="container">

                    @yield('content')

                </div>

            </div>

        </main>

        {{-- =========================================
         FOOTER
    ========================================== --}}
        <footer class="app-footer">

            <div class="float-end d-none d-sm-inline">
                Siafi
            </div>

            <strong>
                © {{ date('Y') }} Sistem Absensi FaceID.
            </strong>

            All rights reserved.

        </footer>

    </div>

    {{-- =========================================
     JAVASCRIPT
========================================== --}}

    {{-- Bootstrap lokal: pastikan versi 5.3.x --}}
    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    {{-- AdminLTE 4 --}}
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@4.10.5/dist/js/adminlte.min.js"></script>

    @stack('scripts')

</body>

</html>
