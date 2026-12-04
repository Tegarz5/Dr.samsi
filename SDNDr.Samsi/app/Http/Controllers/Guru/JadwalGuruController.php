<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class JadwalGuruController extends Controller
{
    private function getHariIni()
    {
        $daftarHari = [
            'Sunday'    => 'Minggu',
            'Monday'    => 'Senin',
            'Tuesday'   => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday'  => 'Kamis',
            'Friday'    => 'Jumat',
            'Saturday'  => 'Sabtu',
        ];
        return $daftarHari[Carbon::now()->format('l')];
    }

    public function index()
    {
        $guruId = Auth::id() ?? 1;
        $hariIni = $this->getHariIni();
        $tanggalHariIni = Carbon::now()->format('Y-m-d');
        $cekTabelAbsensi = Schema::hasTable('absensi');

        $jadwalHariIni = Schema::hasTable('jadwal_mengajar')
            ? DB::table('jadwal_mengajar')
                ->where('guru_id', $guruId)
                ->where('hari', $hariIni)
                ->orderBy('jam_mulai', 'asc')
                ->get()
                ->map(function ($jadwal) use ($tanggalHariIni, $cekTabelAbsensi) {
                    $sudahAbsen = $cekTabelAbsensi
                        ? DB::table('absensi')
                            ->where('dicatat_oleh', Auth::id())
                            ->whereDate('tanggal', $tanggalHariIni)
                            ->exists()
                        : false;

                    $jadwal->sudah_absen = $sudahAbsen;
                    $jamSekarang = Carbon::now()->format('H:i');

                    if ($sudahAbsen) {
                        $jadwal->status = 'Selesai';
                    } elseif ($jamSekarang >= $jadwal->jam_mulai) {
                        $jadwal->status = 'Menunggu';
                    } else {
                        $jadwal->status = 'Terjadwal';
                    }

                    return $jadwal;
                })
            : collect();

        $jumlahBelumAbsen = $jadwalHariIni->where('sudah_absen', false)->count();
        $infoGuru = $jadwalHariIni->first() ?? (Schema::hasTable('jadwal_mengajar') ? DB::table('jadwal_mengajar')->where('guru_id', $guruId)->first() : null);
        $modeLihatSemua = false;

        return view('frontend.content.guru.jadwalGuru', compact(
            'jadwalHariIni',
            'jumlahBelumAbsen',
            'infoGuru',
            'modeLihatSemua'
        ));
    }

    public function semua()
    {
        $guruId = Auth::id() ?? 1;
        $tanggalHariIni = Carbon::now()->format('Y-m-d');
        $cekTabelAbsensi = Schema::hasTable('absensi');

        $jadwalHariIni = Schema::hasTable('jadwal_mengajar')
            ? DB::table('jadwal_mengajar')
                ->where('guru_id', $guruId)
                ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
                ->orderBy('jam_mulai', 'asc')
                ->get()
                ->map(function ($jadwal) use ($tanggalHariIni, $cekTabelAbsensi) {
                    $sudahAbsen = $cekTabelAbsensi
                        ? DB::table('absensi')
                            ->where('dicatat_oleh', Auth::id())
                            ->whereDate('tanggal', $tanggalHariIni)
                            ->exists()
                        : false;

                    $jadwal->sudah_absen = $sudahAbsen;
                    $jadwal->status = $sudahAbsen ? 'Selesai' : 'Terjadwal';

                    return $jadwal;
                })
            : collect();

        // Notifikasi tetap menghitung jadwal HARI INI yang belum diabsen
        $hariIni = $this->getHariIni();
        $jumlahBelumAbsen = $jadwalHariIni->where('hari', $hariIni)->where('sudah_absen', false)->count();
        $infoGuru = $jadwalHariIni->first();
        $modeLihatSemua = true;

        return view('frontend.content.guru.jadwalGuru', compact(
            'jadwalHariIni',
            'jumlahBelumAbsen',
            'infoGuru',
            'modeLihatSemua'
        ));
    }
}