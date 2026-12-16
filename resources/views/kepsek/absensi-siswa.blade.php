@extends('layouts.kepsek')

@section('title', 'Absensi Siswa')
@section('page-title', 'Monitoring Absensi Siswa')

@push('styles')
    <style>
        .siswa-page {
            font-size: 13px;
        }

        .siswa-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 18px;
        }

        .siswa-toolbar-left,
        .siswa-toolbar-right {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .siswa-toolbar .form-control,
        .siswa-toolbar .form-select {
            height: 34px;
            font-size: 12px;
            border-radius: 3px;
        }

        .siswa-toolbar .date-filter {
            width: 145px;
        }

        .siswa-toolbar .status-filter {
            width: 140px;
        }

        .siswa-toolbar .btn {
            height: 34px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 3px;
            padding: 6px 12px;
        }

        .siswa-results {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
        }

        .siswa-results select {
            width: 65px;
            height: 34px;
            font-size: 12px;
        }

        .siswa-table-wrapper {
            overflow-x: auto;
            border: 1px solid #e5e5e5;
            background: white;
        }

        .siswa-table {
            width: 100%;
            min-width: 1200px;
            margin-bottom: 0;
            font-size: 11px;
            color: #444;
        }

        .siswa-table thead th {
            background: #303030;
            color: white;
            font-size: 10px;
            font-weight: 600;
            padding: 13px 10px;
            white-space: nowrap;
            border: none;
            vertical-align: middle;
        }

        .siswa-table tbody td {
            padding: 9px 10px;
            height: 45px;
            vertical-align: middle;
            border-bottom: 1px solid #e9e9e9;
            white-space: nowrap;
        }

        .siswa-table tbody tr:hover {
            background: #f8f9fa;
        }

        .siswa-name {
            color: #333;
            font-weight: 600;
        }

        .siswa-sub {
            display: block;
            color: #999;
            font-size: 10px;
            margin-top: 3px;
        }

        .siswa-class {
            display: inline-block;
            padding: 4px 8px;
            background: #edf4fb;
            color: #397ba9;
            border-radius: 3px;
            font-size: 10px;
            font-weight: 600;
        }

        .siswa-schedule {
            color: #666;
            font-size: 10px;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 9px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-hadir {
            background: #e5f7ed;
            color: #23945b;
        }

        .status-izin {
            background: #e5f1ff;
            color: #347dc0;
        }

        .status-sakit {
            background: #fff2dc;
            color: #c47b12;
        }

        .status-alpha {
            background: #fdeaea;
            color: #d94c4c;
        }

        .siswa-pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding-top: 15px;
        }

        .siswa-pagination-info {
            color: #777;
            font-size: 11px;
        }

        .siswa-pagination .pagination {
            margin: 0;
            gap: 3px;
        }

        .siswa-pagination .page-link {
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

        .siswa-pagination .page-item.active .page-link {
            background: #75b9e7;
            color: white;
        }

        .siswa-pagination .page-item.disabled .page-link {
            color: #bbb;
        }

        @media(max-width:768px) {

            .siswa-toolbar-left,
            .siswa-toolbar-right {
                width: 100%;
            }

            .siswa-toolbar-left>* {
                flex: 1;
                min-width: 120px;
            }

            .siswa-toolbar .date-filter,
            .siswa-toolbar .status-filter {
                width: auto;
            }

            .siswa-pagination {
                justify-content: center;
            }
        }
    </style>
@endpush

@section('content')

    <div class="siswa-page">

        <div class="mb-4">
            <h4 class="page-heading">Monitoring Absensi Siswa</h4>
            <p class="page-description">
                Pantau kehadiran siswa berdasarkan jadwal pembelajaran.
            </p>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-3">

                {{-- TOOLBAR --}}
                <div class="siswa-toolbar">

                    <div class="siswa-toolbar-left">

                        <input type="date" id="mulai" class="form-control date-filter" title="Tanggal mulai">

                        <input type="date" id="selesai" class="form-control date-filter" title="Tanggal selesai">

                        <select id="status" class="form-select status-filter">
                            <option value="">Semua Status</option>
                            <option value="Hadir">Hadir</option>
                            <option value="Izin">Izin</option>
                            <option value="Sakit">Sakit</option>
                            <option value="Alfa">Alfa</option>
                        </select>

                        <button type="button" onclick="loadSiswa()" class="btn btn-primary">
                            <i class="bi bi-funnel me-1"></i>
                            FILTER
                        </button>

                        <button type="button" onclick="resetSiswa()" class="btn btn-light border">
                            <i class="bi bi-arrow-counterclockwise"></i>
                            RESET
                        </button>

                    </div>

                    <div class="siswa-toolbar-right">

                        <div class="siswa-results">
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

                {{-- TABLE --}}
                <div class="siswa-table-wrapper">

                    <table class="table siswa-table">

                        <thead>
                            <tr>
                                <th style="width:35px">#</th>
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
                            <tr>
                                <td colspan="10" class="text-center py-5">
                                    <div class="spinner-border spinner-border-sm text-primary"></div>
                                    <span class="ms-2">Memuat data...</span>
                                </td>
                            </tr>
                        </tbody>

                    </table>

                </div>

                {{-- PAGINATION --}}
                <div id="pagination" class="siswa-pagination"></div>

            </div>
        </div>

    </div>

@endsection

@push('scripts')
    <script>
        const siswaUrl = @json(route('kepsek.monitoring.absensiSiswa'));

        async function loadSiswa(url = siswaUrl) {

            const mulai = document.getElementById('mulai').value;
            const selesai = document.getElementById('selesai').value;
            const status = document.getElementById('status').value;
            const perPage = document.getElementById('perPage').value;

            const target = new URL(url, window.location.origin);

            target.searchParams.set('tanggal_mulai', mulai);
            target.searchParams.set('tanggal_selesai', selesai);
            target.searchParams.set('status', status);
            target.searchParams.set('per_page', perPage);

            const table = document.getElementById('siswaTable');

            table.innerHTML = `
        <tr>
            <td colspan="10" class="text-center py-5">
                <div class="spinner-border spinner-border-sm text-primary"></div>
                <span class="ms-2">Memuat data absensi...</span>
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
                    throw new Error('Gagal mengambil absensi siswa');
                }

                const result = await response.json();
                const data = result.data;
                const items = data.data || [];

                table.innerHTML = items.length ?
                    items.map((s, i) => `

                <tr>

                    <td class="text-muted">
                        ${(data.from || 0) + i}
                    </td>

                    <td>
                        ${escapeHtml(s.tanggal || '-')}
                    </td>

                    <td>
                        <span class="siswa-name">
                            ${escapeHtml(s.nama_siswa || '-')}
                        </span>
                    </td>

                    <td>${escapeHtml(s.nisn || '-')}</td>

                    <td>${escapeHtml(s.nipd || '-')}</td>

                    <td>
                        <span class="siswa-class">
                            ${escapeHtml(s.nama_kelas || '-')}
                        </span>
                    </td>

                    <td>
                        ${escapeHtml(s.nama_guru || '-')}
                    </td>

                    <td>
                        <span class="siswa-schedule">
                            ${escapeHtml(s.jadwal_id || '-')}
                        </span>
                    </td>

                    <td>
                        <span class="status-badge status-${statusClass(s.status)}">
                            ${escapeHtml(s.status || '-')}
                        </span>
                    </td>

                    <td>
                        ${escapeHtml(s.keterangan || '-')}
                    </td>

                </tr>

            `).join('')

                    :
                    `
                <tr>
                    <td colspan="10" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                        Data absensi siswa tidak ditemukan.
                    </td>
                </tr>
            `;

                renderSiswaPagination(data);

            } catch (error) {

                console.error(error);

                table.innerHTML = `
            <tr>
                <td colspan="10" class="text-center text-danger py-5">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    Gagal memuat data absensi siswa.
                </td>
            </tr>
        `;
            }
        }


        // STATUS BADGE
        function statusClass(status) {

            const map = {
                'Hadir': 'hadir',
                'Izin': 'izin',
                'Sakit': 'sakit',
                'Alfa': 'alpha'
            };

            return map[status] || '';
        }


        // RESET FILTER
        function resetSiswa() {

            document.getElementById('mulai').value = '';
            document.getElementById('selesai').value = '';
            document.getElementById('status').value = '';
            document.getElementById('perPage').value = '10';

            loadSiswa();
        }


        // PAGINATION
        function renderSiswaPagination(data) {

            const el = document.getElementById('pagination');

            if (!data.last_page) {
                el.innerHTML = '';
                return;
            }

            let html = `
        <div class="siswa-pagination-info">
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

                        const url = new URL(siswaUrl, window.location.origin);

                        url.searchParams.set('page', page);

                        loadSiswa(url.toString());

                    } else {

                        loadSiswa(page);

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


        // VALIDASI TANGGAL
        function validateTanggal() {

            const mulai = document.getElementById('mulai').value;
            const selesai = document.getElementById('selesai').value;

            if (mulai && selesai && mulai > selesai) {
                alert('Tanggal mulai tidak boleh melebihi tanggal selesai.');
                return false;
            }

            return true;
        }


        // EVENT LISTENERS
        document.getElementById('perPage').addEventListener('change', () => {
            loadSiswa();
        });

        document.getElementById('mulai').addEventListener('change', validateTanggal);
        document.getElementById('selesai').addEventListener('change', validateTanggal);


        // LOAD DATA
        loadSiswa();
    </script>
@endpush
