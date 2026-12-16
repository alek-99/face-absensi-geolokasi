
@extends('layouts.admin')

@section('title', 'Pengajuan Ijin')

@section('content')

<div class="container-fluid">

    {{-- HEADER HALAMAN --}}
    <div class="card card-dark card-outline shadow-sm mb-4">
        <div class="card-header">
            <h3 class="card-title fw-bold">
                <i class="fas fa-clipboard-check me-2"></i>
                MANAJEMEN PENGAJUAN ABSENSI
            </h3>
            <div class="card-tools">
                <span class="badge bg-success">SIAFI ADMIN</span>
            </div>
        </div>

        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h4 class="fw-bold mb-1">
                        DAFTAR PENGAJUAN ABSENSI GURU
                    </h4>
                    <p class="text-muted mb-0">
                        Kelola dan proses persetujuan pengajuan izin dan sakit guru.
                    </p>
                </div>

                <div class="col-lg-5 mt-3 mt-lg-0">
                    <form action="{{ route('admin.absensi.pengajuan') }}"
                          method="GET"
                          class="row g-2 justify-content-lg-end align-items-center">

                        <div class="col-auto">
                            <label for="status" class="col-form-label fw-semibold">
                                <i class="fas fa-filter me-1 text-success"></i>
                                Filter Status
                            </label>
                        </div>

                        <div class="col-auto">
                            <select name="status"
                                    id="status"
                                    class="form-select"
                                    onchange="this.form.submit()">

                                <option value="">Semua Status</option>

                                <option value="pending"
                                    {{ request('status') == 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>

                                <option value="disetujui"
                                    {{ request('status') == 'disetujui' ? 'selected' : '' }}>
                                    Disetujui
                                </option>

                                <option value="ditolak"
                                    {{ request('status') == 'ditolak' ? 'selected' : '' }}>
                                    Ditolak
                                </option>

                            </select>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    {{-- STATISTIK / INFORMASI --}}
    <div class="row mb-4">

        <div class="col-lg-4 col-md-6">
            <div class="info-box shadow-sm">
                <span class="info-box-icon text-bg-primary">
                    <i class="fas fa-folder-open"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Pengajuan</span>
                    <span class="info-box-number">
                        {{ $pengajuan->total() }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="info-box shadow-sm">
                <span class="info-box-icon text-bg-warning">
                    <i class="fas fa-clock"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Status Filter</span>
                    <span class="info-box-number">
                        {{ request('status') ? ucfirst(request('status')) : 'Semua' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="info-box shadow-sm">
                <span class="info-box-icon text-bg-success">
                    <i class="fas fa-user-shield"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Manajemen</span>
                    <span class="info-box-number">Administrator</span>
                </div>
            </div>
        </div>

    </div>


    {{-- CARD DATA PENGAJUAN --}}
    <div class="card card-dark shadow-sm">

        <div class="card-header">
            <h3 class="card-title fw-bold">
                <i class="fas fa-table me-2"></i>
                DATA PENGAJUAN ABSENSI
            </h3>

            <div class="card-tools">
                <span class="badge bg-success">
                    {{ $pengajuan->total() }} Data
                </span>
            </div>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover table-striped align-middle mb-0">

                    <thead class="table-dark">
                        <tr>
                            <th class="text-center" width="60">No</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Informasi Guru</th>
                            <th>Keterangan</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" width="160">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($pengajuan as $index => $item)

                            <tr>
                                <td class="text-center fw-semibold">
                                    {{ $pengajuan->firstItem() + $index }}
                                </td>

                                <td class="text-nowrap">
                                    <div class="fw-semibold">
                                        {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                                    </div>
                                    <small class="text-muted">
                                        <i class="far fa-calendar-alt me-1"></i>
                                        Tanggal Absensi
                                    </small>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">

                                        <div class="me-2">
                                            <span class="bg-success-subtle text-success rounded-circle d-inline-flex align-items-center justify-content-center"
                                                  style="width: 40px; height: 40px;">
                                                <i class="fas fa-user"></i>
                                            </span>
                                        </div>

                                        <div>
                                            <div class="fw-bold text-dark">
                                                {{ $item->guru->user->name ?? 'N/A' }}
                                            </div>
                                            <small class="text-muted">
                                                NIP: {{ $item->guru->nip ?? '-' }}
                                            </small>
                                        </div>

                                    </div>
                                </td>

                                <td>
                                    <span class="d-inline-block text-truncate"
                                          style="max-width: 220px;"
                                          title="{{ $item->keterangan }}">
                                        {{ $item->keterangan ?? '-' }}
                                    </span>
                                </td>

                                <td class="text-center text-nowrap">

                                    @if($item->status_persetujuan == 'pending')

                                        <span class="badge bg-warning text-dark">
                                            <i class="fas fa-clock me-1"></i>
                                            Pending
                                        </span>

                                    @elseif($item->status_persetujuan == 'disetujui')

                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i>
                                            Disetujui
                                        </span>

                                    @else

                                        <span class="badge bg-danger">
                                            <i class="fas fa-times-circle me-1"></i>
                                            Ditolak
                                        </span>

                                    @endif

                                </td>

                                <td class="text-center text-nowrap">

                                    <button type="button"
                                            onclick="openDetailModal({{ $item->id }})"
                                            class="btn btn-sm btn-outline-primary">

                                        <i class="fas fa-eye me-1"></i>
                                        Detail

                                    </button>

                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center py-5">

                                    <i class="fas fa-folder-open fa-3x text-secondary mb-3"></i>

                                    <h5 class="fw-bold text-secondary">
                                        Tidak Ada Pengajuan
                                    </h5>

                                    <p class="text-muted mb-0">
                                        Belum terdapat data pengajuan absensi guru.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- PAGINATION --}}
        @if($pengajuan->hasPages())

            <div class="card-footer clearfix">

                <div class="float-start text-muted small">
                    Menampilkan {{ $pengajuan->firstItem() }}
                    - {{ $pengajuan->lastItem() }}
                    dari {{ $pengajuan->total() }} data
                </div>

                <div class="float-end">
                    {{ $pengajuan->withQueryString()->links() }}
                </div>

            </div>

        @endif

    </div>

</div>


{{-- MODAL DETAIL PENGAJUAN --}}
<div class="modal fade" id="detailModal" tabindex="-1"
     aria-labelledby="detailModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content shadow">

            <div class="modal-header bg-dark">
                <h5 class="modal-title fw-bold text-white" id="detailModalLabel">
                    <i class="fas fa-file-alt me-2"></i>
                    DETAIL PENGAJUAN ABSENSI
                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                </button>
            </div>

            <div class="modal-body">

                {{-- INFORMASI GURU --}}
                <div class="card card-outline card-success shadow-none mb-3">

                    <div class="card-header">
                        <h3 class="card-title fw-bold">
                            <i class="fas fa-user-tie me-2"></i>
                            Informasi Guru
                        </h3>
                    </div>

                    <div class="card-body">

                        <div class="row">
                            <div class="col-6">
                                <small class="text-muted fw-semibold">Nama Guru</small>
                                <p id="modal-nama" class="fw-bold mb-0">-</p>
                            </div>

                            <div class="col-6">
                                <small class="text-muted fw-semibold">Tanggal</small>
                                <p id="modal-tanggal" class="fw-bold mb-0">-</p>
                            </div>
                        </div>

                    </div>

                </div>

                {{-- KETERANGAN --}}
                <div class="mb-3">

                    <label class="form-label fw-bold">
                        <i class="fas fa-align-left text-success me-1"></i>
                        Keterangan Pengajuan
                    </label>

                    <div id="modal-keterangan"
                         class="form-control bg-light"
                         style="min-height: 90px; white-space: pre-line;">
                        -
                    </div>

                </div>

                {{-- FORM PENOLAKAN --}}
                <div id="reject-form-area" class="d-none">

                    <div class="card card-outline card-danger shadow-none">

                        <div class="card-header">
                            <h3 class="card-title fw-bold">
                                <i class="fas fa-comment-dots me-2"></i>
                                Alasan Penolakan
                            </h3>
                        </div>

                        <div class="card-body">

                            <form id="form-reject" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label for="catatan_admin" class="form-label fw-semibold">
                                        Catatan Administrator
                                    </label>

                                    <textarea name="catatan_admin"
                                              id="catatan_admin"
                                              rows="3"
                                              class="form-control"
                                              placeholder="Masukkan alasan penolakan..."
                                              required></textarea>
                                </div>

                                <div class="d-flex justify-content-end gap-2">

                                    <button type="button"
                                            onclick="toggleRejectForm(false)"
                                            class="btn btn-secondary btn-sm">
                                        Batal
                                    </button>

                                    <button type="button"
                                            onclick="confirmReject()"
                                            class="btn btn-danger btn-sm">
                                        <i class="fas fa-times me-1"></i>
                                        Konfirmasi Tolak
                                    </button>

                                </div>

                            </form>

                        </div>
                    </div>

                </div>

            </div>

            {{-- FOOTER --}}
            <div class="modal-footer justify-content-between" id="modal-actions">

                <div id="main-action-buttons" class="d-flex gap-2">

                    <form id="form-approve" method="POST">
                        @csrf

                        <button type="button"
                                onclick="confirmApprove()"
                                class="btn btn-success">
                            <i class="fas fa-check-circle me-1"></i>
                            Setujui
                        </button>
                    </form>

                    <button type="button"
                            onclick="toggleRejectForm(true)"
                            class="btn btn-outline-danger">
                        <i class="fas fa-ban me-1"></i>
                        Tolak
                    </button>

                </div>

                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Tutup
                </button>

            </div>

        </div>

    </div>

</div>

@endsection


@push('scripts')

{{-- SWEET ALERT 2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

    let detailModalInstance = null;
    let currentPengajuanStatus = null;

    document.addEventListener('DOMContentLoaded', function () {

        detailModalInstance = new bootstrap.Modal(
            document.getElementById('detailModal')
        );

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: @json(session('success')),
                confirmButtonColor: '#198754'
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: @json(session('error')),
                confirmButtonColor: '#dc3545'
            });
        @endif

    });


    // BUKA DETAIL MODAL
    function openDetailModal(id) {

        toggleRejectForm(false);

        currentPengajuanStatus = null;

        document.getElementById('modal-nama').textContent = 'Memuat...';
        document.getElementById('modal-tanggal').textContent = 'Memuat...';
        document.getElementById('modal-keterangan').textContent = 'Memuat data...';

        document.getElementById('main-action-buttons').classList.add('d-none');

        detailModalInstance.show();

        fetch(`/admin/absensi/${id}`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })

        .then(response => {
            if (!response.ok) {
                throw new Error('Gagal mengambil data pengajuan.');
            }
            return response.json();
        })

        .then(data => {

            document.getElementById('modal-nama').textContent =
                data.guru?.user?.name || 'N/A';

            document.getElementById('modal-tanggal').textContent =
                data.tanggal || '-';

            document.getElementById('modal-keterangan').textContent =
                data.keterangan || '-';

            document.getElementById('form-approve').action =
                `/admin/absensi/${id}/approve`;

            document.getElementById('form-reject').action =
                `/admin/absensi/${id}/reject`;

            currentPengajuanStatus = data.status_persetujuan;

            if (currentPengajuanStatus === 'pending') {
                document.getElementById('main-action-buttons')
                    .classList.remove('d-none');
            }

        })

        .catch(error => {

            console.error(error);

            document.getElementById('modal-nama').textContent = '-';
            document.getElementById('modal-tanggal').textContent = '-';
            document.getElementById('modal-keterangan').textContent =
                'Gagal memuat data detail pengajuan.';

            Swal.fire({
                icon: 'error',
                title: 'Gagal Memuat Data',
                text: 'Tidak dapat mengambil detail pengajuan.',
                confirmButtonColor: '#dc3545'
            });

        });

    }


    // FORM PENOLAKAN
    function toggleRejectForm(show) {

        const formArea = document.getElementById('reject-form-area');
        const mainButtons = document.getElementById('main-action-buttons');

        if (show) {

            if (currentPengajuanStatus !== 'pending') return;

            formArea.classList.remove('d-none');
            mainButtons.classList.add('d-none');

            document.getElementById('catatan_admin').focus();

        } else {

            formArea.classList.add('d-none');

            if (currentPengajuanStatus === 'pending') {
                mainButtons.classList.remove('d-none');
            }

            document.getElementById('catatan_admin').value = '';

        }

    }


    // KONFIRMASI SETUJUI
    function confirmApprove() {

        if (currentPengajuanStatus !== 'pending') return;

        Swal.fire({
            title: 'Setujui Pengajuan?',
            text: 'Pengajuan absensi guru akan disetujui.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Setujui',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#198754',
            cancelButtonColor: '#6c757d',
            reverseButtons: true
        }).then((result) => {

            if (result.isConfirmed) {
                document.getElementById('form-approve').submit();
            }

        });

    }


    // KONFIRMASI TOLAK
    function confirmReject() {

        if (currentPengajuanStatus !== 'pending') return;

        const catatan = document.getElementById('catatan_admin').value.trim();

        if (!catatan) {

            Swal.fire({
                icon: 'warning',
                title: 'Catatan Wajib Diisi',
                text: 'Masukkan alasan penolakan terlebih dahulu.',
                confirmButtonColor: '#198754'
            });

            return;
        }

        Swal.fire({
            title: 'Tolak Pengajuan?',
            text: 'Pengajuan akan ditolak dengan alasan yang diberikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Tolak',
            cancelButtonText: 'Periksa Kembali',
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            reverseButtons: true
        }).then((result) => {

            if (result.isConfirmed) {
                document.getElementById('form-reject').submit();
            }

        });

    }

</script>

@endpush
