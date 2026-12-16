@extends('layouts.guru')

@section('title', 'Absensi')
@section('page_title', 'Absensi Face ID')

@section('content')

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12 col-xxl-10">

            {{-- ================= HEADER GURU ================= --}}
            <div class="card card-outline card-dark shadow-sm mt-3 mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <span class="text-bg-dark rounded-circle d-inline-flex align-items-center justify-content-center p-3">
                            <i class="fa-solid fa-chalkboard-user fa-2x"></i>
                        </span>
                        <div class="flex-grow-1">
                            <span class="text-secondary small text-uppercase fw-semibold">Selamat datang</span>
                            <h3 id="nama-guru" class="fw-bold mb-1">{{ auth()->user()->name ?? '—' }}</h3>
                            <span class="badge text-bg-dark">
                                <i class="fa-solid fa-fingerprint me-1"></i> Sistem Absensi Face ID
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <div class="row align-items-center g-2">
                        <div class="col-12 col-md">
                            <span class="text-secondary small">
                                <i class="fa-regular fa-calendar-days text-dark me-2"></i>
                                <span id="tanggal-hari-ini">Memuat tanggal...</span>
                            </span>
                        </div>
                        <div class="col-6 col-md-auto">
                            <span class="badge text-bg-success p-2 w-100">
                                <i class="fa-solid fa-right-to-bracket me-1"></i>
                                Masuk: <span id="info-jam-masuk">--:--</span>
                            </span>
                        </div>
                        <div class="col-6 col-md-auto">
                            <span class="badge text-bg-warning p-2 w-100">
                                <i class="fa-solid fa-right-from-bracket me-1"></i>
                                Pulang: <span id="info-jam-keluar">--:--</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ================= JADWAL HARI INI ================= --}}
            <div class="card card-outline card-dark shadow-sm mb-4">
                <div class="card-header">
                    <h3 class="card-title fw-bold">
                        <i class="fa-solid fa-calendar-week me-2"></i> Jadwal Hari Ini
                    </h3>
                    <div class="card-tools d-flex align-items-center gap-2">
                        <span id="jadwal-stat-badge" class="badge text-bg-secondary">Memuat...</span>
                        <a href="{{ route('guru.jadwal.index') }}" class="btn btn-sm btn-outline-dark">
                            Lihat Semua <i class="fa-solid fa-chevron-right ms-1"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div id="jadwal-stat-total"></div>
                    <div id="info-jadwal">
                        <div class="placeholder-glow">
                            <span class="placeholder col-8 mb-2"></span>
                            <span class="placeholder col-6"></span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ================= LOADING RINGKASAN ================= --}}
            <div id="ringkasan-loading" class="card card-outline card-dark shadow-sm mb-4">
                <div class="card-body placeholder-glow">
                    <span class="placeholder col-4 mb-3"></span>
                    <span class="placeholder placeholder-lg col-12 mb-3"></span>
                    <span class="placeholder placeholder-lg col-6"></span>
                </div>
            </div>

            <div id="ringkasan-content" class="d-none">

                {{-- ================= RINGKASAN KEHADIRAN ================= --}}
                <div class="card card-outline card-dark shadow-sm mb-3">
                    <div class="card-header">
                        <h3 class="card-title fw-bold">
                            <i class="fa-solid fa-clipboard-check me-2"></i> Ringkasan Kehadiran
                        </h3>
                    </div>
                    <div class="card-body">
                        <div id="status-banner" class="alert alert-secondary d-flex align-items-start gap-3 mb-3"></div>
                        <div id="aksi-area" class="w-100"></div>
                    </div>
                </div>

                {{-- ================= MENU TAMBAHAN ================= --}}
                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <button type="button" id="btn-buka-izin" class="btn btn-outline-warning w-100 py-3 fw-semibold">
                            <i class="fa-solid fa-file-pen me-2"></i> Ajukan Izin
                        </button>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('guru.absensi.riwayat') }}" class="btn btn-outline-secondary w-100 py-3 fw-semibold">
                            <i class="fa-solid fa-clock-rotate-left me-2"></i> Riwayat
                        </a>
                    </div>
                </div>
            </div>

            {{-- ================= PANDUAN ================= --}}
            <div class="card card-outline card-dark shadow-sm mb-4">
                <div class="card-header">
                    <h3 class="card-title fw-bold">
                        <i class="fa-solid fa-circle-info me-2"></i> Panduan Melakukan Absensi
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @php
                            $panduan = [
                                ['Aktifkan GPS dan Kamera', 'Pastikan GPS dan kamera perangkat aktif serta izinkan akses saat diminta.'],
                                ['Posisikan Wajah', 'Posisikan wajah di tengah bingkai dengan pencahayaan yang cukup.'],
                                ['Kirim Absensi', 'Tekan tombol Kirim Absen untuk merekam kehadiran Anda.'],
                                ['Pengajuan Ketidakhadiran', 'Gunakan menu Ajukan Izin untuk izin, sakit, cuti, atau tugas luar.'],
                            ];
                        @endphp
                        @foreach ($panduan as $i => $p)
                            <div class="col-12 col-md-6">
                                <div class="d-flex align-items-start gap-3">
                                    <span class="badge text-bg-dark rounded-circle p-2 d-inline-flex align-items-center justify-content-center">
                                        {{ $i + 1 }}
                                    </span>
                                    <div>
                                        <h6 class="fw-bold mb-1">{{ $p[0] }}</h6>
                                        <p class="text-secondary small mb-0">{{ $p[1] }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


{{-- ==========================================
    MODAL KAMERA ABSENSI
========================================== --}}
<div id="camera-modal" class="modal fade" tabindex="-1" aria-labelledby="modal-title" aria-hidden="true"
     data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">

            <div class="modal-header text-bg-dark">
                <div>
                    <h5 id="modal-title" class="modal-title fw-bold">
                        <i class="fa-solid fa-camera me-2"></i> Absensi Face ID
                    </h5>
                    <small class="text-white-50">Verifikasi identitas biometrik</small>
                </div>
                <button id="modal-close" type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div id="modal-camera-view" class="modal-body">

                <div class="position-relative bg-dark rounded-3 overflow-hidden">
                    <div class="ratio ratio-4x3">
                        <video id="video" autoplay playsinline muted class="w-100 h-100 object-fit-cover"></video>
                    </div>
                    <canvas id="canvas-capture" class="d-none"></canvas>

                    {{-- Bingkai wajah --}}
                    <div class="position-absolute top-50 start-50 translate-middle w-50 h-75
                                border border-2 border-success rounded-4 pe-none"></div>

                    {{-- Status kamera --}}
                    <div id="camera-status" class="position-absolute bottom-0 start-0 w-100 p-2 text-center">
                        <span class="badge text-bg-dark rounded-pill">
                            <i class="fa-solid fa-circle-notch fa-spin text-success me-1"></i> Menyiapkan kamera...
                        </span>
                    </div>
                </div>

                {{-- Status GPS --}}
                <div class="text-center my-3">
                    <span id="gps-pill" class="badge text-bg-warning p-2 rounded-pill">
                        <i class="fa-solid fa-satellite me-1"></i>
                        <span id="gps-text">Mencari lokasi GPS...</span>
                    </span>
                </div>

                <div id="modal-error" class="d-none alert alert-danger small" role="alert"></div>

                <button id="btn-submit-absen" type="button" class="btn btn-success w-100 py-3 fw-bold">
                    <i class="fa-solid fa-paper-plane me-2"></i> Kirim Absen
                </button>
            </div>

            {{-- Tampilan sukses --}}
            <div id="modal-success-view" class="d-none modal-body text-center p-4 p-md-5">
                <div class="mb-3">
                    <span class="text-bg-success rounded-circle d-inline-flex align-items-center justify-content-center p-4">
                        <i class="fa-solid fa-check fa-2x"></i>
                    </span>
                </div>
                <h4 class="h5 fw-bold">Absensi Berhasil!</h4>
                <p id="modal-success-text" class="text-secondary small mb-0">Absensi Anda telah tercatat.</p>
            </div>

        </div>
    </div>
</div>


{{-- ==========================================
    MODAL PENGAJUAN IZIN
========================================== --}}
<div id="modal-izin" class="modal fade" tabindex="-1" aria-labelledby="modal-izin-title" aria-hidden="true"
     data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">

        {{-- form = modal-content, supaya header/body/footer tetap anak langsung dari wadah flex --}}
        <form id="form-izin" class="modal-content border-0 shadow-lg" enctype="multipart/form-data" novalidate>
            @csrf

            <div class="modal-header text-bg-warning">
                <h5 id="modal-izin-title" class="modal-title fw-bold">
                    <i class="fa-solid fa-file-pen me-2"></i> Pengajuan Izin
                </h5>
                <button id="close-modal-izin" type="button" class="btn-close"
                        data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body">

                <div class="alert alert-warning small d-flex gap-2" role="alert">
                    <i class="fa-solid fa-circle-info mt-1"></i>
                    <span>Ajukan ketidakhadiran berupa izin, sakit, cuti, atau tugas luar.
                        Pengajuan akan diverifikasi oleh admin.</span>
                </div>

                <div class="mb-3">
                    <label for="izin-tanggal" class="form-label fw-semibold">
                        Tanggal <span class="text-danger">*</span>
                    </label>
                    <input type="date" id="izin-tanggal" name="tanggal" class="form-control"
                           value="{{ date('Y-m-d') }}"
                           min="{{ date('Y-m-d', strtotime('-7 days')) }}"
                           max="{{ date('Y-m-d', strtotime('+30 days')) }}">
                </div>

                <div class="mb-3">
                    <label for="izin-status" class="form-label fw-semibold">
                        Tipe <span class="text-danger">*</span>
                    </label>
                    <select id="izin-status" name="status" class="form-select">
                        <option value="izin">Izin</option>
                        <option value="sakit">Sakit</option>
                        <option value="cuti">Cuti</option>
                        <option value="tugas_luar">Tugas Luar</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="izin-keterangan" class="form-label fw-semibold">
                        Keterangan <span class="text-danger">*</span>
                    </label>
                    <textarea id="izin-keterangan" name="keterangan" rows="3" maxlength="1000"
                              class="form-control"
                              placeholder="Jelaskan alasan ketidakhadiran Anda..."></textarea>
                    <div class="form-text text-end"><span id="counter-keterangan">0</span>/1000</div>
                </div>

                <div class="mb-3">
                    <label for="izin-bukti" class="form-label fw-semibold">
                        Lampiran <span class="text-secondary fw-normal">(Opsional)</span>
                    </label>
                    <input type="file" id="izin-bukti" name="bukti_dokumen" class="form-control"
                           accept=".jpg,.jpeg,.png,.pdf">
                    <div class="form-text">Maksimal 2MB. Format JPG, PNG, atau PDF.</div>
                </div>

                <div id="izin-error" class="d-none alert alert-danger small mb-0" role="alert"></div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" id="btn-kirim-izin" class="btn btn-warning fw-bold px-4">
                    <i class="fa-solid fa-paper-plane me-2"></i> Kirim Pengajuan
                </button>
            </div>

        </form>
    </div>
</div>


{{-- ==========================================
    TOAST
========================================== --}}
<div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3">
    <div id="toast" class="toast align-items-center border-0 text-bg-primary"
         role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body d-flex align-items-center gap-2">
                <i id="toast-icon" class="fa-solid fa-circle-info"></i>
                <span id="toast-message"></span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast" aria-label="Tutup"></button>
        </div>
    </div>
</div>


{{-- ==========================================
    KONFIGURASI JAVASCRIPT
========================================== --}}
<script>
    window.ABSENSI_CONFIG = {
        modelsUrl: @json(asset('/models')),
        wajahStatusUrl: @json(route('guru.wajah.status')),
        wajahHalamanUrl: @json(route('guru.wajah.halaman')),
        statusUrl: @json(route('guru.absensi.status')),
        masukUrl: @json(route('guru.absensi.masuk')),
        pulangUrl: @json(route('guru.absensi.pulang')),
        ajukanIzinUrl: @json(route('guru.absensi.ajukan-izin')),
        csrfToken: @json(csrf_token())
    };
</script>

<script src="{{ asset('/js/absensi.js') }}" defer></script>

@endsection