
@extends('layouts.kepsek')

@section('title', 'Monitoring Izin dan Cuti')
@section('page-title', 'Monitoring Izin dan Cuti')

@section('content')

<div class="mb-4">
    <h4 class="page-heading">Pengajuan Izin dan Cuti Guru</h4>
    <p class="page-description">Pantau seluruh pengajuan dan status persetujuan guru.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <small class="text-muted">Total Pengajuan</small>
                <h3 class="fw-bold mt-2" id="total">0</h3>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <small class="text-muted">Pending</small>
                <h3 class="fw-bold text-warning mt-2" id="pending">0</h3>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <small class="text-muted">Disetujui</small>
                <h3 class="fw-bold text-success mt-2" id="disetujui">0</h3>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <small class="text-muted">Ditolak</small>
                <h3 class="fw-bold text-danger mt-2" id="ditolak">0</h3>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="row g-2">
            <div class="col-md-4">
                <select id="jenis" class="form-select">
                    <option value="">Semua Jenis</option>
                    <option value="izin">Izin</option>
                    <option value="sakit">Sakit</option>
                    <option value="cuti">Cuti</option>
                    <option value="tugas_luar">Tugas Luar</option>
                </select>
            </div>

            <div class="col-md-4">
                <select id="status" class="form-select">
                    <option value="">Semua Persetujuan</option>
                    <option value="pending">Pending</option>
                    <option value="disetujui">Disetujui</option>
                    <option value="ditolak">Ditolak</option>
                </select>
            </div>

            <div class="col-md-4">
                <button onclick="loadCuti()" class="btn btn-primary w-100">
                    <i class="bi bi-filter"></i> Filter
                </button>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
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
                <tr><td colspan="8" class="text-center py-5">Memuat data...</td></tr>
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
const cutiUrl = @json(route('kepsek.monitoring.cuti'));

async function loadCuti(url = cutiUrl) {
    const params = new URLSearchParams();

    if (document.getElementById('jenis').value)
        params.set('jenis', document.getElementById('jenis').value);

    if (document.getElementById('status').value)
        params.set('status', document.getElementById('status').value);

    const target = url === cutiUrl ? `${url}?${params}` : url;

    document.getElementById('cutiTable').innerHTML =
        '<tr><td colspan="8" class="text-center py-5">Memuat data...</td></tr>';

    try {
        const response = await fetch(target, {
            headers: { Accept: 'application/json' }
        });

        if (!response.ok) throw new Error('Gagal mengambil pengajuan');

        const result = await response.json();
        const data = result.data;
document.getElementById('total').textContent = result.summary.total;
document.getElementById('pending').textContent = result.summary.pending;
document.getElementById('disetujui').textContent = result.summary.disetujui;
document.getElementById('ditolak').textContent = result.summary.ditolak;

        document.getElementById('cutiTable').innerHTML = data.data.length
            ? data.data.map(c => `
                <tr>
                    <td>
                        <strong>${escapeHtml(c.nama_guru)}</strong><br>
                        <small class="text-muted">${escapeHtml(c.nip)}</small>
                    </td>
                    <td class="text-capitalize">${escapeHtml(c.jenis)}</td>
                    <td>${escapeHtml(c.tanggal_mulai)}</td>
                    <td>${escapeHtml(c.tanggal_selesai)}</td>
                    <td style="min-width:180px">${escapeHtml(c.alasan)}</td>
                    <td>
                        ${c.bukti_dokumen
                            ? `<a href="/storage/${encodeURIComponent(c.bukti_dokumen)}" target="_blank" class="btn btn-sm btn-light border"><i class="bi bi-file-earmark-pdf"></i> Lihat</a>`
                            : '-'}
                    </td>
                    <td>
                        <span class="status-badge status-${escapeHtml(c.status_persetujuan)}">
                            ${escapeHtml(c.status_persetujuan)}
                        </span>
                    </td>
                    <td>${escapeHtml(c.nama_approver || '-')}</td>
                </tr>
            `).join('')
            : '<tr><td colspan="8" class="text-center py-5 text-muted">Belum ada pengajuan.</td></tr>';

        renderPagination('pagination', data, loadCuti);

    } catch (error) {
        console.error(error);
        document.getElementById('cutiTable').innerHTML =
            '<tr><td colspan="8" class="text-center text-danger py-5">Gagal memuat data.</td></tr>';
    }
}

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, c => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;',
        '"': '&quot;', "'": '&#039;'
    })[c]);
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

loadCuti();
</script>
@endpush
