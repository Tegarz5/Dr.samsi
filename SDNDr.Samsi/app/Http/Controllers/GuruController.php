<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GuruController extends Controller
{
    public function dashboard()
    {
        $guruId = Auth::id();
        $hariIni = Carbon::now('Asia/Jakarta')->locale('id')->translatedFormat('l');

        $jadwalMengajar = DB::table('jadwal_mengajar')
            ->where('id_guru', $guruId)
            ->orderBy('jam_mulai', 'asc')
            ->get()
            ->map(function ($j) use ($hariIni) {
                return [
                    'jam'    => $j->jam_mulai . ' - ' . $j->jam_selesai,
                    'kelas'  => $j->kelas,
                    'mapel'  => $j->mata_pelajaran,
                    'ruang'  => $j->ruangan,
                    'hari'   => $j->hari,
                    'status' => strtolower($j->hari) === strtolower($hariIni) ? 'Hari Ini' : $j->hari,
                ];
            })
            ->toArray();

        $siswaList = DB::table('users')->where('role', 'siswa')->get();
        $daftarSiswa = $siswaList->map(function ($s) {
            $nilaiAvg = DB::table('nilai_siswa')->where('id_siswa', $s->id_user)->avg('nilai');
            $totalAbs = DB::table('absensi')->where('id_target', $s->id_user)->count();
            $hadirAbs = DB::table('absensi')->where('id_target', $s->id_user)->where('status', 'Hadir')->count();
            $persenHadir = $totalAbs > 0 ? round(($hadirAbs / $totalAbs) * 100) . '%' : '100%';
            $nilaiAngka = $nilaiAvg ? round($nilaiAvg, 1) : 0;

            if ($nilaiAngka >= 90) $predikat = 'A (Sangat Baik)';
            elseif ($nilaiAngka >= 80) $predikat = 'B (Baik)';
            elseif ($nilaiAngka >= 70) $predikat = 'C (Cukup)';
            else $predikat = $nilaiAngka > 0 ? 'D (Perlu Bimbingan)' : 'Belum Dinilai';

            return [
                'nisn'     => $s->username,
                'nama'     => $s->nama,
                'kelas'    => $s->kelas_jabatan ?: '-',
                'hadir'    => $persenHadir,
                'nilai'    => $nilaiAngka,
                'predikat' => $predikat,
            ];
        })->toArray();

        $stats = [
            'total_siswa'  => $siswaList->count(),
            'total_jadwal' => count($jadwalMengajar),
            'rata_nilai'   => round(DB::table('nilai_siswa')->where('id_guru', $guruId)->avg('nilai') ?? 0, 1),
            'total_materi' => DB::table('materi_tugas')->where('id_guru', $guruId)->count(),
        ];

        return view('frontend.content.guru.dashboardGuru', compact('jadwalMengajar', 'daftarSiswa', 'stats'));
    }

    public function jadwal(Request $request)
    {
        $guruId = Auth::id();
        $hariIni = Carbon::now('Asia/Jakarta')->locale('id')->translatedFormat('l');
        $tanggalHariIni = Carbon::now('Asia/Jakarta')->format('Y-m-d');
        $hariDipilih = $request->query('hari', $hariIni);

        $sudahAbsenHariIni = DB::table('absensi')
            ->where('id_guru_penginput', $guruId)
            ->where('tanggal', $tanggalHariIni)
            ->exists();

        $query = DB::table('jadwal_mengajar')->where('id_guru', $guruId);
        if ($hariDipilih !== 'Semua') {
            $query->whereRaw('LOWER(hari) = ?', [strtolower($hariDipilih)]);
        }

        $jamSekarang = Carbon::now('Asia/Jakarta')->format('H:i');
        $jumlahBelumAbsen = 0;

        $jadwalFinal = $query->orderBy('jam_mulai', 'asc')->get()->map(function ($j) use ($jamSekarang, $hariIni, $sudahAbsenHariIni, &$jumlahBelumAbsen) {
            $isHariIni = strtolower($j->hari) === strtolower($hariIni);

            if ($isHariIni && $sudahAbsenHariIni) {
                $status = 'Selesai';
            } elseif (!$isHariIni) {
                $status = 'Terjadwal';
            } else {
                if ($jamSekarang < $j->jam_mulai) {
                    $status = 'Terjadwal';
                } elseif ($jamSekarang >= $j->jam_mulai && $jamSekarang <= $j->jam_selesai) {
                    $status = 'Berlangsung';
                    $jumlahBelumAbsen++;
                } else {
                    $status = 'Belum Absen';
                    $jumlahBelumAbsen++;
                }
            }

            return [
                'id_jadwal'   => $j->id_jadwal,
                'hari'        => $j->hari,
                'mulai'       => $j->jam_mulai,
                'selesai'     => $j->jam_selesai,
                'kelas'       => $j->kelas,
                'mapel'       => $j->mata_pelajaran,
                'ruang'       => $j->ruangan,
                'sudah_absen' => $isHariIni && $sudahAbsenHariIni,
                'status'      => $status,
            ];
        })->toArray();

        $modeLihatSemua = ($hariDipilih === 'Semua');

        return view('frontend.content.guru.jadwalGuru', compact(
            'jadwalFinal', 'hariDipilih', 'hariIni', 'jumlahBelumAbsen', 'modeLihatSemua'
        ));
    }

    public function absensi(Request $request)
    {
        $kelasDipilih = $request->query('kelas', 'Kelas 5A');
        $mapelDipilih = $request->query('mapel', 'Matematika');
        $tanggalDipilih = $request->query('tanggal', Carbon::now('Asia/Jakarta')->format('Y-m-d'));

        $siswaList = DB::table('users')
            ->where('role', 'siswa')
            ->when($kelasDipilih !== 'Semua', fn($q) => $q->where('kelas_jabatan', $kelasDipilih))
            ->get();

        $absenExisting = DB::table('absensi')
            ->where('tanggal', $tanggalDipilih)
            ->get()
            ->keyBy('id_target');

        $daftarSiswa = $siswaList->map(function ($s) use ($absenExisting) {
            $existing = $absenExisting->get($s->id_user);
            return [
                'id_user'    => $s->id_user,
                'nisn'       => $s->username,
                'nama'       => $s->nama,
                'kelas'      => $s->kelas_jabatan ?: '-',
                'status'     => $existing->status ?? 'Hadir',
                'keterangan' => $existing->keterangan ?? '',
            ];
        })->toArray();

        $riwayatAbsen = DB::table('absensi as a')
            ->join('users as u', 'a.id_target', '=', 'u.id_user')
            ->where('a.tanggal', $tanggalDipilih)
            ->select('a.*', 'u.nama as nama_siswa', 'u.kelas_jabatan')
            ->orderBy('a.id_absensi', 'desc')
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

        foreach ($statuses as $idTarget => $status) {
            DB::table('absensi')->updateOrInsert(
                [
                    'id_target' => (int) $idTarget,
                    'tanggal'   => $tanggal,
                ],
                [
                    'id_guru_penginput' => $guruId,
                    'status'            => $status,
                    'keterangan'        => $keterangans[$idTarget] ?? null,
                    'created_at'        => now(),
                ]
            );
        }

        return redirect()->route('guru.absensi', ['tanggal' => $tanggal])
            ->with('success', "Absensi tanggal $tanggal berhasil disimpan ke database!");
    }

    public function materi(Request $request)
    {
        $filterKelas = $request->query('kelas', 'Semua');
        $filterMapel = $request->query('mapel', 'Semua');
        $filterTipe  = $request->query('tipe', 'Semua');

        $semuaData = DB::table('materi_tugas')->orderBy('id_materi', 'desc')->get();
        $totalMateri = $semuaData->where('tipe', 'Materi')->count();
        $totalTugas  = $semuaData->where('tipe', 'Tugas')->count();

        $dataFiltered = $semuaData->filter(function ($item) use ($filterKelas, $filterMapel, $filterTipe) {
            $cocokKelas = ($filterKelas === 'Semua' || $item->kelas === $filterKelas);
            $cocokMapel = ($filterMapel === 'Semua' || $item->mata_pelajaran === $filterMapel);
            $cocokTipe  = ($filterTipe === 'Semua'  || $item->tipe === $filterTipe);
            return $cocokKelas && $cocokMapel && $cocokTipe;
        })->map(function ($item) {
            return [
                'id'       => $item->id_materi,
                'judul'    => $item->judul,
                'tipe'     => $item->tipe,
                'kelas'    => $item->kelas,
                'mapel'    => $item->mata_pelajaran,
                'lampiran' => $item->lampiran ?: '-',
                'deadline' => $item->deadline ?: '-',
                'status'   => $item->status,
                'tanggal'  => Carbon::parse($item->created_at)->format('d M Y'),
            ];
        })->values()->toArray();

        return view('frontend.content.guru.materiTugasGuru', compact(
            'dataFiltered', 'totalMateri', 'totalTugas', 'filterKelas', 'filterMapel', 'filterTipe'
        ));
    }

    public function materiSimpan(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:200',
            'tipe'  => 'required|in:Materi,Tugas',
            'kelas' => 'required|string|max:50',
            'mapel' => 'required|string|max:100',
        ]);

        $tipe = $request->input('tipe');

        DB::table('materi_tugas')->insert([
            'id_guru'        => Auth::id(),
            'judul'          => $request->input('judul'),
            'tipe'           => $tipe,
            'kelas'          => $request->input('kelas'),
            'mata_pelajaran' => $request->input('mapel'),
            'lampiran'       => $request->input('lampiran') ?: 'Dokumen Lampiran',
            'deadline'       => $tipe === 'Tugas' ? ($request->input('deadline') ?: '-') : '-',
            'status'         => $tipe === 'Tugas' ? 'Aktif' : 'Dipublikasikan',
            'created_at'     => now(),
        ]);

        return redirect()->route('guru.materi')->with('success', "$tipe berhasil disimpan ke database!");
    }

    public function materiHapus($id)
    {
        DB::table('materi_tugas')->where('id_materi', (int) $id)->delete();

        return redirect()->route('guru.materi')->with('success', 'Materi / Tugas berhasil dihapus dari database!');
    }

    public function nilai(Request $request)
    {
        $kelasDipilih = $request->query('kelas', 'Kelas 5A');
        $mapelDipilih = $request->query('mapel', 'Matematika');
        $semesterDipilih = $request->query('semester', 'Ganjil');
        $tahunAjaran = $request->query('tahun_ajaran', '2026/2027');

        $siswaList = DB::table('users')
            ->where('role', 'siswa')
            ->when($kelasDipilih !== 'Semua', fn($q) => $q->where('kelas_jabatan', $kelasDipilih))
            ->get();

        $nilaiExisting = DB::table('nilai_siswa')
            ->where('mata_pelajaran', $mapelDipilih)
            ->where('semester', $semesterDipilih)
            ->where('tahun_ajaran', $tahunAjaran)
            ->get()
            ->keyBy('id_siswa');

        $kkm = 75;
        $totalNilaiAkhir = 0;
        $jumlahTuntas = 0;

        $daftarNilai = $siswaList->map(function ($s) use ($nilaiExisting, $kkm, &$totalNilaiAkhir, &$jumlahTuntas) {
            $existing = $nilaiExisting->get($s->id_user);
            $akhir = $existing ? (float) $existing->nilai : 0;

            if ($akhir >= 90) $predikat = 'A';
            elseif ($akhir >= 80) $predikat = 'B';
            elseif ($akhir >= 75) $predikat = 'C';
            else $predikat = 'D';

            $tuntas = ($akhir >= $kkm);
            if ($tuntas) $jumlahTuntas++;
            $totalNilaiAkhir += $akhir;

            return [
                'id_user'  => $s->id_user,
                'id_nilai' => $existing->id_nilai ?? null,
                'nisn'     => $s->username,
                'nama'     => $s->nama,
                'akhir'    => $akhir,
                'catatan'  => $existing->catatan ?? '',
                'predikat' => $predikat,
                'tuntas'   => $tuntas,
            ];
        })->toArray();

        $rataRata = count($daftarNilai) > 0 ? round($totalNilaiAkhir / count($daftarNilai), 1) : 0;
        $jumlahRemedial = count($daftarNilai) - $jumlahTuntas;

        return view('frontend.content.guru.nilaiGuru', compact(
            'daftarNilai', 'kelasDipilih', 'mapelDipilih', 'semesterDipilih', 'tahunAjaran',
            'kkm', 'rataRata', 'jumlahTuntas', 'jumlahRemedial'
        ));
    }

    public function nilaiSimpan(Request $request)
    {
        $guruId = Auth::id();
        $kelas = $request->input('kelas', 'Kelas 5A');
        $mapel = $request->input('mapel', 'Matematika');
        $semester = $request->input('semester', 'Ganjil');
        $tahunAjaran = $request->input('tahun_ajaran', '2026/2027');

        $nilaiInputs = $request->input('nilai', []);
        $catatanInputs = $request->input('catatan', []);

        foreach ($nilaiInputs as $idSiswa => $angka) {
            $nilaiFinal = min(100, max(0, (float) $angka));

            DB::table('nilai_siswa')->updateOrInsert(
                [
                    'id_siswa'       => (int) $idSiswa,
                    'mata_pelajaran' => $mapel,
                    'semester'       => $semester,
                    'tahun_ajaran'   => $tahunAjaran,
                ],
                [
                    'id_guru'    => $guruId,
                    'nilai'      => $nilaiFinal,
                    'catatan'    => $catatanInputs[$idSiswa] ?? null,
                    'created_at' => now(),
                ]
            );
        }

        return redirect()->route('guru.nilai', [
            'kelas'        => $kelas,
            'mapel'        => $mapel,
            'semester'     => $semester,
            'tahun_ajaran' => $tahunAjaran,
        ])->with('success', "Nilai kelas $kelas ($mapel) berhasil disimpan ke database!");
    }
}
