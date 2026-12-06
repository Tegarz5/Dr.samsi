<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        $daftarKelas = DB::table('siswa')
            ->where('is_active', true)
            ->whereNotNull('kelas')
            ->where('kelas', '!=', '')
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

        $daftarMapel = MataPelajaran::where('is_active', true)
            ->orderBy('nama_mapel')
            ->pluck('nama_mapel');

        $kelasDipilih    = $request->query('kelas', 'Semua');
        $mapelDipilih    = $request->query('mapel', $daftarMapel->first() ?? 'Matematika');
        $semesterDipilih = $request->query('semester', 'Ganjil');
        $tahunAjaran     = $request->query('tahun_ajaran', '2026/2027');

        $siswaList = DB::table('siswa')
            ->where('is_active', true)
            ->when($kelasDipilih !== 'Semua', fn($q) => $q->where('kelas', $kelasDipilih))
            ->orderBy('kelas')
            ->orderBy('nama')
            ->get();

        $nilaiExisting = Nilai::where('mata_pelajaran', $mapelDipilih)
            ->where('semester', $semesterDipilih)
            ->where('tahun_ajaran', $tahunAjaran)
            ->get()
            ->keyBy('siswa_id');

        $kkm = (float) (MataPelajaran::where('nama_mapel', $mapelDipilih)->value('kkm') ?? 75);
        $totalNilaiAkhir = 0;
        $jumlahTuntas = 0;

        $daftarNilai = $siswaList->map(function ($s) use ($nilaiExisting, $kkm, &$totalNilaiAkhir, &$jumlahTuntas) {
            $existing = $nilaiExisting->get($s->id);
            $formatif = $existing ? (float) ($existing->nilai_formatif ?? $existing->nilai_tugas ?? 0) : 0;
            $slm      = $existing ? (float) ($existing->nilai_slm ?? $existing->nilai_uts ?? 0) : 0;
            $sas      = $existing ? (float) ($existing->nilai_sas ?? $existing->nilai_uas ?? 0) : 0;
            $akhir    = $existing ? (int) round((float) $existing->nilai_akhir) : 0;
            $predikat = Nilai::hitungPredikat($akhir);

            $tuntas = ($akhir >= $kkm);
            if ($tuntas) $jumlahTuntas++;
            $totalNilaiAkhir += $akhir;

            return [
                'id_user'  => $s->id,
                'id_nilai' => $existing->id ?? null,
                'nisn'     => $s->nisn,
                'nama'     => $s->nama,
                'kelas'    => $s->kelas ?: '-',
                'formatif' => $formatif,
                'slm'      => $slm,
                'sas'      => $sas,
                'akhir'    => $akhir,
                'catatan'  => $existing->catatan ?? '',
                'predikat' => $predikat,
                'tuntas'   => $tuntas,
            ];
        })->toArray();

        $rataRata = count($daftarNilai) > 0 ? round($totalNilaiAkhir / count($daftarNilai), 1) : 0;
        $jumlahRemedial = count($daftarNilai) - $jumlahTuntas;

        return view('admin.nilai.index', compact(
            'daftarNilai', 'daftarKelas', 'daftarMapel',
            'kelasDipilih', 'mapelDipilih', 'semesterDipilih', 'tahunAjaran',
            'kkm', 'rataRata', 'jumlahTuntas', 'jumlahRemedial'
        ));
    }

    public function simpan(Request $request)
    {
        $operatorId  = Auth::id();
        $kelas       = $request->input('kelas', 'Semua');
        $mapel       = $request->input('mapel', 'Matematika');
        $semester    = in_array($request->input('semester'), ['Ganjil', 'Genap'], true)
            ? $request->input('semester')
            : 'Ganjil';
        $tahunAjaran = $request->input('tahun_ajaran', '2026/2027');

        $formatifInputs = $request->input('nilai_formatif', []);
        $slmInputs      = $request->input('nilai_slm', []);
        $sasInputs      = $request->input('nilai_sas', []);
        $catatanInputs  = $request->input('catatan', []);

        $siswaIds = array_unique(array_merge(array_keys($slmInputs), array_keys($sasInputs)));

        foreach ($siswaIds as $siswaId) {
            $formatif = min(100, max(0, (float) ($formatifInputs[$siswaId] ?? 0)));
            $slm      = min(100, max(0, (float) ($slmInputs[$siswaId] ?? 0)));
            $sas      = min(100, max(0, (float) ($sasInputs[$siswaId] ?? 0)));
            $siswa    = DB::table('siswa')->where('id', (int) $siswaId)->first();

            Nilai::updateOrCreate(
                [
                    'siswa_id'       => (int) $siswaId,
                    'mata_pelajaran' => $mapel,
                    'semester'       => $semester,
                    'tahun_ajaran'   => $tahunAjaran,
                ],
                [
                    'guru_id'        => $operatorId,
                    'kelas'          => $siswa->kelas ?? $kelas,
                    'nilai_formatif' => round($formatif, 2),
                    'nilai_slm'      => round($slm, 2),
                    'nilai_sas'      => round($sas, 2),
                    'nilai_akhir'    => Nilai::hitungNilaiAkhir($slm, $sas),
                    'catatan'        => $catatanInputs[$siswaId] ?? null,
                ]
            );
        }

        return redirect()->route('admin.nilai', [
            'kelas'        => $kelas,
            'mapel'        => $mapel,
            'semester'     => $semester,
            'tahun_ajaran' => $tahunAjaran,
        ])->with('success', "Nilai Kurikulum Merdeka kelas $kelas ($mapel) berhasil disimpan!");
    }
}
