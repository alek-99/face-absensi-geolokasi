@extends('layouts.admin')

@section('title', 'Ubah Data Guru')

@section('content')
<div class="container-fluid">
    <div class="card card-warning card-outline mb-4">
        <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h3 class="card-title fw-bold"><i class="fas fa-user-edit me-2"></i>Ubah Data Guru</h3>
                <p class="text-muted small mb-0 mt-1">Perbarui informasi profil atau username login guru yang bersangkutan.</p>
            </div>
            <a href="{{ route('admin.guru.index') }}" class="btn btn-default btn-sm"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible" role="alert">
            <h5><i class="icon fas fa-exclamation-triangle me-1"></i> Mohon periksa kembali form input Anda:</h5>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('admin.guru.update', $guru->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-lg-4">
                <div class="card card-primary card-outline mb-4">
                    <div class="card-header"><h3 class="card-title fw-bold"><i class="fas fa-lock me-2"></i>Akun Login Guru</h3></div>
                    <div class="card-body">
                        <p class="text-muted small">Kredensial login aplikasi. Email dan username harus unik.</p>
                        <div class="mb-3">
                            <label for="user" class="form-label">Username</label>
                            <input type="text" id="user" name="user" value="{{ old('user', $guru->user->name ?? '') }}" required class="form-control @error('user') is-invalid @enderror">
                            @error('user')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Alamat Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $guru->user->email ?? '') }}" required class="form-control @error('email') is-invalid @enderror">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="alert alert-warning small">
                            <i class="fas fa-info-circle me-1"></i>
                            Biarkan kolom password kosong jika Anda tidak ingin mengubah password login guru saat ini.
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password Baru (Opsional)</label>
                            <input type="password" id="password" name="password" placeholder="Isi jika ingin ganti password" class="form-control @error('password') is-invalid @enderror">
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-0">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru" class="form-control">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card card-success card-outline mb-4">
                    <div class="card-header"><h3 class="card-title fw-bold"><i class="fas fa-address-card me-2"></i>Biodata Lengkap Guru</h3></div>
                    <div class="card-body">
                        <p class="text-muted small">Sesuaikan informasi biodata yang mengalami perubahan.</p>
                        @php $jk = old('jenis_kelamin', $guru->jenis_kelamin); @endphp
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nama" class="form-label">Nama Lengkap & Gelar</label>
                                <input type="text" id="nama" name="nama" value="{{ old('nama', $guru->nama) }}" required class="form-control @error('nama') is-invalid @enderror">
                                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="nip" class="form-label">NIP (Nomor Induk Pegawai)</label>
                                <input type="text" id="nip" name="nip" value="{{ old('nip', $guru->nip) }}" required class="form-control font-monospace @error('nip') is-invalid @enderror">
                                @error('nip')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                <select id="jenis_kelamin" name="jenis_kelamin" required class="form-select @error('jenis_kelamin') is-invalid @enderror">
                                    <option value="Laki-laki" {{ $jk == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ $jk == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                                @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="no_hp" class="form-label">Nomor WhatsApp / HP</label>
                                <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $guru->no_hp) }}" required inputmode="numeric"
                                    oninput="this.value = this.value.replace(/[^0-9+]/g, '')"
                                    placeholder="Contoh: 083898654844 atau 6283898654844" class="form-control @error('no_hp') is-invalid @enderror">
                                @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                <input type="text" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $guru->tempat_lahir) }}" required class="form-control @error('tempat_lahir') is-invalid @enderror">
                                @error('tempat_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $guru->tanggal_lahir) }}" required class="form-control @error('tanggal_lahir') is-invalid @enderror">
                                @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12 mb-3">
                                <label for="alamat" class="form-label">Alamat Tinggal Sekarang</label>
                                <textarea id="alamat" name="alamat" rows="3" required class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $guru->alamat) }}</textarea>
                                @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12 mb-3">
                                <label for="foto_profil" class="form-label">Foto Profil</label>
                                <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3 border rounded p-3">
                                    <div class="flex-shrink-0">
                                        @if ($guru->foto_profil)
                                            <img src="{{ asset('storage/' . $guru->foto_profil) }}" alt="Foto {{ $guru->nama }}" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">
                                        @else
                                            <div class="bg-light border rounded d-flex align-items-center justify-content-center text-muted" style="width: 80px; height: 80px;">No Pic</div>
                                        @endif
                                    </div>
                                    <div class="flex-grow-1">
                                        <input type="file" id="foto_profil" name="foto_profil" accept="image/*" class="form-control @error('foto_profil') is-invalid @enderror">
                                        <div class="form-text">Pilih file baru jika ingin mengganti foto. Maksimal ukuran file 2MB.</div>
                                        @error('foto_profil')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.guru.index') }}" class="btn btn-default">Batal</a>
                        <button type="submit" class="btn btn-warning"><i class="fas fa-save me-1"></i> Simpan Perubahan</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
