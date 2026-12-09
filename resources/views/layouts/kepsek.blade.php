
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard Kepsek') - Sistem Monitoring Sekolah</title>

    {{-- Bootstrap lokal --}}
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">

    {{-- AdminLTE 4 --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.10.5/dist/css/adminlte.min.css">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

    {{-- Google Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --lte-sidebar-width: 260px;
            --lte-primary: #2563eb;
        }

        body {
            font-family: 'Inter', sans-serif;
            font-size: 13px;
        }

        .app-sidebar {
            background-color: #1e293b !important;
        }

        .sidebar-brand {
            height: 65px;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .sidebar-brand .brand-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #fff;
            text-decoration: none;
            padding: 12px 16px;
            font-size: 15px;
            font-weight: 800;
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            background: #2563eb;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #fff;
        }

        .brand-subtitle {
            display: block;
            color: #94a3b8;
            font-size: 10px;
            font-weight: 400;
            margin-top: 3px;
        }

        .sidebar-wrapper {
            padding-top: 12px;
        }

        .sidebar-menu .nav-header {
            color: #94a3b8;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 15px 16px 8px;
        }

        .sidebar-menu .nav-link {
            color: #cbd5e1;
            margin: 3px 10px;
            padding: 11px 13px;
            border-radius: 6px;
            font-size: 12px;
            transition: .2s;
        }

        .sidebar-menu .nav-link i {
            font-size: 17px;
            margin-right: 8px;
        }

        .sidebar-menu .nav-link:hover {
            background: rgba(255,255,255,.08);
            color: #fff;
        }

        .sidebar-menu .nav-link.active {
            background: #2563eb;
            color: #fff;
            font-weight: 600;
            box-shadow: 0 3px 8px rgba(37,99,235,.25);
        }

        .app-header {
            border-bottom: 1px solid #e9edf3;
        }

        .app-header .nav-link {
            color: #475569;
        }

        .page-title {
            font-size: 20px;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }

        .page-description {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 4px;
        }

        .content-wrapper {
            background: #f4f6f9;
        }

        .app-content {
            padding: 20px 24px;
        }

        .content-header {
            padding: 18px 24px 0;
        }

        .app-content-header {
            padding: 18px 24px 0;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #dbeafe;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 14px;
        }

        .user-panel-custom {
            padding: 15px;
            margin: 10px;
            border-top: 1px solid rgba(255,255,255,.1);
            display: flex;
            align-items: center;
            gap: 10px;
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

        .app-footer {
            font-size: 11px;
            color: #94a3b8;
            background: #fff;
            border-top: 1px solid #e9edf3;
        }

        /* Tampilan konten */
        .card {
            border: 1px solid #e9edf3;
            box-shadow: 0 1px 4px rgba(0,0,0,.04);
            border-radius: 8px;
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid #edf0f5;
            padding: 15px 18px;
        }

        .card-body {
            padding: 18px;
        }

        .table {
            font-size: 12px;
            vertical-align: middle;
        }

        .table thead th {
            background: #f8fafc;
            color: #64748b;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .5px;
            font-weight: 700;
            padding: 13px;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 13px;
        }

        .form-control,
        .form-select {
            font-size: 12px;
            border-color: #e2e8f0;
            border-radius: 6px;
            padding: 9px 12px;
        }

        .btn {
            font-size: 12px;
            border-radius: 6px;
            font-weight: 600;
        }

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

        .loading-state,
        .empty-state {
            padding: 45px 15px;
            text-align: center;
            color: #94a3b8;
        }

        .empty-state i {
            font-size: 35px;
            display: block;
            margin-bottom: 10px;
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

    {{-- ==========================================
         HEADER / NAVBAR
    =========================================== --}}
    <nav class="app-header navbar navbar-expand bg-body">

        <div class="container-fluid">

            <ul class="navbar-nav align-items-center">

                <li class="nav-item">
                    <a class="nav-link"
                       data-lte-toggle="sidebar"
                       href="#"
                       role="button">
                        <i class="bi bi-list fs-4"></i>
                    </a>
                </li>

                <li class="nav-item d-none d-sm-block ms-2">
                    <div>
                        <div class="fw-bold" style="font-size:13px">
                            @yield('page-title', 'Dashboard')
                        </div>

                        <div class="text-secondary" style="font-size:10px">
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


    {{-- ==========================================
         SIDEBAR
    =========================================== --}}
    <aside class="app-sidebar shadow" data-bs-theme="dark">

        {{-- BRAND --}}
        <div class="sidebar-brand">

            <a href="{{ route('kepsek.dashboard') }}" class="brand-link">

                <div class="brand-icon">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>

                <div>
                    SIM SEKOLAH
                    <span class="brand-subtitle">
                        Monitoring Kepala Sekolah
                    </span>
                </div>

            </a>

        </div>


        {{-- SIDEBAR MENU --}}
        <div class="sidebar-wrapper">

            <nav class="mt-2">

                <ul class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview"
                    role="menu"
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


        {{-- USER SIDEBAR FOOTER --}}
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


    {{-- ==========================================
         MAIN CONTENT
    =========================================== --}}
    <main class="app-main">

        {{-- PAGE HEADER --}}
        <div class="app-content-header">

            <div class="container-fluid">

                <div class="row align-items-center">

                    <div class="col-sm-7">

                        <h3 class="page-title">
                            @yield('page-title', 'Dashboard')
                        </h3>

                        <div class="page-description">
                            @yield('page-description', 'Selamat datang di Sistem Monitoring Sekolah')
                        </div>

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


        {{-- PAGE CONTENT --}}
        <div class="app-content">

            <div class="container-fluid">

                @yield('content')

            </div>

        </div>

    </main>


    {{-- ==========================================
         FOOTER
    =========================================== --}}
    <footer class="app-footer">

        <div class="float-end d-none d-sm-inline">
            Sistem Monitoring Kepala Sekolah
        </div>

        <strong>
            © {{ date('Y') }} Sistem Informasi Sekolah.
        </strong>

        All rights reserved.

    </footer>

</div>


{{-- ==========================================
     JAVASCRIPT
=========================================== --}}

{{-- Bootstrap lokal --}}
<script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>

{{-- AdminLTE 4 --}}
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.10.5/dist/js/adminlte.min.js"></script>

@stack('scripts')

</body>
</html>
