
@extends('layouts.admin')

@section('title', 'Pengaturan PDF')

@section('content')
<div class="container-fluid">

    {{-- HEADER HALAMAN --}}
    <div class="card card-success card-outline shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h4 class="fw-bold mb-1">
                        <i class="fas fa-file-pdf text-danger me-2"></i>
                        Pengaturan Format Laporan PDF
                    </h4>
                    <p class="text-muted mb-0">
                        Kelola tata letak, kop surat, orientasi halaman, dan prasyarat penanda tangan dokumen.
                    </p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="{{ route('admin.report-setting.edit') }}"
                       class="btn btn-success">
                        <i class="fas fa-pen me-1"></i>
                        Edit Pengaturan
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- ALERT SUKSES --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <strong>{{ session('success') }}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">

        {{-- KOLOM KIRI --}}
        <div class="col-lg-6">

            {{-- KOP SURAT --}}
            <div class="card card-outline card-success shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="card-title fw-bold mb-0">
                        <i class="fas fa-heading text-success me-2"></i>
                        Bagian Header (Kop Surat)
                    </h5>
                </div>

                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">

                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <span>
                                <i class="fas fa-image text-success me-2"></i>
                                Tampilkan Logo
                            </span>
                            <span class="badge {{ $setting->show_logo ? 'text-bg-success' : 'text-bg-danger' }}">
                                {{ $setting->show_logo ? 'Ya' : 'Tidak' }}
                            </span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <span>
                                <i class="fas fa-school text-success me-2"></i>
                                Tampilkan Nama Sekolah
                            </span>
                            <span class="badge {{ $setting->show_school_name ? 'text-bg-success' : 'text-bg-danger' }}">
                                {{ $setting->show_school_name ? 'Ya' : 'Tidak' }}
                            </span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <span>
                                <i class="fas fa-map-marker-alt text-success me-2"></i>
                                Tampilkan Alamat
                            </span>
                            <span class="badge {{ $setting->show_address ? 'text-bg-success' : 'text-bg-danger' }}">
                                {{ $setting->show_address ? 'Ya' : 'Tidak' }}
                            </span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <span>
                                <i class="fas fa-envelope text-success me-2"></i>
                                Tampilkan Email
                            </span>
                            <span class="badge {{ $setting->show_email ? 'text-bg-success' : 'text-bg-danger' }}">
                                {{ $setting->show_email ? 'Ya' : 'Tidak' }}
                            </span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <span>
                                <i class="fas fa-phone text-success me-2"></i>
                                Tampilkan Telepon
                            </span>
                            <span class="badge {{ $setting->show_phone ? 'text-bg-success' : 'text-bg-danger' }}">
                                {{ $setting->show_phone ? 'Ya' : 'Tidak' }}
                            </span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <span>
                                <i class="fas fa-grip-lines text-success me-2"></i>
                                Garis Header
                            </span>
                            <span class="badge text-bg-secondary">
                                {{ $setting->show_header_line ? ucfirst($setting->header_line_style) : 'Tidak' }}
                            </span>
                        </li>

                    </ul>
                </div>
            </div>

            {{-- FORMAT BODY --}}
            <div class="card card-outline card-success shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="card-title fw-bold mb-0">
                        <i class="fas fa-file-alt text-success me-2"></i>
                        Bagian Isi (Body)
                    </h5>
                </div>

                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">

                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <span>
                                <i class="fas fa-font text-success me-2"></i>
                                Font & Ukuran
                            </span>
                            <span class="text-end fw-semibold">
                                {{ $setting->font_family }}
                                <span class="badge text-bg-secondary ms-1">
                                    {{ $setting->font_size }}pt
                                </span>
                            </span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <span>
                                <i class="fas fa-scroll text-success me-2"></i>
                                Kertas & Orientasi
                            </span>
                            <span class="text-end fw-semibold">
                                {{ $setting->paper_size }}
                                <span class="badge text-bg-success ms-1">
                                    {{ $setting->orientation }}
                                </span>
                            </span>
                        </li>

                        <li class="list-group-item py-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <span>
                                    <i class="fas fa-arrows-alt text-success me-2"></i>
                                    Margin Halaman
                                </span>
                                <div class="text-end">
                                    <span class="fw-bold">
                                        {{ $setting->margin_top }} /
                                        {{ $setting->margin_right }} /
                                        {{ $setting->margin_bottom }} /
                                        {{ $setting->margin_left }} mm
                                    </span>
                                    <div class="text-muted small">
                                        (atas / kanan / bawah / kiri)
                                    </div>
                                </div>
                            </div>
                        </li>

                    </ul>
                </div>
            </div>

        </div>

        {{-- KOLOM KANAN --}}
        <div class="col-lg-6">

            {{-- FOOTER DAN VALIDASI --}}
            <div class="card card-outline card-success shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="card-title fw-bold mb-0">
                        <i class="fas fa-signature text-success me-2"></i>
                        Bagian Bawah (Footer & Validasi)
                    </h5>
                </div>

                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">

                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <span>
                                <i class="fas fa-city text-success me-2"></i>
                                Kota Penerbitan
                            </span>
                            <span class="fw-semibold">
                                {{ $setting->city }}
                            </span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <span>
                                <i class="fas fa-user-tie text-success me-2"></i>
                                Penanda Tangan
                            </span>
                            <span class="text-end">
                                <strong class="d-block">
                                    {{ $setting->signer_name }}
                                </strong>
                                <small class="text-muted">
                                    {{ $setting->signer_position }}
                                </small>
                            </span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <span>
                                <i class="fas fa-id-card text-success me-2"></i>
                                NIP Resmi
                            </span>
                            <span class="badge text-bg-secondary">
                                {{ $setting->signer_nip ?? '-' }}
                            </span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <span>
                                <i class="fas fa-signature text-success me-2"></i>
                                Tanda Tangan
                            </span>
                            <span class="badge {{ $setting->show_signature ? 'text-bg-success' : 'text-bg-danger' }}">
                                {{ $setting->show_signature ? 'Ya' : 'Tidak' }}
                            </span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <span>
                                <i class="fas fa-stamp text-success me-2"></i>
                                Stempel Resmi
                            </span>
                            <span class="badge {{ $setting->show_school_stamp ? 'text-bg-success' : 'text-bg-danger' }}">
                                {{ $setting->show_school_stamp ? 'Ya' : 'Tidak' }}
                            </span>
                        </li>

                    </ul>
                </div>
            </div>

            {{-- FITUR TAMBAHAN --}}
            <div class="card card-outline card-success shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="card-title fw-bold mb-0">
                        <i class="fas fa-plus-circle text-success me-2"></i>
                        Fitur Tambahan
                    </h5>
                </div>

                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">

                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <span>
                                <i class="fas fa-calendar-alt text-success me-2"></i>
                                Tanggal Cetak
                            </span>
                            <span class="badge {{ $setting->show_print_date ? 'text-bg-success' : 'text-bg-danger' }}">
                                {{ $setting->show_print_date ? 'Ya' : 'Tidak' }}
                            </span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <span>
                                <i class="fas fa-hashtag text-success me-2"></i>
                                Nomor Halaman
                            </span>
                            <span class="badge {{ $setting->show_page_number ? 'text-bg-success' : 'text-bg-danger' }}">
                                {{ $setting->show_page_number ? 'Ya' : 'Tidak' }}
                            </span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <span>
                                <i class="fas fa-qrcode text-success me-2"></i>
                                QR Code Verifikasi
                            </span>
                            <span class="badge {{ $setting->show_qrcode ? 'text-bg-success' : 'text-bg-danger' }}">
                                {{ $setting->show_qrcode ? 'Ya' : 'Tidak' }}
                            </span>
                        </li>

                    </ul>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
