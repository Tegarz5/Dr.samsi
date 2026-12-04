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
            $nilai = DB::table('nilai')
                ->join('siswa', 'nilai.siswa_id', '=', 'siswa.id')
                ->join('users as guru', 'nilai.guru_id', '=', 'guru.id')
                ->select(
                    'nilai.*',
                    'nilai.nilai_akhir as nilai',
                    'siswa.nama as nama_siswa',
                    'siswa.kelas as kelas',
                    'siswa.kelas as kelas_siswa',
                    'guru.name as nama_guru'
                )
                ->orderBy('nilai.created_at', 'desc')
                ->get();
        } catch (\Exception $e) {
            $nilai = collect();
        }

        // 3. Mengambil data Absensi
        try {
            $absensi = DB::table('absensi')
                ->join('siswa as target', 'absensi.siswa_id', '=', 'target.id')
                ->leftJoin('users as penginput', 'absensi.dicatat_oleh', '=', 'penginput.id')
                ->select(
                    'absensi.*',
                    'target.nama as nama_target',
                    'target.nama as nama_orang',
                    DB::raw("'murid' as role_target"),
                    DB::raw("'murid' as peran"),
                    'target.kelas as kelas_jabatan_target',
                    'penginput.name as nama_penginput',
                    'penginput.name as nama_guru_penginput'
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
            'hadir_count'    => $absensi->where('status', 'hadir')->count(),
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