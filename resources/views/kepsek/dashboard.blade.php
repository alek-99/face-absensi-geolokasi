
@extends('layouts.kepsek')

@section('title', 'Dashboard Kepsek')
@section('page-title', 'Dashboard Monitoring')
@section('page-description', 'Ringkasan aktivitas dan kedisiplinan sekolah')

@push('styles')
<style>
    .dashboard-heading {
        font-size: 16px;
        font-weight: 700;
        color: #343a40;
    }

    .dashboard-subtitle {
        font-size: 12px;
        color: #6c757d;
    }

    /* STATISTIC BOX */
    .small-box {
        border-radius: 5px;
        margin-bottom: 0;
        min-height: 112px;
        box-shadow: 0 2px 5px rgba(0,0,0,.08);
        overflow: hidden;
        position: relative;
    }

    .small-box .inner {
        padding: 13px 15px 8px;
        position: relative;
        z-index: 2;
    }

    .small-box .inner h3 {
        font-size: 27px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .small-box .inner p {
        font-size: 12px;
        margin-bottom: 0;
    }

    .small-box .icon {
        position: absolute;
        top: 8px;
        right: 12px;
        z-index: 1;
    }

    .small-box .icon i {
        font-size: 55px;
        opacity: .17;
        transition: transform .3s;
    }

    .small-box:hover .icon i {
        transform: scale(1.1);
    }

    .small-box-footer {
        display: block;
        text-align: center;
        padding: 5px 0;
        color: rgba(255,255,255,.9) !important;
        background: rgba(0,0,0,.1);
        text-decoration: none !important;
        font-size: 11px;
        position: relative;
        z-index: 2;
    }

    .small-box-footer:hover {
        background: rgba(0,0,0,.2);
    }

    /* SECONDARY STATISTICS */
    .info-box {
        min-height: 75px;
        margin-bottom: 0;
        border-radius: 5px;
        box-shadow: 0 1px 4px rgba(0,0,0,.06);
    }

    .info-box-icon {
        width: 65px;
        font-size: 25px;
    }

    .info-box-content {
        padding: 8px 12px;
    }

    .info-box-text {
        font-size: 11px;
        color: #6c757d;
    }

    .info-box-number {
        font-size: 20px;
        font-weight: 700;
    }

    /* DASHBOARD CARD */
    .dashboard-card {
        background: #fff;
        border: 1px solid #dee2e6;
        border-radius: 5px;
        box-shadow: 0 1px 3px rgba(0,0,0,.06);
        height: 100%;
    }

    .dashboard-card-header {
        padding: 12px 15px;
        border-bottom: 1px solid #dee2e6;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .dashboard-card-header strong {
        font-size: 13px;
        font-weight: 600;
    }

    .dashboard-card-body {
        padding: 15px;
    }

    .chart-container {
        height: 300px;
        position: relative;
    }

    .chart-container-small {
        height: 250px;
        position: relative;
    }

    .dashboard-link {
        font-size: 11px;
        text-decoration: none;
        color: #007bff;
    }

    /* TABLE */
    .dashboard-table {
        font-size: 12px;
        margin-bottom: 0;
    }

    .dashboard-table thead th {
        background: #f8f9fa;
        color: #495057;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 12px;
        white-space: nowrap;
    }

    .dashboard-table tbody td {
        padding: 12px;
        vertical-align: middle;
    }

    .dashboard-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .activity-badge {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 4px;
        background: #e8f1ff;
        color: #2563eb;
        font-size: 10px;
        font-weight: 600;
    }

    .loading-state,
    .empty-state {
        text-align: center;
        padding: 35px 10px;
        color: #adb5bd;
        font-size: 12px;
    }

    .loading-state i,
    .empty-state i {
        font-size: 28px;
        display: block;
        margin-bottom: 8px;
    }

    .date-filter {
        width: 170px;
        font-size: 12px;
    }

    @media(max-width: 767px) {
        .small-box .inner h3 {
            font-size: 23px;
        }

        .small-box .icon i {
            font-size: 42px;
        }

        .chart-container {
            height: 260px;
        }

        .date-filter {
            width: 145px;
        }
    }
</style>
@endpush

@section('content')

{{-- ==========================================
    DASHBOARD HEADER
=========================================== --}}
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">

    <div>
        <h5 class="dashboard-heading mb-1">
            Dashboard Monitoring
        </h5>

        <p class="dashboard-subtitle mb-0">
            Pantau aktivitas dan kedisiplinan guru serta kehadiran siswa.
        </p>
    </div>

    <div>
        <input
            type="date"
            id="tanggal"
            class="form-control date-filter"
            value="{{ now()->toDateString() }}"
        >
    </div>

</div>


{{-- ==========================================
    STATISTIK UTAMA
=========================================== --}}
<div class="row g-3 mb-3">

    {{-- TOTAL GURU --}}
    <div class="col-6 col-xl-3">
        <div class="small-box text-bg-primary">

            <div class="inner">
                <h3 id="totalGuru">0</h3>
                <p>Total Guru</p>
            </div>

            <div class="icon">
                <i class="bi bi-people-fill"></i>
            </div>

            <a href="{{ route('kepsek.guru') }}" class="small-box-footer">
                Lihat detail <i class="bi bi-arrow-right-circle"></i>
            </a>

        </div>
    </div>


    {{-- GURU HADIR --}}
    <div class="col-6 col-xl-3">
        <div class="small-box text-bg-success">

            <div class="inner">
                <h3 id="guruHadir">0</h3>
                <p>Guru Hadir</p>
            </div>

            <div class="icon">
                <i class="bi bi-person-check-fill"></i>
            </div>

            <a href="{{ route('kepsek.absensiGuru') }}" class="small-box-footer">
                Lihat detail <i class="bi bi-arrow-right-circle"></i>
            </a>

        </div>
    </div>


    {{-- TOTAL SISWA --}}
    <div class="col-6 col-xl-3">
        <div class="small-box text-bg-warning">

            <div class="inner">
                <h3 id="totalSiswa">0</h3>
                <p>Total Siswa</p>
            </div>

            <div class="icon">
                <i class="bi bi-mortarboard-fill"></i>
            </div>

            <a href="{{ route('kepsek.absensiSiswa') }}" class="small-box-footer">
                Lihat detail <i class="bi bi-arrow-right-circle"></i>
            </a>

        </div>
    </div>


    {{-- BELUM ABSEN --}}
    <div class="col-6 col-xl-3">
        <div class="small-box text-bg-danger">

            <div class="inner">
                <h3 id="belumAbsen">0</h3>
                <p>Guru Belum Absen</p>
            </div>

            <div class="icon">
                <i class="bi bi-clock-history"></i>
            </div>

            <a href="{{ route('kepsek.absensiGuru') }}" class="small-box-footer">
                Lihat detail <i class="bi bi-arrow-right-circle"></i>
            </a>

        </div>
    </div>

</div>


{{-- ==========================================
    STATISTIK TAMBAHAN
=========================================== --}}
<div class="row g-3 mb-4">

    <div class="col-6 col-xl-3">
        <div class="info-box">

            <span class="info-box-icon bg-warning-subtle text-warning">
                <i class="bi bi-clock"></i>
            </span>

            <div class="info-box-content">
                <span class="info-box-text">Terlambat</span>
                <span class="info-box-number" id="guruTerlambat">0</span>
            </div>

        </div>
    </div>


    <div class="col-6 col-xl-3">
        <div class="info-box">

            <span class="info-box-icon bg-danger-subtle text-danger">
                <i class="bi bi-person-x"></i>
            </span>

            <div class="info-box-content">
                <span class="info-box-text">Alpha Guru</span>
                <span class="info-box-number" id="guruAlpha">0</span>
            </div>

        </div>
    </div>


    <div class="col-6 col-xl-3">
        <div class="info-box">

            <span class="info-box-icon bg-primary-subtle text-primary">
                <i class="bi bi-file-earmark-text"></i>
            </span>

            <div class="info-box-content">
                <span class="info-box-text">Pengajuan Pending</span>
                <span class="info-box-number" id="pengajuanPending">0</span>
            </div>

        </div>
    </div>


    <div class="col-6 col-xl-3">
        <div class="info-box">

            <span class="info-box-icon bg-success-subtle text-success">
                <i class="bi bi-person-check"></i>
            </span>

            <div class="info-box-content">
                <span class="info-box-text">Siswa Hadir</span>
                <span class="info-box-number" id="siswaHadir">0</span>
            </div>

        </div>
    </div>

</div>


{{-- ==========================================
    GRAFIK MONITORING
=========================================== --}}
<div class="row g-3 mb-4">

    {{-- GRAFIK ABSENSI GURU --}}
    <div class="col-lg-7">

        <div class="dashboard-card">

            <div class="dashboard-card-header">

                <strong>
                    <i class="bi bi-bar-chart-line me-2 text-primary"></i>
                    Ringkasan Absensi Guru
                </strong>

                <a href="{{ route('kepsek.absensiGuru') }}"
                   class="dashboard-link">
                    Lihat detail <i class="bi bi-arrow-right"></i>
                </a>

            </div>

            <div class="dashboard-card-body">

                <div class="chart-container">
                    <canvas id="chartGuru"></canvas>
                </div>

            </div>

        </div>

    </div>


    {{-- GRAFIK ABSENSI SISWA --}}
    <div class="col-lg-5">

        <div class="dashboard-card">

            <div class="dashboard-card-header">

                <strong>
                    <i class="bi bi-pie-chart me-2 text-primary"></i>
                    Ringkasan Absensi Siswa
                </strong>

                <button class="btn btn-sm btn-primary"
                        type="button"
                        title="Informasi absensi siswa">
                    <i class="bi bi-three-dots"></i>
                </button>

            </div>

            <div class="dashboard-card-body">

                <div class="chart-container-small">
                    <canvas id="chartSiswa"></canvas>
                </div>

                <div class="row text-center mt-3">

                    <div class="col-3">
                        <div class="text-success fw-bold" id="siswaHadirLabel">0</div>
                        <small class="text-muted">Hadir</small>
                    </div>

                    <div class="col-3">
                        <div class="text-info fw-bold" id="siswaIzinLabel">0</div>
                        <small class="text-muted">Izin</small>
                    </div>

                    <div class="col-3">
                        <div class="text-warning fw-bold" id="siswaSakitLabel">0</div>
                        <small class="text-muted">Sakit</small>
                    </div>

                    <div class="col-3">
                        <div class="text-danger fw-bold" id="siswaAlfaLabel">0</div>
                        <small class="text-muted">Alfa</small>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


{{-- ==========================================
    AKTIVITAS GURU TERBARU
=========================================== --}}
<div class="row">

    <div class="col-12">

        <div class="dashboard-card">

            <div class="dashboard-card-header">

                <strong>
                    <i class="bi bi-activity me-2 text-primary"></i>
                    Aktivitas Guru Terbaru
                </strong>

                <a href="{{ route('kepsek.aktivitasGuru') }}"
                   class="dashboard-link">
                    Lihat semua <i class="bi bi-arrow-right"></i>
                </a>

            </div>

            <div class="table-responsive">

                <table class="table dashboard-table">

                    <thead>
                        <tr>
                            <th width="20%">Guru</th>
                            <th width="15%">NIP</th>
                            <th width="15%">Aktivitas</th>
                            <th>Deskripsi</th>
                            <th width="20%">Waktu</th>
                        </tr>
                    </thead>

                    <tbody id="aktivitasTerbaru">

                        <tr>
                            <td colspan="5">
                                <div class="loading-state">
                                    <i class="bi bi-arrow-repeat"></i>
                                    Memuat aktivitas...
                                </div>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection


@push('scripts')

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>

<script>

const dashboardUrl = @json(route('kepsek.monitoring.dashboard'));

let chartGuru = null;
let chartSiswa = null;


// ==========================================
// FORMAT ANGKA
// ==========================================

function formatNumber(value) {
    return Number(value || 0).toLocaleString('id-ID');
}


// ==========================================
// FORMAT TANGGAL
// ==========================================

function formatDate(value) {
    if (!value) return '-';

    return new Date(value).toLocaleString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}


// ==========================================
// ESCAPE HTML
// ==========================================

function escapeHtml(value) {

    return String(value ?? '').replace(/[&<>"']/g, c => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[c]);

}


// ==========================================
// CHART ABSENSI GURU
// ==========================================

function renderChartGuru(data) {

    const labels = [
        'Hadir',
        'Terlambat',
        'Izin',
        'Sakit',
        'Cuti',
        'Tugas Luar',
        'Alpha'
    ];

    const values = [
        data.hadir,
        data.terlambat,
        data.izin,
        data.sakit,
        data.cuti,
        data.tugas_luar,
        data.alpha
    ];

    const ctx = document.getElementById('chartGuru');

    if (chartGuru) {
        chartGuru.destroy();
    }

    chartGuru = new Chart(ctx, {

        type: 'bar',

        data: {
            labels: labels,

            datasets: [{
                label: 'Jumlah Guru',

                data: values,

                backgroundColor: [
                    '#28a745',
                    '#ffc107',
                    '#17a2b8',
                    '#20c997',
                    '#6f42c1',
                    '#007bff',
                    '#dc3545'
                ],

                borderRadius: 5,
                borderSkipped: false,
                maxBarThickness: 35
            }]
        },

        options: {

            responsive: true,
            maintainAspectRatio: false,

            plugins: {

                legend: {
                    display: false
                },

                tooltip: {
                    backgroundColor: '#343a40',
                    padding: 10
                }
            },

            scales: {

                y: {
                    beginAtZero: true,

                    ticks: {
                        precision: 0
                    },

                    grid: {
                        color: '#f0f0f0'
                    }
                },

                x: {
                    grid: {
                        display: false
                    },

                    ticks: {
                        font: {
                            size: 10
                        }
                    }
                }

            }

        }

    });

}


// ==========================================
// CHART ABSENSI SISWA
// ==========================================

function renderChartSiswa(data) {

    const ctx = document.getElementById('chartSiswa');

    const values = [
        Number(data.hadir || 0),
        Number(data.izin || 0),
        Number(data.sakit || 0),
        Number(data.alfa || 0)
    ];

    if (chartSiswa) {
        chartSiswa.destroy();
    }

    chartSiswa = new Chart(ctx, {

        type: 'doughnut',

        data: {

            labels: ['Hadir', 'Izin', 'Sakit', 'Alfa'],

            datasets: [{

                data: values,

                backgroundColor: [
                    '#28a745',
                    '#17a2b8',
                    '#ffc107',
                    '#dc3545'
                ],

                borderWidth: 2,
                borderColor: '#fff',
                hoverOffset: 5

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
                        padding: 15,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        font: {
                            size: 10
                        }
                    }
                },

                tooltip: {
                    padding: 10
                }

            }

        }

    });

}


// ==========================================
// LOAD DASHBOARD
// ==========================================

async function loadDashboard() {

    const tanggal = document.getElementById('tanggal').value;

    try {

        const response = await fetch(
            `${dashboardUrl}?tanggal=${encodeURIComponent(tanggal)}`,
            {
                headers: {
                    Accept: 'application/json'
                }
            }
        );

        if (!response.ok) {
            throw new Error('Gagal mengambil data dashboard');
        }

        const result = await response.json();

        const d = result.data;

        if (!d) {
            throw new Error('Format data dashboard tidak sesuai');
        }


        // ==================================
        // STATISTIK UTAMA
        // ==================================

        document.getElementById('totalGuru').textContent =
            formatNumber(d.guru.total);

        document.getElementById('guruHadir').textContent =
            formatNumber(d.absensi_guru.hadir);

        document.getElementById('totalSiswa').textContent =
            formatNumber(d.siswa.total);

        document.getElementById('belumAbsen').textContent =
            formatNumber(d.guru.belum_absen);


        // ==================================
        // STATISTIK TAMBAHAN
        // ==================================

        document.getElementById('guruTerlambat').textContent =
            formatNumber(d.absensi_guru.terlambat);

        document.getElementById('guruAlpha').textContent =
            formatNumber(d.absensi_guru.alpha);

        document.getElementById('pengajuanPending').textContent =
            formatNumber(d.pengajuan.pending);

        document.getElementById('siswaHadir').textContent =
            formatNumber(d.siswa.absensi.hadir);


        // ==================================
        // DATA CHART SISWA
        // ==================================

        const siswa = d.siswa.absensi;

        document.getElementById('siswaHadirLabel').textContent =
            formatNumber(siswa.hadir);

        document.getElementById('siswaIzinLabel').textContent =
            formatNumber(siswa.izin);

        document.getElementById('siswaSakitLabel').textContent =
            formatNumber(siswa.sakit);

        document.getElementById('siswaAlfaLabel').textContent =
            formatNumber(siswa.alfa);


        // ==================================
        // RENDER CHART
        // ==================================

        renderChartGuru(d.absensi_guru);

        renderChartSiswa(siswa);


        // ==================================
        // AKTIVITAS TERBARU
        // ==================================

        const aktivitas = d.aktivitas_terbaru || [];

        const tbody = document.getElementById('aktivitasTerbaru');

        tbody.innerHTML = aktivitas.length

            ? aktivitas.map(item => `

                <tr>

                    <td class="fw-semibold">
                        ${escapeHtml(item.nama_guru)}
                    </td>

                    <td>
                        ${escapeHtml(item.nip)}
                    </td>

                    <td>
                        <span class="activity-badge">
                            ${escapeHtml(item.aktivitas)}
                        </span>
                    </td>

                    <td>
                        ${escapeHtml(item.deskripsi || '-')}
                    </td>

                    <td>
                        <span class="text-muted">
                            <i class="bi bi-clock me-1"></i>
                            ${formatDate(item.created_at)}
                        </span>
                    </td>

                </tr>

            `).join('')

            : `
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <i class="bi bi-inbox"></i>
                            Belum ada aktivitas guru.
                        </div>
                    </td>
                </tr>
            `;


    } catch (error) {

        console.error('Dashboard error:', error);

        document.getElementById('aktivitasTerbaru').innerHTML = `
            <tr>
                <td colspan="5">
                    <div class="empty-state text-danger">
                        <i class="bi bi-exclamation-circle"></i>
                        Gagal memuat data dashboard.
                    </div>
                </td>
            </tr>
        `;

    }

}


// ==========================================
// EVENT FILTER TANGGAL
// ==========================================

document.getElementById('tanggal').addEventListener(
    'change',
    loadDashboard
);


// ==========================================
// INITIALIZE
// ==========================================

loadDashboard();

</script>

@endpush
