
@extends('layouts.kepsek')

@section('title', 'Absensi Guru')
@section('page-title', 'Monitoring Absensi Guru')

@section('content')

<div class="mb-4">
    <h4 class="page-heading">Monitoring Absensi Guru</h4>
    <p class="page-description">Pantau kehadiran, keterlambatan, lokasi dan verifikasi wajah guru.</p>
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
                    <option value="hadir">Hadir</option>
                    <option value="terlambat">Terlambat</option>
                    <option value="izin">Izin</option>
                    <option value="sakit">Sakit</option>
                    <option value="cuti">Cuti</option>
                    <option value="tugas_luar">Tugas Luar</option>
                    <option value="alpha">Alpha</option>
                </select>
            </div>

            <div class="col-md-3">
                <button onclick="loadAbsensi()" class="btn btn-primary w-100">
                    <i class="bi bi-filter me-1"></i> Filter
                </button>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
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
const absensiUrl = @json(route('kepsek.monitoring.absensiGuru'));

async function loadAbsensi(url = absensiUrl) {
    const params = new URLSearchParams();

    if (document.getElementById('mulai').value)
        params.set('tanggal_mulai', document.getElementById('mulai').value);

    if (document.getElementById('selesai').value)
        params.set('tanggal_selesai', document.getElementById('selesai').value);

    if (document.getElementById('status').value)
        params.set('status', document.getElementById('status').value);

    const target = url === absensiUrl
        ? `${url}?${params}`
        : url;

    document.getElementById('absensiTable').innerHTML =
        '<tr><td colspan="8" class="text-center py-5">Memuat data...</td></tr>';

    try {
        const response = await fetch(target, {
            headers: { Accept: 'application/json' }
        });

        if (!response.ok) throw new Error('Gagal mengambil absensi');

        const result = await response.json();
        const data = result.data;

        document.getElementById('absensiTable').innerHTML = data.data.length
            ? data.data.map(a => `
                <tr>
                    <td>${escapeHtml(a.tanggal)}</td>
                    <td>
                        <strong>${escapeHtml(a.nama_guru)}</strong><br>
                        <small class="text-muted">${escapeHtml(a.nip)}</small>
                    </td>
                    <td>
                        ${escapeHtml(a.jam_masuk || '-')}
                        ${a.foto_masuk ? `<br><a target="_blank" href="/storage/${encodeURIComponent(a.foto_masuk)}">Foto masuk</a>` : ''}
                    </td>
                    <td>
                        ${escapeHtml(a.jam_pulang || '-')}
                        ${a.foto_pulang ? `<br><a target="_blank" href="/storage/${encodeURIComponent(a.foto_pulang)}">Foto pulang</a>` : ''}
                    </td>
                    <td>${a.confidence_masuk != null ? Number(a.confidence_masuk).toFixed(2) : '-'}</td>
                    <td>${a.confidence_pulang != null ? Number(a.confidence_pulang).toFixed(2) : '-'}</td>
                    <td>
                        ${a.latitude_masuk && a.longitude_masuk
                            ? `<a target="_blank" href="https://www.google.com/maps?q=${encodeURIComponent(a.latitude_masuk)},${encodeURIComponent(a.longitude_masuk)}"><i class="bi bi-geo-alt"></i> Masuk</a>`
                            : '-'
                        }
                        ${a.latitude_pulang && a.longitude_pulang
                            ? `<br><a target="_blank" href="https://www.google.com/maps?q=${encodeURIComponent(a.latitude_pulang)},${encodeURIComponent(a.longitude_pulang)}"><i class="bi bi-geo-alt"></i> Pulang</a>`
                            : ''
                        }
                    </td>
                    <td>
                        <span class="status-badge status-${escapeHtml(a.status)}">
                            ${escapeHtml(a.status)}
                        </span>
                    </td>
                </tr>
            `).join('')
            : '<tr><td colspan="8" class="text-center py-5 text-muted">Tidak ada data absensi.</td></tr>';

        renderPagination('pagination', data, loadAbsensi);

    } catch (error) {
        console.error(error);
        document.getElementById('absensiTable').innerHTML =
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
            <small class="text-muted">
                ${data.from || 0} - ${data.to || 0} dari ${data.total} data
            </small>
            <div class="d-flex gap-2">
                <button class="btn btn-sm btn-light border"
                    ${!data.prev_page_url ? 'disabled' : ''}
                    id="prevPage">Sebelumnya</button>
                <span class="align-self-center">${data.current_page} / ${data.last_page}</span>
                <button class="btn btn-sm btn-light border"
                    ${!data.next_page_url ? 'disabled' : ''}
                    id="nextPage">Selanjutnya</button>
            </div>
        </div>
    `;

    document.getElementById('prevPage')?.addEventListener('click', () => {
        if (data.prev_page_url) callback(data.prev_page_url);
    });

    document.getElementById('nextPage')?.addEventListener('click', () => {
        if (data.next_page_url) callback(data.next_page_url);
    });
}

loadAbsensi();
</script>
@endpush
