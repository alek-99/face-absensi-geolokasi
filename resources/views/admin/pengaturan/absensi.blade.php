
@extends('layouts.admin')

@section('title', 'Konfigurasi Absensi')

@section('content')
<div class="container-fluid">

    {{-- ALERT SUCCESS --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ALERT ERROR --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="fw-bold mb-2">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>
                Terjadi Kesalahan
            </div>

            <ul class="mb-0 ps-4">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- HEADER HALAMAN --}}
    <div class="card card-success card-outline shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-success-subtle text-success rounded p-3">
                            <i class="fa-solid fa-gears fa-2x"></i>
                        </div>

                        <div>
                            <h4 class="fw-bold mb-1">Konfigurasi Absensi</h4>
                            <p class="text-muted mb-0">
                                Atur waktu absensi masuk, toleransi keterlambatan,
                                dan waktu pembukaan absensi pulang guru.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                    <span class="badge bg-success px-3 py-2">
                        <i class="fa-solid fa-sliders me-1"></i>
                        Pengaturan Presensi
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- FORM KONFIGURASI --}}
    <div class="row justify-content-center">
        <div class="col-xl-9 col-lg-10">

            <div class="card card-success card-outline shadow-sm">

                <div class="card-header">
                    <h3 class="card-title fw-bold">
                        <i class="fa-solid fa-clock me-2 text-success"></i>
                        Pengaturan Waktu Absensi
                    </h3>
                </div>

                <form action="{{ route('admin.konfigurasi-absen.update') }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="card-body p-4">

                        {{-- BUKA ABSEN MASUK --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="fa-solid fa-door-open text-success me-2"></i>
                                Buka Absensi Masuk
                            </label>

                            <div class="input-group">
                                <input type="number"
                                       name="buka_absen_masuk_menit"
                                       value="{{ old('buka_absen_masuk_menit', $konfigurasi->buka_absen_masuk_menit) }}"
                                       class="form-control @error('buka_absen_masuk_menit') is-invalid @enderror"
                                       min="0"
                                       max="180"
                                       required>

                                <span class="input-group-text fw-semibold">
                                    Menit
                                </span>

                                @error('buka_absen_masuk_menit')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-text">
                                Berapa menit sebelum jadwal mengajar guru diperbolehkan
                                melakukan absensi masuk.
                            </div>
                        </div>

                        <hr>

                        {{-- TOLERANSI TERLAMBAT --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="fa-solid fa-clock text-warning me-2"></i>
                                Toleransi Terlambat
                            </label>

                            <div class="input-group">
                                <input type="number"
                                       name="toleransi_terlambat_menit"
                                       value="{{ old('toleransi_terlambat_menit', $konfigurasi->toleransi_terlambat_menit) }}"
                                       class="form-control @error('toleransi_terlambat_menit') is-invalid @enderror"
                                       min="0"
                                       max="180"
                                       required>

                                <span class="input-group-text fw-semibold">
                                    Menit
                                </span>

                                @error('toleransi_terlambat_menit')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-text">
                                Guru masih dianggap tepat waktu selama berada
                                dalam batas toleransi keterlambatan ini.
                            </div>
                        </div>

                        <hr>

                        {{-- BUKA ABSEN PULANG --}}
                        <div class="mb-2">
                            <label class="form-label fw-bold">
                                <i class="fa-solid fa-person-walking-arrow-right text-success me-2"></i>
                                Buka Absensi Pulang
                            </label>

                            <div class="input-group">
                                <input type="number"
                                       name="buka_absen_pulang_menit"
                                       value="{{ old('buka_absen_pulang_menit', $konfigurasi->buka_absen_pulang_menit) }}"
                                       class="form-control @error('buka_absen_pulang_menit') is-invalid @enderror"
                                       min="0"
                                       max="180"
                                       required>

                                <span class="input-group-text fw-semibold">
                                    Menit
                                </span>

                                @error('buka_absen_pulang_menit')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-text">
                                Berapa menit sebelum jadwal selesai guru dapat
                                melakukan absensi pulang.
                            </div>
                        </div>

                    </div>

                    {{-- FOOTER --}}
                    <div class="card-footer bg-light">
                        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">

                            <small class="text-muted">
                                <i class="fa-solid fa-circle-info me-1"></i>
                                Pastikan konfigurasi sesuai kebijakan sekolah.
                            </small>

                            <button type="submit" class="btn btn-success px-4">
                                <i class="fa-solid fa-floppy-disk me-2"></i>
                                Simpan Konfigurasi
                            </button>

                        </div>
                    </div>

                </form>

            </div>
        </div>
    </div>

</div>
@endsection
