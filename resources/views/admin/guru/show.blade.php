@extends('layouts.admin')

@section('title', 'Detail Guru & Akun')

@section('content')
<div class="container-fluid">
    <div class="card card-success card-outline mb-4">
        <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h3 class="card-title fw-bold"><i class="fas fa-id-badge me-2"></i>Profil & Manajemen Akun</h3>
                <p class="text-muted small mb-0 mt-1">Detail informasi personal guru beserta pengaturan keamanan login.</p>
            </div>
            <a href="{{ route('admin.guru.index') }}" class="btn btn-default btn-sm"><i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible" role="alert">
            <h5><i class="fas fa-exclamation-triangle me-1"></i> Gagal memperbarui password:</h5>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-4">
            <div class="card card-primary card-outline mb-4">
                <div class="card-header">
                    <h3 class="card-title fw-bold"><i class="fas fa-key me-2"></i>Reset Password Akun</h3>
                </div>
                <div class="card-body">
                    <p class="text-muted small">Perbarui kata sandi login guru secara langsung tanpa mengubah data profil.</p>
                    <form action="{{ route('admin.guru.password', $guru) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="reset_password" class="form-label">Password Baru</label>
                            <input type="password" id="reset_password" name="password" required placeholder="Minimal 8 karakter" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="reset_password_confirmation" class="form-label">Konfirmasi Password</label>
                            <input type="password" id="reset_password_confirmation" name="password_confirmation" required placeholder="Ulangi password baru" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-secondary w-100">
                            <i class="fas fa-save me-1"></i> Perbarui Password
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex flex-column flex-sm-row align-items-center gap-3">
                        @if($guru->foto_profil)
                            <img src="{{ asset('storage/' . $guru->foto_profil) }}" alt="Foto {{ $guru->nama }}" class="rounded border" style="width: 100px; height: 100px; object-fit: cover;">
                        @else
                            <div class="rounded bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center" style="width: 100px; height: 100px; font-size: 2rem;">
                                {{ substr($guru->nama, 0, 2) }}
                            </div>
                        @endif
                        <div class="text-center text-sm-start flex-grow-1">
                            <span class="badge text-bg-light border mb-2">NIP. {{ $guru->nip }}</span>
                            <h3 class="fw-bold mb-1">{{ $guru->nama }}</h3>
                            <p class="text-muted mb-0"><i class="fas fa-venus-mars me-1"></i>{{ $guru->jenis_kelamin }}</p>
                        </div>
                        <a href="{{ route('admin.guru.edit', $guru->id) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-edit me-1"></i> Edit Profil
                        </a>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h3 class="card-title fw-bold">Biodata Guru</h3></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <h6 class="text-uppercase text-muted fw-bold border-bottom pb-2"><i class="fas fa-address-card me-1"></i> Informasi Pribadi</h6>
                            <div class="mb-3">
                                <small class="text-muted d-block">Tempat, Tanggal Lahir</small>
                                <span class="fw-semibold">{{ $guru->tempat_lahir }}, {{ \Carbon\Carbon::parse($guru->tanggal_lahir)->translatedFormat('d F Y') }}</span>
                            </div>
                            <div>
                                <small class="text-muted d-block">Alamat Rumah</small>
                                <span class="fw-semibold">{{ $guru->alamat }}</span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-2">
                            <h6 class="text-uppercase text-muted fw-bold border-bottom pb-2"><i class="fas fa-user-shield me-1"></i> Kontak & Akun Login</h6>
                            <div class="row mb-3">
                                <div class="col-6">
                                    <small class="text-muted d-block">No. WhatsApp</small>
                                    <span class="fw-semibold">{{ $guru->no_hp }}</span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Username</small>
                                    <span class="fw-semibold font-monospace">{{ $guru->user->name ?? '-' }}</span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <small class="text-muted d-block">Alamat Email</small>
                                <span class="fw-semibold">{{ $guru->user->email ?? '-' }}</span>
                            </div>
                            <div>
                                <small class="text-muted d-block mb-1">Status Akun Aplikasi</small>
                                @if($guru->is_active)
                                    <span class="badge text-bg-success">Aktif & Dapat Login</span>
                                @else
                                    <span class="badge text-bg-danger">Ditangguhkan</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
