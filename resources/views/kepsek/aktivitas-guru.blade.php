
@extends('layouts.kepsek')

@section('title', 'Log Aktivitas Guru')
@section('page-title', 'Log Aktivitas Guru')

@section('content')

<div class="mb-4">
    <h4 class="page-heading">Log Aktivitas Guru</h4>
    <p class="page-description">Riwayat aktivitas dan tindakan yang dilakukan oleh guru di sistem.</p>
</div>

<div class="card mb-4">
    <div class="card-body">
        <div class="row g-2">
            <div class="col-md-3">
                <input type="date" id="mulai" class="form-control">
            </div>

            <div class="col-md-3">
                <input type="date" id="selesai" class="form-control">
            </div>

            <div class="col-md-3">
                <select id="aktivitas" class="form-select">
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
            </div>

            <div class="col-md-3">
                <button onclick="loadAktivitas()" class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i> Filter Aktivitas
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong>Riwayat Aktivitas</strong>
        <button class="btn btn-sm btn-light border" onclick="loadAktivitas()">
            <i class="bi bi-arrow-clockwise"></i> Refresh
        </button>
    </div>

    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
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
                <tr><td colspan="7" class="text-center py-5">Memuat data...</td></tr>
            </tbody>
        </table>
    </div>

    <div class="card-body">
        <div id="pagination"></div>
    </div>
</div>

@endsection

@push('scripts')
<script>
const aktivitasUrl = @json(route('kepsek.monitoring.aktivitasGuru'));

async function loadAktivitas(url = aktivitasUrl) {
    const params = new URLSearchParams();

    if (document.getElementById('mulai').value)
        params.set('tanggal_mulai', document.getElementById('mulai').value);

    if (document.getElementById('selesai').value)
        params.set('tanggal_selesai', document.getElementById('selesai').value);

    if (document.getElementById('aktivitas').value)
        params.set('aktivitas', document.getElementById('aktivitas').value);

    const target = url === aktivitasUrl ? `${url}?${params}` : url;

    document.getElementById('aktivitasTable').innerHTML =
        '<tr><td colspan="7" class="text-center py-5">Memuat aktivitas...</td></tr>';

    try {
        const response = await fetch(target, {
            headers: { Accept: 'application/json' }
        });

        if (!response.ok) throw new Error('Gagal mengambil aktivitas');

        const result = await response.json();
        const data = result.data;

        document.getElementById('aktivitasTable').innerHTML = data.data.length
            ? data.data.map(a => `
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="user-avatar">
                                ${escapeHtml(a.nama_guru?.charAt(0) || 'G')}
                            </div>
                            <strong>${escapeHtml(a.nama_guru)}</strong>
                        </div>
                    </td>
                    <td>${escapeHtml(a.nip)}</td>
                    <td>
                        <span class="badge bg-primary-subtle text-primary">
                            ${escapeHtml(a.aktivitas)}
                        </span>
                    </td>
                    <td style="min-width:180px">${escapeHtml(a.deskripsi || '-')}</td>
                    <td>${escapeHtml(a.ip_address || '-')}</td>
                    <td style="min-width:150px">
                        <span title="${escapeHtml(a.user_agent || '')}">
                            ${escapeHtml((a.user_agent || '-').substring(0, 45))}
                        </span>
                    </td>
                    <td style="white-space:nowrap">
                        ${formatDate(a.created_at)}
                    </td>
                </tr>
            `).join('')
            : '<tr><td colspan="7" class="text-center py-5 text-muted">Belum ada aktivitas guru.</td></tr>';

        renderPagination('pagination', data, loadAktivitas);

    } catch (error) {
        console.error(error);
        document.getElementById('aktivitasTable').innerHTML =
            '<tr><td colspan="7" class="text-center text-danger py-5">Gagal memuat aktivitas.</td></tr>';
    }
}

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, c => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;',
        '"': '&quot;', "'": '&#039;'
    })[c]);
}

function formatDate(value) {
    return value ? new Date(value).toLocaleString('id-ID') : '-';
}

function renderPagination(id, data, callback) {
    const el = document.getElementById(id);

    el.innerHTML = `
        <div class="d-flex justify-content-between align-items-center">
            <small class="text-muted">${data.from || 0} - ${data.to || 0} dari ${data.total}</small>
            <div class="d-flex gap-2">
                <button class="btn btn-sm btn-light border" id="prev" ${!data.prev_page_url ? 'disabled' : ''}>Sebelumnya</button>
                <span class="align-self-center">${data.current_page}/${data.last_page}</span>
                <button class="btn btn-sm btn-light border" id="next" ${!data.next_page_url ? 'disabled' : ''}>Selanjutnya</button>
            </div>
        </div>
    `;

    document.getElementById('prev').onclick = () => {
        if (data.prev_page_url) callback(data.prev_page_url);
    };

    document.getElementById('next').onclick = () => {
        if (data.next_page_url) callback(data.next_page_url);
    };
}

loadAktivitas();
</script>
@endpush
