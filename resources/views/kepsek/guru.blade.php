
@extends('layouts.kepsek')

@section('title', 'Monitoring Guru')
@section('page-title', 'Monitoring Guru')

@section('content')

<div class="mb-4">
    <h4 class="page-heading">Data Guru</h4>
    <p class="page-description">Pantau seluruh data dan status keaktifan guru.</p>
</div>

<div class="card">
    <div class="card-header">
        <div class="row g-2">
            <div class="col-md-6">
                <input type="search" id="search" class="form-control"
                       placeholder="Cari nama atau NIP guru...">
            </div>

            <div class="col-md-3">
                <select id="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
            </div>

            <div class="col-md-3">
                <button class="btn btn-primary w-100" onclick="loadGuru()">
                    <i class="bi bi-search me-1"></i> Cari Data
                </button>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Guru</th>
                    <th>NIP</th>
                    <th>Jenis Kelamin</th>
                    <th>No HP</th>
                    <th>Email</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody id="guruTable">
                <tr><td colspan="7" class="text-center py-5">Memuat data...</td></tr>
            </tbody>
        </table>
    </div>

    <div class="card-body">
        <div id="guruPagination"></div>
    </div>
</div>

@endsection

@push('scripts')
<script>
const guruUrl = @json(route('kepsek.monitoring.guru'));

async function loadGuru(url = guruUrl) {
    const params = new URLSearchParams({
        search: document.getElementById('search').value,
        status: document.getElementById('status').value
    });

    const target = url.includes('?') ? url : `${url}?${params}`;

    document.getElementById('guruTable').innerHTML =
        '<tr><td colspan="7" class="text-center py-5">Memuat data...</td></tr>';

    try {
        const response = await fetch(target, {
            headers: { Accept: 'application/json' }
        });

        if (!response.ok) throw new Error('Gagal mengambil data guru');

        const result = await response.json();
        const pagination = result.data;
        const items = pagination.data || [];

        document.getElementById('guruTable').innerHTML = items.length
            ? items.map((g, i) => `
                <tr>
                    <td>${pagination.from + i}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            ${g.foto_profil
                                ? `<img src="/storage/${encodeURIComponent(g.foto_profil)}"
                                    class="rounded-circle" width="36" height="36"
                                    style="object-fit:cover">`
                                : `<div class="user-avatar">${escapeHtml(g.nama?.charAt(0) || 'G')}</div>`
                            }
                            <strong>${escapeHtml(g.nama)}</strong>
                        </div>
                    </td>
                    <td>${escapeHtml(g.nip)}</td>
                    <td>${escapeHtml(g.jenis_kelamin)}</td>
                    <td>${escapeHtml(g.no_hp)}</td>
                    <td>${escapeHtml(g.email || '-')}</td>
                    <td>
                        <span class="status-badge ${g.is_active ? 'status-hadir' : 'status-alpha'}">
                            ${g.is_active ? 'Aktif' : 'Nonaktif'}
                        </span>
                    </td>
                </tr>
            `).join('')
            : '<tr><td colspan="7" class="text-center py-5 text-muted">Data guru tidak ditemukan.</td></tr>';

        renderPagination('guruPagination', pagination, loadGuru);

    } catch (error) {
        console.error(error);
        document.getElementById('guruTable').innerHTML =
            '<tr><td colspan="7" class="text-center text-danger py-5">Gagal memuat data.</td></tr>';
    }
}

function renderPagination(elementId, data, callback) {
    const el = document.getElementById(elementId);

    if (!data.last_page || data.last_page <= 1) {
        el.innerHTML = '';
        return;
    }

    let html = `<div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <small class="text-muted">Menampilkan ${data.from || 0} - ${data.to || 0} dari ${data.total} data</small>
        <div class="d-flex gap-1">`;

    html += `<button class="btn btn-sm btn-light border" ${!data.prev_page_url ? 'disabled' : ''} data-page="${data.prev_page_url || ''}">‹</button>`;

    for (let i = 1; i <= data.last_page; i++) {
        html += `<button class="btn btn-sm ${i === data.current_page ? 'btn-primary' : 'btn-light border'}" data-page="${data.path}?page=${i}">${i}</button>`;
    }

    html += `<button class="btn btn-sm btn-light border" ${!data.next_page_url ? 'disabled' : ''} data-page="${data.next_page_url || ''}">›</button>`;
    html += '</div></div>';

    el.innerHTML = html;

    el.querySelectorAll('[data-page]').forEach(button => {
        button.addEventListener('click', () => {
            if (button.dataset.page) callback(button.dataset.page);
        });
    });
}

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, c => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;',
        '"': '&quot;', "'": '&#039;'
    })[c]);
}

document.getElementById('search').addEventListener('keydown', e => {
    if (e.key === 'Enter') loadGuru();
});

document.getElementById('status').addEventListener('change', () => loadGuru());

loadGuru();
</script>
@endpush
