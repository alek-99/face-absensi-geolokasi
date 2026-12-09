
@extends('layouts.kepsek')

@section('title', 'Absensi Siswa')
@section('page-title', 'Monitoring Absensi Siswa')

@section('content')

<div class="mb-4">
    <h4 class="page-heading">Monitoring Absensi Siswa</h4>
    <p class="page-description">Pantau kehadiran siswa berdasarkan jadwal pembelajaran.</p>
</div>

<div class="card">
    <div class="card-header">
        <div class="row g-2">
            <div class="col-md-3">
                <input type="date" id="mulai" class="form-control">
            </div>

            <div class="col-md-3">
                <input type="date" id="selesai" class="form-control">
            </div>

            <div class="col-md-3">
                <select id="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="Hadir">Hadir</option>
                    <option value="Izin">Izin</option>
                    <option value="Sakit">Sakit</option>
                    <option value="Alfa">Alfa</option>
                </select>
            </div>

            <div class="col-md-3">
                <button onclick="loadSiswa()" class="btn btn-primary w-100">
                    <i class="bi bi-filter me-1"></i> Filter
                </button>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama Siswa</th>
                    <th>NISN</th>
                    <th>NIPD</th>
                    <th>Kelas</th>
                    <th>Guru</th>
                    <th>Jadwal</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                </tr>
            </thead>

            <tbody id="siswaTable">
                <tr><td colspan="10" class="text-center py-5">Memuat data...</td></tr>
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
const siswaUrl = @json(route('kepsek.monitoring.absensiSiswa'));

async function loadSiswa(url = siswaUrl) {
    const params = new URLSearchParams();

    if (document.getElementById('mulai').value)
        params.set('tanggal_mulai', document.getElementById('mulai').value);

    if (document.getElementById('selesai').value)
        params.set('tanggal_selesai', document.getElementById('selesai').value);

    if (document.getElementById('status').value)
        params.set('status', document.getElementById('status').value);

    const target = url === siswaUrl ? `${url}?${params}` : url;

    document.getElementById('siswaTable').innerHTML =
        '<tr><td colspan="10" class="text-center py-5">Memuat data...</td></tr>';

    try {
        const response = await fetch(target, {
            headers: { Accept: 'application/json' }
        });

        if (!response.ok) throw new Error('Gagal mengambil absensi siswa');

        const result = await response.json();
        const data = result.data;

        document.getElementById('siswaTable').innerHTML = data.data.length
            ? data.data.map((s, i) => `
                <tr>
                    <td>${(data.from || 1) + i}</td>
                    <td>${escapeHtml(s.tanggal)}</td>
                    <td><strong>${escapeHtml(s.nama_siswa)}</strong></td>
                    <td>${escapeHtml(s.nisn)}</td>
                    <td>${escapeHtml(s.nipd)}</td>
                    <td>${escapeHtml(s.nama_kelas || '-')}</td>
                    <td>${escapeHtml(s.nama_guru || '-')}</td>
                    <td>${escapeHtml(s.jadwal_id)}</td>
                    <td>
                        <span class="status-badge status-${statusClass(s.status)}">
                            ${escapeHtml(s.status)}
                        </span>
                    </td>
                    <td>${escapeHtml(s.keterangan || '-')}</td>
                </tr>
            `).join('')
            : '<tr><td colspan="10" class="text-center py-5 text-muted">Data absensi tidak ditemukan.</td></tr>';

        renderPagination('pagination', data, loadSiswa);

    } catch (error) {
        console.error(error);
        document.getElementById('siswaTable').innerHTML =
            '<tr><td colspan="10" class="text-center text-danger py-5">Gagal memuat data.</td></tr>';
    }
}

function statusClass(status) {
    const map = {
        'Hadir': 'hadir',
        'Izin': 'izin',
        'Sakit': 'sakit',
        'Alfa': 'alpha'
    };

    return map[status] || '';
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

loadSiswa();
</script>
@endpush
