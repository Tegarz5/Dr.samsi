<?php

namespace App\Http\Controllers;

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
        $hariIni = Carbon::now('Asia/Jakarta')->locale('id')->translatedFormat('l');

        $jadwalMengajar = Schema::hasTable('jadwal_mengajar')
            ? DB::table('jadwal_mengajar')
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
                ->toArray()
            : [];

        $siswaList = DB::table('siswa')->where('is_active', true)->get();
        $daftarSiswa = $siswaList->map(function ($s) {
            $nilaiAvg = DB::table('nilai')->where('siswa_id', $s->id)->avg('nilai_akhir');
            $totalAbs = DB::table('absensi')->where('siswa_id', $s->id)->count();
            $hadirAbs = DB::table('absensi')->where('siswa_id', $s->id)->where('status', 'hadir')->count();
            $persenHadir = $totalAbs > 0 ? round(($hadirAbs / $totalAbs) * 100) . '%' : '100%';
            $nilaiAngka = $nilaiAvg ? round($nilaiAvg, 1) : 0;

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
            'total_siswa'  => $siswaList->count(),
            'total_jadwal' => count($jadwalMengajar),
            'rata_nilai'   => round(DB::table('nilai')->where('guru_id', $guruId)->avg('nilai_akhir') ?? 0, 1),
            'total_materi' => Schema::hasTable('materi_tugas')
                ? DB::table('materi_tugas')->where('id_guru', $guruId)->count()
                : 0,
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
            ->where('dicatat_oleh', $guruId)
            ->where('tanggal', $tanggalHariIni)
            ->exists();

        $jadwalFinal = [];
        $jumlahBelumAbsen = 0;

        if (Schema::hasTable('jadwal_mengajar')) {
            $query = DB::table('jadwal_mengajar')->where('id_guru', $guruId);
            if ($hariDipilih !== 'Semua') {
                $query->whereRaw('LOWER(hari) = ?', [strtolower($hariDipilih)]);
            }

            $jamSekarang = Carbon::now('Asia/Jakarta')->format('H:i');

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
                    'id_jadwal'   => $j->id_jadwal ?? $j->id ?? null,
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
        }

        $modeLihatSemua = ($hariDipilih === 'Semua');

        return view('frontend.content.guru.jadwalGuru', compact(
            'jadwalFinal', 'hariDipilih', 'hariIni', 'jumlahBelumAbsen', 'modeLihatSemua'
        ));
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

    public function materi(Request $request)
    {
        $filterKelas = $request->query('kelas', 'Semua');
        $filterMapel = $request->query('mapel', 'Semua');
        $filterTipe  = $request->query('tipe', 'Semua');

        $semuaData = Schema::hasTable('materi_tugas')
            ? DB::table('materi_tugas')->orderBy('id_materi', 'desc')->get()
            : collect();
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

        if (!Schema::hasTable('materi_tugas')) {
            return redirect()->route('guru.materi')->with('error', 'Tabel materi_tugas belum tersedia di database.');
        }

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
        if (Schema::hasTable('materi_tugas')) {
            DB::table('materi_tugas')->where('id_materi', (int) $id)->delete();
        }

        return redirect()->route('guru.materi')->with('success', 'Materi / Tugas berhasil dihapus dari database!');
    }

    public function nilai(Request $request)
    {
        $kelasDipilih = $request->query('kelas', 'Semua');
        $mapelDipilih = $request->query('mapel', 'Matematika');
        $semesterDipilih = $request->query('semester', 'Ganjil');
        $tahunAjaran = $request->query('tahun_ajaran', '2026/2027');

        $siswaList = DB::table('siswa')
            ->where('is_active', true)
            ->when($kelasDipilih !== 'Semua', fn($q) => $q->where('kelas', $kelasDipilih))
            ->get();

        $semesterFull = $semesterDipilih . ' ' . $tahunAjaran;
        $nilaiExisting = DB::table('nilai')
            ->where('mata_pelajaran', $mapelDipilih)
            ->where(function ($q) use ($semesterDipilih, $semesterFull) {
                $q->where('semester', $semesterFull)
                  ->orWhere('semester', 'like', '%' . $semesterDipilih . '%');
            })
            ->get()
            ->keyBy('siswa_id');

        $kkm = 75;
        $totalNilaiAkhir = 0;
        $jumlahTuntas = 0;

        $daftarNilai = $siswaList->map(function ($s) use ($nilaiExisting, $kkm, &$totalNilaiAkhir, &$jumlahTuntas) {
            $existing = $nilaiExisting->get($s->id);
            $tugas = $existing ? (float) ($existing->nilai_tugas ?? 0) : 0;
            $uts   = $existing ? (float) ($existing->nilai_uts ?? 0) : 0;
            $uas   = $existing ? (float) ($existing->nilai_uas ?? 0) : 0;
            $akhir = $existing ? (float) $existing->nilai_akhir : 0;

            if ($akhir >= 90) $predikat = 'A';
            elseif ($akhir >= 80) $predikat = 'B';
            elseif ($akhir >= 75) $predikat = 'C';
            else $predikat = 'D';

            $tuntas = ($akhir >= $kkm);
            if ($tuntas) $jumlahTuntas++;
            $totalNilaiAkhir += $akhir;

            return [
                'id_user'  => $s->id,
                'id_nilai' => $existing->id ?? null,
                'nisn'     => $s->nisn,
                'nama'     => $s->nama,
                'tugas'    => $tugas,
                'uts'      => $uts,
                'uas'      => $uas,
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
        $kelas = $request->input('kelas', 'Semua');
        $mapel = $request->input('mapel', 'Matematika');
        $semester = $request->input('semester', 'Ganjil');
        $tahunAjaran = $request->input('tahun_ajaran', '2026/2027');
        $semesterFull = trim($semester . ' ' . $tahunAjaran);

        $tugasInputs   = $request->input('nilai_tugas', []);
        $utsInputs     = $request->input('nilai_uts', []);
        $uasInputs     = $request->input('nilai_uas', []);
        $nilaiInputs   = $request->input('nilai', []);
        $catatanInputs = $request->input('catatan', []);

        $siswaIds = !empty($tugasInputs) ? array_keys($tugasInputs) : array_keys($nilaiInputs);

        foreach ($siswaIds as $siswaId) {
            if (!empty($tugasInputs)) {
                $tugas = min(100, max(0, (float) ($tugasInputs[$siswaId] ?? 0)));
                $uts   = min(100, max(0, (float) ($utsInputs[$siswaId] ?? 0)));
                $uas   = min(100, max(0, (float) ($uasInputs[$siswaId] ?? 0)));
                $nilaiFinal = round(($tugas * 0.30) + ($uts * 0.30) + ($uas * 0.40), 2);
            } else {
                $nilaiFinal = round(min(100, max(0, (float) ($nilaiInputs[$siswaId] ?? 0))), 2);
                $tugas = $nilaiFinal;
                $uts   = $nilaiFinal;
                $uas   = $nilaiFinal;
            }

            $predikat = $nilaiFinal >= 90 ? 'A' : ($nilaiFinal >= 80 ? 'B' : ($nilaiFinal >= 70 ? 'C' : 'D'));
            $siswa = DB::table('siswa')->where('id', (int) $siswaId)->first();

            DB::table('nilai')->updateOrInsert(
                [
                    'siswa_id'       => (int) $siswaId,
                    'mata_pelajaran' => $mapel,
                    'semester'       => $semesterFull,
                ],
                [
                    'guru_id'     => $guruId,
                    'kelas'       => $siswa->kelas ?? $kelas,
                    'nilai_tugas' => $tugas,
                    'nilai_uts'   => $uts,
                    'nilai_uas'   => $uas,
                    'nilai_akhir' => $nilaiFinal,
                    'predikat'    => $predikat,
                    'catatan'     => $catatanInputs[$siswaId] ?? null,
                    'status'      => 'menunggu',
                    'updated_at'  => now(),
                    'created_at'  => now(),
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

    public function nilaiTambah(Request $request)
    {
        $request->validate([
            'id_siswa'       => 'required|integer|exists:siswa,id',
            'mata_pelajaran' => 'required|string|max:100',
            'jenis_tugas'    => 'required|string|max:50',
            'nama_tugas'     => 'required|string|max:150',
            'nilai'          => 'required|numeric|min:0|max:100',
            'catatan'        => 'nullable|string|max:255',
        ]);

        $siswaId      = (int) $request->input('id_siswa');
        $siswa        = DB::table('siswa')->where('id', $siswaId)->first();
        $mapel        = $request->input('mata_pelajaran');
        $semester     = $request->input('semester', 'Ganjil');
        $tahunAjaran  = $request->input('tahun_ajaran', '2026/2027');
        $semesterFull = trim($semester . ' ' . $tahunAjaran);
        $nilaiFinal   = round(min(100, max(0, (float) $request->input('nilai'))), 2);
        $predikat     = $nilaiFinal >= 90 ? 'A' : ($nilaiFinal >= 80 ? 'B' : ($nilaiFinal >= 70 ? 'C' : 'D'));
        $catatanLabel = trim($request->input('jenis_tugas') . ' - ' . $request->input('nama_tugas'));
        $catatan      = $request->filled('catatan') ? $catatanLabel . ': ' . $request->input('catatan') : $catatanLabel;

        DB::table('nilai')->updateOrInsert(
            [
                'siswa_id'       => $siswaId,
                'mata_pelajaran' => $mapel,
                'semester'       => $semesterFull,
            ],
            [
                'guru_id'     => Auth::id(),
                'kelas'       => $siswa->kelas ?? '-',
                'nilai_tugas' => $nilaiFinal,
                'nilai_uts'   => $nilaiFinal,
                'nilai_uas'   => $nilaiFinal,
                'nilai_akhir' => $nilaiFinal,
                'predikat'    => $predikat,
                'catatan'     => $catatan,
                'status'      => 'menunggu',
                'updated_at'  => now(),
                'created_at'  => now(),
            ]
        );

        return redirect()->back()->with('success', 'Nilai tugas baru berhasil ditambahkan!');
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
