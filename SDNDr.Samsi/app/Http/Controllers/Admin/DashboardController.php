<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UploadNilai;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiswa    = DB::table('users')->where('role', 'siswa')->count();
        $totalGuru     = DB::table('users')->where('role', 'guru')->count();
        $totalRombel   = DB::table('users')->where('role', 'siswa')->whereNotNull('kelas_jabatan')->distinct('kelas_jabatan')->count('kelas_jabatan');
        $uploadPending = DB::table('upload_nilai')->where('status', 'menunggu')->count();
        $evalBaru      = DB::table('evaluasi')->where('status', 'menunggu')->count();

        try {
            $uploadTerbaru = UploadNilai::with('guru')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
        } catch (\Throwable $e) {
            $uploadTerbaru = collect();
        }

        $agenda = DB::table('info_sekolah')
            ->orderBy('tanggal', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($info) {
                return [
                    'tgl'   => date('d M Y', strtotime($info->tanggal)),
                    'judul' => $info->judul,
                ];
            })
            ->toArray();

        return view('admin.dashboard', compact(
            'totalSiswa', 'totalGuru', 'totalRombel',
            'uploadPending', 'evalBaru',
            'uploadTerbaru', 'agenda'
        ));
    }
}
