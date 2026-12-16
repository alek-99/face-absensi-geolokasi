
@extends('layouts.guru')

@section('title', 'Detail Rekap Absen Siswa')
@section('page_title', 'Detail Rekap Absen Siswa')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="row mb-3 mt-3">

        <div class="col-12">

            <div class="card card-primary card-outline shadow-sm">

                <div class="card-body">

                    <div class="row align-items-center">

                        <div class="col-lg-7">

                            <a href="{{ route('guru.rekap-absen.index') }}"
                               class="btn btn-outline-secondary btn-sm mb-3">
                                <i class="fas fa-arrow-left me-1"></i>
                                Kembali ke Daftar Rekap
                            </a>

                            <div class="d-flex align-items-center gap-3">

                                <div class="text-success">
                                    <i class="fas fa-book-open fa-2x"></i>
                                </div>

                                <div>
                                    <h4 class="fw-bold mb-1">
                                        {{ $jadwal->mapel?->nama_mapel ?? '-' }}
                                    </h4>

                                    <div class="text-muted small">

                                        <span class="me-3">
                                            <i class="fas fa-school me-1 text-success"></i>
                                            Kelas:
                                            <strong class="text-dark">
                                                {{ $jadwal->kelas?->nama_kelas ?? '-' }}
                                            </strong>
                                        </span>

                                        <span>
                                            <i class="fas fa-calendar-alt me-1 text-success"></i>
                                            {{ $jadwal->hari }}
                                        </span>

                                    </div>
                                </div>

                            </div>

                        </div>


                        {{-- FILTER DAN EXPORT --}}
                        <div class="col-lg-5 mt-3 mt-lg-0">

                            <div class="d-flex flex-column flex-sm-row justify-content-lg-end gap-2">

                                <form method="GET"
                                      action="{{ route('guru.rekap-absen.detail', $jadwal->id) }}"
                                      class="d-flex gap-2">

                                    <input type="month"
                                           name="bulan"
                                           value="{{ $bulan }}"
                                           class="form-control form-control-sm"
                                           required>

                                    <button type="submit"
                                            class="btn btn-primary btn-sm text-nowrap">
                                        <i class="fas fa-filter me-1"></i>
                                        Filter
                                    </button>

                                </form>

                                <a href="{{ route('guru.rekap-absen.export', [$jadwal->id, 'bulan' => $bulan]) }}"
                                   class="btn btn-success btn-sm text-nowrap">

                                    <i class="fas fa-file-excel me-1"></i>
                                    Export Excel

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- STATISTIK --}}
    @php
        $totalHadir = collect($siswas)->sum('hadir');
        $totalIzin = collect($siswas)->sum('izin');
        $totalSakit = collect($siswas)->sum('sakit');
        $totalAlfa = collect($siswas)->sum('alfa');
        $totalSiswa = count($siswas);
    @endphp


    <div class="row">

        {{-- TOTAL SISWA --}}
        <div class="col-xl-3 col-md-6 col-sm-6">

            <div class="info-box shadow-sm">

                <span class="info-box-icon bg-info">
                    <i class="fas fa-users"></i>
                </span>

                <div class="info-box-content">

                    <span class="info-box-text">
                        Total Siswa
                    </span>

                    <span class="info-box-number">
                        {{ number_format($totalSiswa) }}
                    </span>

                    <small class="text-muted">
                        Siswa terdaftar
                    </small>

                </div>

            </div>

        </div>


        {{-- TOTAL HADIR --}}
        <div class="col-xl-3 col-md-6 col-sm-6">

            <div class="info-box shadow-sm">

                <span class="info-box-icon bg-success">
                    <i class="fas fa-user-check"></i>
                </span>

                <div class="info-box-content">

                    <span class="info-box-text">
                        Total Hadir
                    </span>

                    <span class="info-box-number">
                        {{ number_format($totalHadir) }}
                    </span>

                    <small class="text-muted">
                        Kehadiran tercatat
                    </small>

                </div>

            </div>

        </div>


        {{-- IZIN DAN SAKIT --}}
        <div class="col-xl-3 col-md-6 col-sm-6">

            <div class="info-box shadow-sm">

                <span class="info-box-icon bg-warning">
                    <i class="fas fa-envelope-open-text"></i>
                </span>

                <div class="info-box-content">

                    <span class="info-box-text">
                        Total Izin / Sakit
                    </span>

                    <span class="info-box-number">
                        {{ number_format($totalIzin + $totalSakit) }}
                    </span>

                    <small class="text-muted">
                        Izin: {{ $totalIzin }} |
                        Sakit: {{ $totalSakit }}
                    </small>

                </div>

            </div>

        </div>


        {{-- TOTAL ALFA --}}
        <div class="col-xl-3 col-md-6 col-sm-6">

            <div class="info-box shadow-sm">

                <span class="info-box-icon bg-danger">
                    <i class="fas fa-user-times"></i>
                </span>

                <div class="info-box-content">

                    <span class="info-box-text">
                        Total Alfa
                    </span>

                    <span class="info-box-number">
                        {{ number_format($totalAlfa) }}
                    </span>

                    <small class="text-muted">
                        Tidak hadir 
                    </small>

                </div>

            </div>

        </div>

    </div>


    {{-- TABEL REKAP --}}
    <div class="card card-primary card-outline shadow-sm">

        {{-- CARD HEADER --}}
        <div class="card-header">

            <div class="row align-items-center">

                <div class="col-lg-6">

                    <h3 class="card-title fw-bold">
                        <i class="fas fa-table text-success me-2"></i>
                        Data Rekapitulasi Presensi
                    </h3>

                    <div class="text-muted small mt-2">

                        Periode:
                        <strong class="text-dark">
                            {{ \Carbon\Carbon::createFromFormat('Y-m', $bulan)->translatedFormat('F Y') }}
                        </strong>

                    </div>

                </div>


                {{-- SEARCH DAN LIMIT --}}
                <div class="col-lg-6 mt-3 mt-lg-0">

                    <div class="d-flex flex-column flex-sm-row justify-content-lg-end gap-2">

                        <div class="input-group input-group-sm">

                            <span class="input-group-text">
                                <i class="fas fa-search text-muted"></i>
                            </span>

                            <input type="search"
                                   id="searchSiswa"
                                   class="form-control"
                                   placeholder="Cari nama / NISN...">

                        </div>

                        <select id="perPage"
                                class="form-select form-select-sm"
                                aria-label="Jumlah data per halaman">

                            <option value="5">5 Data</option>
                            <option value="10" selected>10 Data</option>
                            <option value="25">25 Data</option>
                            <option value="50">50 Data</option>
                            <option value="all">Semua</option>

                        </select>

                    </div>

                </div>

            </div>

        </div>


        {{-- TABLE BODY --}}
        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover table-bordered align-middle mb-0"
                       id="tableRekap">

                    <thead class="table-dark">

                        <tr>

                            <th class="text-center" style="width: 65px;">
                                No
                            </th>

                            <th style="min-width: 230px;">
                                Identitas Siswa
                            </th>

                            <th class="text-center">
                                <span class="text-success">Hadir (H)</span>
                            </th>

                            <th class="text-center">
                                <span class="text-warning">Izin (I)</span>
                            </th>

                            <th class="text-center">
                                <span class="text-info">Sakit (S)</span>
                            </th>

                            <th class="text-center">
                                <span class="text-danger">Alfa (A)</span>
                            </th>

                            <th class="text-center">
                                Total Sesi
                            </th>

                        </tr>

                    </thead>


                    <tbody id="rekapBody">

                        @forelse($siswas as $idx => $s)

                            <tr class="siswa-row"
                                data-search="{{ strtolower(($s['nama'] ?? '').' '.($s['nisn'] ?? '')) }}">

                                {{-- NOMOR --}}
                                <td class="text-center text-muted fw-semibold">
                                    {{ sprintf('%02d', $idx + 1) }}
                                </td>


                                {{-- IDENTITAS SISWA --}}
                                <td>

                                    <div class="d-flex align-items-center gap-2">

                                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                             style="width: 42px; height: 42px;">

                                            {{ strtoupper(substr($s['nama'] ?? '-', 0, 1)) }}

                                        </div>

                                        <div>

                                            <div class="fw-bold text-dark">
                                                {{ $s['nama'] ?? '-' }}
                                            </div>

                                            <small class="text-muted">
                                                NISN:
                                                <span class="font-monospace">
                                                    {{ $s['nisn'] ?? '-' }}
                                                </span>
                                            </small>

                                        </div>

                                    </div>

                                </td>


                                {{-- HADIR --}}
                                <td class="text-center">

                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                                        {{ $s['hadir'] }}
                                    </span>

                                </td>


                                {{-- IZIN --}}
                                <td class="text-center">

                                    <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2">
                                        {{ $s['izin'] }}
                                    </span>

                                </td>


                                {{-- SAKIT --}}
                                <td class="text-center">

                                    <span class="badge bg-info bg-opacity-10 text-info px-3 py-2">
                                        {{ $s['sakit'] }}
                                    </span>

                                </td>


                                {{-- ALFA --}}
                                <td class="text-center">

                                    <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2">
                                        {{ $s['alfa'] }}
                                    </span>

                                </td>


                                {{-- TOTAL --}}
                                <td class="text-center">

                                    <span class="badge bg-secondary px-3 py-2">
                                        {{ $s['total'] }} Sesi
                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-5">

                                    <i class="fas fa-folder-open fa-3x text-secondary mb-3"></i>

                                    <h6 class="fw-bold">
                                        Belum Ada Data Presensi
                                    </h6>

                                    <p class="text-muted small mb-0">
                                        Belum ada data presensi siswa untuk periode ini.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- SEARCH EMPTY --}}
            <div id="noResult"
                 class="text-center py-5 d-none">

                <i class="fas fa-search fa-3x text-secondary mb-3"></i>

                <h6 class="fw-bold">
                    Data Tidak Ditemukan
                </h6>

                <p class="text-muted small mb-0">
                    Coba gunakan kata kunci pencarian lainnya.
                </p>

            </div>

        </div>


        {{-- TABLE FOOTER --}}
        <div class="card-footer bg-white">

            <div class="row align-items-center">

                <div class="col-md-5 text-center text-md-start mb-2 mb-md-0">

                    <small class="text-muted" id="tableInfo">
                        Menampilkan data siswa
                    </small>

                </div>

                <div class="col-md-7">

                    <nav aria-label="Navigasi halaman rekap">

                        <ul class="pagination pagination-sm justify-content-center justify-content-md-end mb-0"
                            id="pagination">
                        </ul>

                    </nav>

                </div>

            </div>

        </div>

    </div>


    {{-- KETERANGAN STATUS --}}
    <div class="card shadow-sm">

        <div class="card-body">

            <div class="row align-items-center">

                <div class="col-lg-2 mb-2 mb-lg-0">

                    <span class="fw-bold small text-muted">
                        KETERANGAN STATUS
                    </span>

                </div>

                <div class="col-lg-10">

                    <div class="d-flex flex-wrap gap-3">

                        <span class="text-success small">
                            <i class="fas fa-circle me-1"></i>
                            H = Hadir
                        </span>

                        <span class="text-warning small">
                            <i class="fas fa-circle me-1"></i>
                            I = Izin
                        </span>

                        <span class="text-info small">
                            <i class="fas fa-circle me-1"></i>
                            S = Sakit
                        </span>

                        <span class="text-danger small">
                            <i class="fas fa-circle me-1"></i>
                            A = Alfa
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection


@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('searchSiswa');
    const perPageSelect = document.getElementById('perPage');
    const tbody = document.getElementById('rekapBody');
    const pagination = document.getElementById('pagination');
    const tableInfo = document.getElementById('tableInfo');
    const noResult = document.getElementById('noResult');
    const table = document.getElementById('tableRekap');

    if (!tbody || !searchInput || !perPageSelect) return;

    const allRows = Array.from(
        tbody.querySelectorAll('.siswa-row')
    );

    let currentPage = 1;


    /* =================================
       FILTER DATA
    ================================= */

    function getFilteredRows() {

        const keyword = searchInput.value
            .toLowerCase()
            .trim();

        return allRows.filter(row => {

            return row.dataset.search.includes(keyword);

        });

    }


    /* =================================
       RENDER TABLE
    ================================= */

    function renderTable() {

        const filteredRows = getFilteredRows();

        const perPage = perPageSelect.value === 'all'
            ? Math.max(filteredRows.length, 1)
            : parseInt(perPageSelect.value, 10);

        const total = filteredRows.length;

        const totalPages = Math.max(
            1,
            Math.ceil(total / perPage)
        );

        if (currentPage > totalPages) {
            currentPage = totalPages;
        }

        const start = (currentPage - 1) * perPage;

        const end = start + perPage;


        // Sembunyikan seluruh baris
        allRows.forEach(row => {
            row.classList.add('d-none');
        });


        // Tampilkan data sesuai halaman
        filteredRows.slice(start, end).forEach(row => {
            row.classList.remove('d-none');
        });


        // Empty search
        noResult.classList.toggle(
            'd-none',
            total !== 0 || allRows.length === 0
        );


        // Informasi tabel
        const displayedStart = total > 0
            ? start + 1
            : 0;

        const displayedEnd = Math.min(end, total);

        tableInfo.innerHTML = `
            Menampilkan
            <strong>${displayedStart} - ${displayedEnd}</strong>
            dari
            <strong>${total}</strong>
            siswa
        `;


        // Pagination
        renderPagination(totalPages);

    }


    /* =================================
       PAGINATION
    ================================= */

    function renderPagination(totalPages) {

        pagination.innerHTML = '';


        function addButton(label, page, disabled, active) {

            const li = document.createElement('li');

            li.className = 'page-item';

            if (disabled) {
                li.classList.add('disabled');
            }

            if (active) {
                li.classList.add('active');
            }


            const button = document.createElement('button');

            button.type = 'button';

            button.className = 'page-link';

            button.textContent = label;

            button.disabled = disabled;

            button.setAttribute(
                'aria-current',
                active ? 'page' : 'false'
            );


            button.addEventListener('click', function () {

                if (disabled || active) return;

                currentPage = page;

                renderTable();

            });


            li.appendChild(button);

            pagination.appendChild(li);

        }


        // Previous
        addButton(
            '‹',
            currentPage - 1,
            currentPage === 1,
            false
        );


        // Page numbers
        const pages = [];

        for (let i = 1; i <= totalPages; i++) {

            if (
                i === 1 ||
                i === totalPages ||
                Math.abs(i - currentPage) <= 1
            ) {

                pages.push(i);

            }

        }


        let previousPage = 0;

        pages.forEach(page => {

            if (previousPage && page - previousPage > 1) {

                const li = document.createElement('li');

                li.className = 'page-item disabled';

                const span = document.createElement('span');

                span.className = 'page-link';

                span.textContent = '...';

                li.appendChild(span);

                pagination.appendChild(li);

            }


            addButton(
                page,
                page,
                false,
                currentPage === page
            );

            previousPage = page;

        });


        // Next
        addButton(
            '›',
            currentPage + 1,
            currentPage === totalPages,
            false
        );

    }


    /* =================================
       EVENT SEARCH
    ================================= */

    searchInput.addEventListener('input', function () {

        currentPage = 1;

        renderTable();

    });


    /* =================================
       EVENT PER PAGE
    ================================= */

    perPageSelect.addEventListener('change', function () {

        currentPage = 1;

        renderTable();

    });


    /* =================================
       INITIALIZE
    ================================= */

    renderTable();

});

</script>

@endpush
