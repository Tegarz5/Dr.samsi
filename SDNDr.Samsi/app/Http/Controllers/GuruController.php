<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use App\Models\Nilai;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class GuruController extends Controller
{
    public function dashboard()
    {
        $guruId = Auth::id();

        $siswaList = DB::table('siswa')->where('is_active', true)->get();
        $daftarSiswa = $siswaList->map(function ($s) {
            $nilaiAvg = DB::table('nilai')->where('siswa_id', $s->id)->avg('nilai_akhir');
            $totalAbs = DB::table('absensi')->where('siswa_id', $s->id)->count();
            $hadirAbs = DB::table('absensi')->where('siswa_id', $s->id)->where('status', 'hadir')->count();
            $persenHadir = $totalAbs > 0 ? round(($hadirAbs / $totalAbs) * 100) . '%' : '100%';
            $nilaiAngka = $nilaiAvg ? (int) round($nilaiAvg) : 0;

            if ($nilaiAngka >= 90) $predikat = 'A (Sangat Baik)';
            elseif ($nilaiAngka >= 80) $predikat = 'B (Baik)';
            elseif ($nilaiAngka >= 70) $predikat = 'C (Cukup)';
            else $predikat = $nilaiAngka > 0 ? 'D (Perlu Bimbingan)' : 'Belum Dinilai';

            return [
                'nisn'     => $s->nisn,
                'nama'     => $s->nama,
                'kelas'    => $s->kelas ?: '-',
                'hadir'    => $persenHadir,
                'nilai'    => $nilaiAngka,
                'predikat' => $predikat,
            ];
        })->toArray();

        $stats = [
            'total_siswa' => $siswaList->count(),
            'rata_nilai'  => round(DB::table('nilai')->where('guru_id', $guruId)->avg('nilai_akhir') ?? 0, 1),
        ];

        return view('frontend.content.guru.dashboardGuru', compact('daftarSiswa', 'stats'));
    }

    public function absensi(Request $request)
    {
        $kelasDipilih = $request->query('kelas', 'Semua');
        $mapelDipilih = $request->query('mapel', 'Matematika');
        $tanggalDipilih = $request->query('tanggal', Carbon::now('Asia/Jakarta')->format('Y-m-d'));

        $siswaList = DB::table('siswa')
            ->where('is_active', true)
            ->when($kelasDipilih !== 'Semua', fn($q) => $q->where('kelas', $kelasDipilih))
            ->get();

        $absenExisting = DB::table('absensi')
            ->where('tanggal', $tanggalDipilih)
            ->get()
            ->keyBy('siswa_id');

        $daftarSiswa = $siswaList->map(function ($s) use ($absenExisting) {
            $existing = $absenExisting->get($s->id);
            $status = $existing ? ucfirst($existing->status) : 'Hadir';
            if (strtolower($status) === 'alpha') {
                $status = 'Alpa';
            }
            return [
                'id_user'    => $s->id,
                'nisn'       => $s->nisn,
                'nama'       => $s->nama,
                'kelas'      => $s->kelas ?: '-',
                'status'     => $status,
                'keterangan' => $existing->keterangan ?? '',
            ];
        })->toArray();

        $riwayatAbsen = DB::table('absensi as a')
            ->join('siswa as s', 'a.siswa_id', '=', 's.id')
            ->where('a.tanggal', $tanggalDipilih)
            ->select('a.*', 's.nama as nama_siswa', 's.kelas as kelas_jabatan')
            ->orderBy('a.id', 'desc')
            ->get();

        return view('frontend.content.guru.absensiGuru', compact(
            'kelasDipilih', 'mapelDipilih', 'tanggalDipilih', 'daftarSiswa', 'riwayatAbsen'
        ));
    }

    public function absensiSimpan(Request $request)
    {
        $guruId = Auth::id();
        $tanggal = $request->input('tanggal', Carbon::now('Asia/Jakarta')->format('Y-m-d'));
        $statuses = $request->input('status', []);
        $keterangans = $request->input('keterangan', []);
        $tgl = Carbon::parse($tanggal);
        $bulan = $tgl->format('Y-m');
        $semester = ((int) $tgl->format('n') >= 7)
            ? 'Ganjil ' . $tgl->format('Y') . '/' . ($tgl->year + 1)
            : 'Genap ' . ($tgl->year - 1) . '/' . $tgl->format('Y');

        foreach ($statuses as $siswaId => $status) {
            $siswa = DB::table('siswa')->where('id', (int) $siswaId)->first();
            $normStatus = strtolower((string) $status);
            if ($normStatus === 'alpa') {
                $normStatus = 'alpha';
            }

            DB::table('absensi')->updateOrInsert(
                [
                    'siswa_id' => (int) $siswaId,
                    'tanggal'  => $tanggal,
                ],
                [
                    'kelas'        => $siswa->kelas ?? '-',
                    'bulan'        => $bulan,
                    'semester'     => $semester,
                    'dicatat_oleh' => $guruId,
                    'status'       => in_array($normStatus, ['hadir', 'izin', 'sakit', 'alpha'], true) ? $normStatus : 'hadir',
                    'keterangan'   => $keterangans[$siswaId] ?? null,
                    'updated_at'   => now(),
                    'created_at'   => now(),
                ]
            );
        }

        return redirect()->route('guru.absensi', ['tanggal' => $tanggal])
            ->with('success', "Absensi tanggal $tanggal berhasil disimpan ke database!");
    }

    public function nilai(Request $request)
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

        return view('frontend.content.guru.nilaiGuru', compact(
            'daftarNilai', 'daftarKelas', 'daftarMapel',
            'kelasDipilih', 'mapelDipilih', 'semesterDipilih', 'tahunAjaran',
            'kkm', 'rataRata', 'jumlahTuntas', 'jumlahRemedial'
        ));
    }

    public function nilaiSimpan(Request $request)
    {
        $guruId      = Auth::id();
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
                    'guru_id'        => $guruId,
                    'kelas'          => $siswa->kelas ?? $kelas,
                    'nilai_formatif' => round($formatif, 2),
                    'nilai_slm'      => round($slm, 2),
                    'nilai_sas'      => round($sas, 2),
                    'nilai_akhir'    => Nilai::hitungNilaiAkhir($slm, $sas),
                    'catatan'        => $catatanInputs[$siswaId] ?? null,
                    'status'         => 'menunggu',
                ]
            );
        }

        return redirect()->route('guru.nilai', [
            'kelas'        => $kelas,
            'mapel'        => $mapel,
            'semester'     => $semester,
            'tahun_ajaran' => $tahunAjaran,
        ])->with('success', "Nilai Kurikulum Merdeka kelas $kelas ($mapel) berhasil disimpan!");
    }

    public function ulasanCreate()
    {
        $dataGuru = DB::table('users')
            ->where('role', 'guru')
            ->where('id', '!=', Auth::id())
            ->get()
            ->map(function ($g) {
                return [
                    'id'        => $g->id,
                    'nama'      => $g->name,
                    'mapel'     => $g->jabatan ?: 'Tenaga Pengajar',
                    'deskripsi' => 'Tenaga pengajar aktif SDN Dr. Samsi.',
                    'foto'      => $g->foto ?? null,
                ];
            });

        return view('frontend.content.guru.ulasanSesamaGuru', compact('dataGuru'));
    }

    public function ulasanStore(Request $request)
    {
        $request->validate([
            'id_guru_dinilai' => 'required|integer|exists:users,id',
            'rating'          => 'required|integer|min:1|max:5',
            'isi_ulasan'      => 'required|string|min:5|max:1000',
        ]);

        if ((int) $request->input('id_guru_dinilai') === (int) Auth::id()) {
            return redirect()->back()->withErrors(['id_guru_dinilai' => 'Anda tidak dapat memberikan ulasan untuk diri sendiri.']);
        }

        if (Schema::hasTable('evaluasi_guru')) {
            DB::table('evaluasi_guru')->insert([
                'id_pengisi'       => Auth::id(),
                'id_guru_dinilai'  => $request->input('id_guru_dinilai'),
                'tanggal'          => now()->toDateString(),
                'skor'             => $request->input('rating'),
                'catatan_evaluasi' => $request->input('isi_ulasan'),
                'created_at'       => now(),
            ]);
        } else {
            DB::table('evaluasi')->insert([
                'guru_id'        => (int) $request->input('id_guru_dinilai'),
                'kelas'          => '-',
                'mata_pelajaran' => 'Ulasan Sesama Guru',
                'jenis_evaluasi' => 'Ulasan Guru (Skor ' . $request->input('rating') . '/5)',
                'semester'       => 'Ganjil',
                'jumlah_siswa'   => 0,
                'deskripsi'      => $request->input('isi_ulasan'),
                'status'         => 'menunggu',
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);
        }

        return redirect()->route('guru.ulasan.create')
            ->with('success', 'Ulasan guru berhasil dikirim dan tersimpan di database!');
    }
}
