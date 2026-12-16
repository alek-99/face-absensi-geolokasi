
@extends('layouts.admin')

@section('title', 'Dashboard Overview')

@section('content')

<div class="container-fluid">

    {{-- HEADER DASHBOARD --}}
    <div class="card card-outline card-success shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <h4 class="fw-bold mb-0">DASHBOARD ADMIN</h4>
                        <span class="badge text-bg-success">SIAFI v1.0</span>
                    </div>

                    <p class="text-muted mb-0 mt-2">
                        <i class="bi bi-grid-1x2 me-1"></i>
                        Ringkasan statistik dan aktivitas sistem absensi Face ID.
                    </p>
                </div>

                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <div class="text-muted small">Hari Ini</div>
                    <div class="fw-bold">
                        <i class="bi bi-calendar3 me-1 text-success"></i>
                        {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- STATISTIK UTAMA --}}
    <div class="row">

        {{-- TOTAL SISWA --}}
        <div class="col-12 col-sm-6 col-md-4 col-xl-2">
            <div class="small-box text-bg-info shadow-sm">
                <div class="inner">
                    <h3>{{ number_format($totalSiswa) }}</h3>
                    <p>Total Siswa</p>
                </div>

                <div class="small-box-icon">
                    <i class="bi bi-mortarboard"></i>
                </div>

                <a href="{{ route('admin.siswa.index') }}"
                    class="small-box-footer link-light link-underline-opacity-0">
                    Lihat Detail
                    <i class="bi bi-arrow-right-circle ms-1"></i>
                </a>
            </div>
        </div>

        {{-- TOTAL GURU --}}
        <div class="col-12 col-sm-6 col-md-4 col-xl-2">
            <div class="small-box text-bg-success shadow-sm">
                <div class="inner">
                    <h3>{{ number_format($totalGuru) }}</h3>
                    <p>Total Guru</p>
                </div>

                <div class="small-box-icon">
                    <i class="bi bi-person-video3"></i>
                </div>

                <a href="{{ route('admin.guru.index') }}"
                    class="small-box-footer link-light link-underline-opacity-0">
                    Lihat Detail
                    <i class="bi bi-arrow-right-circle ms-1"></i>
                </a>
            </div>
        </div>

        {{-- TOTAL KELAS --}}
        <div class="col-12 col-sm-6 col-md-4 col-xl-2">
            <div class="small-box text-bg-warning shadow-sm">
                <div class="inner">
                    <h3>{{ number_format($totalKelas) }}</h3>
                    <p>Total Kelas</p>
                </div>

                <div class="small-box-icon">
                    <i class="bi bi-building"></i>
                </div>

                <a href="{{ route('admin.kelas.index') }}"
                    class="small-box-footer link-dark link-underline-opacity-0">
                    Lihat Detail
                    <i class="bi bi-arrow-right-circle ms-1"></i>
                </a>
            </div>
        </div>

        {{-- TOTAL MAPEL --}}
        <div class="col-12 col-sm-6 col-md-4 col-xl-2">
            <div class="small-box text-bg-danger shadow-sm">
                <div class="inner">
                    <h3>{{ number_format($totalMapel) }}</h3>
                    <p>Mata Pelajaran</p>
                </div>

                <div class="small-box-icon">
                    <i class="bi bi-book"></i>
                </div>

                <a href="{{ route('admin.mapel.index') }}"
                    class="small-box-footer link-light link-underline-opacity-0">
                    Lihat Detail
                    <i class="bi bi-arrow-right-circle ms-1"></i>
                </a>
            </div>
        </div>

        {{-- TOTAL JADWAL --}}
        <div class="col-12 col-sm-6 col-md-4 col-xl-2">
            <div class="small-box text-bg-primary shadow-sm">
                <div class="inner">
                    <h3>{{ number_format($totalJadwal) }}</h3>
                    <p>Jadwal Aktif</p>
                </div>

                <div class="small-box-icon">
                    <i class="bi bi-calendar-week"></i>
                </div>

                <a href="{{ route('admin.jadwal.index') }}"
                    class="small-box-footer link-light link-underline-opacity-0">
                    Lihat Detail
                    <i class="bi bi-arrow-right-circle ms-1"></i>
                </a>
            </div>
        </div>

        {{-- TOTAL PENGGUNA --}}
        <div class="col-12 col-sm-6 col-md-4 col-xl-2">
            <div class="small-box text-bg-secondary shadow-sm">
                <div class="inner">
                    <h3>{{ number_format($totalPengguna) }}</h3>
                    <p>Pengguna App</p>
                </div>

                <div class="small-box-icon">
                    <i class="bi bi-people"></i>
                </div>

                <span class="small-box-footer">
                    Total Pengguna Sistem
                </span>
            </div>
        </div>

    </div>


    {{-- CONTENT DASHBOARD --}}
    <div class="row">

        {{-- KOLOM INFORMASI --}}
        <div class="col-lg-3 col-md-12">

            {{-- INFORMASI SISTEM --}}
            <div class="card card-outline card-success shadow-sm">
                <div class="card-header">
                    <h3 class="card-title fw-bold">
                        <i class="bi bi-info-circle text-success me-2"></i>
                        Informasi Sistem
                    </h3>

                    <div class="card-tools">
                        <span class="badge text-bg-success">
                            <i class="bi bi-circle-fill me-1"></i>
                            Online
                        </span>
                    </div>
                </div>

                <div class="card-body p-3">

                    <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                        <span class="text-muted small">Status Server</span>
                        <span class="badge text-bg-success">Online</span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                        <span class="text-muted small">Engine Absensi</span>
                        <span class="fw-semibold small text-end">
                            Face Recognition AI
                        </span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                        <span class="text-muted small">Versi Aplikasi</span>
                        <span class="fw-semibold small">v1.0.0</span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                        <span class="text-muted small">Laravel Versi</span>
                        <span class="fw-semibold small">
                            {{ app()->version() }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted small">Waktu Server</span>
                        <span class="fw-semibold small">
                            {{ \Carbon\Carbon::now()->format('H:i T') }}
                        </span>
                    </div>

                </div>
            </div>


            {{-- PIE CHART --}}
            <div class="card shadow-sm">
                <div class="card-header">
                    <h3 class="card-title fw-bold">
                        <i class="bi bi-pie-chart-fill text-success me-2"></i>
                        Rasio Status Hari Ini
                    </h3>
                </div>

                <div class="card-body">
                    <div class="position-relative" style="height: 220px;">
                        <canvas id="pieChartHariIni"></canvas>
                    </div>
                </div>
            </div>

        </div>


        {{-- KOLOM GRAFIK UTAMA --}}
        <div class="col-lg-9 col-md-12">

            <div class="card shadow-sm">
                <div class="card-header">
                    <h3 class="card-title fw-bold">
                        <i class="bi bi-bar-chart-fill text-success me-2"></i>
                        Tren Kehadiran 7 Hari Terakhir
                    </h3>

                    <div class="card-tools">
                        <span class="badge text-bg-light border">
                            <i class="bi bi-arrow-repeat me-1"></i>
                            Data Terbaru
                        </span>
                    </div>
                </div>

                <div class="card-body">
                    <div class="position-relative" style="height: 380px;">
                        <canvas id="absensiChart"></canvas>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>

@endsection


{{-- CHART.JS --}}
@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ==========================================
    // 1. BAR CHART - TREN KEHADIRAN 7 HARI
    // ==========================================

    const barElement = document.getElementById('absensiChart');

    if (barElement) {

        const labels = @json($chartLabels);
        const dataMasuk = @json($chartDataMasuk);
        const dataAbsen = @json($chartDataAbsen);
        const dataAlpha = @json($chartDataAlpha);

        new Chart(barElement, {
            type: 'bar',

            data: {
                labels: labels,

                datasets: [
                    {
                        label: 'Hadir / Terlambat',
                        data: dataMasuk,
                        backgroundColor: '#198754',
                        borderRadius: 4,
                        barPercentage: 0.6,
                    },
                    {
                        label: 'Izin / Sakit / Cuti / TL',
                        data: dataAbsen,
                        backgroundColor: '#f0ad4e',
                        borderRadius: 4,
                        barPercentage: 0.6,
                    },
                    {
                        label: 'Alpha',
                        data: dataAlpha,
                        backgroundColor: '#dc3545',
                        borderRadius: 4,
                        barPercentage: 0.6,
                    }
                ]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        position: 'top',
                        align: 'end',

                        labels: {
                            boxWidth: 10,
                            boxHeight: 10,
                            color: '#475569',

                            font: {
                                size: 12,
                                weight: '600'
                            }
                        }
                    },

                    tooltip: {
                        mode: 'index',
                        intersect: false
                    }
                },

                interaction: {
                    mode: 'index',
                    intersect: false
                },

                scales: {
                    x: {
                        grid: {
                            display: false
                        },

                        ticks: {
                            color: '#64748b',
                            font: {
                                size: 11
                            }
                        }
                    },

                    y: {
                        beginAtZero: true,

                        grid: {
                            color: '#e9ecef'
                        },

                        ticks: {
                            color: '#64748b',
                            stepSize: 1,
                            precision: 0,

                            font: {
                                size: 11
                            }
                        }
                    }
                }
            }
        });
    }


    // ==========================================
    // 2. DOUGHNUT CHART - STATUS HARI INI
    // ==========================================

    const pieElement = document.getElementById('pieChartHariIni');

    if (pieElement) {

        const pieData = @json($chartPieData);

        new Chart(pieElement, {
            type: 'doughnut',

            data: {
                labels: [
                    'Hadir',
                    'Terlambat',
                    'Izin',
                    'Sakit',
                    'Cuti',
                    'Tugas Luar',
                    'Alpha'
                ],

                datasets: [{
                    data: pieData,

                    backgroundColor: [
                        '#198754',
                        '#ffc107',
                        '#0d6efd',
                        '#6f42c1',
                        '#0dcaf0',
                        '#fd7e14',
                        '#dc3545'
                    ],

                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 5
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        position: 'bottom',

                        labels: {
                            boxWidth: 9,
                            boxHeight: 9,
                            padding: 12,

                            font: {
                                size: 10
                            }
                        }
                    },

                    tooltip: {
                        enabled: true
                    }
                },

                cutout: '65%'
            }
        });
    }

});
</script>

@endpush