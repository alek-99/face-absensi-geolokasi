
@extends('layouts.admin')

@section('title', 'Manajemen Data Siswa')

@section('content')

<div class="container-fluid">

    {{-- HEADER, FILTER, DAN AKSI --}}
    <div class="card card-dark card-outline shadow-sm mb-4">

        <div class="card-header">
            <h3 class="card-title fw-bold">
                <i class="fa-solid fa-user-graduate me-2"></i>
                MANAJEMEN DATA SISWA
            </h3>

            <div class="card-tools">
                <span class="badge bg-success">MASTER DATA</span>
            </div>
        </div>

        <div class="card-body">

            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 pb-3 border-bottom">

                <div>
                    <h4 class="fw-bold mb-1">DATA SISWA</h4>
                    <p class="text-muted mb-0">
                        Kelola seluruh data siswa, pencarian, serta pembaruan profil siswa.
                    </p>
                </div>

                <button type="button" class="btn btn-success" onclick="openModal('create')">
                    <i class="fa-solid fa-plus me-1"></i>
                    Tambah Siswa
                </button>

            </div>

            {{-- FILTER --}}
            <div class="pt-3">

                <form id="filterForm">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="searchInput" class="form-label fw-semibold">
                                Pencarian Siswa
                            </label>

                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="fa-solid fa-magnifying-glass text-muted"></i>
                                </span>

                                <input type="text"
                                    id="searchInput"
                                    name="search"
                                    value="{{ request('search') }}"
                                    class="form-control"
                                    placeholder="Cari Nama, NISN, NIK, NIPD...">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label for="filterKelas" class="form-label fw-semibold">
                                Filter Kelas
                            </label>

                            <select id="filterKelas" name="kelas_id" class="form-select">
                                <option value="">-- Semua Kelas --</option>

                                @foreach($kelas as $k)
                                    <option value="{{ $k->id }}"
                                        {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                                        {{ $k->nama_kelas ?? $k->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Aksi Filter</label>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-dark flex-grow-1">
                                    <i class="fa-solid fa-filter me-1"></i>
                                    Filter
                                </button>

                                <a href="{{ route('admin.siswa.index') }}"
                                    class="btn btn-outline-secondary"
                                    title="Reset Filter">
                                    <i class="fa-solid fa-rotate-right"></i>
                                </a>
                            </div>
                        </div>

                    </div>
                </form>

            </div>

        </div>
    </div>


    {{-- RINGKASAN DATA --}}
    <div class="row">

        <div class="col-lg-4 col-md-6">
            <div class="info-box shadow-sm">
                <span class="info-box-icon bg-success">
                    <i class="fa-solid fa-user-graduate"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Data Siswa</span>
                    <span class="info-box-number" id="totalSiswa">-</span>
                    <span class="text-muted small">Seluruh data siswa</span>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="info-box shadow-sm">
                <span class="info-box-icon bg-info">
                    <i class="fa-solid fa-school"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Jumlah Kelas</span>
                    <span class="info-box-number">{{ $kelas->count() }}</span>
                    <span class="text-muted small">Kelas terdaftar</span>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="info-box shadow-sm">
                <span class="info-box-icon bg-warning">
                    <i class="fa-solid fa-filter"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Hasil Pencarian</span>
                    <span class="info-box-number" id="hasilSiswa">-</span>
                    <span class="text-muted small">Siswa sesuai filter</span>
                </div>
            </div>
        </div>

    </div>


    {{-- TABEL DATA SISWA --}}
    <div class="card card-dark card-outline shadow-sm">

        <div class="card-header">
            <h3 class="card-title fw-bold">
                <i class="fa-solid fa-table-list me-2"></i>
                DAFTAR SISWA
            </h3>

            <div class="card-tools">
                <span class="badge bg-success">
                    <i class="fa-solid fa-database me-1"></i>
                    Data Siswa
                </span>
            </div>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">

                    <thead class="table-dark">
                        <tr>
                            <th class="text-center" width="65">No</th>
                            <th>Nama Lengkap</th>
                            <th>NISN / NIK</th>
                            <th>Kelas</th>
                            <th class="text-center">L/P</th>
                            <th>No. HP</th>
                            <th class="text-center" width="170">Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="siswaTableBody">
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="spinner-border text-success" role="status"></div>
                                <div class="text-muted small mt-2">
                                    Memuat data siswa...
                                </div>
                            </td>
                        </tr>
                    </tbody>

                </table>
            </div>

        </div>

        <div class="card-footer" id="paginationContainer">
            <div class="text-muted small">Memuat data...</div>
        </div>

    </div>

</div>


{{-- ================================================== --}}
{{-- MODAL TAMBAH DAN EDIT SISWA --}}
{{-- ================================================== --}}
<div class="modal fade" id="formModal" tabindex="-1"
    aria-labelledby="modalTitle" aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">

        <div class="modal-content">

            <form id="siswaForm" onsubmit="submitForm(event)">

                <input type="hidden" id="siswa_id" name="id">

                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title fw-bold" id="modalTitle">
                        <i class="fa-solid fa-user-plus text-success me-2"></i>
                        Tambah Data Siswa
                    </h5>

                    <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">

                    {{-- IDENTITAS UTAMA --}}
                    <div class="mb-3 pb-2 border-bottom">
                        <h6 class="fw-bold text-success mb-0">
                            <i class="fa-solid fa-address-card me-2"></i>
                            IDENTITAS UTAMA
                        </h6>
                    </div>

                    <div class="row g-3">

                        <div class="col-md-4">
                            <label for="nama" class="form-label fw-semibold">
                                Nama Lengkap <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="nama" name="nama"
                                class="form-control" required>
                            <div class="invalid-feedback error-text nama_error"></div>
                        </div>

                        <div class="col-md-4">
                            <label for="nisn" class="form-label fw-semibold">
                                NISN <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="nisn" name="nisn"
                                class="form-control" required>
                            <div class="invalid-feedback error-text nisn_error"></div>
                        </div>

                        <div class="col-md-4">
                            <label for="kelas_id" class="form-label fw-semibold">
                                Kelas <span class="text-danger">*</span>
                            </label>
                            <select id="kelas_id" name="kelas_id"
                                class="form-select" required>
                                <option value="">-- Pilih Kelas --</option>
                                @foreach($kelas as $k)
                                    <option value="{{ $k->id }}">
                                        {{ $k->nama_kelas ?? $k->nama }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback error-text kelas_id_error"></div>
                        </div>

                        <div class="col-md-4">
                            <label for="nik" class="form-label fw-semibold">NIK</label>
                            <input type="text" id="nik" name="nik" class="form-control">
                            <div class="invalid-feedback error-text nik_error"></div>
                        </div>

                        <div class="col-md-4">
                            <label for="nipd" class="form-label fw-semibold">NIPD</label>
                            <input type="text" id="nipd" name="nipd" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label for="jenis_kelamin" class="form-label fw-semibold">
                                Jenis Kelamin <span class="text-danger">*</span>
                            </label>
                            <select id="jenis_kelamin" name="jenis_kelamin"
                                class="form-select" required>
                                <option value="laki-laki">Laki-laki</option>
                                <option value="perempuan">Perempuan</option>
                            </select>
                        </div>

                    </div>


                    {{-- BIODATA DAN KELAHIRAN --}}
                    <div class="mt-4 mb-3 pb-2 border-bottom">
                        <h6 class="fw-bold text-success mb-0">
                            <i class="fa-solid fa-calendar-days me-2"></i>
                            BIODATA DAN KELAHIRAN
                        </h6>
                    </div>

                    <div class="row g-3">

                        <div class="col-md-4">
                            <label for="tempat_lahir" class="form-label fw-semibold">
                                Tempat Lahir
                            </label>
                            <input type="text" id="tempat_lahir" name="tempat_lahir"
                                class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label for="tanggal_lahir" class="form-label fw-semibold">
                                Tanggal Lahir
                            </label>
                            <input type="date" id="tanggal_lahir" name="tanggal_lahir"
                                class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label for="agama" class="form-label fw-semibold">Agama</label>
                            <input type="text" id="agama" name="agama" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label for="no_hp" class="form-label fw-semibold">
                                No. HP / WhatsApp
                            </label>
                            <input type="text" id="no_hp" name="no_hp" class="form-control">
                        </div>

                        <div class="col-md-8">
                            <label for="sekolah_asal" class="form-label fw-semibold">
                                Sekolah Asal
                            </label>
                            <input type="text" id="sekolah_asal" name="sekolah_asal"
                                class="form-control">
                        </div>

                        <div class="col-12">
                            <label for="alamat" class="form-label fw-semibold">Alamat</label>
                            <textarea id="alamat" name="alamat" rows="3"
                                class="form-control"></textarea>
                        </div>

                    </div>


                    {{-- DATA ORANG TUA --}}
                    <div class="mt-4 mb-3 pb-2 border-bottom">
                        <h6 class="fw-bold text-success mb-0">
                            <i class="fa-solid fa-people-roof me-2"></i>
                            DATA ORANG TUA
                        </h6>
                    </div>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="nama_ayah" class="form-label fw-semibold">
                                Nama Ayah
                            </label>
                            <input type="text" id="nama_ayah" name="nama_ayah"
                                class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label for="pekerjaan_ayah" class="form-label fw-semibold">
                                Pekerjaan Ayah
                            </label>
                            <input type="text" id="pekerjaan_ayah" name="pekerjaan_ayah"
                                class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label for="nama_ibu" class="form-label fw-semibold">
                                Nama Ibu
                            </label>
                            <input type="text" id="nama_ibu" name="nama_ibu"
                                class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label for="pekerjaan_ibu" class="form-label fw-semibold">
                                Pekerjaan Ibu
                            </label>
                            <input type="text" id="pekerjaan_ibu" name="pekerjaan_ibu"
                                class="form-control">
                        </div>

                    </div>

                </div>

                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        <i class="fa-solid fa-xmark me-1"></i>
                        Batal
                    </button>

                    <button type="submit" id="btnSave" class="btn btn-success">
                        <i class="fa-solid fa-floppy-disk me-1"></i>
                        Simpan Data
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>


{{-- ================================================== --}}
{{-- MODAL DETAIL SISWA --}}
{{-- ================================================== --}}
<div class="modal fade" id="showModal" tabindex="-1"
    aria-labelledby="showModalTitle" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">

        <div class="modal-content">

            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title fw-bold" id="showModalTitle">
                    <i class="fa-solid fa-address-card text-success me-2"></i>
                    DETAIL INFORMASI SISWA
                </h5>

                <button type="button" class="btn-close btn-close-white"
                    data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">

                {{-- IDENTITAS SISWA --}}
                <div class="d-flex align-items-center gap-3 bg-success bg-opacity-10 border border-success rounded p-3 mb-4">

                    <div class="bg-success text-white rounded d-flex align-items-center justify-content-center"
                        style="width:65px;height:65px;">
                        <i class="fa-solid fa-user-graduate fa-2x"></i>
                    </div>

                    <div>
                        <h5 id="show_nama" class="fw-bold mb-1">-</h5>
                        <div id="show_kelas" class="text-success fw-semibold small">-</div>
                        <div id="show_nisn_nik" class="text-muted small">-</div>
                    </div>

                </div>

                <div class="mb-3 pb-2 border-bottom">
                    <h6 class="fw-bold text-success mb-0">
                        <i class="fa-solid fa-user me-2"></i>
                        INFORMASI PRIBADI
                    </h6>
                </div>

                <div class="row g-3">

                    <div class="col-md-6">
                        <div class="bg-light border rounded p-3 h-100">
                            <div class="text-muted small mb-1">NIPD</div>
                            <div id="show_nipd" class="fw-semibold">-</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="bg-light border rounded p-3 h-100">
                            <div class="text-muted small mb-1">Jenis Kelamin</div>
                            <div id="show_jk" class="fw-semibold">-</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="bg-light border rounded p-3 h-100">
                            <div class="text-muted small mb-1">Tempat / Tanggal Lahir</div>
                            <div id="show_ttl" class="fw-semibold">-</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="bg-light border rounded p-3 h-100">
                            <div class="text-muted small mb-1">Agama</div>
                            <div id="show_agama" class="fw-semibold">-</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="bg-light border rounded p-3 h-100">
                            <div class="text-muted small mb-1">No. HP</div>
                            <div id="show_nohp" class="fw-semibold">-</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="bg-light border rounded p-3 h-100">
                            <div class="text-muted small mb-1">Sekolah Asal</div>
                            <div id="show_sekolah_asal" class="fw-semibold">-</div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="bg-light border rounded p-3">
                            <div class="text-muted small mb-1">Alamat</div>
                            <div id="show_alamat" class="fw-semibold">-</div>
                        </div>
                    </div>

                </div>

                <div class="mt-4 mb-3 pb-2 border-bottom">
                    <h6 class="fw-bold text-success mb-0">
                        <i class="fa-solid fa-people-roof me-2"></i>
                        INFORMASI ORANG TUA
                    </h6>
                </div>

                <div class="row g-3">

                    <div class="col-md-6">
                        <div class="bg-light border rounded p-3 h-100">
                            <div class="text-muted small mb-1">Ayah (Pekerjaan)</div>
                            <div id="show_ayah" class="fw-semibold">-</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="bg-light border rounded p-3 h-100">
                            <div class="text-muted small mb-1">Ibu (Pekerjaan)</div>
                            <div id="show_ibu" class="fw-semibold">-</div>
                        </div>
                    </div>

                </div>

            </div>

            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary"
                    data-bs-dismiss="modal">
                    <i class="fa-solid fa-xmark me-1"></i>
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>

@endsection


{{-- ================================================== --}}
{{-- JAVASCRIPT AJAX --}}
{{-- ================================================== --}}
@push('scripts')

{{-- Jika SweetAlert2 sudah dimuat di layouts.admin, hapus CDN ini --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const csrfToken = @json(csrf_token());
    const siswaIndexUrl = @json(route('admin.siswa.index'));
    const siswaBaseUrl = @json(url('admin/siswa'));
    const siswaStoreUrl = @json(route('admin.siswa.store'));

    let currentUrl = siswaIndexUrl;

    const formModalElement = document.getElementById('formModal');
    const showModalElement = document.getElementById('showModal');

    const formModal = bootstrap.Modal.getOrCreateInstance(formModalElement);
    const showModal = bootstrap.Modal.getOrCreateInstance(showModalElement);

    // ==================================================
    // SWEETALERT TOAST
    // ==================================================

    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });

    function showSuccess(message) {
        Toast.fire({
            icon: 'success',
            title: message
        });
    }

    function showError(message) {
        Swal.fire({
            icon: 'error',
            title: 'Terjadi Kesalahan',
            text: message,
            confirmButtonColor: '#198754'
        });
    }

    // ==================================================
    // HELPER
    // ==================================================

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function(char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    function getValue(value) {
        return value !== null && value !== undefined && value !== ''
            ? escapeHtml(value)
            : '-';
    }

    function setText(id, value) {
        const element = document.getElementById(id);

        if (element) {
            element.textContent = value ?? '-';
        }
    }

    function getJsonHeaders() {
        return {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        };
    }

    // ==================================================
    // INITIALIZATION
    // ==================================================

    document.addEventListener('DOMContentLoaded', function() {

        // Mempertahankan filter dari URL saat halaman pertama dibuka.
        const initialUrl = new URL(siswaIndexUrl, window.location.origin);

        const initialSearch = document.getElementById('searchInput').value;
        const initialKelas = document.getElementById('filterKelas').value;

        if (initialSearch) {
            initialUrl.searchParams.set('search', initialSearch);
        }

        if (initialKelas) {
            initialUrl.searchParams.set('kelas_id', initialKelas);
        }

        loadData(initialUrl.toString());

        document.getElementById('filterForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const search = document.getElementById('searchInput').value.trim();
            const kelasId = document.getElementById('filterKelas').value;

            const url = new URL(siswaIndexUrl, window.location.origin);

            if (search) {
                url.searchParams.set('search', search);
            }

            if (kelasId) {
                url.searchParams.set('kelas_id', kelasId);
            }

            loadData(url.toString());
        });

        // Pagination AJAX dengan event delegation.
        document.getElementById('paginationContainer').addEventListener('click', function(e) {
            const button = e.target.closest('[data-page-url]');

            if (!button) return;

            e.preventDefault();
            loadData(button.dataset.pageUrl);
        });

    });

    // ==================================================
    // SKELETON LOADER
    // ==================================================

    function showSkeleton() {
        const tbody = document.getElementById('siswaTableBody');

        let html = '';

        for (let i = 0; i < 5; i++) {
            html += `
                <tr>
                    <td class="text-center py-4">
                        <div class="spinner-border spinner-border-sm text-success"></div>
                    </td>
                    <td colspan="6" class="py-4">
                        <div class="placeholder-glow">
                            <span class="placeholder col-6"></span>
                        </div>
                    </td>
                </tr>
            `;
        }

        tbody.innerHTML = html;
    }

    // ==================================================
    // FETCH DATA SISWA
    // ==================================================

    async function loadData(url) {
        currentUrl = url;

        showSkeleton();

        document.getElementById('paginationContainer').innerHTML = `
            <div class="text-muted small">
                <span class="spinner-border spinner-border-sm text-success me-2"></span>
                Memuat data...
            </div>
        `;

        try {
            const response = await fetch(url, {
                headers: getJsonHeaders()
            });

            if (!response.ok) {
                throw new Error('Gagal mengambil data siswa.');
            }

            const result = await response.json();

            if (result.status === 'success') {
                renderTable(result.data.data, result.data.from);
                renderPagination(result.data);

                document.getElementById('totalSiswa').textContent =
                    result.data.total ?? 0;

                document.getElementById('hasilSiswa').textContent =
                    result.data.total ?? 0;
            } else {
                throw new Error(result.message || 'Gagal memuat data.');
            }

        } catch (error) {
            console.error('Error loading data:', error);

            document.getElementById('siswaTableBody').innerHTML = `
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <i class="fa-solid fa-circle-exclamation text-danger fa-2x"></i>
                        <div class="text-danger mt-2">
                            Gagal memuat data. Silakan coba lagi.
                        </div>
                        <button type="button"
                            onclick="loadData(currentUrl)"
                            class="btn btn-sm btn-outline-success mt-2">
                            <i class="fa-solid fa-rotate-right me-1"></i>
                            Coba Lagi
                        </button>
                    </td>
                </tr>
            `;

            document.getElementById('paginationContainer').innerHTML = '';
            document.getElementById('hasilSiswa').textContent = '-';
        }
    }

    // ==================================================
    // RENDER TABEL
    // ==================================================

    function renderTable(siswas, fromIndex) {
        const tbody = document.getElementById('siswaTableBody');

        tbody.innerHTML = '';

        if (!siswas || siswas.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <i class="fa-solid fa-folder-open text-muted fa-3x"></i>
                        <h6 class="fw-bold text-muted mt-3">
                            Tidak Ada Data Siswa
                        </h6>
                        <p class="text-muted small mb-0">
                            Data siswa tidak ditemukan.
                        </p>
                    </td>
                </tr>
            `;
            return;
        }

        siswas.forEach((siswa, index) => {

            const namaKelas = siswa.kelas
                ? (siswa.kelas.nama_kelas || siswa.kelas.nama || '-')
                : '-';

            const jenisKelamin = siswa.jenis_kelamin === 'laki-laki'
                ? 'L'
                : (siswa.jenis_kelamin === 'perempuan' ? 'P' : '-');

            const row = document.createElement('tr');

            row.innerHTML = `
                <td class="text-center text-muted fw-semibold">
                    ${(fromIndex || 1) + index}
                </td>

                <td>
                    <div class="fw-semibold text-dark">
                        ${getValue(siswa.nama)}
                    </div>
                </td>

                <td>
                    <div class="small fw-semibold text-dark">
                        NISN: ${getValue(siswa.nisn)}
                    </div>
                    <div class="small text-muted">
                        NIK: ${getValue(siswa.nik)}
                    </div>
                </td>

                <td>
                    <span class="badge bg-success">
                        ${getValue(namaKelas)}
                    </span>
                </td>

                <td class="text-center">
                    <span class="badge bg-light text-dark border">
                        ${jenisKelamin}
                    </span>
                </td>

                <td class="small">
                    ${getValue(siswa.no_hp)}
                </td>

                <td class="text-center">
                    <div class="d-inline-flex gap-1">

                        <button type="button"
                            class="btn btn-sm btn-info text-white"
                            onclick="showDetail(${Number(siswa.id)})"
                            title="Detail">
                            <i class="fa-solid fa-eye"></i>
                        </button>

                        <button type="button"
                            class="btn btn-sm btn-warning"
                            onclick="editSiswa(${Number(siswa.id)})"
                            title="Edit">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </button>

                        <button type="button"
                            class="btn btn-sm btn-danger"
                            onclick="deleteSiswa(${Number(siswa.id)})"
                            title="Hapus">
                            <i class="fa-solid fa-trash"></i>
                        </button>

                    </div>
                </td>
            `;

            tbody.appendChild(row);
        });
    }

    // ==================================================
    // RENDER PAGINATION
    // ==================================================

    function renderPagination(data) {
        const container = document.getElementById('paginationContainer');

        if (!data.links || data.links.length <= 3) {
            container.innerHTML = `
                <div class="text-muted small">
                    Menampilkan ${data.total || 0} total data
                </div>
            `;
            return;
        }

        let linksHtml = '';

        data.links.forEach(link => {

            const label = escapeHtml(
                link.label
                    .replace('&laquo;', '«')
                    .replace('&raquo;', '»')
                    .replace('Previous', 'Sebelumnya')
                    .replace('Next', 'Selanjutnya')
            );

            if (link.url) {
                linksHtml += `
                    <li class="page-item ${link.active ? 'active' : ''}">
                        <button type="button"
                            class="page-link"
                            data-page-url="${escapeHtml(link.url)}">
                            ${label}
                        </button>
                    </li>
                `;
            } else {
                linksHtml += `
                    <li class="page-item disabled">
                        <span class="page-link">${label}</span>
                    </li>
                `;
            }
        });

        container.innerHTML = `
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">

                <div class="text-muted small">
                    Menampilkan
                    <strong>${data.from || 0}</strong>
                    sampai
                    <strong>${data.to || 0}</strong>
                    dari
                    <strong>${data.total || 0}</strong>
                    data siswa
                </div>

                <nav aria-label="Navigasi halaman">
                    <ul class="pagination pagination-sm mb-0">
                        ${linksHtml}
                    </ul>
                </nav>

            </div>
        `;
    }

    // ==================================================
    // MODAL TAMBAH
    // ==================================================

    function openModal(mode) {
        clearErrors();

        const form = document.getElementById('siswaForm');

        form.reset();

        document.getElementById('siswa_id').value = '';

        if (mode === 'create') {
            document.getElementById('modalTitle').innerHTML = `
                <i class="fa-solid fa-user-plus text-success me-2"></i>
                Tambah Data Siswa Baru
            `;
        }

        formModal.show();
    }

    // ==================================================
    // TUTUP MODAL
    // ==================================================

    function closeModal(modalId) {
        if (modalId === 'formModal') {
            formModal.hide();
        }

        if (modalId === 'showModal') {
            showModal.hide();
        }
    }

    // ==================================================
    // SUBMIT STORE / UPDATE
    // ==================================================

    async function submitForm(e) {
        e.preventDefault();

        clearErrors();

        const id = document.getElementById('siswa_id').value;
        const isEdit = !!id;

        const url = isEdit
            ? `${siswaBaseUrl}/${encodeURIComponent(id)}`
            : siswaStoreUrl;

        const form = document.getElementById('siswaForm');
        const formData = new FormData(form);

        if (isEdit) {
            formData.append('_method', 'PUT');
        }

        const btnSave = document.getElementById('btnSave');
        const originalButton = btnSave.innerHTML;

        btnSave.disabled = true;
        btnSave.innerHTML = `
            <span class="spinner-border spinner-border-sm me-2"></span>
            Menyimpan...
        `;

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            });

            const result = await response.json();

            if (response.status === 422) {
                Object.keys(result.errors || {}).forEach(key => {
                    const input = document.getElementById(key);
                    const errorEl = document.querySelector(`.${key}_error`);

                    if (input) {
                        input.classList.add('is-invalid');
                    }

                    if (errorEl) {
                        errorEl.textContent = result.errors[key][0];
                    }
                });

                return;
            }

            if (!response.ok) {
                throw new Error(result.message || 'Terjadi kesalahan sistem.');
            }

            if (result.status === 'success') {
                formModal.hide();

                await loadData(currentUrl);

                showSuccess(result.message || 'Data siswa berhasil disimpan.');
            } else {
                showError(result.message || 'Terjadi kesalahan sistem.');
            }

        } catch (error) {
            console.error('Submit error:', error);
            showError(error.message || 'Gagal menyimpan data siswa.');

        } finally {
            btnSave.disabled = false;
            btnSave.innerHTML = originalButton;
        }
    }

    // ==================================================
    // DETAIL SISWA
    // ==================================================

    async function showDetail(id) {
        try {
            const response = await fetch(`${siswaBaseUrl}/${id}`, {
                headers: getJsonHeaders()
            });

            if (!response.ok) {
                throw new Error('Gagal mengambil detail siswa.');
            }

            const result = await response.json();

            if (result.status === 'success') {
                const d = result.data;

                setText('show_nama', d.nama || '-');

                setText(
                    'show_kelas',
                    d.kelas
                        ? (d.kelas.nama_kelas || d.kelas.nama || '-')
                        : '-'
                );

                setText(
                    'show_nisn_nik',
                    `NISN: ${d.nisn || '-'} | NIK: ${d.nik || '-'}`
                );

                setText('show_nipd', d.nipd || '-');
                setText('show_jk', d.jenis_kelamin || '-');

                setText(
                    'show_ttl',
                    `${d.tempat_lahir || '-'}, ${d.tanggal_lahir || '-'}`
                );

                setText('show_agama', d.agama || '-');
                setText('show_nohp', d.no_hp || '-');
                setText('show_sekolah_asal', d.sekolah_asal || '-');
                setText('show_alamat', d.alamat || '-');

                setText(
                    'show_ayah',
                    `${d.nama_ayah || '-'} (${d.pekerjaan_ayah || '-'})`
                );

                setText(
                    'show_ibu',
                    `${d.nama_ibu || '-'} (${d.pekerjaan_ibu || '-'})`
                );

                showModal.show();

            } else {
                showError(result.message || 'Data siswa tidak ditemukan.');
            }

        } catch (error) {
            console.error('Detail error:', error);
            showError(error.message || 'Gagal mengambil detail siswa.');
        }
    }

    // ==================================================
    // EDIT SISWA
    // ==================================================

    async function editSiswa(id) {
        try {
            const response = await fetch(`${siswaBaseUrl}/${id}`, {
                headers: getJsonHeaders()
            });

            if (!response.ok) {
                throw new Error('Gagal mengambil data siswa.');
            }

            const result = await response.json();

            if (result.status === 'success') {
                const d = result.data;

                openModal('edit');

                document.getElementById('modalTitle').innerHTML = `
                    <i class="fa-solid fa-pen-to-square text-warning me-2"></i>
                    Edit Data Siswa
                `;

                document.getElementById('siswa_id').value = d.id || '';
                document.getElementById('nama').value = d.nama || '';
                document.getElementById('nisn').value = d.nisn || '';
                document.getElementById('kelas_id').value = d.kelas_id || '';
                document.getElementById('nik').value = d.nik || '';
                document.getElementById('nipd').value = d.nipd || '';

                document.getElementById('jenis_kelamin').value =
                    d.jenis_kelamin || 'laki-laki';

                document.getElementById('tempat_lahir').value =
                    d.tempat_lahir || '';

                document.getElementById('tanggal_lahir').value =
                    d.tanggal_lahir || '';

                document.getElementById('agama').value = d.agama || '';
                document.getElementById('no_hp').value = d.no_hp || '';

                document.getElementById('sekolah_asal').value =
                    d.sekolah_asal || '';

                document.getElementById('alamat').value = d.alamat || '';
                document.getElementById('nama_ayah').value = d.nama_ayah || '';

                document.getElementById('pekerjaan_ayah').value =
                    d.pekerjaan_ayah || '';

                document.getElementById('nama_ibu').value = d.nama_ibu || '';

                document.getElementById('pekerjaan_ibu').value =
                    d.pekerjaan_ibu || '';

            } else {
                showError(result.message || 'Data siswa tidak ditemukan.');
            }

        } catch (error) {
            console.error('Edit error:', error);
            showError(error.message || 'Gagal mengambil data siswa.');
        }
    }

    // ==================================================
    // HAPUS SISWA
    // ==================================================

    async function deleteSiswa(id) {
        const confirmation = await Swal.fire({
            title: 'Hapus Data Siswa?',
            text: 'Data siswa yang dihapus tidak dapat dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true
        });

        if (!confirmation.isConfirmed) {
            return;
        }

        try {
            const response = await fetch(`${siswaBaseUrl}/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Gagal menghapus data siswa.');
            }

            if (result.status === 'success') {
                await loadData(currentUrl);
                showSuccess(result.message || 'Data siswa berhasil dihapus.');
            } else {
                showError(result.message || 'Gagal menghapus data siswa.');
            }

        } catch (error) {
            console.error('Delete error:', error);
            showError(error.message || 'Terjadi kesalahan saat menghapus data.');
        }
    }

    // ==================================================
    // CLEAR VALIDATION ERRORS
    // ==================================================

    function clearErrors() {
        document.querySelectorAll('.error-text').forEach(element => {
            element.textContent = '';
        });

        document.querySelectorAll('.is-invalid').forEach(element => {
            element.classList.remove('is-invalid');
        });
    }

</script>

@endpush
