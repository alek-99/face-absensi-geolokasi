
@extends('layouts.guru')

@section('title', 'Absensi Siswa')
@section('page_title', 'ABSENSI SISWA')

@section('content')

<div class="container-fluid">

    {{-- HEADER HALAMAN --}}
    <div class="row mb-4 mt-3">

        <div class="col-12">

            <div class="card card-primary card-outline shadow-sm">

                <div class="card-body">

                    <div class="row align-items-center">

                        <div class="col-lg-8 col-md-7 mb-3 mb-md-0">

                            <div class="d-flex align-items-center">

                                <div class="me-3">
                                    <span class="bg-primary-subtle text-primary rounded p-3 d-inline-flex align-items-center justify-content-center">
                                        <i class="fa-solid fa-user-check fa-xl"></i>
                                    </span>
                                </div>

                                <div>
                                    <h3 class="fw-bold mb-1">
                                        Absensi Siswa
                                    </h3>

                                    <p class="text-muted mb-0">
                                        Pilih jadwal pelajaran untuk mengisi atau mengoreksi presensi kelas.
                                    </p>
                                </div>

                            </div>

                        </div>

                        {{-- FILTER TANGGAL --}}
                        <div class="col-lg-4 col-md-5">

                            <div class="mb-0">

                                <label for="tanggalInput" class="form-label fw-semibold">
                                    <i class="fa-regular fa-calendar-days text-primary me-1"></i>
                                    Pilih Tanggal Presensi
                                </label>

                                <input
                                    type="date"
                                    id="tanggalInput"
                                    value="{{ date('Y-m-d') }}"
                                    class="form-control"
                                >

                                <div class="form-text">
                                    Pilih tanggal untuk melihat jadwal mengajar.
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- ALERT ERROR --}}
    <div id="errorAlert"
         class="alert alert-danger alert-dismissible fade show d-none"
         role="alert">

        <div class="d-flex align-items-center">

            <i class="fa-solid fa-triangle-exclamation fa-xl me-3"></i>

            <div>
                <strong>Terjadi Kesalahan!</strong>

                <div id="errorMessage" class="small mt-1"></div>
            </div>

        </div>

        <button type="button"
                class="btn-close"
                onclick="hideError()"
                aria-label="Close">
        </button>

    </div>


    {{-- LOADING SKELETON --}}
    <div id="loadingState" class="row d-none">

        @for($i = 0; $i < 3; $i++)

            <div class="col-xl-4 col-lg-6 col-md-6 col-12 mb-4">

                <div class="card shadow-sm h-100">

                    <div class="card-body">

                        <div class="placeholder-glow mb-4">
                            <span class="placeholder col-5"></span>
                            <span class="placeholder col-4 float-end"></span>
                        </div>

                        <div class="placeholder-glow mb-3">
                            <span class="placeholder col-9 placeholder-lg"></span>
                        </div>

                        <div class="placeholder-glow mb-4">
                            <span class="placeholder col-6"></span>
                        </div>

                        <div class="placeholder-glow mb-3">
                            <span class="placeholder col-12"></span>
                            <span class="placeholder col-12"></span>
                        </div>

                        <div class="placeholder-glow mt-4">
                            <span class="placeholder col-12 placeholder-lg"></span>
                        </div>

                    </div>

                </div>

            </div>

        @endfor

    </div>


    {{-- INFORMASI JADWAL --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">

        <div>
            <h5 class="fw-bold mb-1">
                <i class="fa-solid fa-calendar-check text-primary me-2"></i>
                Jadwal Mengajar
            </h5>

            <p class="text-muted small mb-0">
                Daftar jadwal pelajaran berdasarkan tanggal yang dipilih.
            </p>
        </div>

        <div class="mt-2 mt-md-0">
            <span class="badge text-bg-light border text-secondary p-2">
                <i class="fa-solid fa-arrows-rotate me-1"></i>
                Data diperbarui otomatis
            </span>
        </div>

    </div>


    {{-- DAFTAR JADWAL --}}
    <div class="row" id="jadwalContainer"></div>

</div>


{{-- ================================================= --}}
{{-- JAVASCRIPT --}}
{{-- ================================================= --}}

<script>

document.addEventListener('DOMContentLoaded', function () {

    const tanggalInput = document.getElementById('tanggalInput');

    if (tanggalInput) {

        fetchJadwal(tanggalInput.value);

        tanggalInput.addEventListener('change', function (e) {
            fetchJadwal(e.target.value);
        });

    }

});


/* ==========================================
   ESCAPE HTML
========================================== */

function escapeHTML(str) {

    if (str === null || str === undefined) return '';

    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');

}


/* ==========================================
   ALERT ERROR
========================================== */

function showError(message) {

    const alertEl = document.getElementById('errorAlert');

    document.getElementById('errorMessage').textContent = message;

    alertEl.classList.remove('d-none');

}


function hideError() {

    document.getElementById('errorAlert').classList.add('d-none');

}


/* ==========================================
   FETCH JADWAL
========================================== */

async function fetchJadwal(tanggal) {

    const container = document.getElementById('jadwalContainer');

    const loading = document.getElementById('loadingState');

    hideError();

    container.innerHTML = '';

    loading.classList.remove('d-none');

    try {

        const csrfMeta = document.querySelector('meta[name="csrf-token"]');

        if (!csrfMeta) {
            throw new Error('Token keamanan tidak ditemukan. Periksa meta CSRF pada layout.');
        }

        const response = await fetch(
            `{{ route('guru.absen-siswa.api.jadwal-hari-ini') }}?tanggal=${encodeURIComponent(tanggal)}`,
            {
                method: 'GET',

                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfMeta.getAttribute('content')
                }
            }
        );

        const result = await response.json();

        if (!response.ok) {

            throw new Error(
                result.message || `Gagal mengambil data (${response.status})`
            );

        }

        renderJadwal(result.data || {});

    } catch (err) {

        showError(err.message);

        container.innerHTML = `

            <div class="col-12">

                <div class="card card-outline card-danger shadow-sm">

                    <div class="card-body text-center py-5">

                        <div class="mb-3">
                            <i class="fa-solid fa-circle-exclamation fa-3x text-danger"></i>
                        </div>

                        <h5 class="fw-bold">
                            Gagal Memuat Jadwal
                        </h5>

                        <p class="text-muted small mb-3">
                            ${escapeHTML(err.message)}
                        </p>

                        <button type="button"
                                class="btn btn-outline-primary btn-sm"
                                onclick="fetchJadwal(document.getElementById('tanggalInput').value)">

                            <i class="fa-solid fa-rotate-right me-1"></i>
                            Coba Lagi

                        </button>

                    </div>

                </div>

            </div>

        `;

    } finally {

        loading.classList.add('d-none');

    }

}


/* ==========================================
   RENDER JADWAL
========================================== */

function renderJadwal(data) {

    const container = document.getElementById('jadwalContainer');

    const listJadwal = Array.isArray(data.jadwal) ? data.jadwal : [];

    const watermarkUrl = "{{ asset('storage/images/logo.png') }}";


    // TIDAK ADA JADWAL
    if (listJadwal.length === 0) {

        container.innerHTML = `

            <div class="col-12">

                <div class="card shadow-sm">

                    <div class="card-body text-center py-5">

                        <div class="mb-3">
                            <i class="fa-regular fa-calendar-xmark fa-3x text-secondary"></i>
                        </div>

                        <h5 class="fw-bold text-secondary">
                            Tidak Ada Jadwal Mengajar
                        </h5>

                        <p class="text-muted mb-0">

                            Tidak ditemukan jadwal mengajar pada hari

                            <strong class="text-primary">
                                ${escapeHTML(data.hari)}
                            </strong>

                            (${escapeHTML(data.tanggal)}).

                        </p>

                    </div>

                </div>

            </div>

        `;

        return;

    }


    let html = '';


    // LOOP JADWAL
    listJadwal.forEach(function (j) {

        const totalSiswa = Math.max(0, Number(j.total_siswa) || 0);

        const sudahDiabsen = Math.max(0, Number(j.sudah_diabsen) || 0);

        const percent = totalSiswa > 0
            ? Math.min(100, Math.round((sudahDiabsen / totalSiswa) * 100))
            : 0;


        // STATUS PRESENSI
        const badgeStatus = j.selesai

            ? `
                <span class="badge text-bg-success">
                    <i class="fa-solid fa-circle-check me-1"></i>
                    Selesai
                </span>
            `

            : `
                <span class="badge text-bg-warning">
                    <i class="fa-solid fa-clock me-1"></i>
                    Belum Lengkap
                </span>
            `;


        // URL FORM ABSENSI
        const formUrl = `{{ route('guru.absen-siswa.form', ':id') }}`
            .replace(':id', encodeURIComponent(j.id))
            + `?tanggal=${encodeURIComponent(data.tanggal || '')}`;


        // TOMBOL AKSI
        const tombolAksi = j.selesai

            ? `
                <i class="fa-solid fa-pen-to-square me-2"></i>
                Edit Presensi
            `

            : `
                <i class="fa-solid fa-clipboard-check me-2"></i>
                Isi Presensi
            `;


        html += `

            <div class="col-xl-4 col-lg-6 col-md-6 col-12 mb-4">

                <div class="card card-primary card-outline shadow-sm h-100">

                    <div class="card-body d-flex flex-column">

                        {{-- HEADER KARTU --}}
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">

                            <span class="badge text-bg-light border text-secondary p-2">

                                <i class="fa-regular fa-clock text-primary me-1"></i>

                                ${escapeHTML(j.jam_masuk)}
                                -
                                ${escapeHTML(j.jam_pulang)}
                                WIB

                            </span>

                            ${badgeStatus}

                        </div>


                        {{-- NAMA MAPEL --}}
                        <div class="mb-3">

                            <div class="text-muted small mb-1">
                                Mata Pelajaran
                            </div>

                            <h5 class="fw-bold text-dark mb-0">
                                ${escapeHTML(j.nama_mapel)}
                            </h5>

                        </div>


                        {{-- INFORMASI KELAS --}}
                        <div class="mb-3">

                            <div class="text-muted small mb-2">
                                <i class="fa-solid fa-door-open text-primary me-1"></i>
                                Kelas
                            </div>

                            <span class="badge text-bg-info">
                                ${escapeHTML(j.nama_kelas)}
                            </span>

                        </div>


                        {{-- PROGRESS PRESENSI --}}
                        <div class="bg-body-secondary rounded p-3 mb-3">

                            <div class="d-flex justify-content-between align-items-center mb-2">

                                <span class="small fw-semibold text-secondary">

                                    <i class="fa-solid fa-users me-1"></i>

                                    Progres Presensi

                                </span>

                                <span class="small fw-bold text-dark">
                                    ${sudahDiabsen} / ${totalSiswa}
                                </span>

                            </div>


                            <div class="progress"
                                 role="progressbar"
                                 aria-label="Progres presensi siswa"
                                 aria-valuenow="${percent}"
                                 aria-valuemin="0"
                                 aria-valuemax="100">

                                <div
                                    class="progress-bar ${percent === 100 && totalSiswa > 0 ? 'bg-success' : 'bg-primary'}"
                                    style="width: ${percent}%">
                                </div>

                            </div>


                            <div class="d-flex justify-content-between align-items-center mt-2">

                                <small class="text-muted">
                                    ${sudahDiabsen} siswa telah diabsen
                                </small>

                                <span class="small fw-bold text-primary">
                                    ${percent}%
                                </span>

                            </div>

                        </div>


                        {{-- TOMBOL AKSI --}}
                        <div class="mt-auto pt-2">

                            <a
                                href="${formUrl}"
                                class="btn ${j.selesai ? 'btn-outline-primary' : 'btn-primary'} w-100">

                                ${tombolAksi}

                            </a>

                        </div>

                    </div>

                    <div class="card-footer bg-white border-top">

                        <small class="text-muted">
                            <i class="fa-solid fa-shield-halved me-1"></i>
                            Sistem Absensi SIAFI
                        </small>

                    </div>

                </div>

            </div>

        `;

    });


    container.innerHTML = html;

}

</script>

@endsection
