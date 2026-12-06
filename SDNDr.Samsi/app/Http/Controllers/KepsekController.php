<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class KepsekController extends Controller
{
    public function index()
    {
        try {
            $siswaRows = DB::table('siswa')->where('is_active', true)->get();
            $daftarGuru = DB::table('users')->where('role', 'guru')->where('is_active', true)->orderBy('name')->get();
            $daftarKelas = DB::table('kelas')->get()->keyBy('nama_kelas');
            $nilaiRows = DB::table('nilai')->get();
            $absensiRows = DB::table('absensi')->get();
        } catch (\Throwable $e) {
            $siswaRows = collect();
            $daftarGuru = collect();
            $daftarKelas = collect();
            $nilaiRows = collect();
            $absensiRows = collect();
        }

        $totalSiswa = $siswaRows->count();
        $totalGuru = $daftarGuru->count();
        $totalAbsensi = $absensiRows->count();
        $totalHadir = $absensiRows->filter(fn($a) => strtolower((string) $a->status) === 'hadir')->count();
        $persenHadir = $totalAbsensi > 0 ? round(($totalHadir / $totalAbsensi) * 100, 1) : 100;
        $rataNilaiSekolah = round($nilaiRows->avg('nilai_akhir') ?? 0, 1);

        $guruById = $daftarGuru->keyBy('id');

        $rekapPerKelas = $siswaRows
            ->groupBy(fn($s) => $s->kelas ?: 'Belum Ada Kelas')
            ->map(function ($group, $kelas) use ($nilaiRows, $absensiRows, $daftarKelas, $guruById) {
                $siswaIds = $group->pluck('id')->all();
                $nilaiAvg = $nilaiRows->whereIn('siswa_id', $siswaIds)->avg('nilai_akhir');
                $absKelas = $absensiRows->whereIn('siswa_id', $siswaIds);
                $absTotal = $absKelas->count();
                $absHadir = $absKelas->filter(fn($a) => strtolower((string) $a->status) === 'hadir')->count();

                $kelasRow = $daftarKelas->get($kelas);
                $wali = $kelasRow && $kelasRow->wali_kelas_id ? $guruById->get($kelasRow->wali_kelas_id) : null;

                return [
                    'kelas'        => $kelas,
                    'wali_kelas'   => $wali?->name ?? '-',
                    'jumlah_siswa' => $group->count(),
                    'rata_nilai'   => $nilaiAvg ? round($nilaiAvg, 1) : 0,
                    'persen_hadir' => $absTotal > 0 ? round(($absHadir / $absTotal) * 100, 1) : 100,
                ];
            })
            ->sortBy('kelas')
            ->values();

        try {
            $daftarSupervisi = DB::table('supervisi_guru')
                ->join('users as guru', 'supervisi_guru.guru_id', '=', 'guru.id')
                ->select('supervisi_guru.*', 'guru.name as nama_guru')
                ->orderBy('supervisi_guru.tanggal', 'desc')
                ->get();
        } catch (\Throwable $e) {
            $daftarSupervisi = collect();
        }

        return view('frontend.content.kepala_sekolah.dashboard_kepsek', compact(
            'totalSiswa',
            'totalGuru',
            'persenHadir',
            'rataNilaiSekolah',
            'rekapPerKelas',
            'daftarSupervisi',
            'daftarGuru'
        ));
    }

    public function storeSupervisi(Request $request)
    {
        $request->validate([
            'guru_id' => 'required|integer|exists:users,id',
            'tanggal' => 'required|date',
            'skor'    => 'required|integer|min:1|max:100',
            'aspek'   => 'required|string|max:150',
            'catatan' => 'nullable|string|max:1000',
        ]);

        DB::table('supervisi_guru')->insert([
            'guru_id'    => (int) $request->input('guru_id'),
            'kepsek_id'  => Auth::id(),
            'tanggal'    => $request->input('tanggal'),
            'skor'       => (int) $request->input('skor'),
            'aspek'      => $request->input('aspek'),
            'catatan'    => $request->input('catatan'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('kepsek.dashboard')
            ->with('success', 'Catatan supervisi guru berhasil disimpan.');
    }

    public function destroySupervisi($id)
    {
        DB::table('supervisi_guru')->where('id', (int) $id)->delete();

        return redirect()->route('kepsek.dashboard')
            ->with('success', 'Catatan supervisi berhasil dihapus.');
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'username' => ['required', 'string', 'max:100', 'regex:/^\S+$/', 'unique:users,username,' . $user->id],
            'email'    => 'required|email|max:255|unique:users,email,' . $user->id,
            'nip'      => ['nullable', 'string', 'max:50', 'regex:/^[0-9]+$/'],
        ]);

        $user->update($validated);

        return redirect()->route('kepsek.dashboard')
            ->with('success', 'Profil Kepala Sekolah berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password'         => 'required|string|min:6|confirmed',
        ]);

        $user = Auth::user();
        if (!Hash::check($request->input('current_password'), $user->password)) {
            return redirect()->back()->withErrors([
                'current_password' => 'Password lama tidak sesuai.',
            ]);
        }

        $user->update([
            'password' => Hash::make($request->input('password')),
        ]);

        return redirect()->route('kepsek.dashboard')
            ->with('success', 'Password Kepala Sekolah berhasil diperbarui.');
    }
}
