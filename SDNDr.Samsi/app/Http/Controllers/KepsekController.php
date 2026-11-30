<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KepsekController extends Controller
{
    public function index()
    {
        // 1. Mengambil data Hasil Evaluasi Guru
        try {
            $evaluasi = DB::table('evaluasi_guru')
                ->join('users as guru', 'evaluasi_guru.id_guru_dinilai', '=', 'guru.id_user')
                ->join('users as pengisi', 'evaluasi_guru.id_pengisi', '=', 'pengisi.id_user')
                ->select(
                    'evaluasi_guru.*',
                    'guru.nama as nama_guru',
                    'guru.kelas_jabatan as jabatan_guru',
                    'pengisi.nama as nama_pengisi',
                    'pengisi.role as role_pengisi'
                )
                ->orderBy('evaluasi_guru.tanggal', 'desc')
                ->get();
        } catch (\Exception $e) {
            $evaluasi = collect();
        }

        // 2. Mengambil data Nilai Siswa
        try {
            $nilai = DB::table('nilai_siswa')
                ->join('users as siswa', 'nilai_siswa.id_siswa', '=', 'siswa.id_user')
                ->join('users as guru', 'nilai_siswa.id_guru', '=', 'guru.id_user')
                ->select(
                    'nilai_siswa.*',
                    'siswa.nama as nama_siswa',
                    'siswa.kelas_jabatan as kelas',
                    'siswa.kelas_jabatan as kelas_siswa',
                    'guru.nama as nama_guru'
                )
                ->orderBy('nilai_siswa.tahun_ajaran', 'desc')
                ->get();
        } catch (\Exception $e) {
            $nilai = collect();
        }

        // 3. Mengambil data Absensi
        try {
            $absensi = DB::table('absensi')
                ->join('users as target', 'absensi.id_target', '=', 'target.id_user')
                ->join('users as penginput', 'absensi.id_guru_penginput', '=', 'penginput.id_user')
                ->select(
                    'absensi.*',
                    'target.nama as nama_target',
                    'target.nama as nama_orang',
                    'target.role as role_target',
                    'target.role as peran',
                    'target.kelas_jabatan as kelas_jabatan_target',
                    'penginput.nama as nama_penginput',
                    'penginput.nama as nama_guru_penginput'
                )
                ->orderBy('absensi.tanggal', 'desc')
                ->get();
        } catch (\Exception $e) {
            $absensi = collect();
        }

        // Ringkasan Statistik untuk Kartu Atas
        $ringkasan = [
            'total_evaluasi' => $evaluasi->count(),
            'rata_skor'      => $evaluasi->count() > 0 ? number_format($evaluasi->avg('skor'), 1) : 0,
            'total_nilai'    => $nilai->count(),
            'rata_nilai'     => $nilai->count() > 0 ? number_format($nilai->avg('nilai'), 2) : 0,
            'total_absensi'  => $absensi->count(),
            'hadir_count'    => $absensi->where('status', 'Hadir')->count(),
        ];

        return view('frontend.content.kepala_sekolah.dashboard_kepsek', [
            'data_evaluasi' => $evaluasi,
            'data_nilai'    => $nilai,
            'data_absen'    => $absensi,
            'evaluasi'      => $evaluasi,
            'nilai'         => $nilai,
            'absensi'       => $absensi,
            'ringkasan'     => $ringkasan
        ]);
    }
}