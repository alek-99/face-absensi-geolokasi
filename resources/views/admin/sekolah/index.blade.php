
@extends('layouts.admin')

@section('title', 'Management Profil Sekolah')

@section('content')
<div class="container-fluid">

    {{-- ALERT NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-exclamation me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="fw-bold mb-2">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>
                Terdapat kesalahan pada input:
            </div>
            <ul class="mb-0 ps-4">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($sekolahs->isEmpty())

        {{-- SETUP AWAL PROFIL SEKOLAH --}}
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-11">

                <div class="card card-success card-outline shadow-sm">

                    <div class="card-header bg-success text-white py-4">
                        <div class="text-center">
                            <i class="fa-solid fa-school fa-3x mb-3"></i>
                            <h4 class="fw-bold mb-1">Setup Profil Sekolah</h4>
                            <p class="mb-0 text-white-50">
                                Data sekolah belum dikonfigurasi. Silakan lengkapi informasi berikut.
                            </p>
                        </div>
                    </div>

                    <form action="{{ route('admin.sekolah.store') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <div class="card-body p-4">

                            {{-- 1. INFORMASI UTAMA --}}
                            <div class="mb-4">
                                <h6 class="text-success fw-bold text-uppercase border-bottom pb-2 mb-3">
                                    <i class="fa-solid fa-school me-2"></i>
                                    1. Informasi Utama dan Media
                                </h6>

                                <div class="row g-3">

                                    <div class="col-12">
                                        <label class="form-label fw-semibold">
                                            Nama Sekolah <span class="text-danger">*</span>
                                        </label>
                                        <input type="text"
                                               name="nama_sekolah"
                                               value="{{ old('nama_sekolah') }}"
                                               class="form-control"
                                               placeholder="Masukkan nama sekolah"
                                               required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Logo Sekolah</label>
                                        <input type="file"
                                               name="logo_sekolah"
                                               class="form-control"
                                               accept="image/*">
                                        <small class="text-muted">
                                            Pilih file gambar logo sekolah.
                                        </small>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Foto Sekolah / Gedung</label>
                                        <input type="file"
                                               name="foto_sekolah"
                                               class="form-control"
                                               accept="image/*">
                                        <small class="text-muted">
                                            Pilih foto gedung sekolah.
                                        </small>
                                    </div>

                                </div>
                            </div>

                            {{-- 2. KONTAK DAN OPERASIONAL --}}
                            <div class="mb-4">
                                <h6 class="text-success fw-bold text-uppercase border-bottom pb-2 mb-3">
                                    <i class="fa-solid fa-address-book me-2"></i>
                                    2. Kontak dan Jam Operasional
                                </h6>

                                <div class="row g-3">

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">No. Telepon</label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fa-solid fa-phone"></i>
                                            </span>
                                            <input type="text"
                                                   name="no_telp"
                                                   value="{{ old('no_telp') }}"
                                                   class="form-control"
                                                   placeholder="Nomor telepon sekolah">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Email Sekolah</label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fa-solid fa-envelope"></i>
                                            </span>
                                            <input type="email"
                                                   name="email"
                                                   value="{{ old('email') }}"
                                                   class="form-control"
                                                   placeholder="email@sekolah.sch.id">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">
                                            Jam Masuk <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fa-solid fa-clock text-success"></i>
                                            </span>
                                            <input type="time"
                                                   name="jam_masuk"
                                                   value="{{ old('jam_masuk') }}"
                                                   class="form-control"
                                                   required>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">
                                            Jam Keluar <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fa-solid fa-clock text-danger"></i>
                                            </span>
                                            <input type="time"
                                                   name="jam_keluar"
                                                   value="{{ old('jam_keluar') }}"
                                                   class="form-control"
                                                   required>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            {{-- 3. LOKASI PRESENSI --}}
                            <div class="mb-2">
                                <h6 class="text-success fw-bold text-uppercase border-bottom pb-2 mb-3">
                                    <i class="fa-solid fa-location-dot me-2"></i>
                                    3. Area dan Lokasi Presensi
                                </h6>

                                <div class="row g-3">

                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">
                                            Latitude <span class="text-danger">*</span>
                                        </label>
                                        <input type="text"
                                               name="latitude"
                                               value="{{ old('latitude') }}"
                                               class="form-control"
                                               placeholder="-6.123456"
                                               required>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">
                                            Longitude <span class="text-danger">*</span>
                                        </label>
                                        <input type="text"
                                               name="longitude"
                                               value="{{ old('longitude') }}"
                                               class="form-control"
                                               placeholder="106.123456"
                                               required>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">
                                            Radius Meter <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <input type="number"
                                                   name="radius"
                                                   value="{{ old('radius') }}"
                                                   class="form-control"
                                                   placeholder="100"
                                                   min="1"
                                                   required>
                                            <span class="input-group-text">Meter</span>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label fw-semibold">
                                            Alamat Lengkap <span class="text-danger">*</span>
                                        </label>
                                        <textarea name="alamat"
                                                  rows="3"
                                                  class="form-control"
                                                  placeholder="Masukkan alamat lengkap sekolah"
                                                  required>{{ old('alamat') }}</textarea>
                                    </div>

                                </div>
                            </div>

                        </div>

                        <div class="card-footer bg-light d-flex justify-content-end">
                            <button type="submit" class="btn btn-success px-4">
                                <i class="fa-solid fa-floppy-disk me-2"></i>
                                Simpan Profil Sekolah
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>

    @else

        @php $sekolah = $sekolahs->first(); @endphp

        {{-- PROFIL SEKOLAH --}}
        <div class="card card-success card-outline shadow-sm" id="profileContainer">

            {{-- HEADER --}}
            <div class="card-header">
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                    <div>
                        <h3 class="card-title fw-bold">
                            <i class="fa-solid fa-school me-2 text-success"></i>
                            Profil Sekolah
                        </h3>
                        <div class="text-muted small mt-2">
                            Informasi identitas, kontak, operasional, dan lokasi sekolah.
                        </div>
                    </div>

                    <button type="button"
                            onclick="toggleMode()"
                            id="btnToggle"
                            class="btn btn-success">
                        <i class="fa-solid fa-pen-to-square me-2" id="editIcon"></i>
                        <span id="btnText">Edit Profil</span>
                    </button>
                </div>
            </div>

            {{-- FOTO GEDUNG --}}
            <div class="position-relative">
                @if($sekolah->foto_sekolah)
                    <img src="{{ asset('storage/' . $sekolah->foto_sekolah) }}"
                         alt="Foto Sekolah"
                         class="w-100"
                         style="height: 280px; object-fit: cover;">
                @else
                    <div class="bg-secondary d-flex flex-column align-items-center justify-content-center text-white"
                         style="height: 280px;">
                        <i class="fa-solid fa-building fa-4x mb-3"></i>
                        <h5 class="fw-bold">Foto Gedung Sekolah Belum Diatur</h5>
                    </div>
                @endif
            </div>

            {{-- IDENTITAS SEKOLAH --}}
            <div class="card-body border-bottom">
                <div class="row align-items-center g-3">

                    <div class="col-auto">
                        <div class="bg-white border rounded shadow-sm d-flex align-items-center justify-content-center overflow-hidden"
                             style="width: 110px; height: 110px;">
                            @if($sekolah->logo_sekolah)
                                <img src="{{ asset('storage/' . $sekolah->logo_sekolah) }}"
                                     alt="Logo Sekolah"
                                     class="img-fluid p-2"
                                     style="max-height: 100%; object-fit: contain;">
                            @else
                                <div class="text-center text-muted">
                                    <i class="fa-solid fa-image fa-2x"></i>
                                    <div class="small mt-1">NO LOGO</div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="col">
                        <h3 class="fw-bold mb-2">{{ $sekolah->nama_sekolah }}</h3>
                        <span class="badge bg-success">
                            <i class="fa-solid fa-location-crosshairs me-1"></i>
                            Sistem Geofencing Aktif
                        </span>
                        <span class="badge bg-secondary">
                            Radius {{ $sekolah->radius }} Meter
                        </span>
                    </div>

                </div>
            </div>

            {{-- VIEW MODE --}}
            <div id="viewMode">
                <div class="card-body">
                    <div class="row g-4">

                        {{-- INFORMASI SEKOLAH --}}
                        <div class="col-lg-8">

                            <h6 class="fw-bold text-success text-uppercase border-bottom pb-2 mb-3">
                                <i class="fa-solid fa-circle-info me-2"></i>
                                Informasi Sekolah
                            </h6>

                            <div class="mb-4">
                                <label class="text-muted small fw-semibold">Alamat Lengkap</label>
                                <p class="mb-0 mt-1">
                                    <i class="fa-solid fa-map-location-dot text-success me-2"></i>
                                    {{ $sekolah->alamat }}
                                </p>
                            </div>

                            <div class="row g-3">

                                <div class="col-md-6">
                                    <div class="info-box shadow-none border">
                                        <span class="info-box-icon text-bg-light">
                                            <i class="fa-solid fa-phone text-success"></i>
                                        </span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Nomor Telepon</span>
                                            <span class="info-box-number fs-6">
                                                {{ $sekolah->no_telp ?? '-' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="info-box shadow-none border">
                                        <span class="info-box-icon text-bg-light">
                                            <i class="fa-solid fa-envelope text-success"></i>
                                        </span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Email Sekolah</span>
                                            <span class="info-box-number fs-6 text-break">
                                                {{ $sekolah->email ?? '-' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="info-box shadow-none border">
                                        <span class="info-box-icon text-bg-light">
                                            <i class="fa-solid fa-right-to-bracket text-success"></i>
                                        </span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Jam Operasional Masuk</span>
                                            <span class="info-box-number fs-5 text-success">
                                                {{ \Carbon\Carbon::parse($sekolah->jam_masuk)->format('H:i') }} WIB
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="info-box shadow-none border">
                                        <span class="info-box-icon text-bg-light">
                                            <i class="fa-solid fa-right-from-bracket text-danger"></i>
                                        </span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Jam Operasional Keluar</span>
                                            <span class="info-box-number fs-5 text-danger">
                                                {{ \Carbon\Carbon::parse($sekolah->jam_keluar)->format('H:i') }} WIB
                                            </span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        {{-- LOKASI DAN GEOFENCING --}}
                        <div class="col-lg-4">
                            <div class="card card-outline card-success h-100 mb-0">

                                <div class="card-header">
                                    <h3 class="card-title fw-bold">
                                        <i class="fa-solid fa-map-location-dot me-2 text-success"></i>
                                        Koordinat Maps
                                    </h3>
                                </div>

                                <div class="card-body">

                                    <div class="mb-3">
                                        <label class="text-muted small fw-semibold">Latitude</label>
                                        <div class="mt-1">
                                            <code class="fs-6">{{ $sekolah->latitude }}</code>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="text-muted small fw-semibold">Longitude</label>
                                        <div class="mt-1">
                                            <code class="fs-6">{{ $sekolah->longitude }}</code>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="text-muted small fw-semibold">Radius Jangkauan</label>
                                        <h5 class="fw-bold text-success mb-0">
                                            {{ $sekolah->radius }} Meter
                                        </h5>
                                    </div>

                                    <hr>

                                    <a href="https://www.google.com/maps?q={{ $sekolah->latitude }},{{ $sekolah->longitude }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="btn btn-outline-success btn-sm w-100 mb-3">
                                        <i class="fa-solid fa-map me-2"></i>
                                        Lihat Lokasi di Google Maps
                                    </a>

                                    <form action="{{ route('admin.sekolah.destroy', $sekolah->id) }}"
                                          method="POST"
                                          id="deleteProfileForm">
                                        @csrf
                                        @method('DELETE')

                                        <button type="button"
                                                class="btn btn-outline-danger btn-sm w-100"
                                                onclick="confirmDeleteProfile()">
                                            <i class="fa-solid fa-trash-can me-2"></i>
                                            Hapus & Reset Profil
                                        </button>
                                    </form>

                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- EDIT MODE --}}
            <div id="editMode" class="d-none">

                <form action="{{ route('admin.sekolah.update', $sekolah->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="card-body">

                        {{-- INFORMASI UTAMA --}}
                        <div class="mb-4">
                            <h6 class="fw-bold text-success text-uppercase border-bottom pb-2 mb-3">
                                <i class="fa-solid fa-school me-2"></i>
                                1. Informasi Utama dan Media
                            </h6>

                            <div class="row g-3">

                                <div class="col-12">
                                    <label class="form-label fw-semibold">
                                        Nama Sekolah <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                           name="nama_sekolah"
                                           value="{{ old('nama_sekolah', $sekolah->nama_sekolah) }}"
                                           class="form-control"
                                           required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Ubah Logo Sekolah</label>
                                    <input type="file"
                                           name="logo_sekolah"
                                           class="form-control"
                                           accept="image/*">
                                    @if($sekolah->logo_sekolah)
                                        <small class="text-muted">
                                            Logo saat ini tersedia. Kosongkan jika tidak ingin mengubahnya.
                                        </small>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Ubah Foto Gedung</label>
                                    <input type="file"
                                           name="foto_sekolah"
                                           class="form-control"
                                           accept="image/*">
                                    @if($sekolah->foto_sekolah)
                                        <small class="text-muted">
                                            Foto saat ini tersedia. Kosongkan jika tidak ingin mengubahnya.
                                        </small>
                                    @endif
                                </div>

                            </div>
                        </div>

                        {{-- KONTAK DAN OPERASIONAL --}}
                        <div class="mb-4">
                            <h6 class="fw-bold text-success text-uppercase border-bottom pb-2 mb-3">
                                <i class="fa-solid fa-address-book me-2"></i>
                                2. Kontak dan Jam Operasional
                            </h6>

                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">No. Telepon</label>
                                    <input type="text"
                                           name="no_telp"
                                           value="{{ old('no_telp', $sekolah->no_telp) }}"
                                           class="form-control">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email Sekolah</label>
                                    <input type="email"
                                           name="email"
                                           value="{{ old('email', $sekolah->email) }}"
                                           class="form-control">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        Jam Masuk <span class="text-danger">*</span>
                                    </label>
                                    <input type="time"
                                           name="jam_masuk"
                                           value="{{ old('jam_masuk', \Carbon\Carbon::parse($sekolah->jam_masuk)->format('H:i')) }}"
                                           class="form-control"
                                           required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        Jam Keluar <span class="text-danger">*</span>
                                    </label>
                                    <input type="time"
                                           name="jam_keluar"
                                           value="{{ old('jam_keluar', \Carbon\Carbon::parse($sekolah->jam_keluar)->format('H:i')) }}"
                                           class="form-control"
                                           required>
                                </div>

                            </div>
                        </div>

                        {{-- LOKASI --}}
                        <div class="mb-2">
                            <h6 class="fw-bold text-success text-uppercase border-bottom pb-2 mb-3">
                                <i class="fa-solid fa-location-dot me-2"></i>
                                3. Area dan Lokasi Presensi
                            </h6>

                            <div class="row g-3">

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">
                                        Latitude <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                           name="latitude"
                                           value="{{ old('latitude', $sekolah->latitude) }}"
                                           class="form-control"
                                           required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">
                                        Longitude <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                           name="longitude"
                                           value="{{ old('longitude', $sekolah->longitude) }}"
                                           class="form-control"
                                           required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">
                                        Radius (Meter) <span class="text-danger">*</span>
                                    </label>
                                    <input type="number"
                                           name="radius"
                                           value="{{ old('radius', $sekolah->radius) }}"
                                           class="form-control"
                                           min="1"
                                           required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold">
                                        Alamat Lengkap <span class="text-danger">*</span>
                                    </label>
                                    <textarea name="alamat"
                                              rows="3"
                                              class="form-control"
                                              required>{{ old('alamat', $sekolah->alamat) }}</textarea>
                                </div>

                            </div>
                        </div>

                    </div>

                    <div class="card-footer bg-light d-flex flex-column flex-sm-row justify-content-end gap-2">
                        <button type="button"
                                onclick="toggleMode()"
                                class="btn btn-secondary">
                            <i class="fa-solid fa-xmark me-2"></i>
                            Batal
                        </button>

                        <button type="submit" class="btn btn-success px-4">
                            <i class="fa-solid fa-floppy-disk me-2"></i>
                            Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>

        </div>

    @endif

</div>
@endsection

@push('scripts')
<script>
    function toggleMode() {
        const viewMode = document.getElementById('viewMode');
        const editMode = document.getElementById('editMode');
        const btnText = document.getElementById('btnText');
        const editIcon = document.getElementById('editIcon');

        if (!viewMode || !editMode) return;

        const isEditing = !editMode.classList.contains('d-none');

        if (isEditing) {
            editMode.classList.add('d-none');
            viewMode.classList.remove('d-none');

            btnText.textContent = 'Edit Profil';
            editIcon.className = 'fa-solid fa-pen-to-square me-2';
        } else {
            viewMode.classList.add('d-none');
            editMode.classList.remove('d-none');

            btnText.textContent = 'Lihat Profil';
            editIcon.className = 'fa-solid fa-eye me-2';
        }
    }

    function confirmDeleteProfile() {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Hapus Profil Sekolah?',
                text: 'Menghapus data profil akan mereset pengaturan dashboard sekolah. Tindakan ini tidak dapat dibatalkan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus Profil',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('deleteProfileForm').submit();
                }
            });
        } else {
            if (confirm('Menghapus data profil akan mereset pengaturan dashboard sekolah. Lanjutkan?')) {
                document.getElementById('deleteProfileForm').submit();
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        @if($errors->any() && isset($sekolah))
            const viewMode = document.getElementById('viewMode');
            const editMode = document.getElementById('editMode');
            const btnText = document.getElementById('btnText');
            const editIcon = document.getElementById('editIcon');

            if (viewMode && editMode) {
                viewMode.classList.add('d-none');
                editMode.classList.remove('d-none');
                btnText.textContent = 'Lihat Profil';
                editIcon.className = 'fa-solid fa-eye me-2';
            }
        @endif
    });
</script>

@if(session('success') || session('error'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: @json(session('success') ? 'success' : 'error'),
                title: @json(session('success') ? 'Berhasil' : 'Gagal'),
                text: @json(session('success') ?? session('error')),
                confirmButtonColor: '#198754'
            });
        }
    });
</script>
@endif
@endpush
