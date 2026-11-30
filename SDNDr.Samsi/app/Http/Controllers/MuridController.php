<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MuridController extends Controller
{
    public function dashboard()
    {
        $siswaId = Auth::id();

        $nilaiRows = DB::table('nilai_siswa')->where('id_siswa', $siswaId)->get();
        $absenRows = DB::table('absensi')->where('id_target', $siswaId)->get();
        $evalCount = DB::table('evaluasi_guru')->where('id_pengisi', $siswaId)->count();

        $ringkasan = [
            'jumlah_mapel' => $nilaiRows->count(),
            'rata_nilai'   => $nilaiRows->count() > 0 ? round($nilaiRows->avg('nilai'), 1) : 0,
            'total_hadir'  => $absenRows->where('status', 'Hadir')->count(),
            'total_absen'  => $absenRows->count(),
            'total_ulasan' => $evalCount,
        ];

        return view('frontend.content.murid.dashboardMurid', compact('ringkasan'));
    }

    public function nilai()
    {
        $siswaId = Auth::id();

        $dataNilai = DB::table('nilai_siswa as n')
            ->join('users as guru', 'n.id_guru', '=', 'guru.id_user')
            ->where('n.id_siswa', $siswaId)
            ->select('n.*', 'guru.nama as nama_guru')
            ->orderBy('n.mata_pelajaran', 'asc')
            ->get()
            ->map(function ($row) {
                $nilai = (float) $row->nilai;
                if ($nilai >= 90) $grade = 'A';
                elseif ($nilai >= 80) $grade = 'B';
                elseif ($nilai >= 70) $grade = 'C';
                else $grade = 'D';

                return [
                    'mapel'        => $row->mata_pelajaran,
                    'guru'         => $row->nama_guru,
                    'nilai'        => $nilai,
                    'grade'        => $grade,
                    'semester'     => $row->semester,
                    'tahun_ajaran' => $row->tahun_ajaran,
                    'catatan'      => $row->catatan,
                ];
            })
            ->toArray();

        return view('frontend.content.murid.nilaiMurid', compact('dataNilai'));
    }

    public function absensi()
    {
        $siswaId = Auth::id();

        $dataAbsensi = DB::table('absensi')
            ->where('id_target', $siswaId)
            ->orderBy('tanggal', 'desc')
            ->get()
            ->map(function ($row) {
                $tgl = Carbon::parse($row->tanggal)->locale('id');
                return [
                    'tanggal'    => $tgl->translatedFormat('d F Y'),
                    'hari'       => $tgl->translatedFormat('l'),
                    'masuk'      => $row->status === 'Hadir' ? '07:00' : '-',
                    'pulang'     => $row->status === 'Hadir' ? '13:00' : '-',
                    'status'     => $row->status,
                    'keterangan' => $row->keterangan ?: '-',
                ];
            })
            ->toArray();

        return view('frontend.content.murid.absensiMurid', compact('dataAbsensi'));
    }

    public function khs()
    {
        $user = Auth::user();
        $siswaId = $user->id_user;

        $rows = DB::table('nilai_siswa')
            ->where('id_siswa', $siswaId)
            ->orderBy('mata_pelajaran', 'asc')
            ->get();

        $daftarNilai = $rows->map(function ($r) {
            return [
                'mapel' => $r->mata_pelajaran,
                'nilai' => (float) $r->nilai,
            ];
        })->toArray();

        $firstRow = $rows->first();
        $murid = [
            'nama'         => $user->nama,
            'nis'          => $user->username,
            'kelas'        => $user->kelas_jabatan ?: '-',
            'semester'     => $firstRow->semester ?? 'Ganjil',
            'tahun_ajaran' => $firstRow->tahun_ajaran ?? '2026/2027',
            'wali_kelas'   => DB::table('users')->where('role', 'guru')->value('nama') ?? '-',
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
                    'id'        => $g->id_user,
                    'nama'      => $g->nama,
                    'mapel'     => $g->kelas_jabatan ?: 'Tenaga Pengajar',
                    'deskripsi' => 'Tenaga pengajar aktif SDN Dr. Samsi.',
                    'foto'      => null,
                ];
            });

        return view('frontend.content.murid.ulasanGuru', compact('dataGuru'));
    }

    public function ulasanStore(Request $request)
    {
        $request->validate([
            'id_guru_dinilai' => 'required|integer|exists:users,id_user',
            'rating'          => 'required|integer|min:1|max:5',
            'isi_ulasan'      => 'required|string|min:5|max:1000',
        ]);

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
