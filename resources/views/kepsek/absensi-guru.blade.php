
@extends('layouts.kepsek')

@section('title', 'Absensi Guru')
@section('page-title', 'Monitoring Absensi Guru')

@push('styles')
<style>
    .absensi-page {
        font-size: 13px;
    }

    .absensi-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
    }

    .absensi-toolbar-left,
    .absensi-toolbar-right {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .absensi-toolbar .form-control,
    .absensi-toolbar .form-select {
        height: 34px;
        font-size: 12px;
        border-radius: 3px;
    }

    .absensi-toolbar .btn {
        height: 34px;
        font-size: 12px;
        font-weight: 600;
        border-radius: 3px;
        padding: 6px 12px;
    }

    .absensi-results {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
    }

    .absensi-results select {
        width: 65px;
    }

    .absensi-table-wrapper {
        overflow-x: auto;
        border: 1px solid #e5e5e5;
        background: #fff;
    }

    .absensi-table {
        width: 100%;
        min-width: 1000px;
        margin-bottom: 0;
        border-collapse: collapse;
        font-size: 11px;
        color: #444;
    }

    .absensi-table thead th {
        background: #303030;
        color: #fff;
        font-size: 10px;
        font-weight: 600;
        padding: 13px 10px;
        white-space: nowrap;
        border: none;
        vertical-align: middle;
    }

    .absensi-table tbody td {
        padding: 9px 10px;
        height: 48px;
        vertical-align: middle;
        border-bottom: 1px solid #e9e9e9;
        white-space: nowrap;
    }

    .absensi-table tbody tr:hover {
        background: #f8f9fa;
    }

    .absensi-guru {
        font-weight: 600;
        color: #333;
    }

    .absensi-nip {
        color: #999;
        font-size: 10px;
        display: block;
        margin-top: 3px;
    }

    .absensi-time {
        font-weight: 600;
        color: #444;
    }

    .absensi-link {
        color: #398bc5;
        text-decoration: none;
        font-size: 10px;
        display: inline-block;
        margin-top: 3px;
    }

    .absensi-link:hover {
        color: #17669e;
        text-decoration: underline;
    }

    .absensi-face {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        color: #555;
        font-weight: 600;
    }

    .absensi-face i {
        color: #269c70;
    }

    .absensi-location {
        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    .status-badge {
        display: inline-block;
        padding: 4px 9px;
        font-size: 10px;
        border-radius: 3px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .status-hadir {
        background: #e5f7ed;
        color: #23945b;
    }

    .status-terlambat {
        background: #fff2dc;
        color: #c47b12;
    }

    .status-izin,
    .status-sakit {
        background: #e5f1ff;
        color: #347dc0;
    }

    .status-cuti,
    .status-tugas_luar {
        background: #eee9ff;
        color: #7652bd;
    }

    .status-alpha {
        background: #fdeaea;
        color: #d94c4c;
    }

    .absensi-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding: 15px 0 5px;
    }

    .absensi-pagination-info {
        color: #777;
        font-size: 11px;
    }

    .absensi-pagination .pagination {
        margin: 0;
        gap: 3px;
    }

    .absensi-pagination .page-link {
        border: none;
        border-radius: 3px;
        font-size: 11px;
        min-width: 27px;
        height: 28px;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #555;
        background: transparent;
        padding: 4px 8px;
    }

    .absensi-pagination .page-item.active .page-link {
        background: #75b9e7;
        color: #fff;
    }

    .absensi-pagination .page-item.disabled .page-link {
        color: #bbb;
    }

    @media(max-width: 768px) {
        .absensi-toolbar {
            align-items: flex-start;
        }

        .absensi-toolbar-left,
        .absensi-toolbar-right {
            width: 100%;
        }

        .absensi-toolbar-left > * {
            flex: 1;
        }

        .absensi-toolbar-left input,
        .absensi-toolbar-left select {
            min-width: 130px;
        }

        .absensi-pagination {
            justify-content: center;
        }
    }
</style>
@endpush

@section('content')

<div class="absensi-page">

    <div class="mb-4">
        <h4 class="page-heading">Monitoring Absensi Guru</h4>
        <p class="page-description">
            Pantau kehadiran, keterlambatan, lokasi dan verifikasi wajah guru.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-3">

            {{-- TOOLBAR --}}
            <div class="absensi-toolbar">

                <div class="absensi-toolbar-left">

                    <input type="date"
                           id="mulai"
                           class="form-control"
                           title="Tanggal mulai">

                    <input type="date"
                           id="selesai"
                           class="form-control"
                           title="Tanggal selesai">

                    <select id="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="hadir">Hadir</option>
                        <option value="terlambat">Terlambat</option>
                        <option value="izin">Izin</option>
                        <option value="sakit">Sakit</option>
                        <option value="cuti">Cuti</option>
                        <option value="tugas_luar">Tugas Luar</option>
                        <option value="alpha">Alpha</option>
                    </select>

                    <button type="button"
                            onclick="loadAbsensi()"
                            class="btn btn-primary">
                        <i class="bi bi-funnel me-1"></i>
                        FILTER
                    </button>

                    <button type="button"
                            onclick="resetFilter()"
                            class="btn btn-light border">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        RESET
                    </button>

                </div>

                <div class="absensi-toolbar-right">

                    <div class="absensi-results">
                        <span>Results</span>

                        <select id="perPage" class="form-select">
                            <option value="10" selected>10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>

                </div>

            </div>

            {{-- TABLE --}}
            <div class="absensi-table-wrapper">

                <table class="table absensi-table">

                    <thead>
                        <tr>
                            <th style="width:35px">#</th>
                            <th>Tanggal</th>
                            <th>Guru</th>
                            <th>Jam Masuk</th>
                            <th>Jam Pulang</th>
                            <th>Face ID Masuk</th>
                            <th>Face ID Pulang</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody id="absensiTable">
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <div class="spinner-border spinner-border-sm text-primary"></div>
                                <span class="ms-2">Memuat data...</span>
                            </td>
                        </tr>
                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div id="pagination" class="absensi-pagination"></div>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
const absensiUrl = @json(route('kepsek.monitoring.absensiGuru'));

async function loadAbsensi(url = absensiUrl) {

    const mulai = document.getElementById('mulai').value;
    const selesai = document.getElementById('selesai').value;
    const status = document.getElementById('status').value;
    const perPage = document.getElementById('perPage').value;

    const target = new URL(url, window.location.origin);

    // Filter tetap dipertahankan ketika berpindah halaman
    target.searchParams.set('tanggal_mulai', mulai);
    target.searchParams.set('tanggal_selesai', selesai);
    target.searchParams.set('status', status);
    target.searchParams.set('per_page', perPage);

    const table = document.getElementById('absensiTable');

    table.innerHTML = `
        <tr>
            <td colspan="9" class="text-center py-5">
                <div class="spinner-border spinner-border-sm text-primary"></div>
                <span class="ms-2 text-muted">Memuat data absensi...</span>
            </td>
        </tr>
    `;

    try {

        const response = await fetch(target.toString(), {
            headers: {
                Accept: 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error('Gagal mengambil absensi');
        }

        const result = await response.json();
        const data = result.data;
        const items = data.data || [];

        table.innerHTML = items.length
            ? items.map((a, i) => `

                <tr>

                    <td class="text-muted">
                        ${(data.from || 0) + i}
                    </td>

                    <td>
                        <strong>${escapeHtml(a.tanggal || '-')}</strong>
                    </td>

                    <td>
                        <span class="absensi-guru">
                            ${escapeHtml(a.nama_guru || '-')}
                        </span>

                        <span class="absensi-nip">
                            NIP: ${escapeHtml(a.nip || '-')}
                        </span>
                    </td>

                    <td>
                        <span class="absensi-time">
                            ${escapeHtml(a.jam_masuk || '-')}
                        </span>

                        ${
                            a.foto_masuk
                            ? `
                                <br>
                                <a class="absensi-link"
                                   href="/storage/${encodeURIComponent(a.foto_masuk)}"
                                   target="_blank"
                                   rel="noopener noreferrer">
                                    <i class="bi bi-camera"></i>
                                    Foto masuk
                                </a>
                              `
                            : ''
                        }
                    </td>

                    <td>
                        <span class="absensi-time">
                            ${escapeHtml(a.jam_pulang || '-')}
                        </span>

                        ${
                            a.foto_pulang
                            ? `
                                <br>
                                <a class="absensi-link"
                                   href="/storage/${encodeURIComponent(a.foto_pulang)}"
                                   target="_blank"
                                   rel="noopener noreferrer">
                                    <i class="bi bi-camera"></i>
                                    Foto pulang
                                </a>
                              `
                            : ''
                        }
                    </td>

                    <td>
                        ${
                            a.confidence_masuk != null
                            ? `
                                <span class="absensi-face">
                                    <i class="bi bi-check-circle-fill"></i>
                                    ${Number(a.confidence_masuk).toFixed(2)}
                                </span>
                              `
                            : '-'
                        }
                    </td>

                    <td>
                        ${
                            a.confidence_pulang != null
                            ? `
                                <span class="absensi-face">
                                    <i class="bi bi-check-circle-fill"></i>
                                    ${Number(a.confidence_pulang).toFixed(2)}
                                </span>
                              `
                            : '-'
                        }
                    </td>

                    <td>
                        <div class="absensi-location">

                            ${
                                a.latitude_masuk != null &&
                                a.longitude_masuk != null
                                ? `
                                    <a class="absensi-link"
                                       href="https://www.google.com/maps?q=${encodeURIComponent(a.latitude_masuk)},${encodeURIComponent(a.longitude_masuk)}"
                                       target="_blank"
                                       rel="noopener noreferrer">
                                        <i class="bi bi-geo-alt-fill"></i>
                                        Lokasi Masuk
                                    </a>
                                  `
                                : ''
                            }

                            ${
                                a.latitude_pulang != null &&
                                a.longitude_pulang != null
                                ? `
                                    <a class="absensi-link"
                                       href="https://www.google.com/maps?q=${encodeURIComponent(a.latitude_pulang)},${encodeURIComponent(a.longitude_pulang)}"
                                       target="_blank"
                                       rel="noopener noreferrer">
                                        <i class="bi bi-geo-alt-fill"></i>
                                        Lokasi Pulang
                                    </a>
                                  `
                                : ''
                            }

                            ${
                                a.latitude_masuk == null &&
                                a.longitude_masuk == null &&
                                a.latitude_pulang == null &&
                                a.longitude_pulang == null
                                ? '-'
                                : ''
                            }

                        </div>
                    </td>

                    <td>
                        <span class="status-badge status-${escapeHtml(a.status)}">
                            ${escapeHtml((a.status || '-').replace('_', ' '))}
                        </span>
                    </td>

                </tr>

            `).join('')

            : `
                <tr>
                    <td colspan="9" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                        Tidak ada data absensi.
                    </td>
                </tr>
            `;

        renderPagination(data);

    } catch (error) {

        console.error(error);

        table.innerHTML = `
            <tr>
                <td colspan="9" class="text-center text-danger py-5">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    Gagal memuat data absensi.
                </td>
            </tr>
        `;
    }
}


// RESET FILTER
function resetFilter() {

    document.getElementById('mulai').value = '';
    document.getElementById('selesai').value = '';
    document.getElementById('status').value = '';
    document.getElementById('perPage').value = '10';

    loadAbsensi();
}


// PAGINATION
function renderPagination(data) {

    const el = document.getElementById('pagination');

    if (!data.last_page || data.last_page <= 1) {
        el.innerHTML = `
            <div class="absensi-pagination-info">
                Menampilkan ${data.from || 0} - ${data.to || 0}
                dari ${data.total || 0} data
            </div>
        `;
        return;
    }

    let html = `
        <div class="absensi-pagination-info">
            Menampilkan ${data.from || 0} - ${data.to || 0}
            dari ${data.total} data
        </div>

        <nav>
            <ul class="pagination">
    `;

    // Previous
    html += `
        <li class="page-item ${data.current_page === 1 ? 'disabled' : ''}">
            <button class="page-link"
                    data-page="${data.prev_page_url || ''}"
                    ${!data.prev_page_url ? 'disabled' : ''}>
                <i class="bi bi-chevron-left"></i>
            </button>
        </li>
    `;

    // Page numbers
    for (let i = 1; i <= data.last_page; i++) {

        if (
            i === 1 ||
            i === data.last_page ||
            Math.abs(i - data.current_page) <= 2
        ) {

            html += `
                <li class="page-item ${i === data.current_page ? 'active' : ''}">
                    <button class="page-link" data-page="${i}">
                        ${i}
                    </button>
                </li>
            `;

        } else if (Math.abs(i - data.current_page) === 3) {

            html += `
                <li class="page-item disabled">
                    <span class="page-link">...</span>
                </li>
            `;
        }
    }

    // Next
    html += `
        <li class="page-item ${data.current_page === data.last_page ? 'disabled' : ''}">
            <button class="page-link"
                    data-page="${data.next_page_url || ''}"
                    ${!data.next_page_url ? 'disabled' : ''}>
                <i class="bi bi-chevron-right"></i>
            </button>
        </li>
    `;

    html += `
            </ul>
        </nav>
    `;

    el.innerHTML = html;

    el.querySelectorAll('[data-page]').forEach(button => {

        button.addEventListener('click', () => {

            const page = button.dataset.page;

            if (!page) return;

            const url = new URL(absensiUrl, window.location.origin);

            url.searchParams.set('page', page);

            loadAbsensi(url.toString());
        });

    });
}


// ESCAPE HTML
function escapeHtml(value) {

    return String(value ?? '').replace(/[&<>"']/g, c => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[c]);
}


// EVENT LISTENERS
document.getElementById('perPage').addEventListener('change', () => {
    loadAbsensi();
});

document.getElementById('selesai').addEventListener('change', () => {

    const mulai = document.getElementById('mulai').value;
    const selesai = document.getElementById('selesai').value;

    if (mulai && selesai && selesai < mulai) {
        alert('Tanggal selesai tidak boleh lebih awal dari tanggal mulai.');
        document.getElementById('selesai').value = '';
        return;
    }

    loadAbsensi();
});

document.getElementById('mulai').addEventListener('change', () => {

    const mulai = document.getElementById('mulai').value;
    const selesai = document.getElementById('selesai').value;

    if (mulai && selesai && mulai > selesai) {
        alert('Tanggal mulai tidak boleh lebih akhir dari tanggal selesai.');
        document.getElementById('mulai').value = '';
        return;
    }

    loadAbsensi();
});


// LOAD DATA AWAL
loadAbsensi();

</script>
@endpush
