
@extends('layouts.admin')

@section('title', 'Daftar Mata Pelajaran')

@section('content')

<div class="container-fluid">

    {{-- HEADER HALAMAN --}}
    <div class="card card-dark card-outline shadow-sm mb-4">

        <div class="card-header">
            <h3 class="card-title fw-bold">
                <i class="fa-solid fa-book-open me-2"></i>
                MANAJEMEN MATA PELAJARAN
            </h3>

            <div class="card-tools">
                <span class="badge bg-success">MASTER DATA</span>
            </div>
        </div>

        <div class="card-body">

            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">

                <div>
                    <h4 class="fw-bold mb-1">DAFTAR MATA PELAJARAN</h4>
                    <p class="text-muted mb-0">
                        Kelola dan atur seluruh data mata pelajaran sekolah melalui panel administrasi.
                    </p>
                </div>

                <button type="button"
                    class="btn btn-success"
                    data-bs-toggle="modal"
                    data-bs-target="#modalTambah">

                    <i class="fa-solid fa-plus me-1"></i>
                    Tambah Mapel

                </button>

            </div>

        </div>
    </div>


    {{-- NOTIFIKASI SUKSES --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i>
            {{ session('success') }}

            <button type="button" class="btn-close"
                data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif


    {{-- NOTIFIKASI VALIDASI --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">

            <div class="fw-bold mb-2">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>
                Terjadi Kesalahan pada Input
            </div>

            <ul class="mb-0 ps-4">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button" class="btn-close"
                data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif


    {{-- RINGKASAN DATA --}}
    <div class="row">

        <div class="col-lg-6 col-md-6">
            <div class="info-box shadow-sm">
                <span class="info-box-icon bg-success">
                    <i class="fa-solid fa-book"></i>
                </span>

                <div class="info-box-content">
                    <span class="info-box-text">Total Mata Pelajaran</span>
                    <span class="info-box-number">{{ $mapels->total() }}</span>
                    <span class="text-muted small">Mata pelajaran terdaftar</span>
                </div>
            </div>
        </div>

        <div class="col-lg-6 col-md-6">
            <div class="info-box shadow-sm">
                <span class="info-box-icon bg-info">
                    <i class="fa-solid fa-layer-group"></i>
                </span>

                <div class="info-box-content">
                    <span class="info-box-text">Halaman Saat Ini</span>
                    <span class="info-box-number">{{ $mapels->currentPage() }}</span>
                    <span class="text-muted small">
                        Dari {{ $mapels->lastPage() }} halaman
                    </span>
                </div>
            </div>
        </div>

    </div>


    {{-- TABEL DATA MAPEL --}}
    <div class="card card-dark card-outline shadow-sm">

        <div class="card-header">
            <h3 class="card-title fw-bold">
                <i class="fa-solid fa-table-list me-2"></i>
                DATA MATA PELAJARAN
            </h3>

            <div class="card-tools">
                <span class="badge bg-success">
                    {{ $mapels->total() }} Data
                </span>
            </div>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover table-striped align-middle mb-0">

                    <thead class="table-dark">
                        <tr>
                            <th class="text-center" width="70">No</th>
                            <th>Nama Mata Pelajaran</th>
                            <th>Catatan</th>
                            <th class="text-center" width="170">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($mapels as $index => $mapel)

                            <tr>

                                <td class="text-center text-muted fw-semibold">
                                    {{ $mapels->firstItem() + $index }}
                                </td>

                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="bg-success bg-opacity-10 text-success rounded d-flex align-items-center justify-content-center"
                                            style="width:38px;height:38px;">
                                            <i class="fa-solid fa-book"></i>
                                        </div>

                                        <div>
                                            <div class="fw-semibold text-dark">
                                                {{ $mapel->nama_mapel }}
                                            </div>
                                            <small class="text-muted">
                                                Mata Pelajaran
                                            </small>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    @if($mapel->catatan)
                                        <span class="text-muted">
                                            {{ $mapel->catatan }}
                                        </span>
                                    @else
                                        <span class="text-muted fst-italic">Belum ada catatan</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">

                                        {{-- DETAIL --}}
                                        <button type="button"
                                            class="btn btn-sm btn-info text-white"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalDetail{{ $mapel->id }}"
                                            title="Detail">

                                            <i class="fa-solid fa-eye"></i>
                                        </button>

                                        {{-- EDIT --}}
                                        <button type="button"
                                            class="btn btn-sm btn-warning"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEdit{{ $mapel->id }}"
                                            title="Edit">

                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>

                                        {{-- HAPUS --}}
                                        <form
                                            action="{{ route('admin.mapel.destroy', $mapel->id) }}"
                                            method="POST"
                                            class="form-hapus-mapel"
                                            data-nama="{{ $mapel->nama_mapel }}">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="btn btn-sm btn-danger"
                                                title="Hapus">

                                                <i class="fa-solid fa-trash"></i>
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>


                            {{-- ================================================== --}}
                            {{-- MODAL DETAIL --}}
                            {{-- ================================================== --}}
                            <div class="modal fade"
                                id="modalDetail{{ $mapel->id }}"
                                tabindex="-1"
                                aria-labelledby="labelDetail{{ $mapel->id }}"
                                aria-hidden="true">

                                <div class="modal-dialog modal-dialog-centered">

                                    <div class="modal-content">

                                        <div class="modal-header bg-dark text-white">

                                            <h5 class="modal-title fw-bold"
                                                id="labelDetail{{ $mapel->id }}">

                                                <i class="fa-solid fa-circle-info text-success me-2"></i>
                                                Detail Mata Pelajaran

                                            </h5>

                                            <button type="button"
                                                class="btn-close btn-close-white"
                                                data-bs-dismiss="modal"
                                                aria-label="Close"></button>

                                        </div>

                                        <div class="modal-body">

                                            {{-- NAMA MAPEL --}}
                                            <div class="mb-4">

                                                <label class="form-label text-muted small fw-bold">
                                                    <i class="fa-solid fa-book me-1"></i>
                                                    NAMA MATA PELAJARAN
                                                </label>

                                                <div class="bg-success bg-opacity-10 border border-success rounded p-3">
                                                    <h5 class="fw-bold text-success mb-0">
                                                        {{ $mapel->nama_mapel }}
                                                    </h5>
                                                </div>

                                            </div>

                                            {{-- CATATAN --}}
                                            <div class="mb-4">

                                                <label class="form-label text-muted small fw-bold">
                                                    <i class="fa-solid fa-note-sticky me-1"></i>
                                                    CATATAN
                                                </label>

                                                <div class="bg-light border rounded p-3">
                                                    {{ $mapel->catatan ?: 'Tidak ada catatan.' }}
                                                </div>

                                            </div>

                                            <hr>

                                            {{-- INFORMASI WAKTU --}}
                                            <div class="row g-3">

                                                <div class="col-6">
                                                    <div class="bg-light border rounded p-3 h-100">

                                                        <div class="text-muted small mb-2">
                                                            <i class="fa-solid fa-calendar-plus me-1"></i>
                                                            Dibuat Pada
                                                        </div>

                                                        <div class="fw-semibold small">
                                                            {{ $mapel->created_at
                                                                ? $mapel->created_at->format('d M Y, H:i')
                                                                : '-' }}
                                                        </div>

                                                    </div>
                                                </div>

                                                <div class="col-6">
                                                    <div class="bg-light border rounded p-3 h-100">

                                                        <div class="text-muted small mb-2">
                                                            <i class="fa-solid fa-clock-rotate-left me-1"></i>
                                                            Diperbarui Pada
                                                        </div>

                                                        <div class="fw-semibold small">
                                                            {{ $mapel->updated_at
                                                                ? $mapel->updated_at->format('d M Y, H:i')
                                                                : '-' }}
                                                        </div>

                                                    </div>
                                                </div>

                                            </div>

                                        </div>

                                        <div class="modal-footer bg-light">

                                            <button type="button"
                                                class="btn btn-secondary"
                                                data-bs-dismiss="modal">

                                                <i class="fa-solid fa-xmark me-1"></i>
                                                Tutup

                                            </button>

                                        </div>

                                    </div>
                                </div>
                            </div>


                            {{-- ================================================== --}}
                            {{-- MODAL EDIT --}}
                            {{-- ================================================== --}}
                            <div class="modal fade"
                                id="modalEdit{{ $mapel->id }}"
                                tabindex="-1"
                                aria-labelledby="labelEdit{{ $mapel->id }}"
                                aria-hidden="true">

                                <div class="modal-dialog modal-dialog-centered">

                                    <div class="modal-content">

                                        <form action="{{ route('admin.mapel.update', $mapel->id) }}"
                                            method="POST">

                                            @csrf
                                            @method('PUT')

                                            <div class="modal-header bg-dark text-white">

                                                <h5 class="modal-title fw-bold"
                                                    id="labelEdit{{ $mapel->id }}">

                                                    <i class="fa-solid fa-pen-to-square text-warning me-2"></i>
                                                    Edit Mata Pelajaran

                                                </h5>

                                                <button type="button"
                                                    class="btn-close btn-close-white"
                                                    data-bs-dismiss="modal"
                                                    aria-label="Close"></button>

                                            </div>

                                            <div class="modal-body">

                                                {{-- NAMA MAPEL --}}
                                                <div class="mb-3">

                                                    <label for="nama_mapel_{{ $mapel->id }}"
                                                        class="form-label fw-semibold">

                                                        Nama Mata Pelajaran
                                                        <span class="text-danger">*</span>

                                                    </label>

                                                    <input type="text"
                                                        name="nama_mapel"
                                                        id="nama_mapel_{{ $mapel->id }}"
                                                        value="{{ old('nama_mapel', $mapel->nama_mapel) }}"
                                                        class="form-control"
                                                        placeholder="Contoh: Matematika"
                                                        maxlength="50"
                                                        required>

                                                </div>

                                                {{-- CATATAN --}}
                                                <div class="mb-3">

                                                    <label for="catatan_{{ $mapel->id }}"
                                                        class="form-label fw-semibold">

                                                        Catatan

                                                    </label>

                                                    <textarea
                                                        name="catatan"
                                                        id="catatan_{{ $mapel->id }}"
                                                        rows="3"
                                                        maxlength="255"
                                                        class="form-control"
                                                        placeholder="Tambahkan catatan (opsional)">{{ old('catatan', $mapel->catatan) }}</textarea>

                                                    <div class="form-text">
                                                        Maksimal 255 karakter.
                                                    </div>

                                                </div>

                                            </div>

                                            <div class="modal-footer bg-light">

                                                <button type="button"
                                                    class="btn btn-secondary"
                                                    data-bs-dismiss="modal">

                                                    <i class="fa-solid fa-xmark me-1"></i>
                                                    Batal

                                                </button>

                                                <button type="submit"
                                                    class="btn btn-warning">

                                                    <i class="fa-solid fa-floppy-disk me-1"></i>
                                                    Simpan Perubahan

                                                </button>

                                            </div>

                                        </form>

                                    </div>
                                </div>
                            </div>

                        @empty

                            <tr>
                                <td colspan="4" class="text-center py-5">

                                    <div class="mb-3">
                                        <i class="fa-solid fa-folder-open fa-3x text-muted"></i>
                                    </div>

                                    <h6 class="fw-bold text-muted">
                                        Belum Ada Data Mata Pelajaran
                                    </h6>

                                    <p class="text-muted small mb-3">
                                        Silakan tambahkan data mata pelajaran terlebih dahulu.
                                    </p>

                                    <button type="button"
                                        class="btn btn-success btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalTambah">

                                        <i class="fa-solid fa-plus me-1"></i>
                                        Tambah Mata Pelajaran

                                    </button>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- PAGINATION --}}
        @if($mapels->hasPages())

            <div class="card-footer">

                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">

                    <div class="text-muted small">
                        Menampilkan
                        <strong>{{ $mapels->firstItem() ?? 0 }}</strong>
                        sampai
                        <strong>{{ $mapels->lastItem() ?? 0 }}</strong>
                        dari
                        <strong>{{ $mapels->total() }}</strong>
                        data
                    </div>

                    <div>
                        {{ $mapels->links('pagination::bootstrap-5') }}
                    </div>

                </div>

            </div>

        @endif

    </div>

</div>


{{-- ================================================== --}}
{{-- MODAL TAMBAH DATA --}}
{{-- ================================================== --}}
<div class="modal fade"
    id="modalTambah"
    tabindex="-1"
    aria-labelledby="labelModalTambah"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <form action="{{ route('admin.mapel.store') }}" method="POST">

                @csrf

                <div class="modal-header bg-dark text-white">

                    <h5 class="modal-title fw-bold" id="labelModalTambah">

                        <i class="fa-solid fa-circle-plus text-success me-2"></i>
                        Tambah Mata Pelajaran

                    </h5>

                    <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>

                </div>

                <div class="modal-body">

                    {{-- NAMA MAPEL --}}
                    <div class="mb-3">

                        <label for="nama_mapel"
                            class="form-label fw-semibold">

                            Nama Mata Pelajaran
                            <span class="text-danger">*</span>

                        </label>

                        <input type="text"
                            name="nama_mapel"
                            id="nama_mapel"
                            value="{{ old('nama_mapel') }}"
                            class="form-control @error('nama_mapel') is-invalid @enderror"
                            placeholder="Contoh: Matematika"
                            maxlength="50"
                            required>

                        @error('nama_mapel')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- CATATAN --}}
                    <div class="mb-3">

                        <label for="catatan"
                            class="form-label fw-semibold">

                            Catatan

                        </label>

                        <textarea
                            name="catatan"
                            id="catatan"
                            rows="3"
                            maxlength="255"
                            class="form-control @error('catatan') is-invalid @enderror"
                            placeholder="Tambahkan catatan (opsional)">{{ old('catatan') }}</textarea>

                        @error('catatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div class="form-text">
                            Maksimal 255 karakter.
                        </div>

                    </div>

                </div>

                <div class="modal-footer bg-light">

                    <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        <i class="fa-solid fa-xmark me-1"></i>
                        Batal

                    </button>

                    <button type="submit"
                        class="btn btn-success">

                        <i class="fa-solid fa-floppy-disk me-1"></i>
                        Simpan Data

                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

@endsection


{{-- ================================================== --}}
{{-- JAVASCRIPT --}}
{{-- ================================================== --}}
@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        // Konfirmasi hapus menggunakan SweetAlert2
        document.querySelectorAll('.form-hapus-mapel').forEach(function (form) {

            form.addEventListener('submit', function (e) {

                e.preventDefault();

                const namaMapel = form.dataset.nama || 'mata pelajaran ini';

                Swal.fire({
                    title: 'Hapus Mata Pelajaran?',
                    text: `Apakah Anda yakin ingin menghapus "${namaMapel}"?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: '<i class="fa-solid fa-trash me-1"></i> Ya, Hapus',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {

                    if (result.isConfirmed) {
                        form.submit();
                    }

                });

            });

        });

        // Notifikasi sukses
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: @json(session('success')),
                confirmButtonColor: '#198754',
                timer: 3000,
                timerProgressBar: true
            });
        @endif

        // Notifikasi error validasi
        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Periksa Kembali Input',
                text: 'Terdapat kesalahan pada data yang dimasukkan.',
                confirmButtonColor: '#198754'
            });
        @endif

        // Membuka kembali modal tambah jika validasi store gagal.
        @if($errors->has('nama_mapel') || $errors->has('catatan'))
            @if(old('_method') !== 'PUT')
                const tambahModal = bootstrap.Modal.getOrCreateInstance(
                    document.getElementById('modalTambah')
                );
                tambahModal.show();
            @endif
        @endif

    });
</script>

@endpush
