
@extends('layouts.admin')

@section('title', 'Data Guru')

@section('content')

<div class="container-fluid">

    {{-- HEADER HALAMAN --}}
    <div class="card card-dark card-outline shadow-sm mb-4">

        <div class="card-header">
            <h3 class="card-title fw-bold">
                <i class="fas fa-users me-2"></i>
                MANAJEMEN DATA GURU
            </h3>

            <div class="card-tools">
                <span class="badge bg-success">SIAFI ADMIN</span>
            </div>
        </div>

        <div class="card-body">

            <div class="row align-items-center">

                <div class="col-lg-8">
                    <h4 class="fw-bold mb-1">DATA GURU</h4>

                    <p class="text-muted mb-0">
                        Kelola data profil, identitas, dan akun login guru dalam satu panel administrasi.
                    </p>
                </div>

                <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">

                    <a href="{{ route('admin.guru.create') }}"
                       class="btn btn-success">

                        <i class="fas fa-user-plus me-1"></i>
                        Tambah Guru

                    </a>

                </div>

            </div>

        </div>

    </div>


    {{-- INFO BOX --}}
    <div class="row mb-4">

        <div class="col-lg-4 col-md-6">

            <div class="info-box shadow-sm">

                <span class="info-box-icon text-bg-primary">
                    <i class="fas fa-users"></i>
                </span>

                <div class="info-box-content">

                    <span class="info-box-text">Total Data Guru</span>

                    <span class="info-box-number">
                        {{ $gurus->total() }}
                    </span>

                </div>

            </div>

        </div>


        <div class="col-lg-4 col-md-6">

            <div class="info-box shadow-sm">

                <span class="info-box-icon text-bg-success">
                    <i class="fas fa-user-check"></i>
                </span>

                <div class="info-box-content">

                    <span class="info-box-text">Status Filter</span>

                    <span class="info-box-number">
                        @if(request('status') === '1')
                            Aktif
                        @elseif(request('status') === '0')
                            Nonaktif
                        @else
                            Semua
                        @endif
                    </span>

                </div>

            </div>

        </div>


        <div class="col-lg-4 col-md-6">

            <div class="info-box shadow-sm">

                <span class="info-box-icon text-bg-warning">
                    <i class="fas fa-search"></i>
                </span>

                <div class="info-box-content">

                    <span class="info-box-text">Pencarian</span>

                    <span class="info-box-number">
                        {{ request('search') ? 'Aktif' : 'Tidak Aktif' }}
                    </span>

                </div>

            </div>

        </div>

    </div>


    {{-- FILTER DAN PENCARIAN --}}
    <div class="card card-dark shadow-sm mb-4">

        <div class="card-header">

            <h3 class="card-title fw-bold">
                <i class="fas fa-filter me-2"></i>
                FILTER DAN PENCARIAN DATA
            </h3>

        </div>

        <div class="card-body">

            <form method="GET" action="{{ route('admin.guru.index') }}">

                <div class="row g-3 align-items-end">

                    <div class="col-lg-6">

                        <label class="form-label fw-semibold">
                            Cari Guru
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                <i class="fas fa-search"></i>
                            </span>

                            <input type="text"
                                   name="search"
                                   value="{{ request('search') }}"
                                   class="form-control"
                                   placeholder="Masukkan nama guru...">

                        </div>

                    </div>


                    <div class="col-lg-3">

                        <label class="form-label fw-semibold">
                            Status Akun
                        </label>

                        <select name="status" class="form-select">

                            <option value="">Semua Status</option>

                            <option value="1"
                                {{ request('status') === '1' ? 'selected' : '' }}>
                                Aktif
                            </option>

                            <option value="0"
                                {{ request('status') === '0' ? 'selected' : '' }}>
                                Nonaktif
                            </option>

                        </select>

                    </div>


                    <div class="col-lg-3">

                        <div class="d-flex gap-2">

                            <button type="submit" class="btn btn-success flex-fill">

                                <i class="fas fa-search me-1"></i>
                                Cari

                            </button>

                            <a href="{{ route('admin.guru.index') }}"
                               class="btn btn-outline-danger">

                                <i class="fas fa-undo me-1"></i>
                                Reset

                            </a>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </div>


    {{-- CARD DATA GURU --}}
    <div class="card card-dark shadow-sm">

        <div class="card-header">

            <h3 class="card-title fw-bold">
                <i class="fas fa-table me-2"></i>
                DAFTAR GURU TERDAFTAR
            </h3>

            <div class="card-tools">

                <span class="badge bg-success">
                    {{ $gurus->total() }} Guru
                </span>

            </div>

        </div>


        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover table-striped align-middle mb-0">

                    <thead class="table-dark">

                        <tr>

                            <th class="text-center" width="60">No</th>

                            <th>Profil Guru</th>

                            <th>NIP</th>

                            <th>Kontak</th>

                            <th class="text-center">Status Akun</th>

                            <th class="text-center" width="230">Aksi</th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($gurus as $index => $guru)

                            <tr>

                                {{-- NOMOR --}}
                                <td class="text-center fw-semibold text-muted">

                                    {{ $gurus->firstItem() + $index }}

                                </td>


                                {{-- PROFIL GURU --}}
                                <td>

                                    <div class="d-flex align-items-center gap-2">

                                        @if($guru->foto_profil)

                                            <img src="{{ asset('storage/' . $guru->foto_profil) }}"
                                                 alt="Foto {{ $guru->nama }}"
                                                 class="rounded-circle border"
                                                 width="44"
                                                 height="44"
                                                 style="object-fit: cover;">

                                        @else

                                            <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center"
                                                 style="width: 44px; height: 44px;">

                                                {{ strtoupper(substr($guru->nama, 0, 2)) }}

                                            </div>

                                        @endif


                                        <div>

                                            <div class="fw-bold text-dark">

                                                {{ $guru->nama }}

                                            </div>

                                            <small class="text-muted">

                                                <i class="fas fa-venus-mars me-1"></i>
                                                {{ $guru->jenis_kelamin }}

                                            </small>

                                        </div>

                                    </div>

                                </td>


                                {{-- NIP --}}
                                <td>

                                    <span class="font-monospace fw-semibold">

                                        {{ $guru->nip }}

                                    </span>

                                </td>


                                {{-- KONTAK --}}
                                <td>

                                    <div class="small mb-1">

                                        <i class="fas fa-phone text-success me-1"></i>

                                        {{ $guru->no_hp ?? '-' }}

                                    </div>

                                    <div class="small text-muted">

                                        <i class="fas fa-envelope me-1"></i>

                                        {{ $guru->user->email ?? '-' }}

                                    </div>

                                </td>


                                {{-- STATUS --}}
                                <td class="text-center">

                                    @if($guru->is_active)

                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i>
                                            Aktif
                                        </span>

                                    @else

                                        <span class="badge bg-danger">
                                            <i class="fas fa-times-circle me-1"></i>
                                            Nonaktif
                                        </span>

                                    @endif

                                </td>


                                {{-- AKSI --}}
                                <td>

                                    <div class="d-flex justify-content-center flex-wrap gap-1">

                                        <a href="{{ route('admin.guru.show', $guru->id) }}"
                                           class="btn btn-info btn-sm"
                                           title="Detail Guru">

                                            <i class="fas fa-eye"></i>
                                            Detail

                                        </a>


                                        <a href="{{ route('admin.guru.edit', $guru->id) }}"
                                           class="btn btn-warning btn-sm"
                                           title="Edit Guru">

                                            <i class="fas fa-edit"></i>
                                            Edit

                                        </a>


                                        <form action="{{ route('admin.guru.destroy', $guru->id) }}"
                                              method="POST"
                                              class="d-inline form-delete"
                                              data-nama="{{ $guru->nama }}">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm"
                                                    title="Hapus Guru">

                                                <i class="fas fa-trash"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6" class="text-center py-5">

                                    <i class="fas fa-users-slash fa-3x text-secondary mb-3"></i>

                                    <h5 class="fw-bold text-secondary">
                                        Data Guru Tidak Ditemukan
                                    </h5>

                                    <p class="text-muted mb-3">
                                        Belum ada data guru atau pencarian tidak menemukan hasil.
                                    </p>

                                    <a href="{{ route('admin.guru.create') }}"
                                       class="btn btn-success btn-sm">

                                        <i class="fas fa-plus me-1"></i>
                                        Tambah Guru

                                    </a>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- FOOTER PAGINATION --}}
        @if($gurus->hasPages())

            <div class="card-footer clearfix">

                <div class="float-start text-muted small">

                    Menampilkan {{ $gurus->firstItem() }}
                    sampai {{ $gurus->lastItem() }}
                    dari {{ $gurus->total() }} data guru

                </div>

                <div class="float-end">

                    {{ $gurus->withQueryString()->links('pagination::bootstrap-5') }}

                </div>

            </div>

        @endif

    </div>

</div>

@endsection


{{-- JAVASCRIPT --}}
@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

document.addEventListener('DOMContentLoaded', function () {

    // NOTIFIKASI BERHASIL
    @if(session('success'))

        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: @json(session('success')),
            confirmButtonColor: '#198754',
            confirmButtonText: 'OK'
        });

    @endif


    // NOTIFIKASI GAGAL
    @if(session('error'))

        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: @json(session('error')),
            confirmButtonColor: '#dc3545',
            confirmButtonText: 'OK'
        });

    @endif


    // KONFIRMASI HAPUS DATA
    document.querySelectorAll('.form-delete').forEach(function(form) {

        form.addEventListener('submit', function(e) {

            e.preventDefault();

            const namaGuru = this.dataset.nama;

            Swal.fire({

                title: 'Hapus Data Guru?',

                html: `
                    <p class="mb-2">
                        Apakah Anda yakin ingin menghapus data:
                    </p>
                    <strong class="text-danger">${Swal.escapeHtml(namaGuru)}</strong>
                    <p class="text-muted small mt-3 mb-0">
                        Data guru dan akun login terkait akan dihapus secara permanen.
                    </p>
                `,

                icon: 'warning',

                showCancelButton: true,

                confirmButtonColor: '#dc3545',

                cancelButtonColor: '#6c757d',

                confirmButtonText: '<i class="fas fa-trash me-1"></i> Ya, Hapus',

                cancelButtonText: 'Batal',

                reverseButtons: true

            }).then((result) => {

                if (result.isConfirmed) {

                    form.submit();

                }

            });

        });

    });

});

</script>

@endpush
