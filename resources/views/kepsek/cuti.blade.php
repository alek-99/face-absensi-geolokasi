
@extends('layouts.kepsek')

@section('title', 'Monitoring Izin dan Cuti')
@section('page-title', 'Monitoring Izin dan Cuti')

@push('styles')
<style>
    .monitor-page { font-size: 13px; }

    .monitor-stat {
        border: 1px solid #eee;
        border-radius: 5px;
        transition: .2s;
    }

    .monitor-stat:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,.06);
    }

    .stat-icon {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 5px;
        font-size: 17px;
    }

    .stat-number {
        font-size: 25px;
        font-weight: 700;
        margin: 7px 0 0;
    }

    .stat-label {
        font-size: 11px;
        color: #777;
    }

    .monitor-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
    }

    .monitor-toolbar-left,
    .monitor-toolbar-right {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .monitor-toolbar .form-select {
        width: 175px;
        height: 34px;
        font-size: 12px;
        border-radius: 3px;
    }

    .monitor-toolbar .btn {
        height: 34px;
        font-size: 12px;
        font-weight: 600;
        border-radius: 3px;
        padding: 6px 12px;
    }

    .monitor-results {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
    }

    .monitor-results select {
        width: 65px;
        height: 34px;
        font-size: 12px;
    }

    .monitor-table-wrapper {
        overflow-x: auto;
        border: 1px solid #e5e5e5;
    }

    .monitor-table {
        width: 100%;
        min-width: 950px;
        margin-bottom: 0;
        font-size: 11px;
        color: #444;
    }

    .monitor-table thead th {
        background: #303030;
        color: #fff;
        font-size: 10px;
        font-weight: 600;
        padding: 13px 10px;
        white-space: nowrap;
        border: none;
    }

    .monitor-table tbody td {
        padding: 10px;
        height: 48px;
        vertical-align: middle;
        border-bottom: 1px solid #e9e9e9;
    }

    .monitor-table tbody tr:hover {
        background: #f8f9fa;
    }

    .monitor-guru {
        font-weight: 600;
        color: #333;
        white-space: nowrap;
    }

    .monitor-sub {
        display: block;
        font-size: 10px;
        color: #999;
        margin-top: 3px;
    }

    .monitor-reason {
        min-width: 180px;
        max-width: 260px;
        white-space: normal;
        line-height: 1.6;
    }

    .status-badge {
        display: inline-block;
        padding: 4px 9px;
        border-radius: 3px;
        font-size: 10px;
        font-weight: 600;
        text-transform: capitalize;
        white-space: nowrap;
    }

    .status-pending {
        background: #fff2dc;
        color: #c47b12;
    }

    .status-disetujui {
        background: #e5f7ed;
        color: #23945b;
    }

    .status-ditolak {
        background: #fdeaea;
        color: #d94c4c;
    }

    .jenis-badge {
        display: inline-block;
        padding: 4px 8px;
        background: #edf4fb;
        color: #397ba9;
        border-radius: 3px;
        font-size: 10px;
        font-weight: 600;
        text-transform: capitalize;
        white-space: nowrap;
    }

    .monitor-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding-top: 15px;
    }

    .monitor-pagination-info {
        color: #777;
        font-size: 11px;
    }

    .monitor-pagination .pagination {
        margin: 0;
        gap: 3px;
    }

    .monitor-pagination .page-link {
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

    .monitor-pagination .page-item.active .page-link {
        background: #75b9e7;
        color: #fff;
    }

    .monitor-pagination .page-item.disabled .page-link {
        color: #bbb;
    }

    @media(max-width:768px) {
        .monitor-toolbar-left,
        .monitor-toolbar-right {
            width: 100%;
        }

        .monitor-toolbar-left > * {
            flex: 1;
            min-width: 120px;
        }

        .monitor-toolbar .form-select {
            width: auto;
        }

        .monitor-pagination {
            justify-content: center;
        }
    }
</style>
@endpush

@section('content')

<div class="monitor-page">

    <div class="mb-4">
        <h4 class="page-heading">Pengajuan Izin dan Cuti Guru</h4>
        <p class="page-description">
            Pantau seluruh pengajuan dan status persetujuan guru.
        </p>
    </div>

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-6 col-lg-3">
            <div class="card monitor-stat h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">Total Pengajuan</div>
                            <h3 class="stat-number" id="total">0</h3>
                        </div>
                        <div class="stat-icon bg-primary-subtle text-primary">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card monitor-stat h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">Pending</div>
                            <h3 class="stat-number text-warning" id="pending">0</h3>
                        </div>
                        <div class="stat-icon bg-warning-subtle text-warning">
                            <i class="bi bi-clock-history"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card monitor-stat h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">Disetujui</div>
                            <h3 class="stat-number text-success" id="disetujui">0</h3>
                        </div>
                        <div class="stat-icon bg-success-subtle text-success">
                            <i class="bi bi-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card monitor-stat h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">Ditolak</div>
                            <h3 class="stat-number text-danger" id="ditolak">0</h3>
                        </div>
                        <div class="stat-icon bg-danger-subtle text-danger">
                            <i class="bi bi-x-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- TABEL --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-3">

            <div class="monitor-toolbar">

                <div class="monitor-toolbar-left">

                    <select id="jenis" class="form-select">
                        <option value="">Semua Jenis</option>
                        <option value="izin">Izin</option>
                        <option value="sakit">Sakit</option>
                        <option value="cuti">Cuti</option>
                        <option value="tugas_luar">Tugas Luar</option>
                    </select>

                    <select id="status" class="form-select">
                        <option value="">Semua Persetujuan</option>
                        <option value="pending">Pending</option>
                        <option value="disetujui">Disetujui</option>
                        <option value="ditolak">Ditolak</option>
                    </select>

                    <button type="button"
                            onclick="loadCuti()"
                            class="btn btn-primary">
                        <i class="bi bi-funnel me-1"></i> FILTER
                    </button>

                    <button type="button"
                            onclick="resetCuti()"
                            class="btn btn-light border">
                        <i class="bi bi-arrow-counterclockwise"></i> RESET
                    </button>

                </div>

                <div class="monitor-toolbar-right">
                    <div class="monitor-results">
                        <span>Results</span>
                        <select id="perPage" class="form-select">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                </div>

            </div>

            <div class="monitor-table-wrapper">
                <table class="table monitor-table">

                    <thead>
                        <tr>
                            <th style="width:35px">#</th>
                            <th>Guru</th>
                            <th>Jenis</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Alasan</th>
                            <th>Bukti</th>
                            <th>Persetujuan</th>
                            <th>Disetujui Oleh</th>
                        </tr>
                    </thead>

                    <tbody id="cutiTable">
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <div class="spinner-border spinner-border-sm text-primary"></div>
                                Memuat data...
                            </td>
                        </tr>
                    </tbody>

                </table>
            </div>

            <div id="pagination" class="monitor-pagination"></div>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
const cutiUrl = @json(route('kepsek.monitoring.cuti'));

async function loadCuti(url = cutiUrl) {

    const target = new URL(url, window.location.origin);

    target.searchParams.set('jenis', document.getElementById('jenis').value);
    target.searchParams.set('status', document.getElementById('status').value);
    target.searchParams.set('per_page', document.getElementById('perPage').value);

    const table = document.getElementById('cutiTable');

    table.innerHTML = `
        <tr>
            <td colspan="9" class="text-center py-5">
                <div class="spinner-border spinner-border-sm text-primary"></div>
                Memuat data...
            </td>
        </tr>
    `;

    try {

        const response = await fetch(target.toString(), {
            headers: { Accept: 'application/json' }
        });

        if (!response.ok) throw new Error('Gagal mengambil pengajuan');

        const result = await response.json();
        const data = result.data;
        const items = data.data || [];

        document.getElementById('total').textContent = result.summary?.total ?? 0;
        document.getElementById('pending').textContent = result.summary?.pending ?? 0;
        document.getElementById('disetujui').textContent = result.summary?.disetujui ?? 0;
        document.getElementById('ditolak').textContent = result.summary?.ditolak ?? 0;

        table.innerHTML = items.length
            ? items.map((c, i) => `

                <tr>

                    <td class="text-muted">
                        ${(data.from || 0) + i}
                    </td>

                    <td>
                        <strong class="monitor-guru">
                            ${escapeHtml(c.nama_guru || '-')}
                        </strong>
                        <small class="monitor-sub">
                            NIP: ${escapeHtml(c.nip || '-')}
                        </small>
                    </td>

                    <td>
                        <span class="jenis-badge">
                            ${escapeHtml((c.jenis || '-').replace('_', ' '))}
                        </span>
                    </td>

                    <td>${escapeHtml(c.tanggal_mulai || '-')}</td>

                    <td>${escapeHtml(c.tanggal_selesai || '-')}</td>

                    <td>
                        <div class="monitor-reason">
                            ${escapeHtml(c.alasan || '-')}
                        </div>
                    </td>

                    <td>
                        ${
                            c.bukti_dokumen
                            ? `
                                <a href="/storage/${encodeURIComponent(c.bukti_dokumen)}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="btn btn-sm btn-light border">
                                    <i class="bi bi-file-earmark-pdf text-danger"></i>
                                    Lihat
                                </a>
                              `
                            : '<span class="text-muted">-</span>'
                        }
                    </td>

                    <td>
                        <span class="status-badge status-${escapeHtml(c.status_persetujuan)}">
                            ${escapeHtml(c.status_persetujuan || '-')}
                        </span>
                    </td>

                    <td>
                        ${escapeHtml(c.nama_approver || '-')}
                    </td>

                </tr>

            `).join('')

            : `
                <tr>
                    <td colspan="9" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                        Belum ada pengajuan.
                    </td>
                </tr>
            `;

        renderCutiPagination(data);

    } catch (error) {

        console.error(error);

        table.innerHTML = `
            <tr>
                <td colspan="9" class="text-center text-danger py-5">
                    Gagal memuat data pengajuan.
                </td>
            </tr>
        `;
    }
}

function resetCuti() {
    document.getElementById('jenis').value = '';
    document.getElementById('status').value = '';
    document.getElementById('perPage').value = '10';
    loadCuti();
}

function renderCutiPagination(data) {

    const el = document.getElementById('pagination');

    if (!data.last_page) {
        el.innerHTML = '';
        return;
    }

    let html = `
        <div class="monitor-pagination-info">
            Menampilkan ${data.from || 0} - ${data.to || 0}
            dari ${data.total} data
        </div>

        <nav>
            <ul class="pagination">
    `;

    html += `
        <li class="page-item ${!data.prev_page_url ? 'disabled' : ''}">
            <button class="page-link"
                    data-page="${data.prev_page_url || ''}"
                    ${!data.prev_page_url ? 'disabled' : ''}>
                <i class="bi bi-chevron-left"></i>
            </button>
        </li>
    `;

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

    html += `
        <li class="page-item ${!data.next_page_url ? 'disabled' : ''}">
            <button class="page-link"
                    data-page="${data.next_page_url || ''}"
                    ${!data.next_page_url ? 'disabled' : ''}>
                <i class="bi bi-chevron-right"></i>
            </button>
        </li>
    `;

    html += '</ul></nav>';

    el.innerHTML = html;

    el.querySelectorAll('[data-page]').forEach(button => {
        button.addEventListener('click', () => {

            const page = button.dataset.page;

            if (!page) return;

            if (/^\d+$/.test(page)) {
                const url = new URL(cutiUrl, window.location.origin);
                url.searchParams.set('page', page);
                loadCuti(url.toString());
            } else {
                loadCuti(page);
            }
        });
    });
}

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, c => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[c]);
}

document.getElementById('perPage').addEventListener('change', () => loadCuti());

loadCuti();
</script>
@endpush
