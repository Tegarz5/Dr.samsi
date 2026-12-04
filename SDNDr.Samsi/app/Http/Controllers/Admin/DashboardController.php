<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use App\Models\UploadNilai;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiswa      = DB::table('siswa')->where('is_active', true)->count();
        $totalGuru       = DB::table('users')->where('role', 'guru')->count();
        $totalRombel     = Schema::hasTable('kelas')
            ? DB::table('kelas')->count()
            : DB::table('siswa')->where('is_active', true)->whereNotNull('kelas')->distinct('kelas')->count('kelas');
        $totalMapel      = Schema::hasTable('mata_pelajaran') ? DB::table('mata_pelajaran')->where('is_active', true)->count() : 0;
        $totalArsip      = Schema::hasTable('arsip') ? DB::table('arsip')->count() : 0;
        $totalPengumuman = Schema::hasTable('pengumuman') ? DB::table('pengumuman')->count() : 0;
        $uploadPending   = DB::table('upload_nilai')->where('status', 'menunggu')->count();
        $evalBaru        = DB::table('evaluasi')->where('status', 'menunggu')->count();

        try {
            $uploadTerbaru = UploadNilai::with('guru')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
        } catch (\Throwable $e) {
            $uploadTerbaru = collect();
        }

        $agenda = Schema::hasTable('pengumuman')
            ? Pengumuman::orderBy('tanggal', 'desc')
                ->orderBy('id', 'desc')
                ->limit(5)
                ->get()
                ->map(function ($p) {
                    return [
                        'tgl'    => $p->tanggal ? $p->tanggal->format('d M Y') : '-',
                        'judul'  => $p->judul,
                        'target' => $p->target,
                    ];
                })
                ->toArray()
            : [];

        $notifikasiTerbaru = [];
        $today = now()->toDateString();

        $guruBaru = DB::table('users')->where('role', 'guru')->whereDate('created_at', $today)->count();
        if ($guruBaru > 0) {
            $notifikasiTerbaru[] = ['teks' => $guruBaru . ' data guru baru ditambahkan hari ini', 'url' => route('admin.guru')];
        }

        $muridBaru = DB::table('siswa')->whereDate('created_at', $today)->count();
        if ($muridBaru > 0) {
            $notifikasiTerbaru[] = ['teks' => $muridBaru . ' data murid baru ditambahkan hari ini', 'url' => route('admin.murid')];
        }

        if (Schema::hasTable('kelas')) {
            $kelasBaru = DB::table('kelas')->whereDate('created_at', $today)->count();
            if ($kelasBaru > 0) {
                $notifikasiTerbaru[] = ['teks' => $kelasBaru . ' kelas baru ditambahkan hari ini', 'url' => route('admin.kelas')];
            }
            $kelasTanpaWali = DB::table('kelas')->whereNull('wali_kelas_id')->count();
            if ($kelasTanpaWali > 0) {
                $notifikasiTerbaru[] = ['teks' => $kelasTanpaWali . ' kelas belum memiliki wali kelas', 'url' => route('admin.kelas')];
            }
        }

        if (Schema::hasTable('arsip')) {
            $arsipBaru = DB::table('arsip')->whereDate('created_at', $today)->count();
            if ($arsipBaru > 0) {
                $notifikasiTerbaru[] = ['teks' => $arsipBaru . ' dokumen arsip baru diunggah hari ini', 'url' => route('admin.arsip')];
            }
        }

        if (Schema::hasTable('pengumuman')) {
            $pengumumanBaru = DB::table('pengumuman')->whereDate('created_at', $today)->count();
            if ($pengumumanBaru > 0) {
                $notifikasiTerbaru[] = ['teks' => $pengumumanBaru . ' pengumuman baru dipublikasikan hari ini', 'url' => route('admin.pengumuman')];
            }
        }

        return view('admin.dashboard', compact(
            'totalSiswa', 'totalGuru', 'totalRombel',
            'totalMapel', 'totalArsip', 'totalPengumuman',
            'uploadPending', 'evalBaru',
            'uploadTerbaru', 'agenda', 'notifikasiTerbaru'
        ));
    }
}
