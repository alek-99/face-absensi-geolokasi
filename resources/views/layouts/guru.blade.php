<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="vapid-public-key" content="{{ config('services.webpush.public_key') }}">

    <title>@yield('title', 'SMART FACE ABSENSI SMK') | SIAFI</title>

    {{-- AdminLTE 4 --}}
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/admin-lte@4.10.5/dist/css/adminlte.min.css">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Font Awesome 6 (dipakai halaman absensi: fa-solid / fa-regular) --}}
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    {{-- Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="icon" href="{{ asset('storage/images/logo.png') }}">

    @vite(['resources/js/app.js', 'resources/js/push-notification.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px;
            background-color: #ecf0f5;
        }

        /* =================================
           SIDEBAR
        ================================= */

        .app-sidebar {
            background-color: #222d32 !important;
            border-right: 1px solid #1a2226;
        }

        .sidebar-brand {
            background-color: #3c8dbc !important;
            color: #fff !important;
            height: 55px;
            font-size: 18px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .sidebar-brand img {
            max-height: 32px;
            background: white;
            padding: 3px;
            border-radius: 5px;
        }

        /* Profil Guru */

        .user-panel {
            display: flex;
            align-items: center;
            padding: 15px 12px;
            border-bottom: 1px solid #374850;
            gap: 10px;
        }

        .user-panel img {
            width: 38px;
            height: 38px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #ddd;
        }

        .user-panel .user-name {
            color: #fff;
            font-weight: 600;
            font-size: 11px;
        }

        .user-panel .user-status {
            color: #a5b1b8;
            font-size: 10px;
        }

        .user-panel .online-dot {
            display: inline-block;
            width: 7px;
            height: 7px;
            background: #00a65a;
            border-radius: 50%;
            margin-right: 4px;
        }

        /* Search */

        .sidebar-search {
            padding: 10px;
        }

        .sidebar-search input {
            background: #374850;
            color: #fff;
            border: 1px solid #455a64;
            border-radius: 3px;
            font-size: 11px;
            padding: 9px 10px;
        }

        .sidebar-search input::placeholder {
            color: #aab7bd;
        }

        .sidebar-search input:focus {
            background: #374850;
            color: #fff;
            border-color: #3c8dbc;
            box-shadow: none;
        }

        /* Menu */

        .sidebar-heading {
            color: #8aa4af;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 12px 15px 7px;
            text-transform: uppercase;
        }

        .sidebar-menu .nav-link {
            color: #b8c7ce !important;
            font-size: 11px;
            font-weight: 600;
            padding: 10px 13px;
            margin: 1px 0;
            border-radius: 0 !important;
            transition: .2s;
        }

        .sidebar-menu .nav-link i {
            font-size: 13px;
            width: 20px;
            text-align: center;
            margin-right: 5px;
        }

        .sidebar-menu .nav-link:hover {
            background-color: #1e282c !important;
            color: #fff !important;
        }

        .sidebar-menu .nav-link.active {
            background-color: #1e282c !important;
            color: #fff !important;
            border-left: 3px solid #3c8dbc;
        }

        .sidebar-menu .nav-link .right {
            float: right;
            margin-top: 2px;
        }

        .sidebar-labels {
            border-top: 1px solid #374850;
            margin-top: 10px;
            padding-top: 5px;
        }

        .label-item {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #b8c7ce;
            font-size: 11px;
            padding: 9px 15px;
        }

        .label-circle {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        /* =================================
           HEADER
        ================================= */

        .app-header {
            background: #fff !important;
            border-bottom: 1px solid #d2d6de;
            box-shadow: none !important;
        }

        .app-header .nav-link {
            color: #555 !important;
        }

        .app-header .nav-link:hover {
            color: #3c8dbc !important;
        }

        .page-title {
            font-size: 14px;
            font-weight: 700;
            color: #444;
            margin: 0;
            text-transform: uppercase;
        }

        /* =================================
           CONTENT
           PENTING: jangan beri z-index pada .app-main / .app-content.
           z-index membuat stacking context sehingga modal di dalam konten
           tertutup backdrop Bootstrap (z-index 1050 di <body>).
        ================================= */

        .app-main {
            background-color: #ecf0f5;
            position: relative;
            min-height: calc(100vh - 55px);
        }

        .app-content {
            position: relative;
        }

        .watermark {
            position: fixed;
            top: 50%;
            left: 58%;
            transform: translate(-50%, -50%);
            width: 420px;
            max-width: 60%;
            opacity: .035;
            filter: grayscale(100%);
            pointer-events: none;
            z-index: 0;
        }

        /* Notification */

        .notification-badge {
            position: absolute;
            top: 3px;
            right: 2px;
            background: #dd4b39;
            color: white;
            font-size: 9px;
            font-weight: 700;
            border-radius: 10px;
            min-width: 16px;
            height: 16px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Badge */

        .badge-menu {
            font-size: 9px;
            padding: 3px 6px;
        }

        /* Mobile */

        @media (max-width: 767.98px) {
            .watermark {
                left: 50%;
                width: 280px;
            }

            .app-content {
                padding: 15px !important;
            }

            .page-title {
                font-size: 11px;
            }
        }
    </style>

    {{-- CSS tambahan dari halaman: @push('styles') <style>...</style> atau <link ...> @endpush --}}
    @stack('styles')
</head>

<body class="layout-fixed sidebar-expand-lg">

<div class="app-wrapper">

    {{-- =====================================
         HEADER
    ====================================== --}}

    <nav class="app-header navbar navbar-expand bg-body">

        <div class="container-fluid">

            {{-- Toggle Sidebar --}}
            <ul class="navbar-nav">

                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                        <i class="bi bi-list fs-4"></i>
                    </a>
                </li>

                <li class="nav-item d-flex align-items-center ms-2">
                    <h5 class="page-title">
                        @yield('page_title', 'Dashboard')
                    </h5>
                </li>

            </ul>

            {{-- Header Right --}}
            <ul class="navbar-nav ms-auto align-items-center">

                {{-- Bantuan --}}
                <li class="nav-item">
                    <a href="{{ route('panduan') }}" class="nav-link" title="Bantuan">
                        <i class="bi bi-question-circle fs-5"></i>
                    </a>
                </li>

                <li class="nav-item d-flex align-items-center">
                    <button type="button" id="enable-push" class="btn btn-outline-primary btn-sm">
                        Aktifkan Push
                    </button>
                    <span id="push-status" class="small text-muted ms-2" aria-live="polite"></span>
                </li>

                {{-- Notifikasi --}}
                @php
                    $unreadCount = \App\Models\NotifikasiGuru::where(
                        'guru_id',
                        Auth::user()->guru?->id
                    )->whereNull('read_at')->count();
                @endphp

                <li class="nav-item">
                    <a href="{{ route('guru.notifikasi.index') }}"
                        class="nav-link position-relative"
                        title="Notifikasi">

                        <i class="bi bi-bell fs-5"></i>

                        @if($unreadCount > 0)
                            <span class="notification-badge">
                                {{ $unreadCount }}
                            </span>
                        @endif

                    </a>
                </li>

                <li class="nav-item d-none d-sm-block">
                    <span class="text-muted mx-2">|</span>
                </li>

                {{-- Nama User --}}
                <li class="nav-item d-flex align-items-center gap-2">

                    <span class="d-none d-sm-inline text-dark fw-semibold"
                        style="font-size: 11px">
                        {{ Auth::user()->name }}
                    </span>

                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
                        style="width:32px;height:32px;font-weight:700;font-size:12px">

                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}

                    </div>

                </li>

            </ul>

        </div>

    </nav>


    {{-- =====================================
         SIDEBAR
    ====================================== --}}

    <aside class="app-sidebar shadow" data-bs-theme="dark">

        {{-- Brand --}}
        <div class="sidebar-brand">

            <a href="{{ route('guru.dashboard') }}"
                class="brand-link d-flex align-items-center justify-content-center gap-2">

                <img src="{{ asset('storage/images/logo.png') }}"
                    alt="Logo SIAFI">

                <span class="brand-text fw-bold">
                    SIAFI
                </span>

            </a>

        </div>


        <div class="sidebar-wrapper">

            {{-- User Panel --}}
            <div class="user-panel">

                <div>
                    <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white fw-bold"
                        style="width:38px;height:38px;border:2px solid #ddd">

                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}

                    </div>
                </div>

                <div class="overflow-hidden">

                    <div class="user-name text-truncate">
                        {{ Auth::user()->name }}
                    </div>

                    <div class="user-status">
                        <span class="online-dot"></span>
                        Online
                    </div>

                </div>

            </div>


            {{-- Search Menu --}}
            <div class="sidebar-search">

                <input type="text"
                    id="sidebarSearch"
                    class="form-control"
                    placeholder="Search...">

            </div>


            {{-- Navigation --}}
            <nav class="mt-1">

                <div class="sidebar-heading">
                    Main Navigation
                </div>

                <ul class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview"
                    role="menu"
                    data-accordion="false">

                    {{-- Dashboard --}}
                    <li class="nav-item">

                        <a href="{{ route('guru.dashboard') }}"
                            class="nav-link {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-speedometer2"></i>

                            <p>Dashboard</p>

                        </a>

                    </li>


                    {{-- Akun --}}
                    <li class="nav-item">

                        <a href="{{ route('profile.edit') }}"
                            class="nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-person-gear"></i>

                            <p>Akun</p>

                        </a>

                    </li>


                    {{-- Absensi --}}
                    <li class="nav-item">

                        <a href="{{ route('guru.absensi.index') }}"
                            class="nav-link {{ request()->routeIs('guru.absensi.index') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-camera"></i>

                            <p>Absensi</p>

                        </a>

                    </li>


                    {{-- Riwayat Absensi --}}
                    <li class="nav-item">

                        <a href="{{ route('guru.absensi.riwayat') }}"
                            class="nav-link {{ request()->routeIs('guru.absensi.riwayat') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-clock-history"></i>

                            <p>Rekap Absensi</p>

                        </a>

                    </li>


                    {{-- Absensi Siswa --}}
                    <li class="nav-item">

                        <a href="{{ route('guru.absen-siswa.index') }}"
                            class="nav-link {{ request()->routeIs('guru.absen-siswa.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-calendar-check"></i>

                            <p>Absensi Siswa</p>

                        </a>

                    </li>


                    {{-- Rekap Absensi Siswa --}}
                    <li class="nav-item">

                        <a href="{{ route('guru.rekap-absen.index') }}"
                            class="nav-link {{ request()->routeIs('guru.rekap-absen.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-journal-check"></i>

                            <p>Rekap Absensi Siswa</p>

                        </a>

                    </li>


                    {{-- Jadwal --}}
                    <li class="nav-item">

                        <a href="{{ route('guru.jadwal.index') }}"
                            class="nav-link {{ request()->routeIs('guru.jadwal.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-calendar-week"></i>

                            <p>Jadwal Mengajar</p>

                        </a>

                    </li>


                    {{-- Face ID --}}
                    <li class="nav-item">

                        <a href="{{ route('guru.wajah.halaman') }}"
                            class="nav-link {{ request()->routeIs('guru.wajah.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-person-bounding-box"></i>

                            <p>Face ID</p>

                        </a>

                    </li>


                    {{-- Notifikasi --}}
                    <li class="nav-item">

                        <a href="{{ route('guru.notifikasi.index') }}"
                            class="nav-link {{ request()->routeIs('guru.notifikasi.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-bell"></i>

                            <p>
                                Notifikasi

                                @if($unreadCount > 0)
                                    <span class="badge bg-danger badge-menu ms-2">
                                        {{ $unreadCount }}
                                    </span>
                                @endif
                            </p>

                        </a>

                    </li>


                    {{-- Logout --}}
                    <li class="nav-header sidebar-heading">
                        ACCOUNT
                    </li>

                    <li class="nav-item">

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            <button type="submit"
                                class="nav-link w-100 text-start border-0 bg-transparent">

                                <i class="nav-icon bi bi-box-arrow-right text-danger"></i>

                                <p class="text-danger">
                                    Keluar Aplikasi
                                </p>

                            </button>

                        </form>

                    </li>

                </ul>


                {{-- Labels --}}
                <div class="sidebar-labels">

                    <div class="sidebar-heading">
                        Labels
                    </div>

                    <div class="label-item">
                        <span class="label-circle bg-danger"></span>
                        Important
                    </div>

                    <div class="label-item">
                        <span class="label-circle bg-warning"></span>
                        Warning
                    </div>

                    <div class="label-item">
                        <span class="label-circle bg-info"></span>
                        Information
                    </div>

                </div>

            </nav>

        </div>

    </aside>


    {{-- =====================================
         MAIN CONTENT
    ====================================== --}}

    <main class="app-main">

        {{-- Watermark --}}
        <img src="{{ asset('storage/images/logo.png') }}"
            alt="Watermark"
            class="watermark">

        <div class="app-content">

            <div class="container-fluid">

                @yield('content')

            </div>

        </div>

    </main>


    {{-- FOOTER --}}
    <footer class="app-footer bg-white">

        <div class="float-end d-none d-sm-inline">
            <b>SIAFI</b> - Sistem Absensi Face-ID
        </div>

        <strong>
            Copyright &copy; {{ date('Y') }} SIAFI.
        </strong>

        All rights reserved.

    </footer>

</div>{{-- /.app-wrapper --}}


{{-- =====================================
     OVERLAY GLOBAL (di luar .app-wrapper)
     Cara pakai di halaman mana pun:

         @push('modals')
             <div class="modal fade" id="modal-contoh" tabindex="-1"> ... </div>
         @endpush

     Modal yang ditulis langsung di dalam @section('content') juga aman,
     karena dipindahkan otomatis ke <body> oleh script di bawah.
====================================== --}}

@stack('modals')


{{-- Pindahkan modal / offcanvas / toast-container dari dalam konten ke <body>
     SEBELUM script lain berjalan, supaya tidak terkurung stacking context
     (.app-wrapper, .app-main, dsb.) dan selalu berada di atas backdrop. --}}
<script>
    (function () {
        document
            .querySelectorAll('.app-wrapper .modal, .app-wrapper .offcanvas, .app-wrapper .toast-container')
            .forEach(function (el) { document.body.appendChild(el); });
    })();
</script>


{{-- =====================================
     JAVASCRIPT
     Urutan: Bootstrap (sekali saja) -> AdminLTE -> script halaman
====================================== --}}

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.10.5/dist/js/adminlte.min.js"></script>


{{-- =====================================
     SEARCH SIDEBAR
====================================== --}}

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const searchInput = document.getElementById('sidebarSearch');

        if (searchInput) {

            searchInput.addEventListener('input', function () {

                const keyword = this.value.toLowerCase();

                document.querySelectorAll('.sidebar-menu > .nav-item').forEach(item => {

                    const text = item.innerText.toLowerCase();

                    item.style.display = text.includes(keyword) ? '' : 'none';

                });

            });

        }

    });
</script>


{{-- =====================================
     FIREBASE CLOUD MESSAGING (FCM)
     Registrasi ditangani oleh resources/js/push-notification.js.
     Jangan membuat PushSubscription secara manual di layout ini.
====================================== --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const button = document.getElementById('enable-push');
        const status = document.getElementById('push-status');

        if (!button) return;

        const setStatus = function (message) {
            if (status) status.textContent = message;
        };

        if (!('serviceWorker' in navigator) || !('Notification' in window)) {
            button.disabled = true;
            setStatus('Browser ini belum mendukung notifikasi.');
            return;
        }

        // Fungsi ini diekspos oleh resources/js/push-notification.js.
        if (typeof window.registerGuruPush !== 'function') {
            button.disabled = true;
            setStatus('Modul notifikasi belum termuat. Muat ulang halaman.');
            console.error(
                '[SIAFI PUSH] window.registerGuruPush tidak ditemukan. ' +
                'Pastikan push-notification.js mengekspos fungsi tersebut.'
            );
            return;
        }

        button.addEventListener('click', async function () {
            const originalText = button.textContent;
            button.disabled = true;
            button.textContent = 'Mengaktifkan...';
            setStatus('Meminta izin dan mendaftarkan perangkat...');

            try {
                console.info('[SIAFI PUSH] Tombol aktivasi ditekan.');

                const result = await window.registerGuruPush();

                button.textContent = 'Push Aktif';
                setStatus('Notifikasi berhasil diaktifkan pada perangkat ini.');
                console.info('[SIAFI PUSH] Registrasi selesai.', result || {});
            } catch (error) {
                console.error('[SIAFI PUSH] Gagal mengaktifkan notifikasi:', error);
                button.disabled = false;
                button.textContent = originalText || 'Aktifkan Push';
                setStatus(error?.message || 'Gagal mengaktifkan notifikasi push.');
            }
        });

        if (Notification.permission === 'denied') {
            setStatus('Izin notifikasi diblokir. Ubah izin melalui pengaturan browser.');
        } else if (Notification.permission === 'granted') {
            setStatus('Izin notifikasi sudah diberikan. Tekan tombol untuk sinkronisasi perangkat.');
        }
    });
</script>

@stack('scripts')

</body>
</html>