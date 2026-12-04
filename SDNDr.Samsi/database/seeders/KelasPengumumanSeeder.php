<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kelas;
use App\Models\Pengumuman;
use App\Models\User;

class KelasPengumumanSeeder extends Seeder
{
    public function run()
    {
        $guru = User::guru()->first();
        $admin = User::admin()->first();

        $daftarKelas = [
            ['nama_kelas' => '1A', 'tingkat' => 1, 'tahun_ajaran' => '2026/2027', 'wali_kelas_id' => $guru?->id],
            ['nama_kelas' => '2A', 'tingkat' => 2, 'tahun_ajaran' => '2026/2027', 'wali_kelas_id' => $guru?->id],
            ['nama_kelas' => '3A', 'tingkat' => 3, 'tahun_ajaran' => '2026/2027', 'wali_kelas_id' => $guru?->id],
            ['nama_kelas' => '4A', 'tingkat' => 4, 'tahun_ajaran' => '2026/2027', 'wali_kelas_id' => $guru?->id],
            ['nama_kelas' => '5A', 'tingkat' => 5, 'tahun_ajaran' => '2026/2027', 'wali_kelas_id' => $guru?->id],
            ['nama_kelas' => '6A', 'tingkat' => 6, 'tahun_ajaran' => '2026/2027', 'wali_kelas_id' => $guru?->id],
        ];

        foreach ($daftarKelas as $k) {
            Kelas::firstOrCreate(['nama_kelas' => $k['nama_kelas']], $k);
        }

        Pengumuman::firstOrCreate(
            ['judul' => 'Pembagian Rapor Semester Ganjil 2026/2027'],
            [
                'tanggal'     => '2026-12-03',
                'target'      => 'semua',
                'isi'         => 'Orang tua/wali murid dapat melihat rekap nilai rapor semester ganjil langsung melalui portal SIAKAD mulai tanggal 18 Desember 2026.',
                'dibuat_oleh' => $admin?->id,
            ]
        );
    }
}
