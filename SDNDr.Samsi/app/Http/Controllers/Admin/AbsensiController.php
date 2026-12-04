<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Siswa;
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

        // Daftar kelas & siswa aktif dari tabel siswa
        $daftarKelas = Siswa::where('is_active', true)
            ->whereNotNull('kelas')
            ->where('kelas', '!=', '')
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

        $daftarSiswa = Siswa::where('is_active', true)
            ->orderBy('kelas')
            ->orderBy('nama')
            ->get();

        $siswaQuery = Siswa::where('is_active', true)
            ->orderBy('kelas')
            ->orderBy('nama');

        if (!empty($kelas)) {
            $siswaQuery->where('kelas', $kelas);
        }

        $semuaSiswa = $siswaQuery->get();
        $siswaIds   = $semuaSiswa->pluck('id');

        // Ambil data absensi siswa untuk rekap
        $rekapQuery = Absensi::whereIn('siswa_id', $siswaIds);
        if ($bulan !== 'all') {
            [$tahun, $bulanAngka] = explode('-', $bulan);
            $rekapQuery->whereYear('tanggal', (int) $tahun)
                       ->whereMonth('tanggal', (int) $bulanAngka);
        }
        $absensiRows = $rekapQuery->get();
        $grouped     = $absensiRows->groupBy('siswa_id');

        $rekapAbsensi = $semuaSiswa->map(function ($siswa) use ($grouped) {
            $rows        = $grouped->get($siswa->id, collect());
            $hadir       = $rows->where('status', 'hadir')->count();
            $izin        = $rows->where('status', 'izin')->count();
            $sakit       = $rows->where('status', 'sakit')->count();
            $alpha       = $rows->where('status', 'alpha')->count();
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

        // Riwayat & Pengelolaan Kehadiran Harian: HANYA Alpha saja
        $riwayatQuery = Absensi::with('siswa')
            ->whereHas('siswa', function ($q) use ($kelas) {
                $q->where('is_active', true);
                if (!empty($kelas)) {
                    $q->where('kelas', $kelas);
                }
            })
            ->where('status', 'alpha')
            ->orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc');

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
        $statusInput = strtolower((string) $request->input('status'));
        if ($statusInput === 'alpa') {
            $statusInput = 'alpha';
        }
        $request->merge(['status' => $statusInput]);

        $validated = $request->validate([
            'siswa_id'   => 'required|integer|exists:siswa,id',
            'tanggal'    => 'required|date',
            'status'     => 'required|in:hadir,izin,sakit,alpha',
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

        $siswa = Siswa::findOrFail($validated['siswa_id']);
        $tgl   = Carbon::parse($validated['tanggal']);
        $bulan = $tgl->format('Y-m');
        $semester = ((int) $tgl->format('n') >= 7)
            ? 'Ganjil ' . $tgl->format('Y') . '/' . ($tgl->year + 1)
            : 'Genap ' . ($tgl->year - 1) . '/' . $tgl->format('Y');

        Absensi::updateOrCreate(
            [
                'siswa_id' => $siswa->id,
                'tanggal'  => $validated['tanggal'],
            ],
            [
                'kelas'        => $siswa->kelas,
                'bulan'        => $bulan,
                'semester'     => $semester,
                'status'       => $validated['status'],
                'keterangan'   => $validated['keterangan'] ?? null,
                'dicatat_oleh' => auth()->id(),
            ]
        );

        $redirectParams = [
            'bulan' => $bulan,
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

        $statusInput = strtolower((string) $request->input('status'));
        if ($statusInput === 'alpa') {
            $statusInput = 'alpha';
        }
        $request->merge(['status' => $statusInput]);

        $validated = $request->validate([
            'tanggal'    => 'required|date',
            'status'     => 'required|in:hadir,izin,sakit,alpha',
            'keterangan' => 'nullable|string|max:255',
        ], [
            'tanggal.required' => 'Tanggal absensi wajib diisi.',
            'tanggal.date'     => 'Format tanggal absensi tidak valid.',
            'status.required'  => 'Status kehadiran wajib dipilih.',
            'status.in'        => 'Status kehadiran tidak valid.',
            'keterangan.max'   => 'Keterangan maksimal 255 karakter.',
        ]);

        $duplikat = Absensi::where('siswa_id', $absen->siswa_id)
            ->whereDate('tanggal', $validated['tanggal'])
            ->where('id', '!=', $absen->id)
            ->exists();

        if ($duplikat) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Siswa tersebut sudah memiliki catatan absensi pada tanggal ' . Carbon::parse($validated['tanggal'])->format('d/m/Y') . '.');
        }

        $tgl = Carbon::parse($validated['tanggal']);
        $absen->update([
            'tanggal'    => $validated['tanggal'],
            'bulan'      => $tgl->format('Y-m'),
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
