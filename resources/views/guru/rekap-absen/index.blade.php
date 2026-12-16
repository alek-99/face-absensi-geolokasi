
@extends('layouts.guru')

@section('title', 'Rekap Absen Siswa')
@section('page_title', 'Rekap Absen Siswa')

@section('content')

<div class="container-fluid">

    {{-- PAGE HEADER --}}
    <div class="row mb-4 mt-3">
        <div class="col-12">

            <div class="card card-primary card-outline shadow-sm mb-0">

                <div class="card-body">

                    <div class="row align-items-center">

                        <div class="col-md-8">

                            <div class="d-flex align-items-center gap-3">

                                <div class="bg-primary  text-light rounded p-3">
                                    <i class="fas fa-clipboard-list fa-2x"></i>
                                </div>

                                <div>
                                    <h4 class="fw-bold mb-1">
                                        Rekap Absensi Siswa
                                    </h4>

                                    <p class="text-muted mb-0 small">
                                        Pilih mata pelajaran dan kelas untuk meninjau
                                        rekapitulasi kehadiran siswa.
                                    </p>
                                </div>

                            </div>

                        </div>

                        <div class="col-md-4 mt-3 mt-md-0">

                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb justify-content-md-end mb-0 small">

                                    <li class="breadcrumb-item">
                                        <a href="{{ url('/guru/dashboard') }}"
                                           class="text-success text-decoration-none">
                                            Dashboard
                                        </a>
                                    </li>

                                    <li class="breadcrumb-item active">
                                        Rekap Absen Siswa
                                    </li>

                                </ol>
                            </nav>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>


    {{-- STATISTIK JADWAL --}}
    <div class="row">

        <div class="col-md-4 col-sm-6">

            <div class="info-box shadow-sm">

                <span class="info-box-icon bg-success">
                    <i class="fas fa-book-open"></i>
                </span>

                <div class="info-box-content">

                    <span class="info-box-text">
                        Total Jadwal Mengajar
                    </span>

                    <span class="info-box-number">
                        {{ $jadwals->count() }}
                    </span>

                    <small class="text-muted">
                        Jadwal yang tersedia
                    </small>

                </div>

            </div>

        </div>


        <div class="col-md-4 col-sm-6">

            <div class="info-box shadow-sm">

                <span class="info-box-icon bg-primary">
                    <i class="fas fa-school"></i>
                </span>

                <div class="info-box-content">

                    <span class="info-box-text">
                        Total Kelas
                    </span>

                    <span class="info-box-number">
                        {{ $jadwals->pluck('kelas_id')->unique()->count() }}
                    </span>

                    <small class="text-muted">
                        Kelas yang diajar
                    </small>

                </div>

            </div>

        </div>


        <div class="col-md-4 col-sm-6">

            <div class="info-box shadow-sm">

                <span class="info-box-icon bg-warning">
                    <i class="fas fa-calendar-alt"></i>
                </span>

                <div class="info-box-content">

                    <span class="info-box-text">
                        Hari Mengajar
                    </span>

                    <span class="info-box-number">
                        {{ $jadwals->pluck('hari')->unique()->count() }}
                    </span>

                    <small class="text-muted">
                        Hari dalam jadwal
                    </small>

                </div>

            </div>

        </div>

    </div>


    {{-- SECTION TITLE --}}
    <div class="row mb-3">

        <div class="col-12">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                <div>
                    <h5 class="fw-bold mb-1">
                        <i class="fas fa-th-large text-success me-2"></i>
                        Daftar Mata Pelajaran
                    </h5>

                    <p class="text-muted small mb-0">
                        Pilih jadwal untuk membuka detail rekapitulasi absensi.
                    </p>
                </div>

                <span class="badge bg-success p-2">
                    {{ $jadwals->count() }} Jadwal Tersedia
                </span>

            </div>

        </div>

    </div>


    {{-- EMPTY STATE --}}
    @if($jadwals->isEmpty())

        <div class="card card-outline card-secondary shadow-sm">

            <div class="card-body text-center py-5">

                <div class="mb-3">
                    <i class="fas fa-folder-open fa-4x text-secondary"></i>
                </div>

                <h5 class="fw-bold">
                    Belum Ada Jadwal Mengajar
                </h5>

                <p class="text-muted mb-3">
                    Anda belum memiliki jadwal mengajar aktif yang terdaftar
                    untuk melakukan rekapitulasi presensi.
                </p>

                <a href="{{ url('/guru/dashboard') }}"
                   class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i>
                    Kembali ke Dashboard
                </a>

            </div>

        </div>

    @else

        {{-- GRID JADWAL --}}
        <div class="row">

            @foreach($jadwals as $j)

                <div class="col-xl-4 col-lg-6 col-md-6 mb-4">

                    <div class="card card-success card-outline h-100 shadow-sm">

                        {{-- CARD HEADER --}}
                        <div class="card-header bg-white">

                            <div class="d-flex justify-content-between align-items-center">

                                <span class="badge bg-success">
                                    <i class="fas fa-door-open me-1"></i>
                                    Kelas {{ $j->kelas?->nama_kelas ?? '-' }}
                                </span>

                                <span class="badge bg-light text-success border">
                                    {{ strtoupper($j->hari) }}
                                </span>

                            </div>

                        </div>


                        {{-- CARD BODY --}}
                        <div class="card-body">

                            {{-- ICON MAPEL --}}
                            <div class="d-flex align-items-start mb-3">

                                <div class="bg-success bg-opacity-10 text-success rounded p-3 me-3">
                                    <i class="fas fa-book fa-lg"></i>
                                </div>

                                <div class="flex-grow-1">

                                    <small class="text-muted d-block mb-1">
                                        MATA PELAJARAN
                                    </small>

                                    <h5 class="fw-bold text-dark mb-0">
                                        {{ $j->mapel?->nama_mapel ?? '-' }}
                                    </h5>

                                </div>

                            </div>


                            <hr>


                            {{-- INFORMASI JADWAL --}}
                            <div class="mb-3">

                                <div class="d-flex justify-content-between align-items-center mb-3">

                                    <div class="d-flex align-items-center">

                                        <i class="far fa-clock text-success me-2"></i>

                                        <span class="text-muted small">
                                            Jam Mengajar
                                        </span>

                                    </div>

                                    <span class="fw-bold text-dark">
                                        {{ $j->jam_masuk?->format('H:i') ?? '-' }}
                                        -
                                        {{ $j->jam_pulang?->format('H:i') ?? '-' }}
                                    </span>

                                </div>


                                <div class="d-flex justify-content-between align-items-center">

                                    <div class="d-flex align-items-center">

                                        <i class="fas fa-school text-success me-2"></i>

                                        <span class="text-muted small">
                                            Kelas
                                        </span>

                                    </div>

                                    <span class="fw-semibold text-dark">
                                        {{ $j->kelas?->nama_kelas ?? '-' }}
                                    </span>

                                </div>

                            </div>


                            {{-- INFORMASI TAMBAHAN --}}
                            <div class="alert alert-light border mb-0 py-2">

                                <div class="d-flex align-items-center">

                                    <i class="fas fa-info-circle text-success me-2"></i>

                                    <small class="text-muted">
                                        Lihat riwayat dan detail kehadiran siswa
                                        berdasarkan jadwal ini.
                                    </small>

                                </div>

                            </div>

                        </div>


                        {{-- CARD FOOTER --}}
                        <div class="card-footer bg-white">

                            <a href="{{ route('guru.rekap-absen.detail', $j->id) }}"
                               class="btn btn-success w-100">

                                <i class="fas fa-file-alt me-2"></i>
                                Lihat Data Absensi

                                <i class="fas fa-arrow-right ms-2"></i>

                            </a>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    @endif

</div>

@endsection