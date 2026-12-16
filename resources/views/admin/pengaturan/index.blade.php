
@extends('layouts.admin')

@section('title', 'Pengaturan Sistem')

@section('content')
<div class="container-fluid">

    {{-- HEADER HALAMAN --}}
    <div class="card card-success card-outline shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-success-subtle text-success rounded p-3">
                            <i class="fa-solid fa-sliders fa-2x"></i>
                        </div>

                        <div>
                            <h4 class="fw-bold mb-1">Pusat Kendali Sistem</h4>
                            <p class="text-muted mb-0">
                                Kelola konfigurasi absensi, laporan, dan notifikasi sistem SIAFI.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                    <span class="badge bg-success px-3 py-2">
                        <i class="fa-solid fa-circle-check me-1"></i>
                        Sistem Siap
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- INFORMASI PENGATURAN --}}
    <div class="mb-4">
        <h5 class="fw-bold mb-1">
            <i class="fa-solid fa-gear text-success me-2"></i>
            Menu Pengaturan
        </h5>
        <p class="text-muted small mb-0">
            Pilih salah satu menu di bawah untuk mengelola konfigurasi sistem.
        </p>
    </div>

    {{-- MENU PENGATURAN --}}
    <div class="row g-3">

        {{-- KONFIGURASI ABSENSI --}}
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card card-outline card-primary shadow-sm h-100 mb-0">
                <div class="card-body d-flex flex-column">

                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="bg-primary-subtle text-primary rounded p-3">
                            <i class="fa-solid fa-clock-rotate-left fa-2x"></i>
                        </div>

                        <span class="badge bg-primary-subtle text-primary">
                            Absensi
                        </span>
                    </div>

                    <h5 class="fw-bold mb-2">Konfigurasi Absensi</h5>

                    <p class="text-muted mb-4">
                        Atur waktu kerja, jadwal presensi, batas waktu masuk,
                        dan parameter keterlambatan absensi guru.
                    </p>

                    <div class="mt-auto">
                        <a href="{{ route('admin.pengaturan.absensi') }}"
                           class="btn btn-outline-primary w-100">
                            <i class="fa-solid fa-gear me-2"></i>
                            Kelola Pengaturan
                            <i class="fa-solid fa-arrow-right ms-2"></i>
                        </a>
                    </div>

                </div>
            </div>
        </div>

        {{-- PENGATURAN LAPORAN --}}
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card card-outline card-info shadow-sm h-100 mb-0">
                <div class="card-body d-flex flex-column">

                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="bg-info-subtle text-info rounded p-3">
                            <i class="fa-solid fa-file-invoice fa-2x"></i>
                        </div>

                        <span class="badge bg-info-subtle text-info">
                            Laporan
                        </span>
                    </div>

                    <h5 class="fw-bold mb-2">Pengaturan Laporan</h5>

                    <p class="text-muted mb-4">
                        Kelola perhitungan rekap kehadiran, periode pelaporan,
                        dan konfigurasi data laporan absensi.
                    </p>

                    <div class="mt-auto">
                        <a href="{{ route('admin.report-setting.index') }}"
                           class="btn btn-outline-info w-100">
                            <i class="fa-solid fa-gear me-2"></i>
                            Kelola Pengaturan
                            <i class="fa-solid fa-arrow-right ms-2"></i>
                        </a>
                    </div>

                </div>
            </div>
        </div>

        {{-- NOTIFIKASI --}}
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card card-outline card-success shadow-sm h-100 mb-0">
                <div class="card-body d-flex flex-column">

                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="bg-success-subtle text-success rounded p-3">
                            <i class="fa-solid fa-bell fa-2x"></i>
                        </div>

                        <span class="badge bg-success-subtle text-success">
                            Notifikasi
                        </span>
                    </div>

                    <h5 class="fw-bold mb-2">Notifikasi Sistem</h5>

                    <p class="text-muted mb-4">
                        Tinjau dan kelola notifikasi pengajuan absensi,
                        izin, serta informasi aktivitas guru.
                    </p>

                    <div class="mt-auto">
                        <a href="{{ route('admin.notifikasi.halaman') }}"
                           class="btn btn-outline-success w-100">
                            <i class="fa-solid fa-bell me-2"></i>
                            Buka Notifikasi
                            <i class="fa-solid fa-arrow-right ms-2"></i>
                        </a>
                    </div>

                </div>
            </div>
        </div>

    </div>

    {{-- INFORMASI TAMBAHAN --}}
    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <div class="d-flex align-items-start gap-3">
                <div class="text-success">
                    <i class="fa-solid fa-circle-info fa-lg"></i>
                </div>

                <div>
                    <h6 class="fw-bold mb-1">Informasi Pengaturan Sistem</h6>
                    <p class="text-muted small mb-0">
                        Pastikan konfigurasi absensi dan pelaporan telah sesuai
                        dengan kebijakan sekolah agar proses presensi dan rekap
                        kehadiran berjalan dengan baik.
                    </p>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
