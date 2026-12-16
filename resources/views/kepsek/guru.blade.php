
@extends('layouts.kepsek')

@section('title', 'Monitoring Guru')
@section('page-title', 'Monitoring Guru')

@push('styles')
<style>
    .guru-page {
        font-size: 13px;
    }

    .guru-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
    }

    .guru-toolbar-left,
    .guru-toolbar-right {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .guru-toolbar .btn {
        font-size: 12px;
        font-weight: 600;
        border-radius: 3px;
        padding: 7px 12px;
    }

    .guru-search {
        display: flex;
        height: 34px;
        width: 240px;
    }

    .guru-search .form-control {
        font-size: 12px;
        border-radius: 0;
        border: 1px solid #ddd;
    }

    .guru-search .btn {
        border-radius: 0;
        padding: 5px 12px;
    }

    .guru-results {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
    }

    .guru-results select {
        width: 65px;
        height: 34px;
        font-size: 12px;
        border-radius: 3px;
    }

    .guru-table-wrapper {
        overflow-x: auto;
        border: 1px solid #e5e5e5;
        background: #fff;
    }

    .guru-table {
        width: 100%;
        min-width: 850px;
        margin-bottom: 0;
        border-collapse: collapse;
        font-size: 11px;
        color: #444;
    }

    .guru-table thead th {
        background: #303030;
        color: #fff;
        font-size: 10px;
        font-weight: 600;
        padding: 13px 10px;
        white-space: nowrap;
        border: none;
        vertical-align: middle;
    }

    .guru-table tbody td {
        padding: 7px 10px;
        height: 42px;
        vertical-align: middle;
        border-bottom: 1px solid #e9e9e9;
        white-space: nowrap;
    }

    .guru-table tbody tr:hover {
        background: #f8f9fa;
    }

    .guru-number {
        color: #999;
        width: 35px;
    }

    .guru-avatar {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e8f1ff;
        color: #2675c7;
        font-size: 11px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .guru-name {
        font-weight: 600;
        color: #333;
    }

    .guru-actions {
        display: flex;
        align-items: center;
        gap: 3px;
    }

    .guru-actions .btn {
        width: 25px;
        height: 25px;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        border: none;
        border-radius: 2px;
        color: #fff;
        font-size: 11px;
    }

    .btn-detail {
        background: #75b9e7;
    }

    .btn-detail:hover {
        background: #459bd4;
        color: white;
    }

    .status-badge {
        display: inline-block;
        padding: 4px 9px;
        font-size: 10px;
        border-radius: 3px;
        font-weight: 600;
    }

    .status-active {
        background: #e5f7ed;
        color: #23945b;
    }

    .status-inactive {
        background: #fdeaea;
        color: #d94c4c;
    }

    .guru-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding: 15px 0 5px;
    }

    .guru-pagination-info {
        color: #777;
        font-size: 11px;
    }

    .guru-pagination .pagination {
        margin: 0;
        gap: 3px;
    }

    .guru-pagination .page-link {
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

    .guru-pagination .page-item.active .page-link {
        background: #75b9e7;
        color: white;
    }

    .guru-pagination .page-link:hover {
        background: #edf4fa;
    }

    .guru-pagination .page-item.disabled .page-link {
        color: #bbb;
    }

    .guru-filter {
        width: 135px;
        height: 34px;
        font-size: 12px;
        border-radius: 0;
    }

    @media (max-width: 768px) {
        .guru-toolbar {
            align-items: flex-start;
        }

        .guru-toolbar-left,
        .guru-toolbar-right {
            width: 100%;
            flex-wrap: wrap;
        }

        .guru-search {
            flex: 1;
            width: auto;
        }

        .guru-pagination {
            justify-content: center;
        }
    }
</style>
@endpush

@section('content')

<div class="guru-page">

    <div class="mb-4">
        <h4 class="page-heading">Data Guru</h4>
        <p class="page-description">
            Pantau seluruh data dan status keaktifan guru.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-3">

            {{-- TOOLBAR --}}
            <div class="guru-toolbar">

                <div class="guru-toolbar-left">

                    <button type="button"
                            class="btn btn-light border"
                            onclick="exportGuru()">
                        <i class="bi bi-download me-1"></i>
                        EXPORT
                        <i class="bi bi-chevron-right ms-2"></i>
                    </button>

                    <div class="guru-search">
                        <input type="search"
                               id="search"
                               class="form-control"
                               placeholder="Cari nama atau NIP guru...">

                        <button class="btn btn-light border"
                                type="button"
                                onclick="loadGuru()">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>

                    <select id="status" class="form-select guru-filter">
                        <option value="">Semua Status</option>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>

                </div>

                <div class="guru-toolbar-right">
                    <div class="guru-results">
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
            <div class="guru-table-wrapper">
                <table class="table guru-table">

                    <thead>
                        <tr>
                            <th style="width:35px;">#</th>
                            <th style="width:110px;">Action</th>
                            <th>Nama Guru</th>
                            <th>NIP</th>
                            <th>Jenis Kelamin</th>
                            <th>No HP</th>
                            <th>Email</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody id="guruTable">
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div class="spinner-border spinner-border-sm text-primary"></div>
                                <span class="ms-2">Memuat data...</span>
                            </td>
                        </tr>
                    </tbody>

                </table>
            </div>

            {{-- PAGINATION --}}
            <div id="guruPagination" class="guru-pagination"></div>

        </div>
    </div>

</div>

{{-- MODAL DETAIL GURU --}}
<div class="modal fade" id="detailGuruModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <div class="modal-header">
                <h5 class="modal-title fs-6">Detail Guru</h5>
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body" id="detailGuruContent">
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary btn-sm"
                        data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
const guruUrl = @json(route('kepsek.monitoring.guru'));

let guruItems = [];

async function loadGuru(url = guruUrl) {

    const search = document.getElementById('search').value;
    const status = document.getElementById('status').value;
    const perPage = document.getElementById('perPage').value;

    const params = new URLSearchParams({
        search: search,
        status: status,
        per_page: perPage
    });

    const target = new URL(url, window.location.origin);

    // Pertahankan filter ketika berpindah halaman
    target.searchParams.set('search', search);
    target.searchParams.set('status', status);
    target.searchParams.set('per_page', perPage);

    const table = document.getElementById('guruTable');

    table.innerHTML = `
        <tr>
            <td colspan="8" class="text-center py-5">
                <div class="spinner-border spinner-border-sm text-primary"></div>
                <span class="ms-2 text-muted">Memuat data...</span>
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
            throw new Error('Gagal mengambil data guru');
        }

        const result = await response.json();

        const pagination = result.data;
        const items = pagination.data || [];

        guruItems = items;

        table.innerHTML = items.length
            ? items.map((g, i) => `

                <tr>
                    <td class="guru-number">
                        ${pagination.from + i}
                    </td>

                    <td>
                        <div class="guru-actions">

                            <button class="btn btn-detail"
                                    title="Lihat Detail"
                                    onclick="showGuru(${i})">
                                <i class="bi bi-eye"></i>
                            </button>

                        </div>
                    </td>

                    <td>
                        <div class="d-flex align-items-center gap-2">

                            ${
                                g.foto_profil
                                ? `
                                    <img src="/storage/${encodeURIComponent(g.foto_profil)}"
                                         width="28"
                                         height="28"
                                         class="rounded-circle"
                                         style="object-fit:cover">
                                  `
                                : `
                                    <div class="guru-avatar">
                                        ${escapeHtml(g.nama?.charAt(0) || 'G')}
                                    </div>
                                  `
                            }

                            <span class="guru-name">
                                ${escapeHtml(g.nama)}
                            </span>

                        </div>
                    </td>

                    <td>${escapeHtml(g.nip || '-')}</td>

                    <td>${escapeHtml(g.jenis_kelamin || '-')}</td>

                    <td>${escapeHtml(g.no_hp || '-')}</td>

                    <td>${escapeHtml(g.email || '-')}</td>

                    <td>
                        <span class="status-badge ${
                            g.is_active ? 'status-active' : 'status-inactive'
                        }">
                            ${g.is_active ? 'Aktif' : 'Nonaktif'}
                        </span>
                    </td>
                </tr>

            `).join('')

            : `
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                        Data guru tidak ditemukan.
                    </td>
                </tr>
            `;

        renderPagination(pagination);

    } catch (error) {

        console.error(error);

        table.innerHTML = `
            <tr>
                <td colspan="8" class="text-center text-danger py-5">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    Gagal memuat data guru.
                </td>
            </tr>
        `;
    }
}


// DETAIL GURU
function showGuru(index) {

    const g = guruItems[index];

    if (!g) return;

    document.getElementById('detailGuruContent').innerHTML = `

        <div class="text-center mb-4">

            ${
                g.foto_profil
                ? `
                    <img src="/storage/${encodeURIComponent(g.foto_profil)}"
                         width="75"
                         height="75"
                         class="rounded-circle mb-2"
                         style="object-fit:cover">
                  `
                : `
                    <div class="guru-avatar mx-auto mb-2"
                         style="width:75px;height:75px;font-size:25px">
                        ${escapeHtml(g.nama?.charAt(0) || 'G')}
                    </div>
                  `
            }

            <h6 class="mb-1">${escapeHtml(g.nama || '-')}</h6>

            <span class="status-badge ${
                g.is_active ? 'status-active' : 'status-inactive'
            }">
                ${g.is_active ? 'Aktif' : 'Nonaktif'}
            </span>

        </div>

        <table class="table table-sm table-bordered">

            <tr>
                <th width="40%">NIP</th>
                <td>${escapeHtml(g.nip || '-')}</td>
            </tr>

            <tr>
                <th>Jenis Kelamin</th>
                <td>${escapeHtml(g.jenis_kelamin || '-')}</td>
            </tr>

            <tr>
                <th>No HP</th>
                <td>${escapeHtml(g.no_hp || '-')}</td>
            </tr>

            <tr>
                <th>Email</th>
                <td>${escapeHtml(g.email || '-')}</td>
            </tr>

        </table>
    `;

    const modal = bootstrap.Modal.getOrCreateInstance(
        document.getElementById('detailGuruModal')
    );

    modal.show();
}


// PAGINATION
function renderPagination(data) {

    const el = document.getElementById('guruPagination');

    if (!data.last_page) {
        el.innerHTML = '';
        return;
    }

    let html = `
        <div class="guru-pagination-info">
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
                    ${!data.prev_page_url ? 'disabled' : ''}
                    data-page="${data.prev_page_url || ''}">
                <i class="bi bi-chevron-left"></i>
            </button>
        </li>
    `;

    // Nomor halaman
    for (let i = 1; i <= data.last_page; i++) {

        if (
            i === 1 ||
            i === data.last_page ||
            Math.abs(i - data.current_page) <= 2
        ) {

            html += `
                <li class="page-item ${i === data.current_page ? 'active' : ''}">
                    <button class="page-link"
                            data-page="${i}">
                        ${i}
                    </button>
                </li>
            `;

        } else if (
            Math.abs(i - data.current_page) === 3
        ) {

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
                    ${!data.next_page_url ? 'disabled' : ''}
                    data-page="${data.next_page_url || ''}">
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

            const url = new URL(guruUrl, window.location.origin);

            url.searchParams.set('page', page);

            loadGuru(url.toString());
        });

    });
}


// EXPORT CSV
function exportGuru() {

    if (!guruItems.length) {
        alert('Tidak ada data untuk diekspor.');
        return;
    }

    const headers = [
        'Nama',
        'NIP',
        'Jenis Kelamin',
        'No HP',
        'Email',
        'Status'
    ];

    const rows = guruItems.map(g => [
        g.nama,
        g.nip,
        g.jenis_kelamin,
        g.no_hp,
        g.email,
        g.is_active ? 'Aktif' : 'Nonaktif'
    ]);

    const csv = [
        headers,
        ...rows
    ].map(row =>
        row.map(value =>
            '"' + String(value ?? '').replace(/"/g, '""') + '"'
        ).join(';')
    ).join('\r\n');

    const blob = new Blob(
        ['\uFEFF' + csv],
        { type: 'text/csv;charset=utf-8;' }
    );

    const link = document.createElement('a');

    link.href = URL.createObjectURL(blob);
    link.download = 'data-guru.csv';
    link.click();

    URL.revokeObjectURL(link.href);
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
document.getElementById('search').addEventListener('keydown', e => {
    if (e.key === 'Enter') loadGuru();
});

document.getElementById('status').addEventListener('change', () => {
    loadGuru();
});

document.getElementById('perPage').addEventListener('change', () => {
    loadGuru();
});


// LOAD AWAL
loadGuru();

</script>
@endpush
    