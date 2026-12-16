
@extends('layouts.guru')

@section('page_title', 'Form Absen Siswa')
@section('title', 'Form Absen Siswa')

@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="row mb-3 mt-3">
        <div class="col-12">
            <div class="card card-primary card-outline shadow-sm">
                <div class="card-body">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

                        <div>
                            <a href="{{ route('guru.absen-siswa.index') }}"
                               class="btn btn-default btn-sm mb-3">
                                <i class="fas fa-arrow-left mr-1"></i>
                                Kembali ke Daftar Jadwal
                            </a>

                            <h4 class="font-weight-bold mb-2" id="titleMapel">
                                <span class="spinner-border spinner-border-sm text-primary mr-2"></span>
                                Memuat Mata Pelajaran...
                            </h4>

                            <div class="d-flex flex-wrap" id="subtitleInfo">
                                <span class="badge badge-light border p-2 mr-2 mb-1">
                                    <i class="fas fa-spinner fa-spin mr-1"></i>
                                    Memuat informasi kelas...
                                </span>
                            </div>
                        </div>

                        <div class="text-md-right mt-3 mt-md-0">
                            <span class="badge badge-primary p-2">
                                <i class="fas fa-clipboard-check mr-1"></i>
                                FORM PRESENSI
                            </span>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- ALERT --}}
    <div id="alertBox" class="alert d-none" role="alert">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <i id="alertIcon" class="fas fa-info-circle fa-lg mr-3"></i>
                <span id="alertMessage"></span>
            </div>

            <button type="button"
                    class="close"
                    onclick="hideAlert()"
                    aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    </div>


    <form id="formAbsen" onsubmit="simpanAbsen(event)">

        {{-- INFORMASI DAN TOOLBAR --}}
        <div class="row">

            <div class="col-md-8">
                <div class="info-box shadow-sm">
                    <span class="info-box-icon bg-primary">
                        <i class="fas fa-users"></i>
                    </span>

                    <div class="info-box-content">
                        <span class="info-box-text">Jumlah Siswa</span>
                        <span class="info-box-number" id="jumlahSiswa">
                            Memuat data...
                        </span>
                        <small class="text-muted">
                            Total siswa pada kelas yang dipilih
                        </small>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="font-weight-bold mb-1">
                                    <i class="fas fa-check-double text-dark mr-1"></i>
                                    Tindakan Cepat
                                </h6>
                                <small class="text-muted">
                                    Atur seluruh siswa menjadi hadir.
                                </small>
                            </div>

                            <button type="button"
                                    onclick="setSemuaHadir()"
                                    class="btn btn-success btn-sm">
                                <i class="fas fa-check mr-1"></i>
                                Semua Hadir
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>


        {{-- CARD DAFTAR SISWA --}}
        <div class="card card-primary card-outline shadow-sm">

            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-clipboard-list text-primary mr-2"></i>
                    Daftar Kehadiran Siswa
                </h3>

                <div class="card-tools">
                    <span class="badge badge-primary">
                        Presensi Siswa
                    </span>
                </div>
            </div>

            <div class="card-body p-0">

                {{-- DAFTAR SISWA --}}
                <div id="siswaList">

                    @for ($i = 0; $i < 4; $i++)
                        <div class="p-3 border-bottom">
                            <div class="row align-items-center">
                                <div class="col-md-3 mb-2 mb-md-0">
                                    <div class="placeholder-glow">
                                        <span class="placeholder col-8 bg-secondary"></span>
                                    </div>
                                </div>

                                <div class="col-md-4 mb-2 mb-md-0">
                                    <div class="placeholder-glow">
                                        <span class="placeholder col-10 bg-secondary"></span>
                                    </div>
                                </div>

                                <div class="col-md-5">
                                    <div class="placeholder-glow">
                                        <span class="placeholder col-12 bg-secondary"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endfor

                </div>

            </div>

            <div class="card-footer bg-white">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <small class="text-muted mb-2 mb-md-0">
                        <i class="fas fa-info-circle mr-1"></i>
                        Pastikan status kehadiran setiap siswa sudah benar.
                    </small>

                    <small class="text-muted">
                        <span class="text-success font-weight-bold">Hadir</span> |
                        <span class="text-warning font-weight-bold">Izin</span> |
                        <span class="text-primary font-weight-bold">Sakit</span> |
                        <span class="text-danger font-weight-bold">Alfa</span>
                    </small>
                </div>
            </div>

        </div>


        {{-- TOMBOL SIMPAN --}}
        <div class="row mb-5">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center">

                            <div class="mb-3 mb-sm-0">
                                <h6 class="font-weight-bold mb-1">
                                    <i class="fas fa-save text-primary mr-1"></i>
                                    Simpan Data Kehadiran
                                </h6>
                                <small class="text-muted">
                                    Periksa kembali data sebelum menyimpan.
                                </small>
                            </div>

                            <button type="submit"
                                    id="btnSimpan"
                                    class="btn btn-primary px-4"
                                    disabled>
                                <i class="fas fa-save mr-2"></i>
                                Simpan Absensi
                            </button>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </form>

</div>


<script>

const jadwalId = {{ $jadwal->id }};

const urlParams = new URLSearchParams(window.location.search);

const tanggalParam = urlParams.get('tanggal') || '{{ date("Y-m-d") }}';


document.addEventListener('DOMContentLoaded', () => {
    fetchDaftarSiswa();
});


/* =====================================
   ESCAPE HTML
===================================== */

function escapeHTML(str) {

    if (str === null || str === undefined) return '';

    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');

}


/* =====================================
   ALERT
===================================== */

function showAlert(type, msg) {

    const box = document.getElementById('alertBox');

    const icon = document.getElementById('alertIcon');

    const config = {

        success: {
            class: 'alert-success',
            icon: 'fa-check-circle'
        },

        warning: {
            class: 'alert-warning',
            icon: 'fa-exclamation-triangle'
        },

        danger: {
            class: 'alert-danger',
            icon: 'fa-times-circle'
        }

    };

    const selected = config[type] || config.danger;

    box.className = `alert ${selected.class}`;

    icon.className = `fas ${selected.icon} fa-lg mr-3`;

    document.getElementById('alertMessage').innerText = msg;

    box.classList.remove('d-none');

    box.scrollIntoView({
        behavior: 'smooth',
        block: 'nearest'
    });

}


function hideAlert() {

    document.getElementById('alertBox').classList.add('d-none');

}


/* =====================================
   FETCH DATA SISWA
===================================== */

async function fetchDaftarSiswa() {

    const container = document.getElementById('siswaList');

    const btn = document.getElementById('btnSimpan');

    btn.disabled = true;

    try {

        const response = await fetch(
            `{{ route('guru.absen-siswa.api.daftar-siswa', ':id') }}`
                .replace(':id', jadwalId) +
            `?tanggal=${encodeURIComponent(tanggalParam)}`,
            {
                method: 'GET',

                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute('content')
                }
            }
        );

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || 'Gagal memuat data.');
        }

        renderForm(result.data);

    } catch (err) {

        showAlert('danger', err.message);

        container.innerHTML = `
            <div class="text-center p-5">
                <i class="fas fa-exclamation-circle text-danger fa-3x mb-3"></i>
                <h5 class="font-weight-bold">Gagal Memuat Data Siswa</h5>
                <p class="text-muted mb-3">${escapeHTML(err.message)}</p>

                <button type="button"
                        class="btn btn-outline-success btn-sm"
                        onclick="fetchDaftarSiswa()">
                    <i class="fas fa-sync-alt mr-1"></i>
                    Coba Lagi
                </button>
            </div>
        `;

    }

}


/* =====================================
   RENDER FORM
===================================== */

function renderForm(data) {

    const info = data.jadwal;

    document.getElementById('titleMapel').innerHTML = `
        <i class="fas fa-book-open text-success mr-2"></i>
        ${escapeHTML(info.nama_mapel)}
    `;

    document.getElementById('subtitleInfo').innerHTML = `

        <span class="badge badge-light border p-2 mr-2 mb-1">
            <i class="fas fa-door-open text-success mr-1"></i>
            ${escapeHTML(info.nama_kelas)}
        </span>

        <span class="badge badge-light border p-2 mr-2 mb-1">
            <i class="far fa-clock text-success mr-1"></i>
            ${escapeHTML(info.jam_masuk)} - ${escapeHTML(info.jam_pulang)}
        </span>

        <span class="badge badge-light border p-2 mr-2 mb-1">
            <i class="far fa-calendar text-success mr-1"></i>
            ${escapeHTML(data.tanggal)} (${escapeHTML(info.hari)})
        </span>

    `;


    const listSiswa = data.siswa || [];

    const container = document.getElementById('siswaList');

    if (listSiswa.length === 0) {

        container.innerHTML = `
            <div class="text-center p-5">
                <i class="fas fa-user-slash fa-3x text-muted mb-3"></i>

                <h5 class="font-weight-bold">Tidak Ada Siswa</h5>

                <p class="text-muted mb-0">
                    Belum ada siswa terdaftar di kelas ini.
                </p>
            </div>
        `;

        document.getElementById('jumlahSiswa').innerText = '0 siswa';

        document.getElementById('btnSimpan').disabled = true;

        return;

    }


    document.getElementById('jumlahSiswa').innerText =
        `${listSiswa.length} siswa`;


    const statuses = data.status_valid ||
        ['Hadir', 'Izin', 'Sakit', 'Alfa'];


    const statusConfig = {

        'Hadir': {
            color: 'success',
            icon: 'fa-check-circle'
        },

        'Izin': {
            color: 'warning',
            icon: 'fa-envelope'
        },

        'Sakit': {
            color: 'primary',
            icon: 'fa-heartbeat'
        },

        'Alfa': {
            color: 'danger',
            icon: 'fa-times-circle'
        }

    };


    let html = '';


    listSiswa.forEach((s, idx) => {

        const isReqKeterangan =
            s.status === 'Izin' || s.status === 'Sakit';

        const reqKeteranganAttr =
            isReqKeterangan ? '' : 'disabled';


        html += `

            <div class="border-bottom p-3">

                <div class="row align-items-center">

                    {{-- IDENTITAS SISWA --}}
                    <div class="col-lg-3 col-md-12 mb-3 mb-lg-0">

                        <div class="d-flex align-items-center">

                            <div class="bg-light border rounded-circle d-flex align-items-center justify-content-center mr-3"
                                 style="width:42px;height:42px;min-width:42px;">
                                <i class="fas fa-user text-success"></i>
                            </div>

                            <div class="overflow-hidden">

                                <div class="font-weight-bold text-dark">
                                    ${idx + 1}. ${escapeHTML(s.nama)}
                                </div>

                                <small class="text-muted">
                                    NISN: ${escapeHTML(s.nisn || '-')}
                                </small>

                            </div>

                        </div>

                        <input type="hidden"
                               name="kehadiran[${idx}][siswa_id]"
                               value="${escapeHTML(s.siswa_id)}">

                    </div>


                    {{-- STATUS KEHADIRAN --}}
                    <div class="col-lg-5 col-md-7 mb-3 mb-md-0">

                        <label class="small text-muted font-weight-bold mb-2">
                            STATUS KEHADIRAN
                        </label>

                        <div class="btn-group btn-group-toggle d-flex flex-wrap"
                             data-toggle="buttons">

                            ${statuses.map(st => {

                                const config = statusConfig[st] || {
                                    color: 'secondary',
                                    icon: 'fa-circle'
                                };

                                const checked = s.status === st;

                                return `

                                    <label class="btn btn-outline-${config.color} btn-sm flex-fill mb-1 mr-1 ${checked ? 'active' : ''}"
                                           style="min-width:65px;">

                                        <input type="radio"
                                               autocomplete="off"
                                               name="kehadiran[${idx}][status]"
                                               value="${escapeHTML(st)}"
                                               ${checked ? 'checked' : ''}
                                               onchange="toggleKeterangan(${idx}, '${escapeHTML(st)}')">

                                        <i class="fas ${config.icon} mr-1"></i>
                                        ${escapeHTML(st)}

                                    </label>

                                `;

                            }).join('')}

                        </div>

                    </div>


                    {{-- KETERANGAN --}}
                    <div class="col-lg-4 col-md-5">

                        <label class="small text-muted font-weight-bold mb-2">
                            KETERANGAN
                        </label>

                        <input type="text"
                               id="ket_${idx}"
                               name="kehadiran[${idx}][keterangan]"
                               value="${escapeHTML(s.keterangan || '')}"
                               placeholder="Alasan izin / sakit..."
                               ${reqKeteranganAttr}
                               class="form-control form-control-sm">

                        <small class="text-danger d-none mt-1"
                               id="err_ket_${idx}">
                        </small>

                    </div>

                </div>

            </div>

        `;

    });


    container.innerHTML = html;

    document.getElementById('btnSimpan').disabled = false;

}


/* =====================================
   TOGGLE KETERANGAN
===================================== */

function toggleKeterangan(idx, status) {

    const input = document.getElementById(`ket_${idx}`);

    if (!input) return;

    const isRequired =
        status === 'Izin' || status === 'Sakit';


    if (isRequired) {

        input.removeAttribute('disabled');

        input.focus();

    } else {

        input.value = '';

        input.setAttribute('disabled', 'true');

        input.classList.remove('is-invalid');

    }


    const error = document.getElementById(`err_ket_${idx}`);

    error?.classList.add('d-none');

}


/* =====================================
   SET SEMUA HADIR
===================================== */

function setSemuaHadir() {

    const allHadirRadios = document.querySelectorAll(
        'input[type="radio"][value="Hadir"]'
    );

    allHadirRadios.forEach(radio => {

        radio.checked = true;

        radio.dispatchEvent(new Event('change'));

        const label = radio.closest('label');

        if (label) {

            const group = label.parentElement;

            group.querySelectorAll('label').forEach(item => {
                item.classList.remove('active');
            });

            label.classList.add('active');

        }

    });

}


/* =====================================
   SIMPAN ABSENSI
===================================== */

async function simpanAbsen(e) {

    e.preventDefault();

    hideAlert();

    const btn = document.getElementById('btnSimpan');

    btn.disabled = true;

    btn.innerHTML = `
        <i class="fas fa-circle-notch fa-spin mr-2"></i>
        Menyimpan...
    `;


    document.querySelectorAll('.is-invalid').forEach(el => {
        el.classList.remove('is-invalid');
    });

    document.querySelectorAll('[id^="err_ket_"]').forEach(el => {
        el.classList.add('d-none');
    });


    const form = document.getElementById('formAbsen');

    const formData = new FormData(form);


    const payload = {
        tanggal: tanggalParam,
        kehadiran: []
    };


    const tempMap = {};

    for (let [key, val] of formData.entries()) {

        const match = key.match(
            /^kehadiran\[(\d+)\]\[(\w+)\]$/
        );

        if (match) {

            const idx = match[1];

            const field = match[2];

            if (!tempMap[idx]) {
                tempMap[idx] = {};
            }

            tempMap[idx][field] = val;

        }

    }


    payload.kehadiran = Object.values(tempMap);


    try {

        const response = await fetch(
            `{{ route('guru.absen-siswa.api.simpan', ':id') }}`
                .replace(':id', jadwalId),
            {
                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute('content')
                },

                body: JSON.stringify(payload)

            }
        );


        const result = await response.json();


        if (response.status === 422) {

            showAlert(
                'warning',
                result.message || 'Harap periksa kembali isian Anda.'
            );


            if (result.errors) {

                Object.keys(result.errors).forEach(errKey => {

                    const parts = errKey.split('.');

                    if (
                        parts[0] === 'kehadiran' &&
                        parts[2] === 'keterangan'
                    ) {

                        const idx = parts[1];

                        const ketInput =
                            document.getElementById(`ket_${idx}`);

                        const errP =
                            document.getElementById(`err_ket_${idx}`);


                        if (ketInput && errP) {

                            ketInput.classList.add('is-invalid');

                            errP.innerText =
                                result.errors[errKey][0];

                            errP.classList.remove('d-none');

                            ketInput.scrollIntoView({
                                behavior: 'smooth',
                                block: 'center'
                            });

                        }

                    }

                });

            }

            return;

        }


        if (!response.ok) {

            throw new Error(
                result.message || 'Gagal menyimpan absensi.'
            );

        }


        showAlert('success', result.message);


        setTimeout(() => {

            window.location.href =
                "{{ route('guru.absen-siswa.index') }}";

        }, 1200);


    } catch (err) {

        showAlert('danger', err.message);

    } finally {

        btn.disabled = false;

        btn.innerHTML = `
            <i class="fas fa-save mr-2"></i>
            Simpan Absensi
        `;

    }

}

</script>

@endsection
