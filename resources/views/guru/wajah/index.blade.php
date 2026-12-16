
@extends('layouts.guru')

@section('title', 'Registrasi Face-ID')
@section('page_title', 'Registrasi Face-ID')

@section('content')

<div class="container-fluid py-3">

    {{-- HEADER --}}
    <div class="row align-items-center mb-4">
        <div class="col-12 col-md-8">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-primary-subtle text-primary p-3 rounded">
                    <i class="fa-solid fa-face-smile fs-3"></i>
                </div>

                <div>
                    <h4 class="fw-bold mb-1">Registrasi Face-ID</h4>
                    <p class="text-secondary mb-0">
                        Kelola identitas biometrik untuk sistem presensi guru.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4 text-md-end mt-3 mt-md-0">
            <a href="{{ route('guru.absensi.index') }}"
               class="btn btn-outline-secondary">
                <i class="fa-solid fa-arrow-left me-2"></i>
                Menu Utama
            </a>
        </div>
    </div>

    {{-- INFORMASI --}}
    <div class="alert alert-info d-flex align-items-start gap-3 shadow-sm">
        <i class="fa-solid fa-circle-info fs-5 mt-1"></i>
        <div>
            <h6 class="fw-bold mb-1">Informasi Registrasi Biometrik</h6>
            <p class="mb-0 small">
                Daftarkan wajah Anda untuk mengaktifkan fitur presensi
                menggunakan teknologi pengenalan wajah. Pastikan kamera
                perangkat berfungsi dengan baik.
            </p>
        </div>
    </div>

    {{-- MAIN CONTENT --}}
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8 col-xl-7">

            <div class="card card-primary card-outline shadow-sm">

                <div class="card-header">
                    <h3 class="card-title fw-bold">
                        <i class="fa-solid fa-shield-halved text-primary me-2"></i>
                        Status Biometrik
                    </h3>
                </div>

                <div class="card-body p-3 p-md-4">

                    {{-- LOADING --}}
                    <div id="main-loading" class="text-center py-5">
                        <div class="spinner-border text-primary mb-3"
                             role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>

                        <h6 class="fw-bold">
                            Menyinkronkan data biometrik
                        </h6>

                        <p class="text-secondary small mb-0">
                            Mohon tunggu, sedang memeriksa status registrasi.
                        </p>
                    </div>

                    {{-- STATUS CONTENT --}}
                    <div id="main-content" class="d-none text-center py-3">

                        <div class="mb-4">
                            <div id="status-icon-box"
                                 class="d-inline-flex align-items-center justify-content-center rounded-circle border bg-light"
                                 style="width: 100px; height: 100px;">
                            </div>
                        </div>

                        <h4 id="status-title" class="fw-bold mb-2">
                            Memuat...
                        </h4>

                        <p id="status-desc"
                           class="text-secondary mx-auto mb-4">
                            Menghubungkan ke server...
                        </p>

                        <hr class="my-4">

                        <div id="action-area" class="d-grid gap-2 px-md-4">
                        </div>

                    </div>

                </div>

                <div class="card-footer text-center bg-body-tertiary">
                    <small class="text-secondary">
                        <i class="fa-solid fa-lock me-1"></i>
                        Sistem keamanan identitas biometrik SIAFI
                    </small>
                </div>

            </div>

            {{-- SECURITY INFORMATION --}}
            <div class="row g-3 mt-1">

                <div class="col-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-body text-center py-4">
                            <div class="mb-2">
                                <i class="fa-solid fa-camera text-primary fs-2"></i>
                            </div>

                            <h6 class="fw-bold mb-1">Kamera</h6>

                            <small class="text-secondary">
                                Deteksi wajah langsung
                            </small>
                        </div>
                    </div>
                </div>

                <div class="col-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-body text-center py-4">
                            <div class="mb-2">
                                <i class="fa-solid fa-fingerprint text-success fs-2"></i>
                            </div>

                            <h6 class="fw-bold mb-1">Biometrik</h6>

                            <small class="text-secondary">
                                Identifikasi wajah
                            </small>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>

</div>


{{-- MODAL KAMERA --}}
<div class="modal fade"
     id="camera-modal"
     tabindex="-1"
     aria-hidden="true"
     data-bs-backdrop="static"
     data-bs-keyboard="false">

    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-md">

        <div class="modal-content shadow-lg">

            {{-- HEADER --}}
            <div class="modal-header bg-primary text-white">

                <div>
                    <h5 class="modal-title fw-bold mb-1">
                        <i class="fa-solid fa-camera me-2"></i>
                        Pindai Wajah Anda
                    </h5>

                    <small class="opacity-75">
                        Registrasi identitas biometrik
                    </small>
                </div>

                <button type="button"
                        class="btn-close btn-close-white"
                        id="btn-close-modal"
                        aria-label="Close">
                </button>

            </div>

            {{-- BODY --}}
            <div class="modal-body p-3 p-md-4">

                <div class="text-center mb-3">
                    <span class="badge text-bg-primary px-3 py-2">
                        <i class="fa-solid fa-circle-dot me-1"></i>
                        CAMERA SCANNER
                    </span>
                </div>

                {{-- CAMERA VIEW --}}
                <div class="position-relative bg-dark rounded overflow-hidden shadow-sm">

                    <video id="video"
                           autoplay
                           muted
                           playsinline
                           class="w-100 d-block">
                    </video>

                    {{-- CAMERA LOADING --}}
                    <div id="camera-loading"
                         class="position-absolute top-0 start-0 w-100 h-100
                                d-flex flex-column align-items-center
                                justify-content-center bg-dark text-white
                                text-center p-4">

                        <div class="spinner-border text-primary mb-3"
                             role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>

                        <p id="loading-text" class="small mb-0">
                            Menyiapkan komponen kecerdasan wajah...
                        </p>

                    </div>

                </div>

                {{-- CAMERA STATUS --}}
                <div class="alert alert-primary mt-3 mb-0">
                    <div class="d-flex align-items-start gap-2">
                        <i class="fa-solid fa-shield-halved mt-1"></i>
                        <div class="small">
                            <strong>Keamanan pemindaian</strong>
                            <p class="mb-0">
                                Pastikan wajah terlihat jelas dan berada
                                di tengah kamera sebelum mengambil data.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- SCAN INSTRUCTIONS --}}
                <div class="alert alert-warning mt-3 mb-0">
                    <div class="d-flex align-items-start gap-2">
                        <i class="fa-solid fa-triangle-exclamation mt-1"></i>

                        <div class="small">
                            <strong>Petunjuk pemindaian</strong>

                            <ul class="mb-0 mt-1 ps-3">
                                <li>Posisikan wajah di tengah kamera.</li>
                                <li>Pastikan pencahayaan cukup.</li>
                                <li>Hadapkan wajah langsung ke kamera.</li>
                                <li>Hindari masker dan kacamata hitam.</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>

            {{-- FOOTER --}}
            <div class="modal-footer bg-body-tertiary">

                <button type="button"
                        id="btn-cancel"
                        class="btn btn-outline-secondary flex-fill">
                    <i class="fa-solid fa-xmark me-1"></i>
                    Batal
                </button>

                <button type="button"
                        id="btn-scan"
                        class="btn btn-primary flex-fill"
                        disabled>
                    <i class="fa-solid fa-face-viewfinder me-1"></i>
                    Ambil Data Wajah
                </button>

            </div>

        </div>
    </div>
</div>


{{-- JAVASCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const mainLoading = document.getElementById('main-loading');
    const mainContent = document.getElementById('main-content');
    const statusIconBox = document.getElementById('status-icon-box');
    const statusTitle = document.getElementById('status-title');
    const statusDesc = document.getElementById('status-desc');
    const actionArea = document.getElementById('action-area');

    const cameraModalElement = document.getElementById('camera-modal');
    const cameraModal = bootstrap.Modal.getOrCreateInstance(cameraModalElement);

    const video = document.getElementById('video');
    const btnScan = document.getElementById('btn-scan');
    const cameraLoading = document.getElementById('camera-loading');
    const loadingText = document.getElementById('loading-text');

    let streamKamera = null;
    let modelTerbuka = false;
    let requestCamera = 0;

    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';

    // ===============================
    // HELPER
    // ===============================

    function setLoadingStatus(show) {
        mainLoading.classList.toggle('d-none', !show);
        mainContent.classList.toggle('d-none', show);
    }

    function setStatusIcon(type) {

        const configs = {
            success: {
                class: 'bg-success-subtle text-success border-success-subtle',
                icon: 'fa-face-smile'
            },
            warning: {
                class: 'bg-warning-subtle text-warning border-warning-subtle',
                icon: 'fa-face-meh-blank'
            },
            error: {
                class: 'bg-danger-subtle text-danger border-danger-subtle',
                icon: 'fa-circle-exclamation'
            }
        };

        const config = configs[type];

        statusIconBox.className =
            'd-inline-flex align-items-center justify-content-center rounded-circle border ' +
            config.class;

        statusIconBox.style.width = '100px';
        statusIconBox.style.height = '100px';

        statusIconBox.innerHTML =
            `<i class="fa-solid ${config.icon} fs-1"></i>`;
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    // ===============================
    // 1. CEK STATUS WAJAH
    // ===============================

    async function cekStatusWajah() {

        setLoadingStatus(true);

        try {

            const response = await fetch('/guru/wajah/status', {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Gagal mengambil status registrasi.');
            }

            const res = await response.json();

            setLoadingStatus(false);

            if (res.data && res.data.terdaftar) {

                setStatusIcon('success');

                statusTitle.innerText = 'Wajah Terdaftar';

                const tanggal = res.data.terdaftar_pada
                    ? new Date(res.data.terdaftar_pada).toLocaleDateString('id-ID')
                    : '-';

                statusDesc.innerHTML = `
                    Data biometrik Anda berhasil disimpan sejak
                    <strong class="text-primary">
                        ${escapeHtml(tanggal)}
                    </strong>.
                    Anda sekarang dapat menggunakan fitur presensi
                    dengan pemindaian wajah.
                `;

                actionArea.innerHTML = `
                    <button type="button"
                            id="btn-hapus"
                            class="btn btn-outline-danger">
                        <i class="fa-solid fa-trash-can me-2"></i>
                        Hapus Registrasi Wajah
                    </button>
                `;

                document.getElementById('btn-hapus')
                    .addEventListener('click', hapusWajah);

            } else {

                setStatusIcon('warning');

                statusTitle.innerText = 'Belum Ada Data Wajah';

                statusDesc.innerText =
                    'Anda belum memiliki template wajah terdaftar. Silakan lakukan registrasi biometrik untuk mengaktifkan fitur presensi wajah.';

                actionArea.innerHTML = `
                    <button type="button"
                            id="btn-buka-kamera"
                            class="btn btn-primary">
                        <i class="fa-solid fa-camera me-2"></i>
                        Daftarkan Wajah Sekarang
                    </button>
                `;

                document.getElementById('btn-buka-kamera')
                    .addEventListener('click', bukaModalKamera);
            }

        } catch (error) {

            console.error(error);

            setLoadingStatus(false);
            setStatusIcon('error');

            statusTitle.innerText = 'Gagal Memuat Status';

            statusDesc.innerText =
                'Tidak dapat terhubung ke server. Silakan periksa koneksi internet dan coba kembali.';

            actionArea.innerHTML = `
                <button type="button"
                        id="btn-retry"
                        class="btn btn-primary">
                    <i class="fa-solid fa-rotate me-2"></i>
                    Coba Lagi
                </button>
            `;

            document.getElementById('btn-retry')
                .addEventListener('click', cekStatusWajah);
        }
    }

    // ===============================
    // 2. BUKA KAMERA
    // ===============================

    async function bukaModalKamera() {

        cameraModal.show();

        btnScan.disabled = true;
        btnScan.innerHTML =
            '<span class="spinner-border spinner-border-sm me-2"></span> Menyiapkan...';

        cameraLoading.classList.remove('d-none');
        cameraLoading.classList.add('d-flex');

        tutupStreamSaja();

        const currentRequest = ++requestCamera;

        try {

            if (!navigator.mediaDevices?.getUserMedia) {
                throw new Error(
                    'Browser tidak mendukung akses kamera. Gunakan HTTPS atau localhost.'
                );
            }

            loadingText.innerText = 'Mengakses kamera depan...';

            const constraints = {
                video: {
                    facingMode: 'user',
                    width: { ideal: 640 },
                    height: { ideal: 480 }
                },
                audio: false
            };

            try {

                streamKamera =
                    await navigator.mediaDevices.getUserMedia(constraints);

            } catch (camError) {

                console.warn('Mencoba kamera alternatif:', camError);

                streamKamera =
                    await navigator.mediaDevices.getUserMedia({
                        video: true,
                        audio: false
                    });
            }

            if (currentRequest !== requestCamera) {
                streamKamera?.getTracks().forEach(track => track.stop());
                return;
            }

            video.srcObject = streamKamera;

            // Mirror kamera depan
            video.style.transform = 'scaleX(-1)';

            loadingText.innerText =
                'Mengunduh komponen kecerdasan biometrik...';

            if (!modelTerbuka) {

                if (typeof faceapi === 'undefined') {
                    throw new Error(
                        'Library face-api tidak ditemukan. Periksa script face-api.min.js.'
                    );
                }

                const MODEL_FOLDER_URL = '/models';

                try {

                    await faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_FOLDER_URL);
                    await faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_FOLDER_URL);
                    await faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_FOLDER_URL);

                    modelTerbuka = true;

                } catch (error) {

                    console.error(error);

                    throw new Error(
                        'Gagal memuat model AI. Pastikan seluruh file model tersedia di public/models.'
                    );
                }
            }

            loadingText.innerText = 'Menyelaraskan kamera...';

            await new Promise((resolve, reject) => {

                if (video.readyState >= 2) {
                    resolve();
                    return;
                }

                video.onloadedmetadata = resolve;

                video.onerror = () =>
                    reject(new Error('Gagal membaca video kamera.'));

                setTimeout(() => {
                    if (video.readyState >= 2) {
                        resolve();
                    } else {
                        reject(new Error('Kamera tidak merespons.'));
                    }
                }, 10000);
            });

            if (currentRequest !== requestCamera) return;

            await video.play();

            cameraLoading.classList.add('d-none');
            cameraLoading.classList.remove('d-flex');

            btnScan.disabled = false;

            btnScan.innerHTML =
                '<i class="fa-solid fa-face-viewfinder me-1"></i> Ambil Data Wajah';

        } catch (error) {

            console.error('Camera error:', error);

            alert('Terjadi kesalahan teknis:\n' + error.message);

            tutupModalKamera();
        }
    }

    // ===============================
    // 3. TUTUP KAMERA
    // ===============================

    function tutupStreamSaja() {

        if (streamKamera) {
            streamKamera.getTracks().forEach(track => track.stop());
            streamKamera = null;
        }

        video.pause();
        video.srcObject = null;
        video.onloadedmetadata = null;
    }

    function tutupModalKamera() {

        requestCamera++;

        cameraModal.hide();

        tutupStreamSaja();

        btnScan.disabled = true;

        btnScan.innerHTML =
            '<i class="fa-solid fa-face-viewfinder me-1"></i> Ambil Data Wajah';

        cameraLoading.classList.remove('d-none');
        cameraLoading.classList.add('d-flex');
    }

    cameraModalElement.addEventListener('hidden.bs.modal', function () {

        requestCamera++;

        tutupStreamSaja();

    });

    // ===============================
    // 4. EKSTRAKSI WAJAH
    // ===============================

    btnScan.addEventListener('click', async function () {

        if (!modelTerbuka || !streamKamera) return;

        btnScan.disabled = true;

        btnScan.innerHTML = `
            <span class="spinner-border spinner-border-sm me-2"></span>
            Mengekstrak wajah...
        `;

        try {

            const deteksi = await faceapi
                .detectSingleFace(
                    video,
                    new faceapi.TinyFaceDetectorOptions()
                )
                .withFaceLandmarks()
                .withFaceDescriptor();

            if (!deteksi) {

                alert(
                    'Wajah tidak terdeteksi!\n\nPastikan wajah berada di tengah kamera dan pencahayaan cukup.'
                );

                btnScan.disabled = false;

                btnScan.innerHTML =
                    '<i class="fa-solid fa-face-viewfinder me-1"></i> Ambil Data Wajah';

                return;
            }

            const descriptorArray = Array.from(deteksi.descriptor);

            await simpanWajah(descriptorArray);

        } catch (error) {

            console.error(error);

            alert('Terjadi kesalahan saat memproses struktur wajah.');

            btnScan.disabled = false;

            btnScan.innerHTML =
                '<i class="fa-solid fa-face-viewfinder me-1"></i> Ambil Data Wajah';
        }
    });

    // ===============================
    // 5. SIMPAN DATA WAJAH
    // ===============================

    async function simpanWajah(descriptor) {

        try {

            const response = await fetch('/guru/wajah', {

                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },

                body: JSON.stringify({
                    descriptor: descriptor,
                    version: 'face-api-v0.22'
                })

            });

            const hasil = await response.json();

            if (response.ok) {

                alert(
                    hasil.message ||
                    'Data biometrik wajah berhasil disimpan!'
                );

                tutupModalKamera();

                cekStatusWajah();

            } else {

                throw new Error(
                    hasil.message || 'Kesalahan validasi data wajah.'
                );
            }

        } catch (error) {

            alert('Gagal menyimpan data: ' + error.message);

            btnScan.disabled = false;

            btnScan.innerHTML =
                '<i class="fa-solid fa-face-viewfinder me-1"></i> Ambil Data Wajah';
        }
    }

    // ===============================
    // 6. HAPUS DATA WAJAH
    // ===============================

    async function hapusWajah() {

        const konfirmasi = confirm(
            'Apakah Anda yakin ingin menghapus registrasi wajah?\n\nFitur presensi wajah tidak akan aktif sampai Anda melakukan registrasi ulang.'
        );

        if (!konfirmasi) return;

        const btnHapus = document.getElementById('btn-hapus');

        btnHapus.disabled = true;

        btnHapus.innerHTML = `
            <span class="spinner-border spinner-border-sm me-2"></span>
            Menghapus...
        `;

        try {

            const response = await fetch('/guru/wajah', {

                method: 'DELETE',

                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }

            });

            const hasil = await response.json();

            if (!response.ok) {
                throw new Error(
                    hasil.message || 'Gagal menghapus data wajah.'
                );
            }

            alert(
                hasil.message ||
                'Data wajah berhasil dihapus.'
            );

            cekStatusWajah();

        } catch (error) {

            alert(error.message);

            btnHapus.disabled = false;

            btnHapus.innerHTML =
                '<i class="fa-solid fa-trash-can me-2"></i> Hapus Registrasi Wajah';
        }
    }

    // ===============================
    // 7. EVENT LISTENER
    // ===============================

    document.getElementById('btn-close-modal')
        .addEventListener('click', tutupModalKamera);

    document.getElementById('btn-cancel')
        .addEventListener('click', tutupModalKamera);

    // ===============================
    // INITIALIZATION
    // ===============================

    cekStatusWajah();

});
</script>

@endsection