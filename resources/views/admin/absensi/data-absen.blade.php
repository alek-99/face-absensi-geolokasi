
@extends('layouts.admin')
@section('title', 'Data Absensi')

@section('content')

<div class="container-fluid">

    {{-- HEADER HALAMAN --}}
    <div class="card card-outline card-success shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <h4 class="fw-bold mb-1">
                        <i class="fas fa-clipboard-list text-success me-2"></i>
                        RIWAYAT & DATA ABSENSI GURU
                    </h4>
                    <p class="text-muted mb-0">
                        Melihat, memantau, dan memfilter riwayat rekapitulasi kehadiran seluruh guru.
                    </p>
                </div>
            </div>
        </div>
    </div>


    {{-- CONTENT UTAMA --}}
    <div class="row">

        {{-- KOLOM KIRI: TABEL ABSENSI --}}
        <div class="col-lg-8 col-md-12 order-2 order-lg-1">

            <div class="card shadow-sm">

                <div class="card-header">
                    <h3 class="card-title fw-bold">
                        <i class="fas fa-table text-success me-2"></i>
                        Data Riwayat Absensi
                    </h3>

                    <div class="card-tools">
                        <span class="badge text-bg-success">
                            {{ $riwayat->total() }} Data
                        </span>
                    </div>
                </div>

                <div class="card-body p-0">

                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle mb-0">

                            <thead class="table-success">
                                <tr>
                                    <th class="text-center text-nowrap">No</th>
                                    <th class="text-nowrap">Tanggal</th>
                                    <th class="text-nowrap">Nama Guru</th>
                                    <th class="text-center">Status</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($riwayat as $index => $item)

                                    <tr>

                                        <td class="text-center text-muted">
                                            {{ $riwayat->firstItem() + $index }}
                                        </td>

                                        <td class="text-nowrap fw-semibold">
                                            {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}
                                        </td>

                                        <td class="text-nowrap">
                                            <div class="fw-semibold text-dark">
                                                {{ $item->guru->user->name ?? $item->guru->nama ?? 'N/A' }}
                                            </div>
                                            <small class="text-muted">
                                                NIP: {{ $item->guru->nip ?? '-' }}
                                            </small>
                                        </td>

                                        <td class="text-center text-nowrap">

                                            @switch(strtolower($item->status))

                                                @case('hadir')
                                                    <span class="badge text-bg-success">
                                                        <i class="fas fa-check-circle me-1"></i>
                                                        Hadir
                                                    </span>
                                                    @break

                                                @case('izin')
                                                    <span class="badge text-bg-primary">
                                                        <i class="fas fa-envelope me-1"></i>
                                                        Izin
                                                    </span>
                                                    @break

                                                @case('sakit')
                                                    <span class="badge text-bg-warning">
                                                        <i class="fas fa-plus-square me-1"></i>
                                                        Sakit
                                                    </span>
                                                    @break

                                                @case('alpa')
                                                @case('alpha')
                                                    <span class="badge text-bg-danger">
                                                        <i class="fas fa-exclamation-circle me-1"></i>
                                                        Alpa
                                                    </span>
                                                    @break

                                                @default
                                                    <span class="badge text-bg-secondary">
                                                        {{ ucfirst($item->status) }}
                                                    </span>

                                            @endswitch

                                        </td>

                                        <td>
                                            <span
                                                class="d-inline-block text-truncate"
                                                style="max-width: 180px;"
                                                title="{{ $item->keterangan }}">
                                                {{ $item->keterangan ?? '-' }}
                                            </span>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="5" class="text-center py-5">

                                            <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>

                                            <h6 class="fw-bold text-muted">
                                                Tidak Ada Data Absensi
                                            </h6>

                                            <p class="text-muted small mb-0">
                                                Tidak ada data absensi yang sesuai dengan kriteria pencarian.
                                            </p>

                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>
                    </div>

                </div>


                {{-- PAGINATION --}}
                @if ($riwayat->hasPages())

                    <div class="card-footer clearfix">
                        <div class="float-start text-muted small">
                            Menampilkan {{ $riwayat->firstItem() }}
                            sampai {{ $riwayat->lastItem() }}
                            dari {{ $riwayat->total() }} data
                        </div>

                        <div class="float-end">
                            {{ $riwayat->links() }}
                        </div>
                    </div>

                @endif

            </div>

        </div>


        {{-- KOLOM KANAN: EXPORT DAN FILTER --}}
        <div class="col-lg-4 col-md-12 order-1 order-lg-2">


            {{-- PANEL EXPORT EXCEL --}}
            <div class="card card-outline card-success shadow-sm">

                <div class="card-header">
                    <h3 class="card-title fw-bold">
                        <i class="fas fa-file-excel text-success me-2"></i>
                        Cetak Rekapitulasi Excel
                    </h3>
                </div>

                <div class="card-body">

                    <p class="text-muted small">
                        Unduh file Excel statistik lengkap beserta KOP dan rekapitulasi bulanan.
                    </p>

                    <form action="{{ route('admin.absensi.export-excel') }}" method="GET">

                        <div class="row">

                            {{-- BULAN --}}
                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="bulan" class="form-label fw-semibold small">
                                        Bulan
                                    </label>

                                    <select name="bulan" id="bulan" class="form-select form-select-sm">

                                        @for ($m = 1; $m <= 12; $m++)

                                            <option
                                                value="{{ sprintf('%02d', $m) }}"
                                                {{ request('bulan', date('m')) == sprintf('%02d', $m) ? 'selected' : '' }}>

                                                {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}

                                            </option>

                                        @endfor

                                    </select>
                                </div>
                            </div>


                            {{-- TAHUN --}}
                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="tahun" class="form-label fw-semibold small">
                                        Tahun
                                    </label>

                                    <select name="tahun" id="tahun" class="form-select form-select-sm">

                                        @for ($y = date('Y'); $y >= date('Y') - 3; $y--)

                                            <option
                                                value="{{ $y }}"
                                                {{ request('tahun', date('Y')) == $y ? 'selected' : '' }}>

                                                {{ $y }}

                                            </option>

                                        @endfor

                                    </select>
                                </div>
                            </div>

                        </div>


                        {{-- PERTAHANKAN FILTER --}}
                        <input type="hidden" name="guru_id" value="{{ request('guru_id') }}">
                        <input type="hidden" name="status" value="{{ request('status') }}">
                        <input type="hidden" name="tanggal_awal" value="{{ request('tanggal_awal') }}">
                        <input type="hidden" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}">


                        <button type="submit" class="btn btn-success btn-sm w-100">
                            <i class="fas fa-download me-1"></i>
                            Unduh Rekap Excel
                        </button>

                    </form>

                </div>

            </div>


            {{-- PANEL FILTER --}}
            <div class="card card-outline card-primary shadow-sm">

                <div class="card-header">
                    <h3 class="card-title fw-bold">
                        <i class="fas fa-sliders-h text-primary me-2"></i>
                        Filter Pencarian
                    </h3>
                </div>

                <div class="card-body">

                    <form action="{{ route('admin.absensi.index') }}" method="GET">


                        {{-- PILIH GURU --}}
                        <div class="mb-3">

                            <label for="guru_id" class="form-label fw-semibold">
                                <i class="fas fa-user-tie text-muted me-1"></i>
                                Pilih Guru
                            </label>

                            <select name="guru_id" id="guru_id" class="form-select">

                                <option value="">
                                    -- Semua Guru --
                                </option>

                                @foreach ($gurus as $guru)

                                    <option
                                        value="{{ $guru->id }}"
                                        {{ request('guru_id') == $guru->id ? 'selected' : '' }}>

                                        {{ $guru->nama }}

                                    </option>

                                @endforeach

                            </select>

                        </div>


                        {{-- STATUS KEHADIRAN --}}
                        <div class="mb-3">

                            <label for="status" class="form-label fw-semibold">
                                <i class="fas fa-clipboard-check text-muted me-1"></i>
                                Kehadiran
                            </label>

                            <select name="status" id="status" class="form-select">

                                <option value="">-- Semua Status --</option>

                                <option value="hadir" {{ request('status') == 'hadir' ? 'selected' : '' }}>
                                    Hadir
                                </option>

                                <option value="izin" {{ request('status') == 'izin' ? 'selected' : '' }}>
                                    Izin
                                </option>

                                <option value="sakit" {{ request('status') == 'sakit' ? 'selected' : '' }}>
                                    Sakit
                                </option>

                                <option value="alpa" {{ in_array(request('status'), ['alpa', 'alpha']) ? 'selected' : '' }}>
                                    Alpa
                                </option>

                            </select>

                        </div>


                        {{-- RENTANG TANGGAL --}}
                        <div class="row">

                            <div class="col-12 col-xl-6">

                                <div class="mb-3">

                                    <label for="tanggal_awal" class="form-label fw-semibold">
                                        <i class="fas fa-calendar-minus text-muted me-1"></i>
                                        Tanggal Mulai
                                    </label>

                                    <input
                                        type="date"
                                        name="tanggal_awal"
                                        id="tanggal_awal"
                                        value="{{ request('tanggal_awal') }}"
                                        class="form-control">

                                </div>

                            </div>


                            <div class="col-12 col-xl-6">

                                <div class="mb-3">

                                    <label for="tanggal_akhir" class="form-label fw-semibold">
                                        <i class="fas fa-calendar-plus text-muted me-1"></i>
                                        Tanggal Akhir
                                    </label>

                                    <input
                                        type="date"
                                        name="tanggal_akhir"
                                        id="tanggal_akhir"
                                        value="{{ request('tanggal_akhir') }}"
                                        class="form-control">

                                </div>

                            </div>

                        </div>


                        {{-- TOMBOL FILTER --}}
                        <div class="d-grid gap-2 mt-2">

                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-search me-1"></i>
                                Terapkan Filter
                            </button>

                            <a href="{{ route('admin.absensi.index') }}" class="btn btn-light border">
                                <i class="fas fa-undo me-1"></i>
                                Reset Filter
                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection