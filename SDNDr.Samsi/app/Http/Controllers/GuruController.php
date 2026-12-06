<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class GuruController extends Controller
{
    private function redirectIfGuruMapel()
    {
        if (Auth::user() && Auth::user()->isGuruMapel()) {
            return redirect()->route('guru.supervisi');
        }

        return null;
    }

    public function dashboard()
    {
        if ($redirect = $this->redirectIfGuruMapel()) {
            return $redirect;
        }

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
        if ($redirect = $this->redirectIfGuruMapel()) {
            return $redirect;
        }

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
        if ($redirect = $this->redirectIfGuruMapel()) {
            return $redirect;
        }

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

    public function ulasanCreate()
    {
        if ($redirect = $this->redirectIfGuruMapel()) {
            return $redirect;
        }

        $dataGuru = DB::table('users')
            ->where('role', 'guru')
            ->where('is_active', true)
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
        if ($redirect = $this->redirectIfGuruMapel()) {
            return $redirect;
        }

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

    public function supervisi()
    {
        $guruId = Auth::id();

        try {
            $daftarSupervisi = DB::table('supervisi_guru')
                ->leftJoin('users as kepsek', 'supervisi_guru.kepsek_id', '=', 'kepsek.id')
                ->where('supervisi_guru.guru_id', $guruId)
                ->select('supervisi_guru.*', 'kepsek.name as nama_kepsek')
                ->orderBy('supervisi_guru.tanggal', 'desc')
                ->orderBy('supervisi_guru.id', 'desc')
                ->get();
        } catch (\Throwable $e) {
            $daftarSupervisi = collect();
        }

        $totalSupervisi = $daftarSupervisi->count();
        $rataSkor = $totalSupervisi > 0 ? round($daftarSupervisi->avg('skor'), 1) : 0;
        $skorTerakhir = $totalSupervisi > 0 ? (int) $daftarSupervisi->first()->skor : null;

        return view('frontend.content.guru.supervisiGuru', compact(
            'daftarSupervisi',
            'totalSupervisi',
            'rataSkor',
            'skorTerakhir'
        ));
    }
}
