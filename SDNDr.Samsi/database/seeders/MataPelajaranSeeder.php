<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MataPelajaranSeeder extends Seeder
{
    /**
     * Seed default SD mata pelajaran records.
     *
     * @return void
     */
    public function run()
    {
        $now = now();
        $guruSiti = DB::table('users')->where('role', 'guru')->orderBy('id')->value('id');
        $guruBudi = DB::table('users')->where('role', 'guru')->orderBy('id', 'desc')->value('id') ?? $guruSiti;

        $daftarMapel = [
            [
                'kode_mapel'       => 'BIND',
                'nama_mapel'       => 'Bahasa Indonesia',
                'kategori'         => 'Wajib',
                'tingkat_kelas'    => 'Semua Kelas',
                'kkm'              => 75,
                'jam_per_minggu'   => 6,
                'guru_pengampu_id' => $guruSiti,
                'deskripsi'        => 'Pembelajaran literasi, membaca, menulis, dan berbahasa Indonesia.',
                'is_active'        => true,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'kode_mapel'       => 'MTK',
                'nama_mapel'       => 'Matematika',
                'kategori'         => 'Wajib',
                'tingkat_kelas'    => 'Semua Kelas',
                'kkm'              => 72,
                'jam_per_minggu'   => 5,
                'guru_pengampu_id' => $guruBudi,
                'deskripsi'        => 'Pembelajaran berhitung, geometri, dan pemecahan masalah numerasi.',
                'is_active'        => true,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'kode_mapel'       => 'PPKN',
                'nama_mapel'       => 'PPKn',
                'kategori'         => 'Wajib',
                'tingkat_kelas'    => 'Semua Kelas',
                'kkm'              => 75,
                'jam_per_minggu'   => 4,
                'guru_pengampu_id' => $guruSiti,
                'deskripsi'        => 'Pendidikan Pancasila dan Kewarganegaraan.',
                'is_active'        => true,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'kode_mapel'       => 'IPAS',
                'nama_mapel'       => 'IPAS',
                'kategori'         => 'Wajib',
                'tingkat_kelas'    => 'Kelas III - VI',
                'kkm'              => 75,
                'jam_per_minggu'   => 5,
                'guru_pengampu_id' => $guruBudi,
                'deskripsi'        => 'Ilmu Pengetahuan Alam dan Sosial (Kurikulum Merdeka).',
                'is_active'        => true,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'kode_mapel'       => 'SBDP',
                'nama_mapel'       => 'Seni Budaya',
                'kategori'         => 'Wajib',
                'tingkat_kelas'    => 'Semua Kelas',
                'kkm'              => 75,
                'jam_per_minggu'   => 3,
                'guru_pengampu_id' => $guruSiti,
                'deskripsi'        => 'Seni rupa, seni musik, seni tari, dan prakarya.',
                'is_active'        => true,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'kode_mapel'       => 'P5',
                'nama_mapel'       => 'P5',
                'kategori'         => 'Projek P5',
                'tingkat_kelas'    => 'Semua Kelas',
                'kkm'              => 75,
                'jam_per_minggu'   => 4,
                'guru_pengampu_id' => $guruSiti,
                'deskripsi'        => 'Projek Penguatan Profil Pelajar Pancasila.',
                'is_active'        => true,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'kode_mapel'       => 'PAI',
                'nama_mapel'       => 'Pendidikan Agama',
                'kategori'         => 'Wajib',
                'tingkat_kelas'    => 'Semua Kelas',
                'kkm'              => 75,
                'jam_per_minggu'   => 4,
                'guru_pengampu_id' => null,
                'deskripsi'        => 'Pendidikan Agama dan Budi Pekerti.',
                'is_active'        => true,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'kode_mapel'       => 'PJOK',
                'nama_mapel'       => 'PJOK',
                'kategori'         => 'Wajib',
                'tingkat_kelas'    => 'Semua Kelas',
                'kkm'              => 75,
                'jam_per_minggu'   => 4,
                'guru_pengampu_id' => null,
                'deskripsi'        => 'Pendidikan Jasmani, Olahraga, dan Kesehatan.',
                'is_active'        => true,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
        ];

        foreach ($daftarMapel as $mapel) {
            DB::table('mata_pelajaran')->updateOrInsert(
                ['kode_mapel' => $mapel['kode_mapel']],
                $mapel
            );
        }
    }
}
