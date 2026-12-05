<?php

namespace App\Http\Controllers\Murid;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AbsensiMuridController extends Controller
{
    public function index(Request $request)
    {
        $murid = Auth::user();

       if (!$murid || !$murid->isMurid()) {
    abort(403, 'Akses hanya untuk murid.');
    
    }
        
        // Ambil input bulan format YYYY-MM (dari <input type="month">)
        $bulanDipilih =$request->input('bulan', now()->format('Y-m'));

        // Validasi format YYYY-MM
        if (!preg_match('/^\d{4}-\d{2}$/', $bulanDipilih)) {$bulanDipilih = now()->format('Y-m');
        }

        [$tahun, $bulan] = explode('-',$bulanDipilih);

        // Resolve data siswa berdasarkan NISN atau nama user
        $siswa = Siswa::query()
            ->when($murid->nisn, fn($q) => $q->where('nisn', $murid->nisn))
            ->when(!$murid->nisn, fn($q) => $q->where('nama', $murid->name))
            ->first();

        // Ambil data absensi milik murid yang login dari database
        $dataBulan = Absensi::query()
            ->where('siswa_id', $siswa ? $siswa->id : 0)
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->orderBy('tanggal', 'asc')
            ->get();

        // Hitung ringkasan kehadiran (case-insensitive)
        $totalHadir =$dataBulan->filter(fn($item) => strtolower($item->status) === 'hadir')->count();
        $totalIzin  =$dataBulan->filter(fn($item) => strtolower($item->status) === 'izin')->count();
        $totalSakit =$dataBulan->filter(fn($item) => strtolower($item->status) === 'sakit')->count();
        $totalAlpa  =$dataBulan->filter(fn($item) => in_array(strtolower($item->status), ['alpa', 'alpha'], true))->count();

        $totalPertemuan =$dataBulan->count();

        $persentaseHadir =$totalPertemuan > 0
            ? round(($totalHadir / $totalPertemuan) * 100, 1)
            : 0;

        // Format nama bulan bahasa Indonesia (contoh: Desember 2026)
        $namaBulan = Carbon::createFromFormat('Y-m',$bulanDipilih)
            ->locale('id')
            ->translatedFormat('F Y');

        return view('frontend.content.murid.absensiMurid', compact(
            'murid',
            'dataBulan',
            'bulanDipilih',
            'namaBulan',
            'totalHadir',
            'totalIzin',
            'totalSakit',
            'totalAlpa',
            'totalPertemuan',
            'persentaseHadir'
        ));
    }
}