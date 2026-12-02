<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AbsensiController extends Controller
{
    /**
     * READ: Rekapitulasi bulanan & riwayat kehadiran harian (khusus Alpha).
     */
    public function index(Request $request)
    {
        $now          = Carbon::now('Asia/Jakarta');
        $defaultBulan = $now->format('Y-m');
        $bulan        = $request->get('bulan', $defaultBulan);
        $kelas        = $request->get('kelas');

        if ($bulan !== 'all' && !preg_match('/^\d{4}-\d{2}$/', (string) $bulan)) {
            $bulan = $defaultBulan;
        }

        // Daftar bulan tersedia dari data absensi + bulan berjalan
        $bulanDariDb = DB::table('absensi')
            ->selectRaw("DATE_FORMAT(tanggal, '%Y-%m') as ym")
            ->distinct()
            ->pluck('ym')
            ->filter()
            ->toArray();

        $kodeBulanList = collect(array_unique(array_merge([$defaultBulan], $bulanDariDb)))
            ->sortDesc()
            ->values();

        $daftarBulan = $kodeBulanList->map(function ($ym) {
            return [
                'value' => $ym,
                'label' => Carbon::createFromFormat('Y-m', $ym)->locale('id')->translatedFormat('F Y'),
            ];
        });

        $bulanAktif = $bulan === 'all'
            ? 'Semua Bulan'
            : Carbon::createFromFormat('Y-m', $bulan)->locale('id')->translatedFormat('F Y');

        // Daftar kelas & siswa aktif dari tabel users
        $daftarKelas = User::murid()
            ->where('is_active', true)
            ->whereNotNull('kelas_jabatan')
            ->where('kelas_jabatan', '!=', '')
            ->distinct()
            ->orderBy('kelas_jabatan')
            ->pluck('kelas_jabatan');

        $daftarSiswa = User::murid()
            ->where('is_active', true)
            ->orderBy('kelas_jabatan')
            ->orderBy('nama')
            ->get();

        $siswaQuery = User::murid()
            ->where('is_active', true)
            ->orderBy('kelas_jabatan')
            ->orderBy('nama');

        if (!empty($kelas)) {
            $siswaQuery->where('kelas_jabatan', $kelas);
        }

        $semuaSiswa = $siswaQuery->get();
        $siswaIds   = $semuaSiswa->pluck('id_user');

        // Ambil data absensi siswa untuk rekap
        $rekapQuery = Absensi::whereIn('id_target', $siswaIds);
        if ($bulan !== 'all') {
            [$tahun, $bulanAngka] = explode('-', $bulan);
            $rekapQuery->whereYear('tanggal', (int) $tahun)
                       ->whereMonth('tanggal', (int) $bulanAngka);
        }
        $absensiRows = $rekapQuery->get();
        $grouped     = $absensiRows->groupBy('id_target');

        $rekapAbsensi = $semuaSiswa->map(function ($siswa) use ($grouped) {
            $rows        = $grouped->get($siswa->id_user, collect());
            $hadir       = $rows->where('status', 'Hadir')->count();
            $izin        = $rows->where('status', 'Izin')->count();
            $sakit       = $rows->where('status', 'Sakit')->count();
            $alpha       = $rows->where('status', 'Alpa')->count();
            $total       = $hadir + $izin + $sakit + $alpha;
            $persenAngka = $total > 0 ? round(($hadir / $total) * 100) : 0;

            return [
                'siswa'        => $siswa,
                'hadir'        => $hadir,
                'izin'         => $izin,
                'sakit'        => $sakit,
                'alpha'        => $alpha,
                'total'        => $total,
                'persen_angka' => $persenAngka,
                'persen'       => $persenAngka . '%',
            ];
        });

        $totalHariEfektif = $absensiRows->pluck('tanggal')
            ->map(fn ($tgl) => Carbon::parse($tgl)->format('Y-m-d'))
            ->unique()
            ->count();
        $rataHadir  = $rekapAbsensi->count() > 0 ? round($rekapAbsensi->avg('hadir'), 1) : 0;
        $totalSakit = $rekapAbsensi->sum('sakit');
        $totalAlpha = $rekapAbsensi->sum('alpha');

        // Riwayat & Pengelolaan Kehadiran Harian: HANYA Alpha (Alpa) saja
        $riwayatQuery = Absensi::with('siswa')
            ->whereHas('siswa', function ($q) use ($kelas) {
                $q->whereIn('role', ['siswa', 'murid']);
                if (!empty($kelas)) {
                    $q->where('kelas_jabatan', $kelas);
                }
            })
            ->where('status', 'Alpa')
            ->orderBy('tanggal', 'desc')
            ->orderBy('id_absensi', 'desc');

        $riwayatAbsensi = $riwayatQuery->paginate(15)->appends($request->query());

        return view('admin.absensi.index', compact(
            'rekapAbsensi',
            'totalHariEfektif',
            'rataHadir',
            'totalAlpha',
            'totalSakit',
            'daftarKelas',
            'daftarBulan',
            'bulan',
            'bulanAktif',
            'kelas',
            'riwayatAbsensi',
            'daftarSiswa'
        ));
    }

    /**
     * CREATE: Simpan catatan absensi siswa ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id'   => 'required|integer|exists:users,id_user',
            'tanggal'    => 'required|date',
            'status'     => 'required|in:Hadir,Izin,Sakit,Alpa',
            'keterangan' => 'nullable|string|max:255',
        ], [
            'siswa_id.required' => 'Siswa wajib dipilih.',
            'siswa_id.exists'   => 'Data siswa tidak ditemukan di database.',
            'tanggal.required'  => 'Tanggal absensi wajib diisi.',
            'tanggal.date'      => 'Format tanggal absensi tidak valid.',
            'status.required'   => 'Status kehadiran wajib dipilih.',
            'status.in'         => 'Status kehadiran tidak valid.',
            'keterangan.max'    => 'Keterangan maksimal 255 karakter.',
        ]);

        $siswa = User::murid()->where('id_user', $validated['siswa_id'])->first();
        if (!$siswa) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'User yang dipilih bukan merupakan akun siswa.');
        }

        $penginputId = auth()->user()->id_user ?? auth()->id();

        Absensi::updateOrCreate(
            [
                'id_target' => $siswa->id_user,
                'tanggal'   => $validated['tanggal'],
            ],
            [
                'id_guru_penginput' => $penginputId,
                'status'            => $validated['status'],
                'keterangan'        => $validated['keterangan'] ?? null,
            ]
        );

        $redirectParams = [
            'bulan' => Carbon::parse($validated['tanggal'])->format('Y-m'),
        ];
        if ($request->filled('filter_kelas')) {
            $redirectParams['kelas'] = $request->input('filter_kelas');
        }

        return redirect()->route('admin.absensi', $redirectParams)
            ->with('success', 'Catatan absensi untuk "' . $siswa->nama . '" berhasil disimpan.');
    }

    /**
     * UPDATE: Perbarui status, tanggal, atau keterangan absensi di database.
     */
    public function update(Request $request, $id)
    {
        $absen = Absensi::findOrFail($id);

        $validated = $request->validate([
            'tanggal'    => 'required|date',
            'status'     => 'required|in:Hadir,Izin,Sakit,Alpa',
            'keterangan' => 'nullable|string|max:255',
        ], [
            'tanggal.required' => 'Tanggal absensi wajib diisi.',
            'tanggal.date'     => 'Format tanggal absensi tidak valid.',
            'status.required'  => 'Status kehadiran wajib dipilih.',
            'status.in'        => 'Status kehadiran tidak valid.',
            'keterangan.max'   => 'Keterangan maksimal 255 karakter.',
        ]);

        $duplikat = Absensi::where('id_target', $absen->id_target)
            ->whereDate('tanggal', $validated['tanggal'])
            ->where('id_absensi', '!=', $absen->id_absensi)
            ->exists();

        if ($duplikat) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Siswa tersebut sudah memiliki catatan absensi pada tanggal ' . Carbon::parse($validated['tanggal'])->format('d/m/Y') . '.');
        }

        $absen->update([
            'tanggal'    => $validated['tanggal'],
            'status'     => $validated['status'],
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()->back()
            ->with('success', 'Data absensi siswa berhasil diperbarui.');
    }

    /**
     * DELETE: Hapus catatan absensi dari database.
     */
    public function destroy($id)
    {
        $absen = Absensi::findOrFail($id);
        $absen->delete();

        return redirect()->back()
            ->with('success', 'Catatan absensi berhasil dihapus.');
    }
}
