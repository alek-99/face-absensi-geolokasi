
@extends('layouts.kepsek')

@section('title', 'Log Aktivitas Guru')
@section('page-title', 'Log Aktivitas Guru')

@push('styles')
<style>
    .aktivitas-page {
        font-size: 13px;
    }

    .aktivitas-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
    }

    .aktivitas-toolbar-left,
    .aktivitas-toolbar-right {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .aktivitas-toolbar .form-control,
    .aktivitas-toolbar .form-select {
        height: 34px;
        font-size: 12px;
        border-radius: 3px;
    }

    .aktivitas-toolbar .date-filter {
        width: 145px;
    }

    .aktivitas-toolbar .activity-filter {
        width: 175px;
    }

    .aktivitas-toolbar .btn {
        height: 34px;
        font-size: 11px;
        font-weight: 600;
        border-radius: 3px;
        padding: 6px 12px;
    }

    .aktivitas-results {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
    }

    .aktivitas-results select {
        width: 65px;
        height: 34px;
        font-size: 12px;
    }

    .aktivitas-table-wrapper {
        overflow-x: auto;
        border: 1px solid #e5e5e5;
        background: #fff;
    }

    .aktivitas-table {
        width: 100%;
        min-width: 1100px;
        margin-bottom: 0;
        font-size: 11px;
        color: #444;
    }

    .aktivitas-table thead th {
        background: #303030;
        color: #fff;
        font-size: 10px;
        font-weight: 600;
        padding: 13px 10px;
        white-space: nowrap;
        border: none;
        vertical-align: middle;
    }

    .aktivitas-table tbody td {
        padding: 9px 10px;
        height: 48px;
        vertical-align: middle;
        border-bottom: 1px solid #e9e9e9;
    }

    .aktivitas-table tbody tr:hover {
        background: #f8f9fa;
    }

    .aktivitas-user {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 160px;
    }

    .aktivitas-avatar {
        width: 32px;
        height: 32px;
        min-width: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e5f1ff;
        color: #3484c7;
        border-radius: 50%;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .aktivitas-name {
        font-weight: 600;
        color: #333;
    }

    .aktivitas-nip {
        display: block;
        color: #999;
        font-size: 10px;
        margin-top: 3px;
    }

    .activity-badge {
        display: inline-block;
        padding: 5px 8px;
        border-radius: 3px;
        font-size: 10px;
        font-weight: 600;
        white-space: nowrap;
    }

    .activity-login,
    .activity-absensi_masuk {
        background: #e5f7ed;
        color: #23945b;
    }

    .activity-logout {
        background: #f0f0f0;
        color: #666;
    }

    .activity-absensi_pulang {
        background: #e5f1ff;
        color: #347dc0;
    }

    .activity-pengajuan_izin,
    .activity-pengajuan_sakit {
        background: #fff2dc;
        color: #c47b12;
    }

    .activity-pengajuan_cuti,
    .activity-pengajuan_tugas_luar {
        background: #f0eaff;
        color: #7652b5;
    }

    .activity-update_profil {
        background: #e5f4f7;
        color: #278495;
    }

    .aktivitas-description {
        min-width: 180px;
        max-width: 280px;
        color: #666;
        line-height: 1.5;
    }

    .aktivitas-ip {
        font-family: monospace;
        color: #555;
        white-space: nowrap;
    }

    .aktivitas-device {
        min-width: 170px;
        max-width: 220px;
        color: #777;
        line-height: 1.5;
    }

    .aktivitas-time {
        white-space: nowrap;
        color: #555;
    }

    .aktivitas-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding-top: 15px;
    }

    .aktivitas-pagination-info {
        color: #777;
        font-size: 11px;
    }

    .aktivitas-pagination .pagination {
        margin: 0;
        gap: 3px;
    }

    .aktivitas-pagination .page-link {
        border: none;
        border-radius: 3px;
        font-size: 11px;
        min-width: 28px;
        height: 28px;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #555;
        background: transparent;
        padding: 4px 8px;
    }

    .aktivitas-pagination .page-item.active .page-link {
        background: #75b9e7;
        color: #fff;
    }

    .aktivitas-pagination .page-item.disabled .page-link {
        color: #bbb;
    }

    @media(max-width:768px) {
        .aktivitas-toolbar-left,
        .aktivitas-toolbar-right {
            width: 100%;
        }

        .aktivitas-toolbar-left > * {
            flex: 1;
            min-width: 120px;
        }

        .aktivitas-toolbar .date-filter,
        .aktivitas-toolbar .activity-filter {
            width: auto;
        }

        .aktivitas-pagination {
            justify-content: center;
        }
    }
</style>
@endpush

@section('content')

<div class="aktivitas-page">

    <div class="mb-4">
        <h4 class="page-heading">Log Aktivitas Guru</h4>
        <p class="page-description">
            Riwayat aktivitas dan tindakan yang dilakukan oleh guru di sistem.
        </p>
    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-body p-3">

            {{-- TOOLBAR FILTER --}}
            <div class="aktivitas-toolbar">

                <div class="aktivitas-toolbar-left">

                    <input type="date"
                           id="mulai"
                           class="form-control date-filter"
                           title="Tanggal mulai">

                    <input type="date"
                           id="selesai"
                           class="form-control date-filter"
                           title="Tanggal selesai">

                    <select id="aktivitas" class="form-select activity-filter">
                        <option value="">Semua Aktivitas</option>
                        <option value="login">Login</option>
                        <option value="logout">Logout</option>
                        <option value="absensi_masuk">Absensi Masuk</option>
                        <option value="absensi_pulang">Absensi Pulang</option>
                        <option value="pengajuan_izin">Pengajuan Izin</option>
                        <option value="pengajuan_sakit">Pengajuan Sakit</option>
                        <option value="pengajuan_cuti">Pengajuan Cuti</option>
                        <option value="pengajuan_tugas_luar">Tugas Luar</option>
                        <option value="update_profil">Update Profil</option>
                    </select>

                    <button type="button"
                            onclick="loadAktivitas()"
                            class="btn btn-primary">
                        <i class="bi bi-funnel me-1"></i>
                        FILTER
                    </button>

                    <button type="button"
                            onclick="resetAktivitas()"
                            class="btn btn-light border">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        RESET
                    </button>

                </div>

                <div class="aktivitas-toolbar-right">

                    <div class="aktivitas-results">
                        <span>Results</span>

                        <select id="perPage" class="form-select">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>

                    <button type="button"
                            onclick="loadAktivitas()"
                            class="btn btn-light border"
                            title="Refresh data">
                        <i class="bi bi-arrow-clockwise"></i>
                    </button>

                </div>

            </div>

            {{-- TABLE --}}
            <div class="aktivitas-table-wrapper">

                <table class="table aktivitas-table">

                    <thead>
                        <tr>
                            <th style="width:35px">#</th>
                            <th>Guru</th>
                            <th>NIP</th>
                            <th>Aktivitas</th>
                            <th>Deskripsi</th>
                            <th>IP Address</th>
                            <th>Perangkat</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>

                    <tbody id="aktivitasTable">
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div class="spinner-border spinner-border-sm text-primary"></div>
                                <span class="ms-2">Memuat aktivitas...</span>
                            </td>
                        </tr>
                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div id="pagination" class="aktivitas-pagination"></div>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
const aktivitasUrl = @json(route('kepsek.monitoring.aktivitasGuru'));

async function loadAktivitas(url = aktivitasUrl) {

    const mulai = document.getElementById('mulai').value;
    const selesai = document.getElementById('selesai').value;
    const aktivitas = document.getElementById('aktivitas').value;
    const perPage = document.getElementById('perPage').value;

    if (mulai && selesai && mulai > selesai) {
        alert('Tanggal mulai tidak boleh melebihi tanggal selesai.');
        return;
    }

    const target = new URL(url, window.location.origin);

    target.searchParams.set('tanggal_mulai', mulai);
    target.searchParams.set('tanggal_selesai', selesai);
    target.searchParams.set('aktivitas', aktivitas);
    target.searchParams.set('per_page', perPage);

    const table = document.getElementById('aktivitasTable');

    table.innerHTML = `
        <tr>
            <td colspan="8" class="text-center py-5">
                <div class="spinner-border spinner-border-sm text-primary"></div>
                <span class="ms-2">Memuat aktivitas...</span>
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
            throw new Error('Gagal mengambil aktivitas');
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
                        <div class="aktivitas-user">

                            <div class="aktivitas-avatar">
                                ${escapeHtml(a.nama_guru?.charAt(0) || 'G')}
                            </div>

                            <span class="aktivitas-name">
                                ${escapeHtml(a.nama_guru || '-')}
                            </span>

                        </div>
                    </td>

                    <td>
                        ${escapeHtml(a.nip || '-')}
                    </td>

                    <td>
                        <span class="activity-badge activity-${activityClass(a.aktivitas)}">
                            ${escapeHtml(formatActivity(a.aktivitas))}
                        </span>
                    </td>

                    <td>
                        <div class="aktivitas-description">
                            ${escapeHtml(a.deskripsi || '-')}
                        </div>
                    </td>

                    <td>
                        <span class="aktivitas-ip">
                            ${escapeHtml(a.ip_address || '-')}
                        </span>
                    </td>

                    <td>
                        <div class="aktivitas-device"
                             title="${escapeHtml(a.user_agent || '')}">
                            ${escapeHtml((a.user_agent || '-').substring(0, 55))}
                            ${(a.user_agent || '').length > 55 ? '...' : ''}
                        </div>
                    </td>

                    <td>
                        <span class="aktivitas-time">
                            ${formatDate(a.created_at)}
                        </span>
                    </td>

                </tr>

            `).join('')

            : `
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                        Belum ada aktivitas guru.
                    </td>
                </tr>
            `;

        renderAktivitasPagination(data);

    } catch (error) {

        console.error(error);

        table.innerHTML = `
            <tr>
                <td colspan="8" class="text-center text-danger py-5">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    Gagal memuat aktivitas guru.
                </td>
            </tr>
        `;
    }
}


// FORMAT AKTIVITAS
function formatActivity(value) {

    const labels = {
        login: 'Login',
        logout: 'Logout',
        absensi_masuk: 'Absensi Masuk',
        absensi_pulang: 'Absensi Pulang',
        pengajuan_izin: 'Pengajuan Izin',
        pengajuan_sakit: 'Pengajuan Sakit',
        pengajuan_cuti: 'Pengajuan Cuti',
        pengajuan_tugas_luar: 'Tugas Luar',
        update_profil: 'Update Profil'
    };

    return labels[value] || String(value || '-').replaceAll('_', ' ');
}


// CLASS BADGE
function activityClass(value) {

    const allowed = [
        'login',
        'logout',
        'absensi_masuk',
        'absensi_pulang',
        'pengajuan_izin',
        'pengajuan_sakit',
        'pengajuan_cuti',
        'pengajuan_tugas_luar',
        'update_profil'
    ];

    return allowed.includes(value) ? value : 'default';
}


// FORMAT TANGGAL
function formatDate(value) {

    if (!value) return '-';

    const date = new Date(value);

    if (isNaN(date.getTime())) return escapeHtml(value);

    return date.toLocaleString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}


// RESET FILTER
function resetAktivitas() {

    document.getElementById('mulai').value = '';
    document.getElementById('selesai').value = '';
    document.getElementById('aktivitas').value = '';
    document.getElementById('perPage').value = '10';

    loadAktivitas();
}


// PAGINATION
function renderAktivitasPagination(data) {

    const el = document.getElementById('pagination');

    if (!data.last_page) {
        el.innerHTML = '';
        return;
    }

    let html = `
        <div class="aktivitas-pagination-info">
            Menampilkan ${data.from || 0} - ${data.to || 0}
            dari ${data.total} data
        </div>

        <nav>
            <ul class="pagination">
    `;

    // Previous
    html += `
        <li class="page-item ${!data.prev_page_url ? 'disabled' : ''}">
            <button class="page-link"
                    data-page="${data.prev_page_url || ''}"
                    ${!data.prev_page_url ? 'disabled' : ''}>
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

                const url = new URL(aktivitasUrl, window.location.origin);

                url.searchParams.set('page', page);

                loadAktivitas(url.toString());

            } else {

                loadAktivitas(page);

            }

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
    loadAktivitas();
});

document.getElementById('mulai').addEventListener('change', () => {
    const selesai = document.getElementById('selesai').value;
    const mulai = document.getElementById('mulai').value;

    if (selesai && mulai > selesai) {
        alert('Tanggal mulai tidak boleh melebihi tanggal selesai.');
        return;
    }
});

document.getElementById('selesai').addEventListener('change', () => {
    const selesai = document.getElementById('selesai').value;
    const mulai = document.getElementById('mulai').value;

    if (mulai && selesai < mulai) {
        alert('Tanggal selesai tidak boleh sebelum tanggal mulai.');
    }
});


// LOAD DATA
loadAktivitas();

</script>
@endpush
