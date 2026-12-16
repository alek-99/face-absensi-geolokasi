
@extends('layouts.guru')

@section('title', 'Jadwal Mengajar')
@section('page_title', 'Jadwal Mengajarku')

@section('content')

@php
    $statItems = [
        [
            'label' => 'Total Sesi',
            'value' => $statistik['total_jadwal'],
            'suffix' => 'Sesi',
            'icon' => 'fa-clock',
            'color' => 'primary',
        ],
        [
            'label' => 'Mata Pelajaran',
            'value' => $statistik['total_mapel'],
            'suffix' => 'Mapel',
            'icon' => 'fa-book-open',
            'color' => 'success',
        ],
        [
            'label' => 'Hari Aktif',
            'value' => $statistik['hari_mengajar'],
            'suffix' => 'Hari',
            'icon' => 'fa-calendar-days',
            'color' => 'info',
        ],
        [
            'label' => 'Total Kelas',
            'value' => $statistik['total_kelas'],
            'suffix' => 'Kelas',
            'icon' => 'fa-chalkboard-user',
            'color' => 'warning',
        ],
        [
            'label' => 'Total Ruangan',
            'value' => $statistik['total_ruangan'],
            'suffix' => 'Ruang',
            'icon' => 'fa-door-open',
            'color' => 'secondary',
        ],
    ];
@endphp

<div class="container-fluid">

    {{-- ALERT ERROR --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-triangle-exclamation me-2"></i>
            <strong>Perhatian!</strong>
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close">
            </button>
        </div>
    @endif

    {{-- HEADER --}}
    <div class="card card-outline card-primary shadow-sm mt-3 mb-4">

        <div class="card-body">

            <div class="row align-items-center">

                <div class="col-12 col-lg-7">

                    <div class="d-flex align-items-center gap-3">

                        <div class="bg-primary text-light rounded-3 p-3">
                            <i class="fa-solid fa-calendar-week fa-2x"></i>
                        </div>

                        <div>
                            <h4 class="fw-bold mb-1">
                                Jadwal Mengajar
                            </h4>

                            <p class="text-secondary mb-0">
                                Selamat datang,
                                <span class="fw-bold text-primary">
                                    {{ $guru->nama ?? 'Guru' }}
                                </span>.
                                Berikut agenda mengajar aktif Anda.
                            </p>
                        </div>

                    </div>

                </div>

                <div class="col-12 col-lg-5 mt-3 mt-lg-0">

                    <div class="d-flex flex-column flex-sm-row justify-content-lg-end gap-2">

                        <a href="{{ route('guru.jadwal.cetak') }}"
                           target="_blank"
                           class="btn btn-outline-danger">

                            <i class="fa-solid fa-file-pdf me-2"></i>
                            Cetak PDF

                        </a>

                        <a href="{{ route('guru.jadwal.excel') }}"
                           class="btn btn-success">

                            <i class="fa-solid fa-file-excel me-2"></i>
                            Ekspor Excel

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- STATISTIK --}}
    <div class="row">

        @foreach($statItems as $stat)

            <div class="col-6 col-md-4 col-xl">

                <div class="info-box shadow-sm">

                    <span class="info-box-icon text-bg-{{ $stat['color'] }} rounded-3">

                        <i class="fa-solid {{ $stat['icon'] }}"></i>

                    </span>

                    <div class="info-box-content">

                        <span class="info-box-text text-secondary">
                            {{ $stat['label'] }}
                        </span>

                        <span class="info-box-number fs-4 fw-bold">
                            {{ $stat['value'] }}
                        </span>

                        <span class="text-secondary small">
                            {{ $stat['suffix'] }}
                        </span>

                    </div>

                </div>

            </div>

        @endforeach

    </div>


    {{-- INFORMASI JADWAL --}}
    <div class="card shadow-sm mb-4">

        <div class="card-header">

            <h3 class="card-title fw-bold">
                <i class="fa-solid fa-list-check text-primary me-2"></i>
                Agenda Mengajar Mingguan
            </h3>

            <div class="card-tools">

                <span class="badge text-bg-primary">
                    {{ $statistik['total_jadwal'] }} Total Sesi
                </span>

            </div>

        </div>

        <div class="card-body">

            @if($jadwalPerHari->isEmpty())

                {{-- EMPTY STATE --}}
                <div class="text-center py-5">

                    <div class="mb-3">
                        <i class="fa-solid fa-calendar-xmark fa-4x text-secondary opacity-50"></i>
                    </div>

                    <h5 class="fw-bold">
                        Belum Ada Jadwal Mengajar
                    </h5>

                    <p class="text-secondary mb-0">
                        Belum ada agenda mengajar yang aktif atau
                        terdaftar untuk Anda saat ini.
                    </p>

                </div>

            @else

                @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)

                    @if($jadwalPerHari->has($hari))

                        {{-- SECTION HARI --}}
                        <div class="mb-4">

                            {{-- HEADER HARI --}}
                            <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-3">

                                <div class="d-flex align-items-center gap-2">

                                    <span class="badge text-bg-success p-2">
                                        <i class="fa-solid fa-calendar-day"></i>
                                    </span>

                                    <h5 class="fw-bold mb-0">
                                        Hari {{ $hari }}
                                    </h5>

                                </div>

                                <span class="badge text-bg-success rounded-pill px-3 py-2">

                                    <i class="fa-solid fa-layer-group me-1"></i>

                                    {{ $jadwalPerHari[$hari]->count() }} Sesi

                                </span>

                            </div>


                            {{-- GRID JADWAL --}}
                            <div class="row">

                                @foreach($jadwalPerHari[$hari] as $item)

                                    <div class="col-12 col-md-6 col-xl-4">

                                        <div class="card card-outline card-success shadow-sm h-100">

                                            <div class="card-body">

                                                {{-- JAM DAN KELAS --}}
                                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">

                                                    <span class="badge text-bg-success p-2">

                                                        <i class="fa-regular fa-clock me-1"></i>

                                                        {{ \Carbon\Carbon::parse($item->jam_masuk)->format('H:i') }}

                                                        -

                                                        {{ \Carbon\Carbon::parse($item->jam_pulang)->format('H:i') }}

                                                    </span>

                                                    <span class="badge text-bg-primary p-2">

                                                        <i class="fa-solid fa-users me-1"></i>

                                                        {{ $item->kelas->nama_kelas ?? '-' }}

                                                    </span>

                                                </div>


                                                {{-- MATA PELAJARAN --}}
                                                <div class="mb-3">

                                                    <div class="text-secondary small mb-2">

                                                        <i class="fa-solid fa-book-open me-1"></i>
                                                        Mata Pelajaran

                                                    </div>

                                                    <h5 class="fw-bold mb-0">
                                                        {{ $item->mapel->nama_mapel ?? '-' }}
                                                    </h5>

                                                </div>


                                                <hr>


                                                {{-- INFORMASI TAMBAHAN --}}
                                                <div class="row g-2">

                                                    <div class="col-12">

                                                        <div class="d-flex align-items-center justify-content-between">

                                                            <span class="text-secondary small">

                                                                <i class="fa-solid fa-door-open me-1"></i>
                                                                Ruangan

                                                            </span>

                                                            <span class="badge text-bg-light border text-dark">

                                                                {{ $item->kelas->ruangan ?? '-' }}

                                                            </span>

                                                        </div>

                                                    </div>

                                                    <div class="col-12">

                                                        <div class="d-flex align-items-center justify-content-between">

                                                            <span class="text-secondary small">

                                                                <i class="fa-solid fa-chalkboard-user me-1"></i>
                                                                Kelas

                                                            </span>

                                                            <span class="fw-semibold small">
                                                                {{ $item->kelas->nama_kelas ?? '-' }}
                                                            </span>

                                                        </div>

                                                    </div>

                                                </div>

                                            </div>

                                            <div class="card-footer bg-body-tertiary">

                                                <div class="d-flex align-items-center justify-content-between">

                                                    <small class="text-secondary">
                                                        <i class="fa-solid fa-calendar-check me-1"></i>
                                                        Jadwal Aktif
                                                    </small>

                                                    <span class="badge text-bg-success">
                                                        Terjadwal
                                                    </span>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                @endforeach

                            </div>

                        </div>

                    @endif

                @endforeach

            @endif

        </div>

    </div>


    {{-- FOOTER INFORMATION --}}
    <div class="alert alert-light border shadow-sm">

        <div class="d-flex align-items-start gap-3">

            <i class="fa-solid fa-circle-info text-primary fs-4"></i>

            <div>

                <h6 class="fw-bold mb-1">
                    Informasi Jadwal
                </h6>

                <p class="text-secondary small mb-0">
                    Perhatikan waktu mulai dan selesai setiap sesi mengajar.
                    Pastikan Anda hadir sesuai jadwal yang telah ditentukan.
                    Jika terdapat perubahan jadwal, silakan hubungi administrator sekolah.
                </p>

            </div>

        </div>

    </div>

</div>

@endsection
