
@extends('layouts.admin')

@section('title', 'Edit Pengaturan PDF')

@section('content')

<div class="container-fluid">

    {{-- PAGE HEADER --}}
    <div class="card card-dark card-outline mb-4">
        <div class="card-body">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h4 class="mb-1">
                        <i class="fas fa-sliders-h me-2"></i>
                        Edit Pengaturan Format Laporan PDF
                    </h4>
                    <p class="text-secondary mb-0">
                        Sesuaikan komponen cetak, margin halaman, kop surat,
                        serta tanda tangan dan validasi laporan PDF.
                    </p>
                </div>

                <a href="{{ route('admin.report-setting.index') }}"
                   class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i>
                    Kembali
                </a>
            </div>
        </div>
    </div>

    {{-- VALIDATION ERROR --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <h6>
                <i class="fas fa-exclamation-triangle me-2"></i>
                Mohon periksa kembali inputan Anda.
            </h6>

            <ul class="mb-0 ps-4">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- FORM UTAMA --}}
    <form action="{{ route('admin.report-setting.update') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        {{-- ========================================= --}}
        {{-- HEADER / KOP SURAT --}}
        {{-- ========================================= --}}
        <div class="card card-dark card-outline mb-4">

            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-heading me-2"></i>
                    Bagian Header (Kop Surat)
                </h3>

                <div class="card-tools">
                    <span class="badge text-bg-primary">Header</span>
                </div>
            </div>

            <div class="card-body">

                <div class="row">

                    @foreach([
                        'show_logo' => ['Tampilkan Logo', 'fa-image'],
                        'show_school_name' => ['Tampilkan Nama Sekolah', 'fa-school'],
                        'show_address' => ['Tampilkan Alamat', 'fa-map-marker-alt'],
                        'show_email' => ['Tampilkan Email', 'fa-envelope'],
                        'show_phone' => ['Tampilkan Telepon', 'fa-phone'],
                        'show_header_line' => ['Tampilkan Garis Header', 'fa-grip-lines']
                    ] as $field => $meta)

                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card card-secondary card-outline mb-0">
                                <div class="card-body py-3">
                                    <div class="d-flex justify-content-between align-items-center gap-2">

                                        <label for="{{ $field }}" class="mb-0">
                                            <i class="fas {{ $meta[1] }} me-2 text-primary"></i>
                                            {{ $meta[0] }}
                                        </label>

                                        <div class="form-check form-switch mb-0">
                                            <input type="hidden"
                                                   name="{{ $field }}"
                                                   value="0">

                                            <input class="form-check-input"
                                                   type="checkbox"
                                                   role="switch"
                                                   id="{{ $field }}"
                                                   name="{{ $field }}"
                                                   value="1"
                                                   {{ old($field, $setting->$field) ? 'checked' : '' }}>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                    @endforeach

                    <div class="col-md-6 mt-2">
                        <label for="header_line_style" class="form-label">
                            <i class="fas fa-paint-brush me-1 text-primary"></i>
                            Gaya Garis Header
                        </label>

                        <select name="header_line_style"
                                id="header_line_style"
                                class="form-select">
                            <option value="single"
                                {{ old('header_line_style', $setting->header_line_style) === 'single' ? 'selected' : '' }}>
                                Single (Garis Tunggal)
                            </option>

                            <option value="double"
                                {{ old('header_line_style', $setting->header_line_style) === 'double' ? 'selected' : '' }}>
                                Double (Garis Ganda)
                            </option>
                        </select>
                    </div>

                </div>
            </div>
        </div>


        {{-- ========================================= --}}
        {{-- BODY / ISI LAPORAN --}}
        {{-- ========================================= --}}
        <div class="card card-dark card-outline mb-4">

            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-file-alt me-2"></i>
                    Bagian Isi (Body)
                </h3>
            </div>

            <div class="card-body">

                <div class="row">

                    {{-- FONT FAMILY --}}
                    <div class="col-md-6 col-lg-3 mb-3">
                        <label for="font_family" class="form-label">
                            <i class="fas fa-font me-1 text-primary"></i>
                            Font Family
                        </label>

                        <input type="text"
                               name="font_family"
                               id="font_family"
                               value="{{ old('font_family', $setting->font_family) }}"
                               class="form-control"
                               placeholder="Contoh: Arial">
                    </div>

                    {{-- FONT SIZE --}}
                    <div class="col-md-6 col-lg-3 mb-3">
                        <label for="font_size" class="form-label">
                            <i class="fas fa-text-height me-1 text-primary"></i>
                            Ukuran Font (pt)
                        </label>

                        <input type="number"
                               name="font_size"
                               id="font_size"
                               value="{{ old('font_size', $setting->font_size) }}"
                               class="form-control">
                    </div>

                    {{-- PAPER SIZE --}}
                    <div class="col-md-6 col-lg-3 mb-3">
                        <label for="paper_size" class="form-label">
                            <i class="fas fa-scroll me-1 text-primary"></i>
                            Ukuran Kertas
                        </label>

                        <select name="paper_size"
                                id="paper_size"
                                class="form-select">

                            @foreach(['A4', 'F4', 'LETTER'] as $paper)
                                <option value="{{ $paper }}"
                                    {{ old('paper_size', $setting->paper_size) === $paper ? 'selected' : '' }}>
                                    {{ $paper }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- ORIENTATION --}}
                    <div class="col-md-6 col-lg-3 mb-3">
                        <label for="orientation" class="form-label">
                            <i class="fas fa-arrows-alt-v me-1 text-primary"></i>
                            Orientasi
                        </label>

                        <select name="orientation"
                                id="orientation"
                                class="form-select">

                            <option value="portrait"
                                {{ old('orientation', $setting->orientation) === 'portrait' ? 'selected' : '' }}>
                                Portrait
                            </option>

                            <option value="landscape"
                                {{ old('orientation', $setting->orientation) === 'landscape' ? 'selected' : '' }}>
                                Landscape
                            </option>

                        </select>
                    </div>

                </div>

                <hr>

                {{-- MARGIN --}}
                <h6 class="mb-3">
                    <i class="fas fa-border-style me-2 text-primary"></i>
                    Batas Margin Halaman (mm)
                </h6>

                <div class="row">

                    @foreach([
                        'margin_top' => 'Margin Atas',
                        'margin_bottom' => 'Margin Bawah',
                        'margin_left' => 'Margin Kiri',
                        'margin_right' => 'Margin Kanan'
                    ] as $marginField => $marginLabel)

                        <div class="col-6 col-md-3 mb-3">

                            <label for="{{ $marginField }}" class="form-label">
                                {{ $marginLabel }}
                            </label>

                            <div class="input-group">
                                <input type="number"
                                       name="{{ $marginField }}"
                                       id="{{ $marginField }}"
                                       value="{{ old($marginField, $setting->$marginField) }}"
                                       class="form-control">

                                <span class="input-group-text">mm</span>
                            </div>

                        </div>

                    @endforeach

                </div>

            </div>
        </div>


        {{-- ========================================= --}}
        {{-- FOOTER DAN VALIDASI --}}
        {{-- ========================================= --}}
        <div class="card card-dark card-outline mb-4">

            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-stamp me-2"></i>
                    Bagian Bawah (Footer & Validasi)
                </h3>
            </div>

            <div class="card-body">

                {{-- TOGGLE SIGNATURE --}}
                <div class="row">

                    @foreach([
                        'show_signature' => ['Tampilkan Tanda Tangan', 'fa-signature'],
                        'show_school_stamp' => ['Tampilkan Stempel', 'fa-stamp']
                    ] as $field => $meta)

                        <div class="col-md-6 mb-3">

                            <div class="card card-secondary card-outline mb-0">
                                <div class="card-body py-3">

                                    <div class="d-flex justify-content-between align-items-center">

                                        <label for="{{ $field }}" class="mb-0">
                                            <i class="fas {{ $meta[1] }} me-2 text-primary"></i>
                                            {{ $meta[0] }}
                                        </label>

                                        <div class="form-check form-switch mb-0">

                                            <input type="hidden"
                                                   name="{{ $field }}"
                                                   value="0">

                                            <input type="checkbox"
                                                   class="form-check-input"
                                                   role="switch"
                                                   id="{{ $field }}"
                                                   name="{{ $field }}"
                                                   value="1"
                                                   {{ old($field, $setting->$field) ? 'checked' : '' }}>

                                        </div>

                                    </div>

                                </div>
                            </div>

                        </div>

                    @endforeach

                </div>

                <hr>

                {{-- DATA PENANDATANGAN --}}
                <h6 class="mb-3">
                    <i class="fas fa-user-tie me-2 text-primary"></i>
                    Informasi Penandatangan
                </h6>

                <div class="row">

                    <div class="col-md-6 col-lg-3 mb-3">
                        <label for="city" class="form-label">
                            <i class="fas fa-city me-1 text-primary"></i>
                            Kota Penerbitan
                        </label>

                        <input type="text"
                               name="city"
                               id="city"
                               value="{{ old('city', $setting->city) }}"
                               class="form-control">
                    </div>

                    <div class="col-md-6 col-lg-3 mb-3">
                        <label for="signer_name" class="form-label">
                            <i class="fas fa-user me-1 text-primary"></i>
                            Nama Penanda Tangan
                        </label>

                        <input type="text"
                               name="signer_name"
                               id="signer_name"
                               value="{{ old('signer_name', $setting->signer_name) }}"
                               class="form-control">
                    </div>

                    <div class="col-md-6 col-lg-3 mb-3">
                        <label for="signer_position" class="form-label">
                            <i class="fas fa-briefcase me-1 text-primary"></i>
                            Jabatan Resmi
                        </label>

                        <input type="text"
                               name="signer_position"
                               id="signer_position"
                               value="{{ old('signer_position', $setting->signer_position) }}"
                               class="form-control">
                    </div>

                    <div class="col-md-6 col-lg-3 mb-3">
                        <label for="signer_nip" class="form-label">
                            <i class="fas fa-id-card me-1 text-primary"></i>
                            Nomor Induk Pegawai (NIP)
                        </label>

                        <input type="text"
                               name="signer_nip"
                               id="signer_nip"
                               value="{{ old('signer_nip', $setting->signer_nip) }}"
                               class="form-control">
                    </div>

                </div>

                <hr>

                {{-- UPLOAD SIGNATURE DAN STAMP --}}
                <h6 class="mb-3">
                    <i class="fas fa-cloud-upload-alt me-2 text-primary"></i>
                    Upload Gambar Validasi
                </h6>

                <div class="row">

                    {{-- SIGNATURE --}}
                    <div class="col-md-6 mb-3">

                        <div class="card card-secondary card-outline h-100">

                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-signature me-2"></i>
                                    Gambar Tanda Tangan
                                </h3>
                            </div>

                            <div class="card-body">

                                <label for="signature_file" class="form-label">
                                    Pilih File Tanda Tangan
                                </label>

                                <input type="file"
                                       name="signature_file"
                                       id="signature_file"
                                       accept="image/*"
                                       class="form-control">

                                <small class="text-secondary d-block mt-2">
                                    Upload gambar tanda tangan dalam format gambar.
                                </small>

                                @if($setting->signature_file)
                                    <hr>

                                    <p class="text-secondary mb-2">
                                        Preview Tanda Tangan Saat Ini:
                                    </p>

                                    <div class="border rounded p-3 text-center">
                                        <img src="{{ $setting->signature_url }}"
                                             class="img-fluid"
                                             style="max-height: 100px;"
                                             alt="Preview Tanda Tangan">
                                    </div>
                                @endif

                            </div>
                        </div>

                    </div>

                    {{-- STAMP --}}
                    <div class="col-md-6 mb-3">

                        <div class="card card-secondary card-outline h-100">

                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-stamp me-2"></i>
                                    Gambar Berkas Stempel
                                </h3>
                            </div>

                            <div class="card-body">

                                <label for="stamp_file" class="form-label">
                                    Pilih File Stempel
                                </label>

                                <input type="file"
                                       name="stamp_file"
                                       id="stamp_file"
                                       accept="image/*"
                                       class="form-control">

                                <small class="text-secondary d-block mt-2">
                                    Upload gambar stempel resmi sekolah.
                                </small>

                                @if($setting->stamp_file)
                                    <hr>

                                    <p class="text-secondary mb-2">
                                        Preview Stempel Saat Ini:
                                    </p>

                                    <div class="border rounded p-3 text-center">
                                        <img src="{{ $setting->stamp_url }}"
                                             class="img-fluid"
                                             style="max-height: 100px;"
                                             alt="Preview Stempel">
                                    </div>
                                @endif

                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </div>


        {{-- ========================================= --}}
        {{-- FITUR TAMBAHAN --}}
        {{-- ========================================= --}}
        <div class="card card-dark card-outline mb-4">

            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-plus-circle me-2"></i>
                    Fitur Tambahan
                </h3>
            </div>

            <div class="card-body">

                <div class="row">

                    @foreach([
                        'show_print_date' => ['Tampilkan Tanggal Cetak', 'fa-calendar-alt'],
                        'show_page_number' => ['Tampilkan Nomor Halaman', 'fa-hashtag'],
                        'show_qrcode' => ['Tampilkan QR Code Verifikasi', 'fa-qrcode']
                    ] as $field => $meta)

                        <div class="col-md-6 col-lg-4 mb-3">

                            <div class="card card-secondary card-outline mb-0">

                                <div class="card-body py-3">

                                    <div class="d-flex justify-content-between align-items-center gap-2">

                                        <label for="{{ $field }}" class="mb-0">
                                            <i class="fas {{ $meta[1] }} me-2 text-primary"></i>
                                            {{ $meta[0] }}
                                        </label>

                                        <div class="form-check form-switch mb-0">

                                            <input type="hidden"
                                                   name="{{ $field }}"
                                                   value="0">

                                            <input type="checkbox"
                                                   class="form-check-input"
                                                   role="switch"
                                                   id="{{ $field }}"
                                                   name="{{ $field }}"
                                                   value="1"
                                                   {{ old($field, $setting->$field) ? 'checked' : '' }}>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>
        </div>


        {{-- ========================================= --}}
        {{-- ACTION BUTTON --}}
        {{-- ========================================= --}}
        <div class="card card-dark card-outline">

            <div class="card-body">

                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">

                    <div class="text-secondary">
                        <i class="fas fa-info-circle me-1"></i>
                        Pastikan seluruh pengaturan sudah sesuai sebelum disimpan.
                    </div>

                    <div class="d-flex gap-2">

                        <a href="{{ route('admin.report-setting.index') }}"
                           class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i>
                            Batal
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>
                            Simpan Pengaturan
                        </button>

                    </div>

                </div>

            </div>
        </div>

    </form>

</div>

@endsection
