<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MonitoringController extends Controller
{
    /**
     * DASHBOARD MONITORING
     */
    public function dashboard(Request $request)
    {
        $request->validate([
            'tanggal' => ['nullable', 'date'],
        ]);

        $tanggal = $request->input('tanggal', now()->toDateString());

        // Statistik guru
        $totalGuru = DB::table('gurus')->count();

        $guruAktif = DB::table('gurus')
            ->where('is_active', true)
            ->count();

        $guruNonaktif = DB::table('gurus')
            ->where('is_active', false)
            ->count();

        // Statistik siswa
        $totalSiswa = DB::table('siswas')->count();

        // Statistik absensi guru
        $absensiGuru = DB::table('absensis')
            ->where('tanggal', $tanggal);

        $totalAbsensiGuru = (clone $absensiGuru)->count();

        $hadir = (clone $absensiGuru)
            ->whereIn('status', ['hadir', 'terlambat'])
            ->count();

        $terlambat = (clone $absensiGuru)
            ->where('status', 'terlambat')
            ->count();

        $izin = (clone $absensiGuru)
            ->where('status', 'izin')
            ->count();

        $sakit = (clone $absensiGuru)
            ->where('status', 'sakit')
            ->count();

        $cuti = (clone $absensiGuru)
            ->where('status', 'cuti')
            ->count();

        $tugasLuar = (clone $absensiGuru)
            ->where('status', 'tugas_luar')
            ->count();

        $alpha = (clone $absensiGuru)
            ->where('status', 'alpha')
            ->count();

        // Guru yang belum memiliki absensi hari ini
        $belumAbsen = DB::table('gurus')
            ->where('is_active', true)
            ->whereNotExists(function ($query) use ($tanggal) {
                $query->select(DB::raw(1))
                    ->from('absensis')
                    ->whereColumn('absensis.guru_id', 'gurus.id')
                    ->where('absensis.tanggal', $tanggal);
            })
            ->count();

        // Pengajuan cuti
        $pengajuanPending = DB::table('cutis')
            ->where('status_persetujuan', 'pending')
            ->count();

        // Statistik absensi siswa
        $absensiSiswa = DB::table('absensi_siswas')
            ->where('tanggal', $tanggal);

        $statistikSiswa = [
            'total' => (clone $absensiSiswa)->count(),

            'hadir' => (clone $absensiSiswa)
                ->where('status', 'Hadir')->count(),

            'izin' => (clone $absensiSiswa)
                ->where('status', 'Izin')->count(),

            'sakit' => (clone $absensiSiswa)
                ->where('status', 'Sakit')->count(),

            'alfa' => (clone $absensiSiswa)
                ->where('status', 'Alfa')->count(),
        ];

        // Aktivitas guru terbaru
        $aktivitasTerbaru = DB::table('guru_activity_logs')
            ->join('gurus', 'gurus.id', '=', 'guru_activity_logs.guru_id')
            ->select(
                'guru_activity_logs.id',
                'guru_activity_logs.aktivitas',
                'guru_activity_logs.deskripsi',
                'guru_activity_logs.metadata',
                'guru_activity_logs.created_at',
                'gurus.nama as nama_guru',
                'gurus.nip'
            )
            ->orderByDesc('guru_activity_logs.created_at')
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Dashboard monitoring berhasil dimuat',

            'tanggal' => $tanggal,

            'data' => [
                'guru' => [
                    'total' => $totalGuru,
                    'aktif' => $guruAktif,
                    'nonaktif' => $guruNonaktif,
                    'belum_absen' => $belumAbsen,
                ],

                'siswa' => [
                    'total' => $totalSiswa,
                    'absensi' => $statistikSiswa,
                ],

                'absensi_guru' => [
                    'total' => $totalAbsensiGuru,
                    'hadir' => $hadir,
                    'terlambat' => $terlambat,
                    'izin' => $izin,
                    'sakit' => $sakit,
                    'cuti' => $cuti,
                    'tugas_luar' => $tugasLuar,
                    'alpha' => $alpha,
                ],

                'pengajuan' => [
                    'pending' => $pengajuanPending,
                ],

                'aktivitas_terbaru' => $aktivitasTerbaru,
            ],
        ]);
    }

    /**
     * MONITORING DATA GURU
     */
    public function gurus(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['aktif', 'nonaktif'])],
        ]);

        $query = DB::table('gurus')
            ->leftJoin('users', 'users.id', '=', 'gurus.user_id')
            ->select(
                'gurus.id',
                'gurus.user_id',
                'gurus.foto_profil',
                'gurus.nip',
                'gurus.nama',
                'gurus.jenis_kelamin',
                'gurus.no_hp',
                'gurus.is_active',
                'users.email'
            );

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('gurus.nama', 'like', "%{$search}%")
                    ->orWhere('gurus.nip', 'like', "%{$search}%");
            });
        }

        if ($request->status === 'aktif') {
            $query->where('gurus.is_active', true);
        }

        if ($request->status === 'nonaktif') {
            $query->where('gurus.is_active', false);
        }

        $data = $query
            ->orderBy('gurus.nama')
            ->paginate(15)
            ->withQueryString();

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    /**
     * MONITORING ABSENSI GURU
     */
    public function absensiGuru(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date'],
            'guru_id' => ['nullable', 'integer', 'exists:gurus,id'],
            'status' => [
                'nullable',
                Rule::in([
                    'hadir',
                    'terlambat',
                    'izin',
                    'sakit',
                    'cuti',
                    'tugas_luar',
                    'alpha',
                ]),
            ],
        ]);

        $query = DB::table('absensis')
            ->join('gurus', 'gurus.id', '=', 'absensis.guru_id')
            ->select(
                'absensis.*',
                'gurus.nama as nama_guru',
                'gurus.nip',
                'gurus.foto_profil'
            );

        if ($request->filled('tanggal_mulai')) {
            $query->where(
                'absensis.tanggal',
                '>=',
                $request->tanggal_mulai
            );
        }

        if ($request->filled('tanggal_selesai')) {
            $query->where(
                'absensis.tanggal',
                '<=',
                $request->tanggal_selesai
            );
        }

        if ($request->filled('guru_id')) {
            $query->where('absensis.guru_id', $request->guru_id);
        }

        if ($request->filled('status')) {
            $query->where('absensis.status', $request->status);
        }

        $data = $query
            ->orderByDesc('absensis.tanggal')
            ->orderByDesc('absensis.jam_masuk')
            ->paginate(20)
            ->withQueryString();

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    /**
     * MONITORING PENGAJUAN CUTI / IZIN
     */
    public function cuti(Request $request)
    {
        $request->validate([
            'guru_id' => ['nullable', 'integer', 'exists:gurus,id'],

            'jenis' => [
                'nullable',
                Rule::in([
                    'izin',
                    'sakit',
                    'cuti',
                    'tugas_luar',
                ]),
            ],

            'status' => [
                'nullable',
                Rule::in([
                    'pending',
                    'disetujui',
                    'ditolak',
                ]),
            ],
        ]);

        $query = DB::table('cutis')
            ->join('gurus', 'gurus.id', '=', 'cutis.guru_id')
            ->leftJoin('users', 'users.id', '=', 'cutis.approved_by')
            ->select(
                'cutis.*',
                'gurus.nama as nama_guru',
                'gurus.nip',
                'users.name as nama_approver'
            );

        if ($request->filled('guru_id')) {
            $query->where('cutis.guru_id', $request->guru_id);
        }

        if ($request->filled('jenis')) {
            $query->where('cutis.jenis', $request->jenis);
        }

        if ($request->filled('status')) {
            $query->where(
                'cutis.status_persetujuan',
                $request->status
            );
        }

        $data = $query
            ->orderByDesc('cutis.created_at')
            ->paginate(20)
            ->withQueryString();
$summary = DB::table('cutis')
    ->selectRaw("
        COUNT(*) as total,
        SUM(CASE WHEN status_persetujuan = 'pending' THEN 1 ELSE 0 END) as pending,
        SUM(CASE WHEN status_persetujuan = 'disetujui' THEN 1 ELSE 0 END) as disetujui,
        SUM(CASE WHEN status_persetujuan = 'ditolak' THEN 1 ELSE 0 END) as ditolak
    ")
    ->first();
       return response()->json([
    'success' => true,
    'summary' => $summary,
    'data' => $data,
]);
    }

    /**
     * MONITORING ABSENSI SISWA
     */
    public function absensiSiswa(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date'],
            'siswa_id' => ['nullable', 'integer', 'exists:siswas,id'],
            'jadwal_id' => ['nullable', 'integer', 'exists:jadwals,id'],

            'status' => [
                'nullable',
                Rule::in(['Hadir', 'Izin', 'Sakit', 'Alfa']),
            ],
        ]);

        $query = DB::table('absensi_siswas')
            ->join('siswas', 'siswas.id', '=', 'absensi_siswas.siswa_id')
            ->join('jadwals', 'jadwals.id', '=', 'absensi_siswas.jadwal_id')
            ->join('kelas', 'kelas.id', '=', 'siswas.kelas_id')
            ->leftJoin('gurus', 'gurus.id', '=', 'jadwals.guru_id')
            ->select(
                'absensi_siswas.*',
                'siswas.nama as nama_siswa',
                'siswas.nisn',
                'siswas.nipd',
                'kelas.nama_kelas',
                'gurus.nama as nama_guru',
                'jadwals.id as jadwal_id'
            );

        if ($request->filled('tanggal_mulai')) {
            $query->where(
                'absensi_siswas.tanggal',
                '>=',
                $request->tanggal_mulai
            );
        }

        if ($request->filled('tanggal_selesai')) {
            $query->where(
                'absensi_siswas.tanggal',
                '<=',
                $request->tanggal_selesai
            );
        }

        if ($request->filled('siswa_id')) {
            $query->where(
                'absensi_siswas.siswa_id',
                $request->siswa_id
            );
        }

        if ($request->filled('jadwal_id')) {
            $query->where(
                'absensi_siswas.jadwal_id',
                $request->jadwal_id
            );
        }

        if ($request->filled('status')) {
            $query->where(
                'absensi_siswas.status',
                $request->status
            );
        }

        $data = $query
            ->orderByDesc('absensi_siswas.tanggal')
            ->paginate(25)
            ->withQueryString();

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    /**
     * MONITORING LOG AKTIVITAS GURU
     */
    public function aktivitasGuru(Request $request)
    {
        $request->validate([
            'guru_id' => ['nullable', 'integer', 'exists:gurus,id'],

            'aktivitas' => ['nullable', 'string', 'max:100'],

            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date'],
        ]);

        $query = DB::table('guru_activity_logs')
            ->join(
                'gurus',
                'gurus.id',
                '=',
                'guru_activity_logs.guru_id'
            )
            ->select(
                'guru_activity_logs.*',
                'gurus.nama as nama_guru',
                'gurus.nip',
                'gurus.foto_profil'
            );

        if ($request->filled('guru_id')) {
            $query->where(
                'guru_activity_logs.guru_id',
                $request->guru_id
            );
        }

        if ($request->filled('aktivitas')) {
            $query->where(
                'guru_activity_logs.aktivitas',
                $request->aktivitas
            );
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate(
                'guru_activity_logs.created_at',
                '>=',
                $request->tanggal_mulai
            );
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate(
                'guru_activity_logs.created_at',
                '<=',
                $request->tanggal_selesai
            );
        }

        $data = $query
            ->orderByDesc('guru_activity_logs.created_at')
            ->paginate(30)
            ->withQueryString();

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }
}