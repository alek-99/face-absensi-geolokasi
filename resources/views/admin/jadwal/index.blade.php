@extends('layouts.admin')

@section('title', 'Daftar Jadwal Pelajaran')

@section('content')

@php
    $hariOrder = [
        'Senin',
        'Selasa',
        'Rabu',
        'Kamis',
        'Jumat',
        'Sabtu'
    ];
@endphp

{{-- =====================================================
    FLASH MESSAGE
===================================================== --}}

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        {{ session('error') }}

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        <div class="fw-bold mb-2">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            Terdapat kesalahan pengisian:
        </div>

        <ul class="mb-0 ps-4">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif


{{-- =====================================================
    PAGE HEADER
===================================================== --}}

<div class="card card-outline card-success shadow-sm mb-4">

    <div class="card-body">

        <div class="row align-items-center">

            <div class="col-lg-7 mb-3 mb-lg-0">

                <div class="d-flex align-items-center gap-3">

                    <div class="rounded bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center"
                         style="width:55px;height:55px;flex-shrink:0;">

                        <i class="bi bi-calendar-week fs-2"></i>

                    </div>

                    <div>

                        <h4 class="fw-bold mb-1 text-dark">
                            DATA JADWAL PELAJARAN
                        </h4>

                        <p class="text-secondary mb-0">
                            Kelola dan pantau jadwal pelajaran sekolah secara terpusat.
                        </p>

                    </div>

                </div>

            </div>

            <div class="col-lg-5">

                <div class="d-flex flex-wrap justify-content-lg-end gap-2">

                    <a href="{{ route('admin.jadwal.exportExcel') }}"
                       class="btn btn-success">

                        <i class="bi bi-file-earmark-excel me-1"></i>
                        Export Excel

                    </a>

                    <a href="{{ route('admin.jadwal.pdf') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn btn-outline-danger">

                        <i class="bi bi-file-earmark-pdf me-1"></i>
                        Cetak PDF

                    </a>

                    <button type="button"
                            class="btn btn-primary"
                            id="btnCreateJadwal">

                        <i class="bi bi-plus-lg me-1"></i>
                        Tambah Jadwal

                    </button>

                </div>

            </div>

        </div>

    </div>

</div>


{{-- =====================================================
    STATISTIK JADWAL PER HARI
===================================================== --}}

<div class="d-flex align-items-center justify-content-between mb-3">

    <div>

        <h5 class="fw-bold mb-1">
            <i class="bi bi-bar-chart-line-fill text-success me-2"></i>
            Ringkasan Jadwal
        </h5>

        <p class="text-secondary small mb-0">
            Statistik sesi pembelajaran berdasarkan hari.
        </p>

    </div>

</div>

<div class="row">

    @foreach($hariOrder as $hari)

        @php
            $stat = isset($statistik)
                ? $statistik->firstWhere('hari', $hari)
                : null;
        @endphp

        <div class="col-6 col-md-4 col-xl-2 mb-3">

            <div class="info-box shadow-sm h-100 mb-0">

                <span class="info-box-icon text-bg-success">
                    <i class="bi bi-calendar-check"></i>
                </span>

                <div class="info-box-content">

                    <span class="info-box-text fw-bold">
                        {{ $hari }}
                    </span>

                    <span class="info-box-number">
                        {{ $stat->jumlah_jadwal ?? 0 }}
                        <small class="fw-normal text-secondary">Sesi</small>
                    </span>

                    <div class="small text-secondary mt-1">

                        <div class="mb-1">
                            <i class="bi bi-person-badge me-1"></i>
                            {{ $stat->jumlah_guru ?? 0 }} Guru
                        </div>

                        <div class="mb-1">
                            <i class="bi bi-book me-1"></i>
                            {{ $stat->jumlah_mapel ?? 0 }} Mapel
                        </div>

                        <div>
                            <i class="bi bi-door-open me-1"></i>
                            {{ $stat->jumlah_kelas ?? 0 }} Kelas
                        </div>

                    </div>

                </div>

            </div>

        </div>

    @endforeach

</div>


{{-- =====================================================
    FILTER DAN PENCARIAN
===================================================== --}}

<div class="card shadow-sm mb-4">

    <div class="card-header">

        <h3 class="card-title fw-bold">
            <i class="bi bi-funnel-fill text-success me-2"></i>
            Filter Jadwal Pelajaran
        </h3>

        <div class="card-tools">

            <button type="button"
                    class="btn btn-tool"
                    data-lte-toggle="card-collapse"
                    title="Minimize">

                <i class="bi bi-dash-lg"></i>

            </button>

        </div>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.jadwal.index') }}"
              method="GET">

            <div class="row align-items-end">

                {{-- SEARCH --}}
                <div class="col-lg-5 col-md-6 mb-3">

                    <label class="form-label fw-semibold">
                        Pencarian Jadwal
                    </label>

                    <div class="input-group">

                        <span class="input-group-text bg-body-tertiary">
                            <i class="bi bi-search"></i>
                        </span>

                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               class="form-control"
                               placeholder="Cari mapel, guru, atau kelas...">

                    </div>

                </div>

                {{-- HARI --}}
                <div class="col-lg-3 col-md-6 mb-3">

                    <label class="form-label fw-semibold">
                        Filter Hari
                    </label>

                    <select name="hari" class="form-select">

                        <option value="">
                            Semua Hari
                        </option>

                        @foreach($hariOrder as $hari)
                            <option value="{{ $hari }}"
                                @selected(request('hari') == $hari)>
                                {{ $hari }}
                            </option>
                        @endforeach

                    </select>

                </div>

                {{-- BUTTON --}}
                <div class="col-lg-4 mb-3">

                    <div class="d-flex flex-wrap gap-2">

                        <button type="submit" class="btn btn-success">

                            <i class="bi bi-funnel me-1"></i>
                            Terapkan Filter

                        </button>

                        <a href="{{ route('admin.jadwal.index') }}"
                           class="btn btn-outline-secondary">

                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Reset

                        </a>

                    </div>

                </div>

            </div>

        </form>

    </div>

</div>


{{-- =====================================================
    TABEL JADWAL
===================================================== --}}

<div class="card card-outline card-success shadow-sm">

    <div class="card-header">

        <h3 class="card-title fw-bold">

            <i class="bi bi-table text-success me-2"></i>
            Daftar Jadwal Pelajaran

        </h3>

        <div class="card-tools">

            <span class="badge text-bg-success">
                {{ $jadwals->total() }} Data Jadwal
            </span>

        </div>

    </div>

    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-hover table-striped align-middle mb-0">

                <thead class="table-success">

                    <tr>

                        <th class="text-center" style="width:60px">
                            No
                        </th>

                        <th>Hari & Waktu</th>

                        <th>Mata Pelajaran</th>

                        <th>Guru Pengajar</th>

                        <th>Kelas</th>

                        <th class="text-center">
                            Status
                        </th>

                        <th class="text-center" style="width:145px">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($jadwals as $jadwal)

                        <tr>

                            {{-- NOMOR --}}
                            <td class="text-center fw-semibold">
                                {{ $jadwals->firstItem() + $loop->index }}
                            </td>

                            {{-- HARI DAN WAKTU --}}
                            <td>

                                <span class="badge text-bg-primary mb-1">
                                    {{ $jadwal->hari }}
                                </span>

                                <div class="small text-secondary text-nowrap">

                                    <i class="bi bi-clock me-1"></i>

                                    {{ $jadwal->jam_masuk }}
                                    -
                                    {{ $jadwal->jam_pulang }}

                                </div>

                            </td>

                            {{-- MAPEL --}}
                            <td>

                                <div class="fw-semibold text-dark">

                                    {{ $jadwal->mapel->nama_mapel ?? '-' }}

                                </div>

                            </td>

                            {{-- GURU --}}
                            <td>

                                <div class="d-flex align-items-center gap-2">

                                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center"
                                         style="width:32px;height:32px;flex-shrink:0;">

                                        <i class="bi bi-person-badge"></i>

                                    </div>

                                    <span>
                                        {{ $jadwal->guru->nama ?? $jadwal->guru->user->name ?? '-' }}
                                    </span>

                                </div>

                            </td>

                            {{-- KELAS --}}
                            <td>

                                <span class="badge text-bg-light border text-dark">
                                    <i class="bi bi-building me-1"></i>
                                    {{ $jadwal->kelas->nama_kelas ?? '-' }}
                                </span>

                            </td>

                            {{-- STATUS --}}
                            <td class="text-center">

                                @if($jadwal->is_active)

                                    <span class="badge text-bg-success">
                                        <i class="bi bi-check-circle-fill me-1"></i>
                                        Aktif
                                    </span>

                                @else

                                    <span class="badge text-bg-secondary">
                                        <i class="bi bi-dash-circle me-1"></i>
                                        Nonaktif
                                    </span>

                                @endif

                            </td>

                            {{-- AKSI --}}
                            <td>

                                <div class="d-flex justify-content-center gap-1">

                                    <button type="button"
                                            class="btn btn-sm btn-outline-info btn-detail"
                                            data-jadwal="{{ $jadwal->toJson() }}"
                                            title="Detail Jadwal">

                                        <i class="bi bi-eye"></i>

                                    </button>

                                    <button type="button"
                                            class="btn btn-sm btn-outline-warning btn-edit"
                                            data-jadwal="{{ $jadwal->toJson() }}"
                                            title="Edit Jadwal">

                                        <i class="bi bi-pencil-square"></i>

                                    </button>

                                    <form action="{{ route('admin.jadwal.destroy', $jadwal->id) }}"
                                          method="POST"
                                          class="form-delete-jadwal">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Hapus Jadwal">

                                            <i class="bi bi-trash3"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="text-center py-5">

                                <div class="mb-3">

                                    <i class="bi bi-calendar-x display-3 text-secondary opacity-50"></i>

                                </div>

                                <h6 class="fw-bold text-secondary">
                                    Belum Ada Data Jadwal
                                </h6>

                                <p class="text-secondary small mb-3">
                                    Belum terdapat jadwal pelajaran yang sesuai dengan pencarian.
                                </p>

                                <button type="button"
                                        class="btn btn-sm btn-success"
                                        id="btnCreateEmpty">

                                    <i class="bi bi-plus-lg me-1"></i>
                                    Tambah Jadwal

                                </button>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- PAGINATION --}}
    @if($jadwals->hasPages())

        <div class="card-footer">

            <div class="row align-items-center">

                <div class="col-md-5 mb-2 mb-md-0">

                    <small class="text-secondary">

                        Menampilkan
                        <strong>{{ $jadwals->firstItem() ?? 0 }}</strong>
                        sampai
                        <strong>{{ $jadwals->lastItem() ?? 0 }}</strong>
                        dari
                        <strong>{{ $jadwals->total() }}</strong>
                        data

                    </small>

                </div>

                <div class="col-md-7">

                    <div class="d-flex justify-content-md-end">

                        {{ $jadwals->appends(request()->query())->links('pagination::bootstrap-5') }}

                    </div>

                </div>

            </div>

        </div>

    @endif

</div>


{{-- =====================================================
    MODAL TAMBAH JADWAL
===================================================== --}}

<div class="modal fade"
     id="modalCreate"
     tabindex="-1"
     aria-labelledby="modalCreateLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">

        <div class="modal-content">

            <div class="modal-header bg-success text-white">

                <h5 class="modal-title fw-bold" id="modalCreateLabel">

                    <i class="bi bi-calendar-plus me-2"></i>
                    Tambah Jadwal Pelajaran

                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>

            </div>

            <form action="{{ route('admin.jadwal.store') }}"
                  method="POST">

                @csrf

                <div class="modal-body">

                    <div class="alert alert-info py-2 small">

                        <i class="bi bi-info-circle-fill me-2"></i>
                        Lengkapi informasi jadwal pelajaran dengan benar.

                    </div>

                    <div class="row">

                        {{-- HARI --}}
                        <div class="col-md-12 mb-3">

                            <label class="form-label fw-semibold">
                                Hari <span class="text-danger">*</span>
                            </label>

                            <select name="hari"
                                    class="form-select"
                                    required>

                                <option value="">
                                    -- Pilih Hari --
                                </option>

                                @foreach($hariOrder as $hari)

                                    <option value="{{ $hari }}">
                                        {{ $hari }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                        {{-- JAM MASUK --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label fw-semibold">
                                Jam Masuk <span class="text-danger">*</span>
                            </label>

                            <input type="time"
                                   name="jam_masuk"
                                   class="form-control"
                                   required>

                        </div>

                        {{-- JAM PULANG --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label fw-semibold">
                                Jam Pulang <span class="text-danger">*</span>
                            </label>

                            <input type="time"
                                   name="jam_pulang"
                                   class="form-control"
                                   required>

                        </div>

                        {{-- GURU --}}
                        <div class="col-md-12 mb-3">

                            <label class="form-label fw-semibold">
                                Guru Pengajar <span class="text-danger">*</span>
                            </label>

                            <select name="guru_id"
                                    class="form-select"
                                    required>

                                <option value="">
                                    -- Pilih Guru --
                                </option>

                                @foreach($gurus as $guru)

                                    <option value="{{ $guru->id }}">

                                        {{ $guru->nama ?? $guru->user->name ?? 'Guru ID: ' . $guru->id }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        {{-- MAPEL --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label fw-semibold">
                                Mata Pelajaran <span class="text-danger">*</span>
                            </label>

                            <select name="mapel_id"
                                    class="form-select"
                                    required>

                                <option value="">
                                    -- Pilih Mata Pelajaran --
                                </option>

                                @foreach($mapels as $mapel)

                                    <option value="{{ $mapel->id }}">
                                        {{ $mapel->nama_mapel }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                        {{-- KELAS --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label fw-semibold">
                                Kelas <span class="text-danger">*</span>
                            </label>

                            <select name="kelas_id"
                                    class="form-select"
                                    required>

                                <option value="">
                                    -- Pilih Kelas --
                                </option>

                                @foreach($kelases as $kelas)

                                    <option value="{{ $kelas->id }}">
                                        {{ $kelas->nama_kelas }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                        {{-- STATUS --}}
                        <div class="col-12">

                            <hr>

                            <div class="form-check form-switch">

                                <input type="hidden"
                                       name="is_active"
                                       value="0">

                                <input class="form-check-input"
                                       type="checkbox"
                                       name="is_active"
                                       id="create_is_active"
                                       value="1"
                                       checked>

                                <label class="form-check-label fw-semibold"
                                       for="create_is_active">

                                    Aktifkan jadwal pelajaran

                                </label>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-outline-secondary"
                            data-bs-dismiss="modal">

                        <i class="bi bi-x-lg me-1"></i>
                        Batal

                    </button>

                    <button type="submit"
                            class="btn btn-success">

                        <i class="bi bi-floppy me-1"></i>
                        Simpan Jadwal

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


{{-- =====================================================
    MODAL EDIT JADWAL
===================================================== --}}

<div class="modal fade"
     id="modalEdit"
     tabindex="-1"
     aria-labelledby="modalEditLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">

        <div class="modal-content">

            <div class="modal-header bg-warning">

                <h5 class="modal-title fw-bold" id="modalEditLabel">

                    <i class="bi bi-pencil-square me-2"></i>
                    Edit Jadwal Pelajaran

                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>

            </div>

            <form id="formEdit" method="POST">

                @csrf
                @method('PUT')

                <div class="modal-body">

                    <div class="alert alert-warning py-2 small">

                        <i class="bi bi-exclamation-circle me-2"></i>
                        Pastikan perubahan jadwal sudah sesuai.

                    </div>

                    <div class="row">

                        {{-- HARI --}}
                        <div class="col-md-12 mb-3">

                            <label class="form-label fw-semibold">
                                Hari <span class="text-danger">*</span>
                            </label>

                            <select name="hari"
                                    id="edit_hari"
                                    class="form-select"
                                    required>

                                <option value="">
                                    -- Pilih Hari --
                                </option>

                                @foreach($hariOrder as $hari)

                                    <option value="{{ $hari }}">
                                        {{ $hari }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                        {{-- JAM --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label fw-semibold">
                                Jam Masuk <span class="text-danger">*</span>
                            </label>

                            <input type="time"
                                   name="jam_masuk"
                                   id="edit_jam_masuk"
                                   class="form-control"
                                   required>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label fw-semibold">
                                Jam Pulang <span class="text-danger">*</span>
                            </label>

                            <input type="time"
                                   name="jam_pulang"
                                   id="edit_jam_pulang"
                                   class="form-control"
                                   required>

                        </div>

                        {{-- GURU --}}
                        <div class="col-md-12 mb-3">

                            <label class="form-label fw-semibold">
                                Guru Pengajar <span class="text-danger">*</span>
                            </label>

                            <select name="guru_id"
                                    id="edit_guru_id"
                                    class="form-select"
                                    required>

                                <option value="">
                                    -- Pilih Guru --
                                </option>

                                @foreach($gurus as $guru)

                                    <option value="{{ $guru->id }}">

                                        {{ $guru->nama ?? $guru->user->name ?? 'Guru ID: ' . $guru->id }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        {{-- MAPEL --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label fw-semibold">
                                Mata Pelajaran <span class="text-danger">*</span>
                            </label>

                            <select name="mapel_id"
                                    id="edit_mapel_id"
                                    class="form-select"
                                    required>

                                <option value="">
                                    -- Pilih Mata Pelajaran --
                                </option>

                                @foreach($mapels as $mapel)

                                    <option value="{{ $mapel->id }}">
                                        {{ $mapel->nama_mapel }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                        {{-- KELAS --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label fw-semibold">
                                Kelas <span class="text-danger">*</span>
                            </label>

                            <select name="kelas_id"
                                    id="edit_kelas_id"
                                    class="form-select"
                                    required>

                                <option value="">
                                    -- Pilih Kelas --
                                </option>

                                @foreach($kelases as $kelas)

                                    <option value="{{ $kelas->id }}">
                                        {{ $kelas->nama_kelas }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                        {{-- STATUS --}}
                        <div class="col-12">

                            <hr>

                            <div class="form-check form-switch">

                                <input type="hidden"
                                       name="is_active"
                                       value="0">

                                <input class="form-check-input"
                                       type="checkbox"
                                       name="is_active"
                                       id="edit_is_active"
                                       value="1">

                                <label class="form-check-label fw-semibold"
                                       for="edit_is_active">

                                    Aktifkan jadwal pelajaran

                                </label>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-outline-secondary"
                            data-bs-dismiss="modal">

                        <i class="bi bi-x-lg me-1"></i>
                        Batal

                    </button>

                    <button type="submit"
                            class="btn btn-warning">

                        <i class="bi bi-floppy me-1"></i>
                        Perbarui Jadwal

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


{{-- =====================================================
    MODAL DETAIL JADWAL
===================================================== --}}

<div class="modal fade"
     id="modalDetail"
     tabindex="-1"
     aria-labelledby="modalDetailLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header bg-info text-white">

                <h5 class="modal-title fw-bold" id="modalDetailLabel">

                    <i class="bi bi-info-circle-fill me-2"></i>
                    Detail Jadwal Pelajaran

                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>

            </div>

            <div class="modal-body">

                <div class="text-center mb-4">

                    <div class="rounded-circle bg-info bg-opacity-10 text-info d-inline-flex align-items-center justify-content-center mb-2"
                         style="width:65px;height:65px;">

                        <i class="bi bi-calendar-week fs-2"></i>

                    </div>

                    <h5 class="fw-bold mb-1" id="detail_mapel">
                        -
                    </h5>

                    <span class="text-secondary small">
                        Informasi Jadwal Pelajaran
                    </span>

                </div>

                <div class="list-group list-group-flush">

                    <div class="list-group-item d-flex justify-content-between align-items-center gap-3">

                        <span class="text-secondary">
                            <i class="bi bi-calendar3 me-2"></i>
                            Hari & Waktu
                        </span>

                        <strong class="text-end" id="detail_waktu">
                            -
                        </strong>

                    </div>

                    <div class="list-group-item d-flex justify-content-between align-items-center gap-3">

                        <span class="text-secondary">
                            <i class="bi bi-person-badge me-2"></i>
                            Guru Pengajar
                        </span>

                        <strong class="text-end" id="detail_guru">
                            -
                        </strong>

                    </div>

                    <div class="list-group-item d-flex justify-content-between align-items-center gap-3">

                        <span class="text-secondary">
                            <i class="bi bi-building me-2"></i>
                            Kelas
                        </span>

                        <strong class="text-end" id="detail_kelas">
                            -
                        </strong>

                    </div>

                    <div class="list-group-item d-flex justify-content-between align-items-center gap-3">

                        <span class="text-secondary">
                            <i class="bi bi-toggle-on me-2"></i>
                            Status
                        </span>

                        <span id="detail_status">
                            -
                        </span>

                    </div>

                </div>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-secondary w-100"
                        data-bs-dismiss="modal">

                    <i class="bi bi-x-lg me-1"></i>
                    Tutup

                </button>

            </div>

        </div>

    </div>

</div>

@endsection


{{-- =====================================================
    JAVASCRIPT
===================================================== --}}

@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    'use strict';

    // ==========================================
    // BOOTSTRAP MODAL
    // ==========================================

    const createModalElement = document.getElementById('modalCreate');
    const editModalElement = document.getElementById('modalEdit');
    const detailModalElement = document.getElementById('modalDetail');

    const createModal = bootstrap.Modal.getOrCreateInstance(createModalElement);
    const editModal = bootstrap.Modal.getOrCreateInstance(editModalElement);
    const detailModal = bootstrap.Modal.getOrCreateInstance(detailModalElement);


    // ==========================================
    // HELPER
    // ==========================================

    function setValue(id, value) {

        const element = document.getElementById(id);

        if (element) {
            element.value = value ?? '';
        }

    }

    function setText(id, value) {

        const element = document.getElementById(id);

        if (element) {
            element.textContent = value ?? '-';
        }

    }

    function parseJadwal(button) {

        try {

            return JSON.parse(button.dataset.jadwal);

        } catch (error) {

            console.error('Gagal membaca data jadwal:', error);

            alert('Data jadwal tidak dapat dibaca.');

            return null;

        }

    }

    function isActive(jadwal) {

        return jadwal.is_active === true ||
               Number(jadwal.is_active) === 1;

    }


    // ==========================================
    // MODAL TAMBAH
    // ==========================================

    function openCreateModal() {

        const form = createModalElement.querySelector('form');

        form.reset();

        document.getElementById('create_is_active').checked = true;

        createModal.show();

    }

    document.getElementById('btnCreateJadwal')
        ?.addEventListener('click', openCreateModal);

    document.getElementById('btnCreateEmpty')
        ?.addEventListener('click', openCreateModal);


    // ==========================================
    // MODAL EDIT
    // ==========================================

    document.querySelectorAll('.btn-edit').forEach(button => {

        button.addEventListener('click', function () {

            const jadwal = parseJadwal(this);

            if (!jadwal) return;

            // URL UPDATE
            document.getElementById('formEdit').action =
                @json(url('/admin/jadwal')) + '/' + encodeURIComponent(jadwal.id);

            // DATA JADWAL
            setValue('edit_hari', jadwal.hari);

            setValue(
                'edit_jam_masuk',
                jadwal.jam_masuk?.substring(0, 5)
            );

            setValue(
                'edit_jam_pulang',
                jadwal.jam_pulang?.substring(0, 5)
            );

            setValue('edit_guru_id', jadwal.guru_id);
            setValue('edit_mapel_id', jadwal.mapel_id);
            setValue('edit_kelas_id', jadwal.kelas_id);

            document.getElementById('edit_is_active').checked =
                isActive(jadwal);

            editModal.show();

        });

    });


    // ==========================================
    // MODAL DETAIL
    // ==========================================

    document.querySelectorAll('.btn-detail').forEach(button => {

        button.addEventListener('click', function () {

            const jadwal = parseJadwal(this);

            if (!jadwal) return;

            const jamMasuk = jadwal.jam_masuk
                ? jadwal.jam_masuk.substring(0, 5)
                : '-';

            const jamPulang = jadwal.jam_pulang
                ? jadwal.jam_pulang.substring(0, 5)
                : '-';

            const namaGuru =
                jadwal.guru?.nama ||
                jadwal.guru?.user?.name ||
                '-';

            const namaMapel =
                jadwal.mapel?.nama_mapel || '-';

            const namaKelas =
                jadwal.kelas?.nama_kelas || '-';

            setText(
                'detail_mapel',
                namaMapel
            );

            setText(
                'detail_waktu',
                `${jadwal.hari ?? '-'}, ${jamMasuk} - ${jamPulang}`
            );

            setText(
                'detail_guru',
                namaGuru
            );

            setText(
                'detail_kelas',
                namaKelas
            );

            // STATUS BADGE
            const statusElement = document.getElementById('detail_status');

            const badge = document.createElement('span');

            badge.className = isActive(jadwal)
                ? 'badge text-bg-success'
                : 'badge text-bg-secondary';

            badge.textContent = isActive(jadwal)
                ? 'Aktif'
                : 'Nonaktif';

            statusElement.replaceChildren(badge);

            detailModal.show();

        });

    });


    // ==========================================
    // KONFIRMASI HAPUS
    // ==========================================

    document.querySelectorAll('.form-delete-jadwal').forEach(form => {

        form.addEventListener('submit', function (event) {

            const confirmed = window.confirm(
                'Apakah Anda yakin ingin menghapus jadwal pelajaran ini?'
            );

            if (!confirmed) {
                event.preventDefault();
            }

        });

    });

});
</script>

@endpush