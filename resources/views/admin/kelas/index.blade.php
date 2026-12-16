
@extends('layouts.admin')

@section('title', 'Daftar Kelas')

@section('content')

<div class="container-fluid">

    {{-- HEADER HALAMAN --}}
    <div class="card card-dark card-outline shadow-sm mb-4">

        <div class="card-header">
            <h3 class="card-title fw-bold">
                <i class="fa-solid fa-school me-2"></i>
                MANAJEMEN DATA KELAS
            </h3>

            <div class="card-tools">
                <span class="badge bg-success">SIAFI ADMIN</span>
            </div>
        </div>

        <div class="card-body">

            <div class="row align-items-center">

                <div class="col-lg-8">
                    <h4 class="fw-bold mb-1">DATA KELAS</h4>

                    <p class="text-muted mb-0">
                        Kelola daftar kelas, wali kelas, ruangan, dan informasi siswa dalam sistem SIAFI.
                    </p>
                </div>

                <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">

                    <button type="button"
                            onclick="openModalCreate()"
                            class="btn btn-success">

                        <i class="fa-solid fa-plus me-1"></i>
                        Tambah Kelas Baru

                    </button>

                </div>

            </div>

        </div>

    </div>


    {{-- INFO BOX --}}
    <div class="row mb-4">

        <div class="col-lg-4 col-md-6">

            <div class="info-box shadow-sm">

                <span class="info-box-icon text-bg-primary">
                    <i class="fa-solid fa-school"></i>
                </span>

                <div class="info-box-content">
                    <span class="info-box-text">Total Kelas</span>
                    <span class="info-box-number">
                        {{ $kelases->count() }}
                    </span>
                </div>

            </div>

        </div>


        <div class="col-lg-4 col-md-6">

            <div class="info-box shadow-sm">

                <span class="info-box-icon text-bg-success">
                    <i class="fa-solid fa-user-tie"></i>
                </span>

                <div class="info-box-content">
                    <span class="info-box-text">Kelas dengan Wali Kelas</span>
                    <span class="info-box-number">
                        {{ $kelases->filter(fn($kelas) => $kelas->waliKelas)->count() }}
                    </span>
                </div>

            </div>

        </div>


        <div class="col-lg-4 col-md-6">

            <div class="info-box shadow-sm">

                <span class="info-box-icon text-bg-warning">
                    <i class="fa-solid fa-users"></i>
                </span>

                <div class="info-box-content">
                    <span class="info-box-text">Total Siswa Terdaftar</span>
                    <span class="info-box-number">
                        {{ $kelases->sum('siswas_count') }}
                    </span>
                </div>

            </div>

        </div>

    </div>


    {{-- CARD TABEL DATA --}}
    <div class="card card-dark shadow-sm">

        <div class="card-header">

            <h3 class="card-title fw-bold">
                <i class="fa-solid fa-table me-2"></i>
                DAFTAR KELAS TERDAFTAR
            </h3>

            <div class="card-tools">
                <span class="badge bg-success">
                    {{ $kelases->count() }} Kelas
                </span>
            </div>

        </div>


        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover table-striped align-middle mb-0">

                    <thead class="table-dark">

                        <tr>
                            <th width="60" class="text-center">No</th>
                            <th>Nama Kelas</th>
                            <th>Wali Kelas</th>
                            <th>Ruangan</th>
                            <th class="text-center">Jumlah Siswa</th>
                            <th width="230" class="text-center">Aksi</th>
                        </tr>

                    </thead>


                    <tbody id="tableBody">

                        @forelse($kelases as $index => $kelas)

                            <tr id="row-{{ $kelas->id }}">

                                {{-- NOMOR --}}
                                <td class="text-center text-muted fw-semibold">
                                    {{ $index + 1 }}
                                </td>


                                {{-- NAMA KELAS --}}
                                <td>
                                    <div class="d-flex align-items-center gap-2">

                                        <span class="rounded bg-success-subtle text-success d-flex align-items-center justify-content-center"
                                              style="width: 40px; height: 40px;">

                                            <i class="fa-solid fa-chalkboard"></i>

                                        </span>

                                        <div>
                                            <div class="fw-bold text-dark cell-nama">
                                                {{ $kelas->nama_kelas }}
                                            </div>

                                            <small class="text-muted">
                                                <i class="fa-solid fa-building me-1"></i>
                                                Data Kelas
                                            </small>
                                        </div>

                                    </div>
                                </td>


                                {{-- WALI KELAS --}}
                                <td class="cell-wali">

                                    <div class="small fw-semibold">

                                        <i class="fa-solid fa-user-tie text-success me-1"></i>

                                        {{ $kelas->waliKelas->nama ?? '-' }}

                                    </div>

                                </td>


                                {{-- RUANGAN --}}
                                <td class="cell-ruangan">

                                    <span class="badge bg-light text-dark border">

                                        <i class="fa-solid fa-door-closed me-1"></i>

                                        {{ $kelas->ruangan }}

                                    </span>

                                </td>


                                {{-- JUMLAH SISWA --}}
                                <td class="text-center">

                                    <span class="badge bg-primary">

                                        <i class="fa-solid fa-users me-1"></i>

                                        {{ $kelas->siswas_count ?? 0 }} Siswa

                                    </span>

                                </td>


                                {{-- AKSI --}}
                                <td>

                                    <div class="d-flex justify-content-center flex-wrap gap-1">

                                        <button type="button"
                                                onclick="showKelas({{ $kelas->id }})"
                                                class="btn btn-sm btn-info"
                                                title="Detail Kelas">

                                            <i class="fa-solid fa-eye"></i>
                                            Detail

                                        </button>


                                        <button type="button"
                                                onclick="editKelas({{ $kelas->id }})"
                                                class="btn btn-sm btn-warning"
                                                title="Edit Kelas">

                                            <i class="fa-solid fa-pen-to-square"></i>
                                            Edit

                                        </button>


                                        <button type="button"
                                                onclick="deleteKelas({{ $kelas->id }})"
                                                class="btn btn-sm btn-danger"
                                                title="Hapus Kelas">

                                            <i class="fa-solid fa-trash"></i>

                                        </button>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr id="emptyRow">

                                <td colspan="6" class="text-center py-5">

                                    <i class="fa-solid fa-folder-open fa-3x text-secondary mb-3"></i>

                                    <h5 class="fw-bold text-secondary">
                                        Belum Ada Data Kelas
                                    </h5>

                                    <p class="text-muted mb-3">
                                        Silakan tambahkan data kelas untuk memulai pengelolaan.
                                    </p>

                                    <button type="button"
                                            onclick="openModalCreate()"
                                            class="btn btn-success btn-sm">

                                        <i class="fa-solid fa-plus me-1"></i>
                                        Tambah Kelas

                                    </button>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- FOOTER --}}
        <div class="card-footer">

            <div class="d-flex align-items-center justify-content-between">

                <small class="text-muted">
                    <i class="fa-solid fa-circle-info me-1"></i>
                    Data kelas yang terdaftar dalam sistem SIAFI.
                </small>

                <span class="badge bg-secondary">
                    {{ $kelases->count() }} Data
                </span>

            </div>

        </div>

    </div>

</div>


{{-- =====================================================
    MODAL TAMBAH / EDIT KELAS
===================================================== --}}

<div class="modal fade" id="modalForm" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content shadow">

            <div class="modal-header bg-dark">

                <h5 class="modal-title fw-bold text-white" id="modalFormTitle">

                    <i class="fa-solid fa-chalkboard me-2"></i>
                    Tambah Kelas

                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                </button>

            </div>


            <form id="formKelas" onsubmit="submitForm(event)">

                <div class="modal-body">

                    <input type="hidden" id="kelas_id" name="kelas_id">


                    {{-- NAMA KELAS --}}
                    <div class="mb-3">

                        <label for="nama_kelas" class="form-label fw-semibold">
                            Nama Kelas <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                <i class="fa-solid fa-school"></i>
                            </span>

                            <input type="text"
                                   id="nama_kelas"
                                   name="nama_kelas"
                                   class="form-control"
                                   placeholder="Contoh: XII IPA 1">

                        </div>

                        <div class="invalid-feedback" id="error-nama_kelas"></div>

                    </div>


                    {{-- WALI KELAS --}}
                    <div class="mb-3">

                        <label for="wali_kelas" class="form-label fw-semibold">
                            Wali Kelas <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                <i class="fa-solid fa-user-tie"></i>
                            </span>

                            <select id="wali_kelas"
                                    name="wali_kelas"
                                    class="form-select">

                                <option value="">-- Pilih Wali Kelas --</option>

                                @foreach($gurus as $guru)

                                    <option value="{{ $guru->id }}">
                                        {{ $guru->nama }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="invalid-feedback" id="error-wali_kelas"></div>

                    </div>


                    {{-- RUANGAN --}}
                    <div class="mb-3">

                        <label for="ruangan" class="form-label fw-semibold">
                            Ruangan <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                <i class="fa-solid fa-door-closed"></i>
                            </span>

                            <input type="text"
                                   id="ruangan"
                                   name="ruangan"
                                   class="form-control"
                                   placeholder="Contoh: Lab Komputer 1 / R-201">

                        </div>

                        <div class="invalid-feedback" id="error-ruangan"></div>

                    </div>


                    {{-- CATATAN --}}
                    <div class="mb-3">

                        <label for="catatan" class="form-label fw-semibold">
                            Catatan
                        </label>

                        <textarea id="catatan"
                                  name="catatan"
                                  rows="3"
                                  class="form-control"
                                  placeholder="Tambahkan catatan opsional..."></textarea>

                        <div class="invalid-feedback" id="error-catatan"></div>

                    </div>

                </div>


                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">

                        <i class="fa-solid fa-xmark me-1"></i>
                        Batal

                    </button>


                    <button type="submit"
                            id="btnSubmit"
                            class="btn btn-success">

                        <i class="fa-solid fa-floppy-disk me-1"></i>

                        <span>Simpan Data</span>

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


{{-- =====================================================
    MODAL DETAIL KELAS
===================================================== --}}

<div class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content shadow">

            <div class="modal-header bg-dark">

                <h5 class="modal-title fw-bold text-white">

                    <i class="fa-solid fa-circle-info me-2"></i>
                    DETAIL KELAS

                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                </button>

            </div>


            <div class="modal-body">

                {{-- NAMA KELAS --}}
                <div class="card card-outline card-success shadow-none mb-3">

                    <div class="card-body">

                        <small class="text-muted fw-bold text-uppercase">
                            <i class="fa-solid fa-school me-1"></i>
                            Nama Kelas
                        </small>

                        <h5 id="detail-nama" class="fw-bold mb-0 mt-2">
                            -
                        </h5>

                    </div>

                </div>


                {{-- WALI KELAS DAN RUANGAN --}}
                <div class="row">

                    <div class="col-6">

                        <div class="card bg-light shadow-none">

                            <div class="card-body">

                                <small class="text-muted fw-semibold">
                                    <i class="fa-solid fa-user-tie me-1"></i>
                                    Wali Kelas
                                </small>

                                <div id="detail-wali" class="fw-bold mt-2">
                                    -
                                </div>

                            </div>

                        </div>

                    </div>


                    <div class="col-6">

                        <div class="card bg-light shadow-none">

                            <div class="card-body">

                                <small class="text-muted fw-semibold">
                                    <i class="fa-solid fa-door-closed me-1"></i>
                                    Ruangan
                                </small>

                                <div id="detail-ruangan" class="fw-bold mt-2">
                                    -
                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- CATATAN --}}
                <div class="mb-3">

                    <label class="form-label fw-bold">
                        <i class="fa-solid fa-note-sticky text-success me-1"></i>
                        Catatan
                    </label>

                    <div class="alert alert-light border mb-0">

                        <p id="detail-catatan" class="mb-0">
                            -
                        </p>

                    </div>

                </div>


                {{-- DAFTAR SISWA --}}
                <div class="mb-2">

                    <label class="form-label fw-bold">

                        <i class="fa-solid fa-users text-success me-1"></i>
                        Daftar Siswa Terdaftar

                    </label>

                    <div id="detail-siswas"
                         class="border rounded bg-light p-2"
                         style="max-height: 180px; overflow-y: auto;">

                    </div>

                </div>

            </div>


            <div class="modal-footer">

                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                    <i class="fa-solid fa-xmark me-1"></i>
                    Tutup

                </button>

            </div>

        </div>

    </div>

</div>

@endsection


{{-- =====================================================
    JAVASCRIPT & SWEETALERT
===================================================== --}}

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

    // ==========================================
    // KONFIGURASI
    // ==========================================

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    const modalFormElement = document.getElementById('modalForm');

    const modalDetailElement = document.getElementById('modalDetail');

    const modalForm = bootstrap.Modal.getOrCreateInstance(modalFormElement);

    const modalDetail = bootstrap.Modal.getOrCreateInstance(modalDetailElement);


    // SWEETALERT TOAST
    const Toast = Swal.mixin({

        toast: true,

        position: 'top-end',

        showConfirmButton: false,

        timer: 3000,

        timerProgressBar: true

    });


    // ==========================================
    // NOTIFIKASI SESSION
    // ==========================================

    @if(session('success'))

        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: @json(session('success')),
            confirmButtonColor: '#198754'
        });

    @endif


    @if(session('error'))

        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: @json(session('error')),
            confirmButtonColor: '#dc3545'
        });

    @endif


    // ==========================================
    // NOTIFIKASI
    // ==========================================

    function showToast(message, isSuccess = true) {

        Toast.fire({

            icon: isSuccess ? 'success' : 'error',

            title: message

        });

    }


    // ==========================================
    // MODAL TAMBAH
    // ==========================================

    function openModalCreate() {

        resetForm();

        document.getElementById('modalFormTitle').innerHTML =

            '<i class="fa-solid fa-chalkboard me-2"></i> Tambah Kelas';

        document.getElementById('btnSubmit').querySelector('span').innerText =

            'Simpan Data';

        modalForm.show();

    }


    // ==========================================
    // RESET FORM
    // ==========================================

    function resetForm() {

        document.getElementById('formKelas').reset();

        document.getElementById('kelas_id').value = '';

        clearErrors();

    }


    // ==========================================
    // CLEAR VALIDATION
    // ==========================================

    function clearErrors() {

        document.querySelectorAll(
            '#formKelas .form-control, #formKelas .form-select'
        ).forEach(el => {

            el.classList.remove('is-invalid');

        });

        document.querySelectorAll('[id^="error-"]').forEach(el => {

            el.innerText = '';

        });

    }


    // ==========================================
    // SUBMIT TAMBAH / EDIT
    // ==========================================

    async function submitForm(e) {

        e.preventDefault();

        clearErrors();

        const btnSubmit = document.getElementById('btnSubmit');

        const btnText = btnSubmit.querySelector('span');

        const id = document.getElementById('kelas_id').value;

        const isEdit = !!id;

        const url = isEdit
            ? `/admin/kelas/${id}`
            : '/admin/kelas';

        const payload = {

            nama_kelas: document.getElementById('nama_kelas').value,

            wali_kelas: document.getElementById('wali_kelas').value,

            ruangan: document.getElementById('ruangan').value,

            catatan: document.getElementById('catatan').value

        };

        if (isEdit) {

            payload._method = 'PUT';

        }

        btnSubmit.disabled = true;

        btnText.innerText = 'Memproses...';

        try {

            const response = await fetch(url, {

                method: 'POST',

                headers: {

                    'Content-Type': 'application/json',

                    'X-CSRF-TOKEN': csrfToken,

                    'Accept': 'application/json'

                },

                body: JSON.stringify(payload)

            });

            const result = await response.json();


            // VALIDASI
            if (response.status === 422) {

                for (const [key, messages] of Object.entries(result.errors || {})) {

                    const input = document.getElementById(key);

                    const error = document.getElementById(`error-${key}`);

                    if (input && error) {

                        input.classList.add('is-invalid');

                        error.innerText = messages[0];

                    }

                }

                Swal.fire({

                    icon: 'warning',

                    title: 'Periksa Kembali Data',

                    text: 'Masih terdapat data yang belum sesuai.',

                    confirmButtonColor: '#198754'

                });

                return;

            }


            // BERHASIL
            if (response.ok && result.success) {

                modalForm.hide();

                Swal.fire({

                    icon: 'success',

                    title: 'Berhasil!',

                    text: result.message || 'Data kelas berhasil disimpan.',

                    showConfirmButton: false,

                    timer: 1500

                }).then(() => {

                    window.location.reload();

                });

            } else {

                showToast(
                    result.message || 'Terjadi kesalahan sistem.',
                    false
                );

            }

        } catch (err) {

            console.error(err);

            showToast('Gagal memproses permintaan.', false);

        } finally {

            btnSubmit.disabled = false;

            btnText.innerText = isEdit
                ? 'Simpan Perubahan'
                : 'Simpan Data';

        }

    }


    // ==========================================
    // EDIT KELAS
    // ==========================================

    async function editKelas(id) {

        resetForm();

        try {

            const response = await fetch(`/admin/kelas/${id}`, {

                headers: {
                    'Accept': 'application/json'
                }

            });

            const result = await response.json();

            if (!response.ok || !result.success) {

                showToast(
                    result.message || 'Data kelas tidak ditemukan.',
                    false
                );

                return;

            }

            const data = result.data;

            document.getElementById('kelas_id').value = data.id;

            document.getElementById('nama_kelas').value =
                data.nama_kelas || '';

            document.getElementById('wali_kelas').value =
                data.wali_kelas_id ||
                data.guru_id ||
                data.wali_kelas ||
                '';

            document.getElementById('ruangan').value =
                data.ruangan || '';

            document.getElementById('catatan').value =
                data.catatan || '';

            document.getElementById('modalFormTitle').innerHTML =

                '<i class="fa-solid fa-pen-to-square me-2"></i> Edit Kelas';

            document.getElementById('btnSubmit').querySelector('span').innerText =

                'Simpan Perubahan';

            modalForm.show();

        } catch (err) {

            console.error(err);

            showToast('Gagal mengambil data kelas.', false);

        }

    }


    // ==========================================
    // DETAIL KELAS
    // ==========================================

    async function showKelas(id) {

        try {

            const response = await fetch(`/admin/kelas/${id}`, {

                headers: {
                    'Accept': 'application/json'
                }

            });

            const result = await response.json();

            if (!response.ok || !result.success) {

                showToast(
                    result.message || 'Data kelas tidak ditemukan.',
                    false
                );

                return;

            }

            const data = result.data;


            // INFORMASI KELAS
            document.getElementById('detail-nama').textContent =
                data.nama_kelas || '-';

            document.getElementById('detail-wali').textContent =
                data.wali_kelas?.nama ||
                data.wali_kelas_nama ||
                '-';

            document.getElementById('detail-ruangan').textContent =
                data.ruangan || '-';

            document.getElementById('detail-catatan').textContent =
                data.catatan || 'Tidak ada catatan.';


            // DAFTAR SISWA
            const listSiswa = document.getElementById('detail-siswas');

            listSiswa.replaceChildren();

            if (data.siswas && data.siswas.length > 0) {

                data.siswas.forEach((s, idx) => {

                    const item = document.createElement('div');

                    item.className =
                        'd-flex justify-content-between align-items-center border-bottom py-2 px-2';


                    const nama = document.createElement('span');

                    nama.className = 'small fw-semibold';

                    nama.textContent =
                        `${idx + 1}. ${s.nama || s.nama_siswa || '-'}`;


                    const nis = document.createElement('span');

                    nis.className = 'text-muted small';

                    nis.textContent = s.nis || '';


                    item.append(nama, nis);

                    listSiswa.appendChild(item);

                });

            } else {

                const empty = document.createElement('p');

                empty.className =
                    'text-center text-muted small py-3 mb-0';

                empty.innerHTML =
                    '<i class="fa-solid fa-user-slash me-1"></i> Belum ada siswa di kelas ini.';

                listSiswa.appendChild(empty);

            }

            modalDetail.show();

        } catch (err) {

            console.error(err);

            showToast('Gagal memuat detail kelas.', false);

        }

    }


    // ==========================================
    // HAPUS KELAS
    // ==========================================

    async function deleteKelas(id) {

        const confirmation = await Swal.fire({

            title: 'Hapus Data Kelas?',

            text: 'Data kelas yang dihapus tidak dapat dikembalikan.',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonColor: '#dc3545',

            cancelButtonColor: '#6c757d',

            confirmButtonText: '<i class="fa-solid fa-trash me-1"></i> Ya, Hapus',

            cancelButtonText: 'Batal',

            reverseButtons: true

        });


        if (!confirmation.isConfirmed) {

            return;

        }


        Swal.fire({

            title: 'Memproses...',

            text: 'Sedang menghapus data kelas.',

            allowOutsideClick: false,

            allowEscapeKey: false,

            didOpen: () => {

                Swal.showLoading();

            }

        });


        try {

            const response = await fetch(`/admin/kelas/${id}`, {

                method: 'DELETE',

                headers: {

                    'X-CSRF-TOKEN': csrfToken,

                    'Accept': 'application/json'

                }

            });

            const result = await response.json();

            if (response.ok && result.success) {

                const row = document.getElementById(`row-${id}`);

                if (row) {

                    row.remove();

                }


                // UPDATE NOMOR BARIS
                document.querySelectorAll('#tableBody tr[id^="row-"]')
                    .forEach((tr, index) => {

                        const numberCell = tr.querySelector('td:first-child');

                        if (numberCell) {

                            numberCell.textContent = index + 1;

                        }

                    });


                // TAMPILKAN EMPTY STATE
                const tbody = document.getElementById('tableBody');

                if (!tbody.querySelector('tr[id^="row-"]')) {

                    tbody.innerHTML = `

                        <tr id="emptyRow">

                            <td colspan="6" class="text-center py-5">

                                <i class="fa-solid fa-folder-open fa-3x text-secondary mb-3"></i>

                                <h5 class="fw-bold text-secondary">
                                    Belum Ada Data Kelas
                                </h5>

                                <p class="text-muted mb-0">
                                    Belum ada data kelas yang terdaftar.
                                </p>

                            </td>

                        </tr>

                    `;

                }


                Swal.fire({

                    icon: 'success',

                    title: 'Berhasil Dihapus!',

                    text: result.message || 'Data kelas berhasil dihapus.',

                    confirmButtonColor: '#198754'

                }).then(() => {

                    window.location.reload();

                });

            } else {

                Swal.fire({

                    icon: 'error',

                    title: 'Gagal Menghapus!',

                    text: result.message || 'Data kelas gagal dihapus.',

                    confirmButtonColor: '#dc3545'

                });

            }

        } catch (err) {

            console.error(err);

            Swal.fire({

                icon: 'error',

                title: 'Kesalahan Sistem',

                text: 'Terjadi kesalahan saat menghapus data kelas.',

                confirmButtonColor: '#dc3545'

            });

        }

    }

</script>

@endpush
