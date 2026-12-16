
@extends('layouts.guru')

@section('title', 'Riwayat Absensi')
@section('page_title', 'Riwayat Absensi')

@section('content')

@php
    $statusStyles = [
        'hadir'      => 'success',
        'terlambat'  => 'warning',
        'izin'       => 'info',
        'sakit'      => 'primary',
        'cuti'       => 'secondary',
        'tugas_luar' => 'info',
        'alpha'      => 'danger',
    ];

    $approvalStyles = [
        'disetujui' => 'success',
        'ditolak'   => 'danger',
        'pending'   => 'warning',
    ];
@endphp

<div class="container-fluid">

    {{-- PAGE HEADER --}}
    <div class="row mb-4 mt-3">
        <div class="col-12">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h3 class="fw-bold mb-1">Riwayat Absensi</h3>
                    <p class="text-muted mb-2">
                        Pantau dan kelola catatan kehadiran Anda berdasarkan periode.
                    </p>

                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 small">
                            <li class="breadcrumb-item">
                                <a href="{{ route('guru.absensi.index') }}"
                                   class="text-decoration-none">
                                    Absensi
                                </a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">
                                Riwayat
                            </li>
                        </ol>
                    </nav>
                </div>

                <div>
                    <button type="button"
                            class="btn btn-success"
                            data-bs-toggle="modal"
                            data-bs-target="#modalExcel">
                        <i class="fa-solid fa-file-excel me-2"></i>
                        Export Excel
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- FILTER PERIODE --}}
    <div class="card card-primary card-outline shadow-sm mb-4">

        <div class="card-header">
            <h3 class="card-title fw-semibold">
                <i class="fa-solid fa-filter me-2 text-primary"></i>
                Filter Riwayat
            </h3>
        </div>

        <div class="card-body">

            <form action="{{ route('guru.absensi.riwayat') }}" method="GET">

                <div class="row g-3 align-items-end">

                    <div class="col-12 col-md-4 col-lg-3">
                        <label for="filter-bulan" class="form-label fw-semibold">
                            Bulan
                        </label>

                        <select name="bulan"
                                id="filter-bulan"
                                class="form-select">

                            @for ($m = 1; $m <= 12; $m++)
                                <option value="{{ sprintf('%02d', $m) }}"
                                    {{ request('bulan', now()->format('m')) == sprintf('%02d', $m) ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                                </option>
                            @endfor

                        </select>
                    </div>

                    <div class="col-12 col-md-4 col-lg-3">
                        <label for="filter-tahun" class="form-label fw-semibold">
                            Tahun
                        </label>

                        <select name="tahun"
                                id="filter-tahun"
                                class="form-select">

                            @for ($y = now()->year; $y >= now()->year - 3; $y--)
                                <option value="{{ $y }}"
                                    {{ request('tahun', now()->year) == $y ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>
                            @endfor

                        </select>
                    </div>

                    <div class="col-12 col-md-auto">
                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-magnifying-glass me-2"></i>
                                Terapkan Filter
                            </button>

                            <a href="{{ route('guru.absensi.riwayat') }}"
                               class="btn btn-outline-secondary">
                                <i class="fa-solid fa-rotate-left me-1"></i>
                                Reset
                            </a>
                        </div>
                    </div>

                </div>

            </form>

        </div>
    </div>

    {{-- DATA RIWAYAT --}}
    <div class="card shadow-sm">

        <div class="card-header py-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                <div>
                    <h3 class="card-title fw-bold">
                        <i class="fa-solid fa-calendar-check text-primary me-2"></i>
                        Data Riwayat Kehadiran
                    </h3>
                    <div class="text-muted small mt-2">
                        Daftar seluruh aktivitas presensi Anda.
                    </div>
                </div>

                <span class="badge text-bg-primary fs-6">
                    {{ $riwayat->total() }} Data
                </span>

            </div>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover table-striped align-middle mb-0">

                    <thead class="table-light">
                        <tr class="text-nowrap">

                            <th class="text-center px-3" style="width: 65px;">
                                No.
                            </th>

                            <th>Tanggal</th>
                            <th>Jam Masuk</th>
                            <th>Jam Pulang</th>
                            <th>Status Kehadiran</th>
                            <th>Persetujuan</th>

                            <th class="text-center" style="width: 90px;">
                                Aksi
                            </th>

                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($riwayat as $index => $row)

                            @php
                                $status = strtolower($row->status);

                                $statusText = ucwords(str_replace('_', ' ', $status));

                                $statusColor = $statusStyles[$status] ?? 'secondary';

                                $approval = strtolower($row->status_persetujuan ?? 'pending');

                                $approvalText = ucfirst($approval);

                                $approvalColor = $approvalStyles[$approval] ?? 'warning';

                                $isPermit = in_array($status, [
                                    'izin',
                                    'sakit',
                                    'cuti',
                                    'tugas_luar'
                                ]);

                                $jamMasuk = $isPermit
                                    ? '-'
                                    : ($row->jam_masuk
                                        ? \Carbon\Carbon::parse($row->jam_masuk)->format('H:i')
                                        : '-');

                                $jamPulang = $isPermit
                                    ? '-'
                                    : ($row->jam_pulang
                                        ? \Carbon\Carbon::parse($row->jam_pulang)->format('H:i')
                                        : '-');

                                $tanggal = \Carbon\Carbon::parse($row->tanggal);
                            @endphp

                            <tr>

                                <td class="text-center text-muted">
                                    {{ ($riwayat->firstItem() ?? 1) + $index }}
                                </td>

                                <td class="text-nowrap">
                                    <div class="fw-semibold">
                                        {{ $tanggal->translatedFormat('d F Y') }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $tanggal->translatedFormat('l') }}
                                    </small>
                                </td>

                                <td class="text-nowrap">
                                    <span class="fw-semibold">
                                        <i class="fa-solid fa-right-to-bracket text-success me-2"></i>
                                        {{ $jamMasuk }}
                                    </span>
                                </td>

                                <td class="text-nowrap">
                                    <span class="fw-semibold">
                                        <i class="fa-solid fa-right-from-bracket text-danger me-2"></i>
                                        {{ $jamPulang }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge text-bg-{{ $statusColor }}">
                                        {{ $statusText }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge text-bg-{{ $approvalColor }}">
                                        {{ $approvalText }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <button type="button"
                                            class="btn btn-outline-primary btn-sm"
                                            title="Lihat Detail"
                                            aria-label="Lihat detail presensi"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalDetail"

                                            data-tanggal="{{ $tanggal->translatedFormat('l, d F Y') }}"
                                            data-status="{{ $statusText }}"
                                            data-statuscolor="{{ $statusColor }}"
                                            data-approval="{{ $approvalText }}"
                                            data-approvalcolor="{{ $approvalColor }}"
                                            data-masuk="{{ $jamMasuk }}"
                                            data-pulang="{{ $jamPulang }}"
                                            data-keterangan="{{ $row->keterangan ?? '-' }}"
                                            data-bukti="{{ $row->bukti_dokumen ? Storage::url($row->bukti_dokumen) : '' }}">

                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-5">

                                    <div class="mb-3">
                                        <i class="fa-regular fa-calendar-xmark fa-3x text-secondary"></i>
                                    </div>

                                    <h5 class="fw-bold text-secondary">
                                        Belum Ada Riwayat Absensi
                                    </h5>

                                    <p class="text-muted mb-0">
                                        Tidak ditemukan data presensi pada periode yang dipilih.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- PAGINATION --}}
        @if (method_exists($riwayat, 'links'))

            <div class="card-footer bg-white">

                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">

                    <small class="text-muted">
                        Menampilkan
                        <strong>{{ $riwayat->firstItem() ?? 0 }}</strong>
                        sampai
                        <strong>{{ $riwayat->lastItem() ?? 0 }}</strong>
                        dari
                        <strong>{{ $riwayat->total() }}</strong>
                        data
                    </small>

                    <div>
                        {{ $riwayat->appends(request()->query())->links() }}
                    </div>

                </div>

            </div>

        @endif

    </div>

</div>


{{-- ================================================= --}}
{{-- MODAL EXPORT EXCEL --}}
{{-- ================================================= --}}

<div class="modal fade" id="modalExcel" tabindex="-1"
     aria-labelledby="modalExcelLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content shadow">

            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalExcelLabel">
                    <i class="fa-solid fa-file-excel text-success me-2"></i>
                    Export Laporan Presensi
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Tutup">
                </button>
            </div>

            <form action="{{ route('guru.absensi.cetak-excel') }}"
                  method="GET"
                  target="_blank"
                  id="formExcel">

                <div class="modal-body">

                    <div class="alert alert-success d-flex align-items-start gap-2">
                        <i class="fa-solid fa-circle-info mt-1"></i>
                        <div class="small">
                            Pilih periode laporan presensi yang ingin diunduh dalam format Excel.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="excel-bulan" class="form-label fw-semibold">
                            Bulan Laporan
                        </label>

                        <select name="bulan" id="excel-bulan" class="form-select">

                            @for ($m = 1; $m <= 12; $m++)
                                <option value="{{ sprintf('%02d', $m) }}"
                                    {{ request('bulan', now()->format('m')) == sprintf('%02d', $m) ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                                </option>
                            @endfor

                        </select>
                    </div>

                    <div class="mb-2">
                        <label for="excel-tahun" class="form-label fw-semibold">
                            Tahun Laporan
                        </label>

                        <select name="tahun" id="excel-tahun" class="form-select">

                            @for ($y = now()->year; $y >= now()->year - 3; $y--)
                                <option value="{{ $y }}"
                                    {{ request('tahun', now()->year) == $y ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>
                            @endfor

                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-outline-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-success">
                        <i class="fa-solid fa-download me-2"></i>
                        Unduh Excel
                    </button>
                </div>

            </form>

        </div>

    </div>

</div>


{{-- ================================================= --}}
{{-- MODAL DETAIL PRESENSI --}}
{{-- ================================================= --}}

<div class="modal fade" id="modalDetail" tabindex="-1"
     aria-labelledby="modalDetailLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content shadow">

            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalDetailLabel">
                    <i class="fa-solid fa-circle-info text-primary me-2"></i>
                    Detail Presensi
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Tutup">
                </button>
            </div>

            <div class="modal-body">

                {{-- TANGGAL --}}
                <div class="mb-3">
                    <label class="form-label text-muted small mb-1">
                        Tanggal Presensi
                    </label>

                    <div class="fw-bold" id="detailTanggal">
                        -
                    </div>
                </div>

                <hr>

                {{-- JAM --}}
                <div class="row g-3 mb-3">

                    <div class="col-6">
                        <div class="border rounded p-3 h-100">
                            <div class="text-muted small mb-2">
                                <i class="fa-solid fa-right-to-bracket text-success me-1"></i>
                                Jam Masuk
                            </div>

                            <div class="fw-bold fs-5 text-success" id="detailMasuk">
                                -
                            </div>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="border rounded p-3 h-100">
                            <div class="text-muted small mb-2">
                                <i class="fa-solid fa-right-from-bracket text-danger me-1"></i>
                                Jam Pulang
                            </div>

                            <div class="fw-bold fs-5 text-danger" id="detailPulang">
                                -
                            </div>
                        </div>
                    </div>

                </div>

                <hr>

                {{-- STATUS KEHADIRAN --}}
                <div class="mb-3">
                    <label class="form-label text-muted small mb-2">
                        Status Kehadiran
                    </label>

                    <div>
                        <span id="detailStatus" class="badge">
                            -
                        </span>
                    </div>
                </div>

                {{-- STATUS PERSETUJUAN --}}
                <div class="mb-3">
                    <label class="form-label text-muted small mb-2">
                        Status Persetujuan
                    </label>

                    <div>
                        <span id="detailApproval" class="badge">
                            -
                        </span>
                    </div>
                </div>

                {{-- KETERANGAN --}}
                <div class="mb-3">
                    <label class="form-label text-muted small mb-2">
                        Keterangan / Alasan
                    </label>

                    <div class="bg-body-secondary border rounded p-3 small"
                         id="detailKeterangan">
                        -
                    </div>
                </div>

                {{-- DOKUMEN --}}
                <div id="buktiArea" class="d-none">

                    <label class="form-label text-muted small mb-2">
                        Dokumen Lampiran
                    </label>

                    <a href="#"
                       id="detailBukti"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn btn-outline-primary w-100">

                        <i class="fa-solid fa-file-arrow-down me-2"></i>
                        Lihat Dokumen Lampiran

                    </a>

                </div>

            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>

        </div>

    </div>

</div>


{{-- ================================================= --}}
{{-- JAVASCRIPT --}}
{{-- ================================================= --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    // MODAL DETAIL
    const modalDetail = document.getElementById('modalDetail');

    if (modalDetail) {

        modalDetail.addEventListener('show.bs.modal', function (event) {

            const button = event.relatedTarget;

            if (!button) return;

            document.getElementById('detailTanggal').textContent =
                button.dataset.tanggal || '-';

            document.getElementById('detailMasuk').textContent =
                button.dataset.masuk || '-';

            document.getElementById('detailPulang').textContent =
                button.dataset.pulang || '-';

            document.getElementById('detailKeterangan').textContent =
                button.dataset.keterangan || '-';

            // STATUS KEHADIRAN
            const status = document.getElementById('detailStatus');
            const statusColor = button.dataset.statuscolor || 'secondary';

            status.textContent = button.dataset.status || '-';
            status.className = 'badge text-bg-' + statusColor;

            // STATUS PERSETUJUAN
            const approval = document.getElementById('detailApproval');
            const approvalColor = button.dataset.approvalcolor || 'secondary';

            approval.textContent = button.dataset.approval || '-';
            approval.className = 'badge text-bg-' + approvalColor;

            // DOKUMEN LAMPIRAN
            const buktiArea = document.getElementById('buktiArea');
            const detailBukti = document.getElementById('detailBukti');
            const bukti = button.dataset.bukti || '';

            if (bukti.trim() !== '') {
                buktiArea.classList.remove('d-none');
                detailBukti.href = bukti;
            } else {
                buktiArea.classList.add('d-none');
                detailBukti.removeAttribute('href');
            }

        });

        modalDetail.addEventListener('hidden.bs.modal', function () {
            document.getElementById('detailBukti').removeAttribute('href');
        });
    }

    // FORM EXPORT EXCEL
    const formExcel = document.getElementById('formExcel');
    const modalExcel = document.getElementById('modalExcel');

    if (formExcel && modalExcel) {

        formExcel.addEventListener('submit', function () {

            const modalInstance =
                bootstrap.Modal.getInstance(modalExcel);

            if (modalInstance) {
                setTimeout(function () {
                    modalInstance.hide();
                }, 300);
            }

        });

    }

});
</script>

@endsection
