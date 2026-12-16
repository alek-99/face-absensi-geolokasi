(function () {
    'use strict';

    const cfg = window.ABSENSI_CONFIG;
    const FLASH_KEY = 'absensi_flash';
    const $ = (id) => document.getElementById(id);

    const els = {
        namaGuru: $('nama-guru'),
        tanggal: $('tanggal-hari-ini'),

        ringkasanLoading: $('ringkasan-loading'),
        ringkasanContent: $('ringkasan-content'),
        infoJadwal: $('info-jadwal'),
        infoJamMasuk: $('info-jam-masuk'),
        infoJamKeluar: $('info-jam-keluar'),
        statusBanner: $('status-banner'),
        aksiArea: $('aksi-area'),

        modal: $('camera-modal'),
        modalTitle: $('modal-title'),
        modalCameraView: $('modal-camera-view'),
        modalSuccessView: $('modal-success-view'),
        modalSuccessText: $('modal-success-text'),
        modalError: $('modal-error'),
        modalSubmit: $('btn-submit-absen'),

        video: $('video'),
        canvas: $('canvas-capture'),
        cameraStatus: $('camera-status'),
        gpsPill: $('gps-pill'),
        gpsText: $('gps-text'),

        toast: $('toast'),
        toastIcon: $('toast-icon'),
        toastMessage: $('toast-message'),

        jadwalStatTotal: $('jadwal-stat-total'),
        jadwalStatBadge: $('jadwal-stat-badge'),

        modalIzin: $('modal-izin'),
        btnBukaIzin: $('btn-buka-izin'),
        formIzin: $('form-izin'),
        izinTanggal: $('izin-tanggal'),
        izinKeterangan: $('izin-keterangan'),
        izinBukti: $('izin-bukti'),
        izinCounter: $('counter-keterangan'),
        izinError: $('izin-error'),
        btnKirimIzin: $('btn-kirim-izin'),
    };

    let cameraModal = null;
    let izinModal = null;

    let currentPosition = null;
    let geoWatchId = null;
    let modelsReady = false;
    let modelsPromise = null;
    let statusData = null;
    let wajahTerdaftar = null;
    let aksiAktif = null; // 'masuk' | 'pulang' | null
    let mediaStream = null;
    let busy = false;

    const DETECTOR_OPTIONS = () => new faceapi.TinyFaceDetectorOptions({
        inputSize: 416,
        scoreThreshold: 0.35,
    });

    // ================= Utilitas =================
    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str == null ? '' : String(str);
        return div.innerHTML;
    }

    function formatJam(value) {
        if (!value) return '—';
        const match = String(value).match(/(\d{2}):(\d{2})/);
        return match ? `${match[1]}:${match[2]}` : value;
    }

    function hitungMenitJadwal(jamMasuk, jamPulang) {
        const parse = (v) => {
            if (!v) return null;
            const m = String(v).match(/(\d{2}):(\d{2})/);
            return m ? parseInt(m[1], 10) * 60 + parseInt(m[2], 10) : null;
        };
        const a = parse(jamMasuk);
        const b = parse(jamPulang);
        if (a === null || b === null || b < a) return 0;
        return b - a;
    }

    function formatDurasi(menit) {
        if (!menit || menit <= 0) return '—';
        const h = Math.floor(menit / 60);
        const m = menit % 60;
        if (h && m) return `${h} jam ${m} mnt`;
        if (h) return `${h} jam`;
        return `${m} mnt`;
    }

    function isWindowOpen(hhmmss) {
        if (!hhmmss) return true;
        const now = new Date();
        const [h, m, s] = String(hhmmss).split(':').map(Number);
        const target = new Date(now.getFullYear(), now.getMonth(), now.getDate(), h || 0, m || 0, s || 0);
        return now >= target;
    }

    function renderTanggal() {
        els.tanggal.textContent = new Date().toLocaleDateString('id-ID', {
            weekday: 'long', day: 'numeric', month: 'long', year: 'numeric',
        });
    }

    // ================= Toast (Bootstrap Toast API) =================
    function showToast(type, message) {
        const map = {
            success: { bg: 'text-bg-success', icon: 'fa-circle-check' },
            error: { bg: 'text-bg-danger', icon: 'fa-circle-exclamation' },
            info: { bg: 'text-bg-primary', icon: 'fa-circle-info' },
        };
        const s = map[type] || map.info;
        els.toast.className = `toast align-items-center border-0 ${s.bg}`;
        els.toastIcon.className = `fa-solid ${s.icon}`;
        els.toastMessage.textContent = message;
        bootstrap.Toast.getOrCreateInstance(els.toast, { delay: 4000 }).show();
    }

    function queueFlash(type, message) {
        try { sessionStorage.setItem(FLASH_KEY, JSON.stringify({ type, message })); } catch (e) { /* abaikan */ }
    }

    function showPendingFlash() {
        try {
            const raw = sessionStorage.getItem(FLASH_KEY);
            if (!raw) return;
            sessionStorage.removeItem(FLASH_KEY);
            const flash = JSON.parse(raw);
            showToast(flash.type, flash.message);
        } catch (e) { /* abaikan */ }
    }

    // ================= Face API models =================
    function loadFaceApiModels() {
        if (modelsReady) return Promise.resolve();
        if (modelsPromise) return modelsPromise;

        const base = cfg.modelsUrl;
        modelsPromise = Promise.all([
            faceapi.nets.tinyFaceDetector.loadFromUri(base),
            faceapi.nets.faceLandmark68Net.loadFromUri(base),
            faceapi.nets.faceRecognitionNet.loadFromUri(base),
        ]).then(() => {
            modelsReady = true;
        }).catch((err) => {
            modelsPromise = null;
            console.error('Gagal memuat model face-api:', err);
            throw err;
        });

        return modelsPromise;
    }

    // ================= Status wajah =================
    async function fetchWajahStatus() {
        try {
            const res = await fetch(cfg.wajahStatusUrl, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
            });
            if (!res.ok) throw new Error('wajah status request failed');
            const json = await res.json();
            wajahTerdaftar = !!(json.data && json.data.terdaftar);
        } catch (err) {
            console.error(err);
            // Gagal cek -> jangan blokir; backend tetap memvalidasi saat submit
            wajahTerdaftar = true;
        }
    }

    // ================= Helper render banner & aksi =================
    function setBanner(variant, icon, title, textHtml) {
        els.statusBanner.className = `alert alert-${variant} d-flex align-items-start gap-3 mb-3`;
        els.statusBanner.innerHTML = `
            <i class="fa-solid ${icon} fs-4 mt-1"></i>
            <div>
                <div class="fw-semibold">${title}</div>
                <div class="small mt-1">${textHtml}</div>
            </div>`;
    }

    function setAksiDisabled(icon, text) {
        els.aksiArea.innerHTML = `
            <button type="button" disabled class="btn btn-outline-secondary w-100 py-3 fw-semibold">
                <i class="fa-solid ${icon} me-2"></i>${text}
            </button>`;
    }

    function setAksiInfo(variant, icon, text) {
        els.aksiArea.innerHTML = `
            <div class="alert alert-${variant} text-center fw-semibold mb-0">
                <i class="fa-solid ${icon} me-2"></i>${text}
            </div>`;
    }

    function setAksiButton(label, aksi) {
        els.aksiArea.innerHTML = `
            <button type="button" id="btn-buka-modal" class="btn btn-success w-100 py-3 fw-semibold shadow-sm">
                <i class="fa-solid fa-camera me-2"></i>${label}
            </button>`;
        $('btn-buka-modal').addEventListener('click', () => openModal(aksi));
    }

    function renderWajahBelumTerdaftar() {
        aksiAktif = null;
        setBanner('warning', 'fa-id-badge', 'Wajah belum terdaftar',
            'Data wajah Anda belum ada di sistem, sehingga absen tidak bisa dilakukan.');
        els.aksiArea.innerHTML = `
            <a href="${escapeHtml(cfg.wajahHalamanUrl)}" class="btn btn-warning w-100 py-3 fw-semibold">
                <i class="fa-solid fa-id-badge me-2"></i>Daftarkan wajah sekarang
            </a>`;
    }

    // ================= Status & ringkasan =================
    async function refreshStatus() {
        try {
            const res = await fetch(cfg.statusUrl, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
            });
            const json = await res.json();
            if (!res.ok) throw new Error(json.message || 'status request failed');
            statusData = json.data;
            renderStatus(statusData);
        } catch (err) {
            console.error(err);
            const body = els.ringkasanLoading.querySelector('.card-body');
            body.className = 'card-body text-center';
            body.innerHTML = `
                <i class="fa-solid fa-triangle-exclamation text-danger fs-3 mb-2 d-block"></i>
                <p class="small text-danger mb-2">Gagal memuat status absensi.</p>
                <button type="button" id="btn-retry-status" class="btn btn-sm btn-outline-danger">
                    <i class="fa-solid fa-rotate-right me-1"></i>Coba lagi
                </button>`;
            $('btn-retry-status').addEventListener('click', () => {
                body.className = 'card-body text-center';
                body.innerHTML = `<i class="fa-solid fa-circle-notch fa-spin fs-3 mb-2 d-block"></i>
                                  <span class="small fw-medium">Memuat status absensi…</span>`;
                refreshStatus();
            });
        }
    }

    function renderStatus(data) {
        els.namaGuru.textContent = data.guru?.nama || 'Guru';
        els.infoJamMasuk.textContent = formatJam(data.sekolah?.jam_masuk);
        els.infoJamKeluar.textContent = formatJam(data.sekolah?.jam_keluar);

        renderStatistikJadwal(data.jadwal);
        renderStatusBannerDanAksi(data);

        els.ringkasanLoading.classList.add('d-none');
        els.ringkasanContent.classList.remove('d-none');
    }

    // ================= Statistik jadwal hari ini =================
    function renderStatistikJadwal(jadwal) {
        const list = Array.isArray(jadwal) ? jadwal : [];
        const totalSesi = list.length;
        const totalMenit = list.reduce((sum, j) => sum + hitungMenitJadwal(j.jam_masuk, j.jam_pulang), 0);
        const totalKelas = new Set(list.map((j) => j.nama_kelas).filter(Boolean)).size;

        els.jadwalStatBadge.textContent = totalSesi > 0 ? `${totalSesi} sesi` : 'Libur mengajar';
        els.jadwalStatBadge.className = totalSesi > 0 ? 'badge text-bg-success' : 'badge text-bg-secondary';

        if (totalSesi > 0) {
            els.jadwalStatTotal.innerHTML = `
                <div class="row g-0 text-center border rounded-3 bg-body-tertiary mb-3">
                    <div class="col py-3 border-end">
                        <div class="fs-4 fw-bold">${totalSesi}</div>
                        <div class="small text-secondary text-uppercase fw-semibold">Sesi</div>
                    </div>
                    <div class="col py-3 border-end">
                        <div class="fs-4 fw-bold">${totalKelas}</div>
                        <div class="small text-secondary text-uppercase fw-semibold">Kelas</div>
                    </div>
                    <div class="col py-3">
                        <div class="fs-4 fw-bold">${formatDurasi(totalMenit)}</div>
                        <div class="small text-secondary text-uppercase fw-semibold">Durasi</div>
                    </div>
                </div>`;
        } else {
            els.jadwalStatTotal.innerHTML = '';
        }

        if (totalSesi > 0) {
            let html = '<ul class="list-group list-group-flush">';
            list.forEach((j) => {
                const mapel = escapeHtml(j.nama_mapel || '-');
                const kelas = escapeHtml(j.nama_kelas || '-');
                const ruangan = j.ruangan ? ` &middot; ${escapeHtml(j.ruangan)}` : '';
                html += `
                    <li class="list-group-item px-0 d-flex justify-content-between align-items-center gap-2">
                        <span class="small fw-semibold">
                            <i class="fa-solid fa-book-open text-success me-2"></i>${mapel}
                            <span class="text-secondary fw-normal">(${kelas}${ruangan})</span>
                        </span>
                        <span class="badge text-bg-light border">
                            ${formatJam(j.jam_masuk)} – ${formatJam(j.jam_pulang)}
                        </span>
                    </li>`;
            });
            html += '</ul>';
            els.infoJadwal.innerHTML = html;
        } else {
            els.infoJadwal.innerHTML = '<p class="small text-secondary fst-italic mb-0">Tidak ada jadwal mengajar hari ini.</p>';
        }
    }

    // ================= Banner & aksi =================
 
// ================= Banner & aksi =================
function renderStatusBannerDanAksi(data) {

    // 1. Tidak ada jadwal
    if (!data.ada_jadwal_mengajar) {
        aksiAktif = null;

        setBanner(
            'secondary',
            'fa-calendar-xmark',
            'Tidak ada jadwal mengajar',
            `Anda tidak memiliki jadwal mengajar pada <strong>${escapeHtml(data.hari || 'hari ini')}</strong>, sehingga tidak perlu absen.`
        );

        els.aksiArea.innerHTML = '';
        return;
    }

    // 2. Periksa apakah pengajuan sebelumnya ditolak
    const pengajuanDitolak =
        data.pengajuan_ditolak === true ||
        (
            data.sudah_ajukan_izin &&
            data.status_pengajuan === 'ditolak'
        );

    // 3. Pengajuan masih pending atau sudah disetujui
    if (data.sudah_ajukan_izin && !pengajuanDitolak) {

        aksiAktif = null;

        const label = {
            izin: 'Izin',
            sakit: 'Sakit',
            cuti: 'Cuti',
            tugas_luar: 'Tugas luar'
        }[data.absensi?.status] || 'Ketidakhadiran';

        const p = data.status_pengajuan;

        const badge = p === 'disetujui'
            ? {
                v: 'success',
                icon: 'fa-circle-check',
                text: 'Disetujui'
            }
            : {
                v: 'warning',
                icon: 'fa-hourglass-half',
                text: 'Menunggu persetujuan'
            };

        setBanner(
            badge.v,
            badge.icon,
            `${label} — ${badge.text}`,
            p === 'disetujui'
                ? 'Pengajuan Anda telah disetujui admin. Anda tidak perlu melakukan absensi Face ID.'
                : 'Pengajuan Anda sedang menunggu persetujuan admin. Absensi Face ID sementara dinonaktifkan.'
        );

        setAksiInfo(
            'light border',
            'fa-lock',
            p === 'disetujui'
                ? 'Izin disetujui. Absensi tidak diperlukan.'
                : 'Menunggu persetujuan admin.'
        );

        return;
    }

    // 4. Pengajuan ditolak
    // Tidak menghentikan proses rendering karena guru harus bisa absen kembali.

    // 5. Sudah lengkap
    if (data.sudah_absen_masuk && data.sudah_absen_pulang) {

        aksiAktif = null;

        setBanner(
            'success',
            'fa-circle-check',
            'Absensi hari ini sudah lengkap',
            `Masuk pukul <strong>${formatJam(data.absensi?.jam_masuk)}</strong> &middot; Pulang pukul <strong>${formatJam(data.absensi?.jam_pulang)}</strong>. Sampai jumpa besok!`
        );

        setAksiInfo(
            'success',
            'fa-circle-check',
            'Anda sudah absen hari ini'
        );

        return;
    }

    // 6. Belum absen masuk
    if (!data.sudah_absen_masuk) {

        if (!wajahTerdaftar) {
            renderWajahBelumTerdaftar();
            return;
        }

        const bukaMasuk = data.time_windows?.buka_absen_masuk;

        if (!isWindowOpen(bukaMasuk)) {

            aksiAktif = null;

            if (pengajuanDitolak) {
                setBanner(
                    'danger',
                    'fa-circle-xmark',
                    'Pengajuan izin ditolak',
                    'Pengajuan Anda ditolak oleh admin. Anda dapat melakukan absensi Face ID setelah jam absensi dibuka.'
                );
            } else {
                setBanner(
                    'warning',
                    'fa-hourglass-half',
                    'Absen masuk belum dibuka',
                    `Absen masuk akan dibuka pukul <strong>${formatJam(bukaMasuk)}</strong>.`
                );
            }

            setAksiDisabled(
                'fa-lock',
                'Menunggu jam absen masuk'
            );

            return;
        }

        aksiAktif = 'masuk';

        if (pengajuanDitolak) {
            setBanner(
                'danger',
                'fa-circle-xmark',
                'Pengajuan izin ditolak',
                'Pengajuan Anda ditolak oleh admin. Silakan lakukan absensi Face ID atau ajukan izin kembali.'
            );
        } else {
            setBanner(
                'success',
                'fa-right-to-bracket',
                'Anda belum absen masuk',
                'Tekan tombol di bawah untuk membuka kamera dan merekam absen masuk.'
            );
        }

        // TOMBOL FACE ID MUNCUL KEMBALI
        setAksiButton('Absen masuk', 'masuk');

        return;
    }

    // 7. Sudah absen masuk, belum pulang
    if (!wajahTerdaftar) {
        renderWajahBelumTerdaftar();
        return;
    }

    const bukaPulang = data.time_windows?.buka_absen_pulang;

    const jamMasuk = formatJam(data.absensi?.jam_masuk);

    const terlambat = data.absensi?.status === 'terlambat';

    const statusMasuk = terlambat
        ? 'Terlambat'
        : 'Hadir';

    if (!isWindowOpen(bukaPulang)) {

        aksiAktif = null;

        setBanner(
            terlambat ? 'warning' : 'success',
            'fa-circle-check',
            `Absen masuk tercatat (${statusMasuk})`,
            `Pukul <strong>${jamMasuk}</strong>. Absen pulang dibuka pukul <strong>${formatJam(bukaPulang)}</strong>.`
        );

        setAksiDisabled(
            'fa-lock',
            'Menunggu jam absen pulang'
        );

        return;
    }

    aksiAktif = 'pulang';

    setBanner(
        'success',
        'fa-right-from-bracket',
        'Anda belum absen pulang',
        `Absen masuk tercatat pukul <strong>${jamMasuk}</strong> (${statusMasuk}). Tekan tombol di bawah untuk absen pulang.`
    );

    setAksiButton('Absen pulang', 'pulang');
}


    // ================= Tombol kirim: state controller =================
    const SubmitButtonController = {
        el: els.modalSubmit,
        states: {
            idle: { label: 'Kirim absen', icon: 'fa-paper-plane', disabled: false, cls: 'btn-success' },
            detecting: { label: 'Mendeteksi wajah…', icon: 'fa-circle-notch fa-spin', disabled: true, cls: 'btn-success' },
            submitting: { label: 'Mengirim ke server…', icon: 'fa-circle-notch fa-spin', disabled: true, cls: 'btn-success' },
            error: { label: 'Coba kirim lagi', icon: 'fa-rotate-right', disabled: false, cls: 'btn-danger' },
            success: { label: 'Berhasil dikirim', icon: 'fa-check', disabled: true, cls: 'btn-success' },
        },
        setState(name, labelOverride) {
            const s = this.states[name];
            if (!s || !this.el) return;
            this.el.disabled = s.disabled;
            this.el.className = `btn w-100 py-3 fw-bold shadow-sm ${s.cls}`;
            this.el.innerHTML = `<i class="fa-solid ${s.icon} me-2"></i>${labelOverride || s.label}`;
        },
    };

    // ================= Modal kamera =================
    function openModal(aksi) {
        aksiAktif = aksi;
        els.modalTitle.innerHTML = `<i class="fa-solid fa-camera me-2"></i>${aksi === 'masuk' ? 'Absen masuk' : 'Absen pulang'}`;
        resetModalView();
        cameraModal.show(); // kamera & GPS dimulai di event shown.bs.modal
    }

    function resetModalView() {
        els.modalCameraView.classList.remove('d-none');
        els.modalSuccessView.classList.add('d-none');
        els.modalError.classList.add('d-none');
        els.modalError.textContent = '';
        busy = false;
        SubmitButtonController.setState('idle');
    }

    function showModalError(message) {
        els.modalError.textContent = message;
        els.modalError.classList.remove('d-none');
    }

    function updateCameraStatus(text, spinning) {
        const icon = spinning
            ? '<i class="fa-solid fa-circle-notch fa-spin text-success me-1"></i>'
            : '<i class="fa-solid fa-face-smile text-success me-1"></i>';
        els.cameraStatus.innerHTML = `<span class="badge text-bg-dark rounded-pill">${icon}${escapeHtml(text)}</span>`;
    }

    async function startCamera() {
        updateCameraStatus('Menyiapkan kamera…', true);
        try {
            mediaStream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 640 } },
                audio: false,
            });
            els.video.srcObject = mediaStream;
            updateCameraStatus('Kamera aktif. Posisikan wajah lalu tekan "Kirim absen".', false);
        } catch (err) {
            console.error(err);
            updateCameraStatus('Kamera tidak dapat diakses.', false);
            showModalError('Akses kamera ditolak atau tidak tersedia. Izinkan akses kamera lalu coba lagi.');
        }
    }

    function stopCamera() {
        if (mediaStream) {
            mediaStream.getTracks().forEach((t) => t.stop());
            mediaStream = null;
        }
        els.video.srcObject = null;
    }

    function setGpsState(state, text) {
        const variant = state === 'ok' ? 'success' : state === 'bad' ? 'danger' : 'warning';
        els.gpsPill.className = `badge text-bg-${variant} p-2 rounded-pill`;
        els.gpsText.textContent = text;
    }

    function startGeolocation() {
        if (!('geolocation' in navigator)) {
            setGpsState('bad', 'Perangkat tidak mendukung lokasi.');
            return;
        }
        setGpsState(null, 'Mencari lokasi…');
        geoWatchId = navigator.geolocation.watchPosition(
            (pos) => { currentPosition = pos.coords; setGpsState('ok', 'Lokasi ditemukan.'); },
            () => { currentPosition = null; setGpsState('bad', 'Izinkan akses lokasi untuk absen.'); },
            { enableHighAccuracy: true, maximumAge: 5000, timeout: 15000 }
        );
    }

    function stopGeolocation() {
        if (geoWatchId !== null && 'geolocation' in navigator) navigator.geolocation.clearWatch(geoWatchId);
        geoWatchId = null;
        currentPosition = null;
    }

    // ================= Klik tombol -> deteksi wajah -> kirim =================
    function onSubmitButtonClick(event) {
        event.preventDefault();
        if (busy) return;
        handleSubmit();
    }

    async function handleSubmit() {
        busy = true;
        els.modalError.classList.add('d-none');

        try {
            if (!modelsReady) {
                SubmitButtonController.setState('detecting', 'Memuat model…');
                updateCameraStatus('Memuat model pengenalan wajah…', true);
                try { await loadFaceApiModels(); } catch (e) { /* ditangani di bawah */ }
                if (!modelsReady) {
                    showModalError('Model pengenalan wajah belum siap. Coba lagi sebentar.');
                    SubmitButtonController.setState('error');
                    return;
                }
            }

            if (!mediaStream || els.video.readyState < 2) {
                showModalError('Kamera belum siap. Tunggu sampai video aktif lalu coba lagi.');
                SubmitButtonController.setState('error');
                return;
            }

            SubmitButtonController.setState('detecting');
            updateCameraStatus('Mendeteksi wajah…', true);

            const detection = await faceapi
                .detectSingleFace(els.video, DETECTOR_OPTIONS())
                .withFaceLandmarks()
                .withFaceDescriptor();

            if (!detection) {
                showModalError('Wajah tidak terdeteksi. Pastikan wajah berada di tengah bingkai dan pencahayaan cukup, lalu tekan tombol lagi.');
                SubmitButtonController.setState('error');
                updateCameraStatus('Kamera aktif, menunggu tindakan Anda…', false);
                return;
            }

            updateCameraStatus(`Wajah terdeteksi (keyakinan ${(detection.detection.score * 100).toFixed(0)}%)…`, true);

            if (!currentPosition) {
                showModalError('Lokasi GPS belum ditemukan. Tunggu sebentar lalu tekan tombol lagi.');
                SubmitButtonController.setState('error');
                return;
            }

            SubmitButtonController.setState('submitting');
            updateCameraStatus('Mengirim absen ke server…', true);

            const foto = captureSnapshot();
            const url = aksiAktif === 'masuk' ? cfg.masukUrl : cfg.pulangUrl;

            const res = await fetch(url, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': cfg.csrfToken,
                },
                body: JSON.stringify({
                    latitude: currentPosition.latitude,
                    longitude: currentPosition.longitude,
                    descriptor: Array.from(detection.descriptor),
                    foto,
                }),
            });

            const json = await res.json();

            if (!res.ok) {
                showModalError(json.message || 'Terjadi kesalahan saat memproses absensi.');
                SubmitButtonController.setState('error');
                updateCameraStatus('Kamera aktif, menunggu tindakan Anda…', false);
                return;
            }

            const status = json.data && json.data.status;
            const label = aksiAktif === 'masuk'
                ? (status === 'terlambat' ? 'Absen masuk tercatat (Terlambat)' : 'Absen masuk tercatat (Hadir)')
                : 'Absen pulang tercatat';

            SubmitButtonController.setState('success');
            showSuccessAndReload(label, json.message);
        } catch (err) {
            console.error(err);
            showModalError('Terjadi kesalahan tak terduga. Coba lagi.');
            SubmitButtonController.setState('error');
            updateCameraStatus('Kamera aktif, menunggu tindakan Anda…', false);
        } finally {
            busy = false;
        }
    }

    function captureSnapshot() {
        const video = els.video;
        const canvas = els.canvas;
        canvas.width = video.videoWidth || 320;
        canvas.height = video.videoHeight || 320;
        canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
        return canvas.toDataURL('image/jpeg', 0.85);
    }

    function showSuccessAndReload(title, message) {
        els.modalCameraView.classList.add('d-none');
        els.modalSuccessView.classList.remove('d-none');
        els.modalSuccessText.textContent = title;

        stopCamera();
        stopGeolocation();
        queueFlash('success', message || title);

        setTimeout(() => window.location.reload(), 1400);
    }

    // ================= Modal & form pengajuan izin =================
    const IZIN_BTN_DEFAULT = '<i class="fa-solid fa-paper-plane me-2"></i> Kirim Pengajuan';

    function showIzinError(messages) {
        const list = Array.isArray(messages) ? messages : [messages];
        els.izinError.innerHTML = list.length === 1
            ? escapeHtml(list[0])
            : `<ul class="mb-0 ps-3">${list.map((m) => `<li>${escapeHtml(m)}</li>`).join('')}</ul>`;
        els.izinError.classList.remove('d-none');
    }

    function clearIzinError() {
        els.izinError.classList.add('d-none');
        els.izinError.innerHTML = '';
    }

    function resetIzinButton() {
        els.btnKirimIzin.disabled = false;
        els.btnKirimIzin.className = 'btn btn-warning fw-bold px-4';
        els.btnKirimIzin.innerHTML = IZIN_BTN_DEFAULT;
    }

    function resetIzinForm() {
        els.formIzin.reset();
        els.izinCounter.textContent = '0';
        clearIzinError();
        resetIzinButton();
    }

    function validateIzin() {
        const errors = [];
        if (!els.izinTanggal.value) errors.push('Tanggal wajib diisi.');
        else if (els.izinTanggal.min && els.izinTanggal.value < els.izinTanggal.min) errors.push('Tanggal terlalu lampau (maksimal 7 hari ke belakang).');
        else if (els.izinTanggal.max && els.izinTanggal.value > els.izinTanggal.max) errors.push('Tanggal terlalu jauh (maksimal 30 hari ke depan).');

        if (!els.izinKeterangan.value.trim()) errors.push('Keterangan wajib diisi.');

        const file = els.izinBukti.files[0];
        if (file) {
            if (file.size > 2 * 1024 * 1024) errors.push('Ukuran lampiran maksimal 2MB.');
            if (!/\.(jpe?g|png|pdf)$/i.test(file.name)) errors.push('Format lampiran harus JPG, PNG, atau PDF.');
        }
        return errors;
    }

    function bindIzinForm() {
        els.izinKeterangan.addEventListener('input', () => {
            els.izinCounter.textContent = els.izinKeterangan.value.length;
        });

        els.btnBukaIzin.addEventListener('click', () => {
            resetIzinForm();
            izinModal.show();
        });

        // Bersihkan form setiap modal selesai ditutup
        els.modalIzin.addEventListener('hidden.bs.modal', resetIzinForm);

        els.formIzin.addEventListener('submit', async (e) => {
            e.preventDefault();
            clearIzinError();

            const errors = validateIzin();
            if (errors.length) { showIzinError(errors); return; }

            els.btnKirimIzin.disabled = true;
            els.btnKirimIzin.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin me-2"></i> Mengirim…';

            try {
                const res = await fetch(cfg.ajukanIzinUrl, {
                    method: 'POST',
                    headers: { Accept: 'application/json', 'X-CSRF-TOKEN': cfg.csrfToken },
                    body: new FormData(els.formIzin),
                    credentials: 'same-origin',
                });

                let result = {};
                try { result = await res.json(); } catch (_) { /* respons bukan JSON */ }

                if (!res.ok) {
                    if (res.status === 422 && result.errors) {
                        showIzinError(Object.values(result.errors).flat());
                    } else {
                        showIzinError(result.message || 'Gagal mengirim pengajuan.');
                    }
                    resetIzinButton();
                    return;
                }

                els.btnKirimIzin.className = 'btn btn-success fw-bold px-4';
                els.btnKirimIzin.innerHTML = '<i class="fa-solid fa-check me-2"></i> Berhasil dikirim';
                queueFlash('success', result.message || 'Pengajuan berhasil dikirim.');

                setTimeout(() => window.location.reload(), 900);
            } catch (err) {
                console.error('Izin error:', err);
                showIzinError('Terjadi kesalahan jaringan. Coba lagi.');
                resetIzinButton();
            }
        });
    }

    // ================= Init =================
    async function init() {
        cameraModal = new bootstrap.Modal(els.modal, { backdrop: 'static' });
        izinModal = new bootstrap.Modal(els.modalIzin, { backdrop: 'static' });

        // Kamera & GPS mengikuti siklus modal Bootstrap
        els.modal.addEventListener('shown.bs.modal', () => {
            startCamera();
            startGeolocation();
            loadFaceApiModels().catch(() => { /* ditangani saat submit */ });
        });
        els.modal.addEventListener('hide.bs.modal', (e) => { if (busy) e.preventDefault(); });
        els.modal.addEventListener('hidden.bs.modal', () => {
            stopCamera();
            stopGeolocation();
        });
        els.modalSubmit.addEventListener('click', onSubmitButtonClick);

        renderTanggal();
        showPendingFlash();
        loadFaceApiModels().catch(() => { /* retry saat dibutuhkan */ });
        bindIzinForm();

        await fetchWajahStatus();
        await refreshStatus();
    }

    // 'load' memastikan bootstrap.bundle & face-api dari layout sudah siap
    window.addEventListener('load', init);
})();