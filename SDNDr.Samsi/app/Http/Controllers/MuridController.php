<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MuridController extends Controller
{
    private function resolveSiswa()
    {
        $user = Auth::user();
        if (!$user) {
            return null;
        }
        return DB::table('siswa')
            ->when($user->nisn, fn($q) => $q->where('nisn', $user->nisn))
            ->when(!$user->nisn, fn($q) => $q->where('nama', $user->name))
            ->first();
    }

    public function dashboard()
    {
        $user = Auth::user();
        $siswa = $this->resolveSiswa();
        $siswaId = $siswa->id ?? 0;

        $nilaiRows = DB::table('nilai')->where('siswa_id', $siswaId)->get();
        $absenRows = DB::table('absensi')->where('siswa_id', $siswaId)->get();
        $evalCount = Schema::hasTable('evaluasi_guru')
            ? DB::table('evaluasi_guru')->where('id_pengisi', $user->id)->count()
            : 0;

        $ringkasan = [
            'jumlah_mapel' => $nilaiRows->count(),
            'rata_nilai'   => $nilaiRows->count() > 0 ? round($nilaiRows->avg('nilai_akhir'), 1) : 0,
            'total_hadir'  => $absenRows->where('status', 'hadir')->count(),
            'total_absen'  => $absenRows->count(),
            'total_ulasan' => $evalCount,
        ];

        return view('frontend.content.murid.dashboardMurid', compact('ringkasan'));
    }

    public function nilai()
    {
        $siswa = $this->resolveSiswa();
        $siswaId = $siswa->id ?? 0;

        $dataNilai = DB::table('nilai as n')
            ->join('users as guru', 'n.guru_id', '=', 'guru.id')
            ->where('n.siswa_id', $siswaId)
            ->select('n.*', 'guru.name as nama_guru')
            ->orderBy('n.mata_pelajaran', 'asc')
            ->get()
            ->map(function ($row) {
                $nilai = (float) $row->nilai_akhir;
                $grade = $row->predikat ?: ($nilai >= 90 ? 'A' : ($nilai >= 80 ? 'B' : ($nilai >= 70 ? 'C' : 'D')));

                return [
                    'mapel'        => $row->mata_pelajaran,
                    'guru'         => $row->nama_guru,
                    'nilai'        => $nilai,
                    'grade'        => $grade,
                    'semester'     => $row->semester,
                    'tahun_ajaran' => '-',
                    'catatan'      => $row->catatan,
                ];
            })
            ->toArray();

        return view('frontend.content.murid.nilaiMurid', compact('dataNilai'));
    }

    public function absensi()
    {
        $siswa = $this->resolveSiswa();
        $siswaId = $siswa->id ?? 0;

        $dataAbsensi = DB::table('absensi')
            ->where('siswa_id', $siswaId)
            ->orderBy('tanggal', 'desc')
            ->get()
            ->map(function ($row) {
                $tgl = Carbon::parse($row->tanggal)->locale('id');
                return [
                    'tanggal'    => $tgl->translatedFormat('d F Y'),
                    'hari'       => $tgl->translatedFormat('l'),
                    'masuk'      => $row->status === 'hadir' ? '07:00' : '-',
                    'pulang'     => $row->status === 'hadir' ? '13:00' : '-',
                    'status'     => ucfirst($row->status),
                    'keterangan' => $row->keterangan ?: '-',
                ];
            })
            ->toArray();

        return view('frontend.content.murid.absensiMurid', compact('dataAbsensi'));
    }

    public function khs()
    {
        $user = Auth::user();
        $siswa = $this->resolveSiswa();
        $siswaId = $siswa->id ?? 0;

        $rows = DB::table('nilai')
            ->where('siswa_id', $siswaId)
            ->orderBy('mata_pelajaran', 'asc')
            ->get();

        $daftarNilai = $rows->map(function ($r) {
            return [
                'mapel' => $r->mata_pelajaran,
                'nilai' => (float) $r->nilai_akhir,
            ];
        })->toArray();

        $firstRow = $rows->first();
        $murid = [
            'nama'         => $siswa->nama ?? $user->name,
            'nis'          => $siswa->nisn ?? $user->nisn ?? '-',
            'kelas'        => $siswa->kelas ?? $user->jabatan ?? '-',
            'semester'     => $firstRow->semester ?? 'Ganjil 2026/2027',
            'tahun_ajaran' => $siswa->tahun_ajaran ?? '2026/2027',
            'wali_kelas'   => DB::table('users')->where('role', 'guru')->value('name') ?? '-',
        ];

        return view('frontend.content.murid.khsMurid', compact('murid', 'daftarNilai'));
    }

    public function ulasanCreate()
    {
        $dataGuru = DB::table('users')
            ->where('role', 'guru')
            ->get()
            ->map(function ($g) {
                return [
                    'id'        => $g->id,
                    'nama'      => $g->name,
                    'mapel'     => $g->jabatan ?: 'Tenaga Pengajar',
                    'deskripsi' => 'Tenaga pengajar aktif SDN Dr. Samsi.',
                    'foto'      => null,
                ];
            });

        return view('frontend.content.murid.ulasanGuru', compact('dataGuru'));
    }

    public function ulasanStore(Request $request)
    {
        $request->validate([
            'id_guru_dinilai' => 'required|integer|exists:users,id',
            'rating'          => 'required|integer|min:1|max:5',
            'isi_ulasan'      => 'required|string|min:5|max:1000',
        ]);

        if (!Schema::hasTable('evaluasi_guru')) {
            return redirect()->route('murid.ulasan.create')
                ->with('error', 'Fitur ulasan guru belum memiliki tabel evaluasi_guru di database.');
        }

        DB::table('evaluasi_guru')->insert([
            'id_pengisi'       => Auth::id(),
            'id_guru_dinilai'  => $request->input('id_guru_dinilai'),
            'tanggal'          => now()->toDateString(),
            'skor'             => $request->input('rating'),
            'catatan_evaluasi' => $request->input('isi_ulasan'),
            'created_at'       => now(),
        ]);

        return redirect()->route('murid.ulasan.create')
            ->with('success', 'Ulasan guru berhasil dikirim dan tersimpan di database!');
    }
}
