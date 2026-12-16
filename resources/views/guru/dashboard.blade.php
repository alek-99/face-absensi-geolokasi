
@extends('layouts.guru')

@section('title', 'Dashboard Guru')
@section('page_title', 'Dashboard Guru')

@section('content')

@php
    $totalKehadiran = $totalHadir + $totalIzin + $totalAlpha;

    $persenHadir = $totalKehadiran > 0
        ? round(($totalHadir / $totalKehadiran) * 100)
        : 0;

    $persenIzin = $totalKehadiran > 0
        ? round(($totalIzin / $totalKehadiran) * 100)
        : 0;

    $persenAlpha = $totalKehadiran > 0
        ? round(($totalAlpha / $totalKehadiran) * 100)
        : 0;
@endphp

{{-- PAGE HEADER --}}
<div class="row mb-3">
    <div class="col-sm-6">
        <h3 class="mb-0 fw-semibold">Dashboard</h3>
        <small class="text-muted">Control Panel Guru</small>
    </div>

    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end mb-0">
            <li class="breadcrumb-item">
                <a href="{{ route('guru.dashboard') }}">Home</a>
            </li>
            <li class="breadcrumb-item active">Dashboard</li>
        </ol>
    </div>
</div>


{{-- =========================================
     4 KOTAK STATISTIK ADMINLTE
========================================= --}}

<div class="row">

    {{-- HADIR --}}
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-info shadow-sm">

            <div class="inner">
                <h3>{{ $totalHadir }}</h3>
                <p>Total Kehadiran</p>
            </div>

            <div class="small-box-icon">
                <i class="bi bi-person-check"></i>
            </div>

            <a href="{{ route('guru.absensi.riwayat') }}"
                class="small-box-footer link-light link-underline-opacity-0">
                Lihat detail
                <i class="bi bi-arrow-right-circle ms-1"></i>
            </a>

        </div>
    </div>


    {{-- IZIN --}}
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-success shadow-sm">

            <div class="inner">
                <h3>{{ $totalIzin }}</h3>
                <p>Izin / Sakit</p>
            </div>

            <div class="small-box-icon">
                <i class="bi bi-envelope-check"></i>
            </div>

            <a href="{{ route('guru.absensi.riwayat') }}"
                class="small-box-footer link-light link-underline-opacity-0">
                Lihat detail
                <i class="bi bi-arrow-right-circle ms-1"></i>
            </a>

        </div>
    </div>


    {{-- ALPHA --}}
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-warning shadow-sm">

            <div class="inner">
                <h3>{{ $totalAlpha }}</h3>
                <p>Tanpa Keterangan</p>
            </div>

            <div class="small-box-icon">
                <i class="bi bi-person-x"></i>
            </div>

            <a href="{{ route('guru.absensi.riwayat') }}"
                class="small-box-footer link-dark link-underline-opacity-0">
                Lihat detail
                <i class="bi bi-arrow-right-circle ms-1"></i>
            </a>

        </div>
    </div>


    {{-- TOTAL --}}
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-danger shadow-sm">

            <div class="inner">
                <h3>{{ $totalKehadiran }}</h3>
                <p>Total Data Kehadiran</p>
            </div>

            <div class="small-box-icon">
                <i class="bi bi-bar-chart-line"></i>
            </div>

            <a href="{{ route('guru.absensi.riwayat') }}"
                class="small-box-footer link-light link-underline-opacity-0">
                Lihat detail
                <i class="bi bi-arrow-right-circle ms-1"></i>
            </a>

        </div>
    </div>

</div>


{{-- =========================================
     ROW KEDUA: GRAFIK DAN RINGKASAN
========================================= --}}

<div class="row">

    {{-- GRAFIK KEHADIRAN --}}
    <div class="col-lg-7">

        <div class="card mb-4">

            <div class="card-header">

                <h3 class="card-title">
                    <i class="bi bi-graph-up me-2"></i>
                    Grafik Kehadiran
                </h3>

                <div class="card-tools">

                    <button type="button"
                        class="btn btn-tool"
                        data-lte-toggle="card-collapse">

                        <i class="bi bi-dash"></i>

                    </button>

                    <button type="button"
                        class="btn btn-tool"
                        data-lte-toggle="card-remove">

                        <i class="bi bi-x-lg"></i>

                    </button>

                </div>

            </div>

            <div class="card-body">

                <div style="height: 280px;">
                    <canvas id="attendanceChart"></canvas>
                </div>

            </div>

            <div class="card-footer">

                <div class="row text-center">

                    <div class="col-4 border-end">
                        <span class="text-success fw-bold">
                            {{ $persenHadir }}%
                        </span>
                        <br>
                        <small class="text-muted">Hadir</small>
                    </div>

                    <div class="col-4 border-end">
                        <span class="text-warning fw-bold">
                            {{ $persenIzin }}%
                        </span>
                        <br>
                        <small class="text-muted">Izin</small>
                    </div>

                    <div class="col-4">
                        <span class="text-danger fw-bold">
                            {{ $persenAlpha }}%
                        </span>
                        <br>
                        <small class="text-muted">Alpha</small>
                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- RINGKASAN KEHADIRAN --}}
    <div class="col-lg-5">

        <div class="card mb-4">

            <div class="card-header">

                <h3 class="card-title">
                    <i class="bi bi-pie-chart me-2"></i>
                    Statistik Kehadiran
                </h3>

                <div class="card-tools">

                    <button type="button"
                        class="btn btn-tool"
                        data-lte-toggle="card-collapse">

                        <i class="bi bi-dash"></i>

                    </button>

                </div>

            </div>

            <div class="card-body">

                <div class="text-center mb-3">

                    <div style="height: 210px;">
                        <canvas id="attendanceDoughnut"></canvas>
                    </div>

                </div>

                <hr>

                {{-- HADIR --}}
                <div class="mb-3">

                    <div class="d-flex justify-content-between mb-1">

                        <span class="text-muted">
                            <i class="bi bi-circle-fill text-success me-1"></i>
                            Hadir
                        </span>

                        <strong>{{ $totalHadir }}</strong>

                    </div>

                    <div class="progress" style="height: 7px;">

                        <div class="progress-bar bg-success"
                            style="width: {{ $persenHadir }}%">
                        </div>

                    </div>

                </div>


                {{-- IZIN --}}
                <div class="mb-3">

                    <div class="d-flex justify-content-between mb-1">

                        <span class="text-muted">
                            <i class="bi bi-circle-fill text-warning me-1"></i>
                            Izin / Sakit
                        </span>

                        <strong>{{ $totalIzin }}</strong>

                    </div>

                    <div class="progress" style="height: 7px;">

                        <div class="progress-bar bg-warning"
                            style="width: {{ $persenIzin }}%">
                        </div>

                    </div>

                </div>


                {{-- ALPHA --}}
                <div class="mb-3">

                    <div class="d-flex justify-content-between mb-1">

                        <span class="text-muted">
                            <i class="bi bi-circle-fill text-danger me-1"></i>
                            Alpha
                        </span>

                        <strong>{{ $totalAlpha }}</strong>

                    </div>

                    <div class="progress" style="height: 7px;">

                        <div class="progress-bar bg-danger"
                            style="width: {{ $persenAlpha }}%">
                        </div>

                    </div>

                </div>

            </div>

            <div class="card-footer text-center">

                <a href="{{ route('guru.absensi.riwayat') }}"
                    class="text-decoration-none">

                    Lihat Riwayat Kehadiran
                    <i class="bi bi-arrow-right ms-1"></i>

                </a>

            </div>

        </div>

    </div>

</div>


{{-- =========================================
     ROW KETIGA: AKTIVITAS DAN GRAFIK
========================================= --}}

<div class="row">

    {{-- AKSES CEPAT --}}
    <div class="col-lg-6">

        <div class="card mb-4">

            <div class="card-header">

                <h3 class="card-title">
                    <i class="bi bi-grid me-2"></i>
                    Menu dan Aktivitas Guru
                </h3>

                <div class="card-tools">

                    <button type="button"
                        class="btn btn-tool"
                        data-lte-toggle="card-collapse">

                        <i class="bi bi-dash"></i>

                    </button>

                </div>

            </div>

            <div class="card-body p-0">

                <ul class="products-list product-list-in-card">

                    {{-- ABSENSI --}}
                    <li class="item">

                        <div class="product-img">

                            <div class="bg-primary text-white rounded d-flex align-items-center justify-content-center"
                                style="width:45px;height:45px;">

                                <i class="bi bi-camera fs-4"></i>

                            </div>

                        </div>

                        <div class="product-info">

                            <a href="{{ route('guru.absensi.index') }}"
                                class="product-title">

                                Absensi Guru

                                <span class="badge text-bg-primary float-end">
                                    Mulai
                                </span>

                            </a>

                            <span class="product-description">
                                Lakukan absensi menggunakan Face-ID dan Geolokasi.
                            </span>

                        </div>

                    </li>


                    {{-- JADWAL --}}
                    <li class="item">

                        <div class="product-img">

                            <div class="bg-warning text-white rounded d-flex align-items-center justify-content-center"
                                style="width:45px;height:45px;">

                                <i class="bi bi-calendar-week fs-4"></i>

                            </div>

                        </div>

                        <div class="product-info">

                            <a href="{{ route('guru.jadwal.index') }}"
                                class="product-title">

                                Jadwal Mengajar

                                <span class="badge text-bg-warning float-end">
                                    Jadwal
                                </span>

                            </a>

                            <span class="product-description">
                                Lihat jadwal mengajar dan kegiatan pembelajaran.
                            </span>

                        </div>

                    </li>


                    {{-- ABSENSI SISWA --}}
                    <li class="item">

                        <div class="product-img">

                            <div class="bg-success text-white rounded d-flex align-items-center justify-content-center"
                                style="width:45px;height:45px;">

                                <i class="bi bi-people fs-4"></i>

                            </div>

                        </div>

                        <div class="product-info">

                            <a href="{{ route('guru.absen-siswa.index') }}"
                                class="product-title">

                                Absensi Siswa

                                <span class="badge text-bg-success float-end">
                                    Buka
                                </span>

                            </a>

                            <span class="product-description">
                                Kelola dan input kehadiran siswa di kelas.
                            </span>

                        </div>

                    </li>


                    {{-- FACE ID --}}
                    <li class="item">

                        <div class="product-img">

                            <div class="bg-danger text-white rounded d-flex align-items-center justify-content-center"
                                style="width:45px;height:45px;">

                                <i class="bi bi-person-bounding-box fs-4"></i>

                            </div>

                        </div>

                        <div class="product-info">

                            <a href="{{ route('guru.wajah.halaman') }}"
                                class="product-title">

                                Registrasi Face-ID

                                <span class="badge text-bg-danger float-end">
                                    Face ID
                                </span>

                            </a>

                            <span class="product-description">
                                Kelola data wajah untuk autentikasi absensi.
                            </span>

                        </div>

                    </li>

                </ul>

            </div>

            <div class="card-footer text-center">

                <a href="{{ route('panduan') }}"
                    class="text-decoration-none">

                    <i class="bi bi-book me-1"></i>
                    Baca Panduan Sistem

                </a>

            </div>

        </div>

    </div>


    {{-- INFORMASI SIAFI --}}
    <div class="col-lg-6">

        <div class="card mb-4">

            <div class="card-header">

                <h3 class="card-title">
                    <i class="bi bi-info-circle me-2"></i>
                    Informasi Sistem
                </h3>

            </div>

            <div class="card-body">

                <div class="d-flex align-items-center mb-3">

                    <div class="bg-primary text-white rounded p-3 me-3">
                        <i class="bi bi-shield-check fs-3"></i>
                    </div>

                    <div>
                        <h6 class="fw-bold mb-1">
                            Sistem Absensi SIAFI
                        </h6>

                        <small class="text-muted">
                            Smart Face Absensi SMK
                        </small>
                    </div>

                </div>

                <p class="text-muted">
                    SIAFI merupakan sistem absensi guru berbasis
                    Face-ID dan Geolokasi yang membantu meningkatkan
                    akurasi serta efisiensi pencatatan kehadiran.
                </p>

                <hr>

                <div class="mb-3">

                    <div class="d-flex justify-content-between">

                        <span>
                            <i class="bi bi-calendar-event text-primary me-2"></i>
                            Hari dan Tanggal
                        </span>

                        <strong class="text-end">
                            {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
                        </strong>

                    </div>

                </div>

                <div class="mb-3">

                    <div class="d-flex justify-content-between">

                        <span>
                            <i class="bi bi-clock text-success me-2"></i>
                            Waktu
                        </span>

                        <strong id="dashboardClock">
                            --
                        </strong>

                    </div>

                </div>

                <div class="mb-3">

                    <div class="d-flex justify-content-between">

                        <span>
                            <i class="bi bi-person-circle text-info me-2"></i>
                            Pengguna
                        </span>

                        <strong>
                            {{ Auth::user()->name }}
                        </strong>

                    </div>

                </div>

                <hr>

                <a href="https://wa.me/6281389090873"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn btn-success w-100">

                    <i class="bi bi-whatsapp me-2"></i>
                    Hubungi Bantuan

                </a>

            </div>

        </div>

    </div>

</div>

@endsection


{{-- =========================================
     JAVASCRIPT CHART
========================================= --}}

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const hadir = Number(@json($totalHadir));
    const izin = Number(@json($totalIzin));
    const alpha = Number(@json($totalAlpha));

    // ==================================
    // GRAFIK AREA KEHADIRAN
    // ==================================

    const attendanceCanvas = document.getElementById('attendanceChart');

    if (attendanceCanvas) {

        new Chart(attendanceCanvas, {

            type: 'line',

            data: {

                labels: ['Hadir', 'Izin / Sakit', 'Alpha'],

                datasets: [{

                    label: 'Jumlah Kehadiran',

                    data: [hadir, izin, alpha],

                    backgroundColor: 'rgba(60, 141, 188, 0.20)',

                    borderColor: '#3c8dbc',

                    borderWidth: 3,

                    fill: true,

                    tension: 0.4,

                    pointRadius: 5,

                    pointBackgroundColor: '#3c8dbc'

                }]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {
                        display: false
                    }

                },

                scales: {

                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        },
                        grid: {
                            color: '#eeeeee'
                        }
                    },

                    x: {
                        grid: {
                            display: false
                        }
                    }

                }

            }

        });

    }


    // ==================================
    // GRAFIK DONUT
    // ==================================

    const doughnutCanvas = document.getElementById('attendanceDoughnut');

    if (doughnutCanvas) {

        new Chart(doughnutCanvas, {

            type: 'doughnut',

            data: {

                labels: ['Hadir', 'Izin / Sakit', 'Alpha'],

                datasets: [{

                    data: [hadir, izin, alpha],

                    backgroundColor: [
                        '#00a65a',
                        '#f39c12',
                        '#dd4b39'
                    ],

                    borderWidth: 2,

                    borderColor: '#ffffff'

                }]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                cutout: '65%',

                plugins: {

                    legend: {

                        position: 'bottom',

                        labels: {
                            usePointStyle: true,
                            padding: 18
                        }

                    }

                }

            }

        });

    }


    // ==================================
    // JAM DIGITAL
    // ==================================

    function updateClock() {

        const clock = document.getElementById('dashboardClock');

        if (!clock) return;

        clock.textContent = new Intl.DateTimeFormat('id-ID', {

            timeZone: 'Asia/Jakarta',

            hour: '2-digit',

            minute: '2-digit',

            second: '2-digit'

        }).format(new Date());

    }

    updateClock();

    setInterval(updateClock, 1000);

});
</script>

@endpush
