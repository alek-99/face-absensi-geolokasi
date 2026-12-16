<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard Admin') | SIAFI</title>

<!-- Font Awesome 6 -->
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="icon" href="{{ asset('storage/images/logo.png') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/styles/overlayscrollbars.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.10.5/dist/css/adminlte.min.css">

    @stack('styles')
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
       
{{-- ================= NAVBAR ================= --}}
<nav class="app-header navbar navbar-expand bg-body border-bottom shadow-sm">
    <div class="container-fluid">

        {{-- Toggle Sidebar --}}
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"
                    aria-label="Toggle Sidebar">
                    <i class="bi bi-list fs-4"></i>
                </a>
            </li>
        </ul>

        {{-- Header Information --}}
        <div class="d-flex flex-column ms-2 me-auto">
            <span class="fw-bold text-dark small">ADMIN DASHBOARD</span>
            <span class="text-secondary small d-none d-md-block">
                Sistem Absensi Face-ID dan Geolokasi SMK Maulana Hasanudin
            </span>
        </div>

        {{-- Right Navbar --}}
        <ul class="navbar-nav align-items-center">

            {{-- Notification --}}
            <li class="nav-item">
                <a href="{{ route('admin.notifikasi.halaman') }}"
                    class="nav-link position-relative px-3"
                    title="Notifikasi">
                    <i class="bi bi-bell fs-5"></i>

                    <span id="admin-notifikasi-badge"
                        class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none">
                        0
                    </span>
                </a>
            </li>

            {{-- User Dropdown --}}
            <li class="nav-item dropdown">
                <a class="nav-link d-flex align-items-center gap-2"
                    href="#"
                    role="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">

                    <div class="d-none d-sm-block text-end">
                        <span class="d-block fw-semibold text-dark small">
                            {{ Auth::user()->name ?? 'Admin' }}
                        </span>
                        <span class="d-block text-secondary small">
                            <i class="bi bi-circle-fill text-success me-1"
                                style="font-size: 7px;"></i>
                            Tersedia
                        </span>
                    </div>

                    <span class="d-flex align-items-center justify-content-center rounded-circle bg-success text-white fw-bold"
                        style="width: 38px; height: 38px;">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 2)) }}
                    </span>

                    <i class="bi bi-chevron-down small"></i>
                </a>

                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">

                    <li class="px-3 py-2">
                        <div class="fw-semibold small text-dark">
                            {{ Auth::user()->name ?? 'Admin' }}
                        </div>
                        <div class="text-secondary small">
                            {{ Auth::user()->role ?? 'Administrator' }}
                        </div>
                    </li>

                    <li><hr class="dropdown-divider"></li>

                    <li>
                        <a class="dropdown-item py-2"
                            href="{{ route('admin.sekolah.index') }}">
                            <i class="bi bi-building me-2"></i>
                            Profil Sekolah
                        </a>
                    </li>

                    <li><hr class="dropdown-divider"></li>

                    <li>
                        <button type="button"
                            class="dropdown-item text-danger py-2"
                            onclick="document.getElementById('logout-form').requestSubmit()">
                            <i class="bi bi-box-arrow-right me-2"></i>
                            Keluar
                        </button>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>


{{-- ================= SIDEBAR ================= --}}
<aside class="app-sidebar bg-dark shadow"
    data-bs-theme="dark">

    {{-- Brand --}}
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}"
            class="brand-link d-flex align-items-center">

            <img src="{{ asset('storage/images/logo.png') }}"
                alt="Logo SIAFI"
                class="brand-image rounded shadow-sm"
                style="width: 36px; height: 36px; object-fit: cover;">

            <span class="brand-text fw-semibold ms-1">
                SIAFI
            </span>
        </a>
    </div>

    {{-- Sidebar Content --}}
    <div class="sidebar-wrapper">

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column"
                data-lte-toggle="treeview"
                role="menu"
                data-accordion="false">

                {{-- MENU UTAMA --}}
                <li class="nav-header">MENU UTAMA</li>

                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}"
                        class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer2"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.absensi.index') }}"
                        class="nav-link {{ request()->routeIs('admin.absensi.index*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-calendar-check"></i>
                        <p>Data Absensi</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.absensi.pengajuan') }}"
                        class="nav-link {{ request()->routeIs('admin.absensi.pengajuan*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-envelope-paper"></i>
                        <p>Pengajuan Absensi</p>
                    </a>
                </li>


                {{-- DATA MASTER --}}
                <li class="nav-header">DATA MASTER</li>

                <li class="nav-item">
                    <a href="{{ route('admin.guru.index') }}"
                        class="nav-link {{ request()->routeIs('admin.guru.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-person-video3"></i>
                        <p>Data Guru</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.kelas.index') }}"
                        class="nav-link {{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-building"></i>
                        <p>Data Kelas</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.siswa.index') }}"
                        class="nav-link {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-mortarboard"></i>
                        <p>Data Siswa</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.mapel.index') }}"
                        class="nav-link {{ request()->routeIs('admin.mapel.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-book"></i>
                        <p>Mata Pelajaran</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.jadwal.index') }}"
                        class="nav-link {{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-calendar3"></i>
                        <p>Jadwal Pelajaran</p>
                    </a>
                </li>


                {{-- PENGELOLAAN --}}
                <li class="nav-header">PENGELOLAAN</li>

                <li class="nav-item">
                    <a href="{{ route('admin.sekolah.index') }}"
                        class="nav-link {{ request()->routeIs('admin.sekolah.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-building-gear"></i>
                        <p>Profil Sekolah</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.pengaturan.index') }}"
                        class="nav-link {{ request()->routeIs('admin.pengaturan.*', 'admin.report-setting.*', 'admin.report-template.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-sliders"></i>
                        <p>Pengaturan Sistem</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.notifikasi.halaman') }}"
                        class="nav-link {{ request()->routeIs('admin.notifikasi.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-bell"></i>
                        <p>Notifikasi</p>
                    </a>
                </li>

            </ul>
        </nav>
    </div>

    {{-- Sidebar Footer --}}
    <div class="sidebar-footer border-top border-secondary p-3">

        <div class="d-flex align-items-center gap-2">

            <span class="d-flex align-items-center justify-content-center rounded-circle bg-success text-white fw-bold"
                style="width: 36px; height: 36px; flex-shrink: 0;">
                {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 2)) }}
            </span>

            <div class="flex-grow-1 overflow-hidden">
                <p class="text-white text-truncate fw-semibold small mb-0">
                    {{ Auth::user()->name ?? 'Admin' }}
                </p>

                <p class="text-white-50 text-truncate small mb-0">
                    {{ Auth::user()->role ?? 'Administrator' }}
                </p>
            </div>

            <button type="button"
                onclick="document.getElementById('logout-form').requestSubmit()"
                class="btn btn-sm btn-outline-light"
                title="Keluar">
                <i class="bi bi-box-arrow-right"></i>
            </button>
        </div>
    </div>
</aside>


        <main class="app-main">
            <div class="app-content">
                <div class="container-fluid py-4">
                    @yield('content')
                </div>
            </div>
        </main>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/browser/overlayscrollbars.browser.es6.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@4.10.5/dist/js/adminlte.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof OverlayScrollbarsGlobal !== 'undefined') {
                const sidebar = document.querySelector('.sidebar-wrapper');
                if (sidebar) {
                    OverlayScrollbarsGlobal.OverlayScrollbars(sidebar, {
                        scrollbars: { theme: 'os-theme-light', autoHide: 'leave', clickScroll: true }
                    });
                }
            }

            const badge = document.getElementById('admin-notifikasi-badge');
            const notificationUrl = @json(route('admin.notifikasi.unread-count'));

            async function refreshNotifications() {
                if (!badge) return;

                try {
                    const response = await fetch(notificationUrl, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                        credentials: 'same-origin'
                    });

                    if (!response.ok) return;

                    const data = await response.json();
                    const count = Number(data.unread_count || 0);
                    badge.textContent = count > 99 ? '99+' : count;
                    badge.classList.toggle('d-none', count < 1);
                } catch (error) {
                    console.error('Gagal mengambil notifikasi:', error);
                }
            }

            refreshNotifications();
            window.setInterval(refreshNotifications, 30000);
        });
    </script>

    @stack('scripts')
</body>

</html>
