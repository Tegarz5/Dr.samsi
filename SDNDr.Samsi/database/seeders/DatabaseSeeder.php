<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Siswa;
use App\Models\Nilai;
use App\Models\UploadNilai;
use App\Models\Evaluasi;
use App\Models\Arsip;
use App\Models\Absensi;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Akun Pengguna
        $admin = User::firstOrCreate(
            ['email' => 'admin@sdndrsamsi.sch.id'],
            [
                'name'      => 'Administrator SDN Dr. Samsi',
                'password'  => Hash::make('password'),
                'role'      => 'admin',
                'jabatan'   => 'Kepala Tata Usaha / Admin',
                'is_active' => true,
            ]
        );

        $guru = User::firstOrCreate(
            ['email' => 'guru@sdndrsamsi.sch.id'],
            [
                'name'      => 'Aep Hidayat Nurjaya S.Pd.M.Kom.',
                'password'  => Hash::make('password'),
                'role'      => 'guru',
                'nip'       => '19860412 201001 2 008',
                'jabatan'   => 'Wali Kelas VI-A & Guru Tematik',
                'is_active' => true,
            ]
        );

        $murid = User::firstOrCreate(
            ['email' => 'murid@sdndrsamsi.sch.id'],
            [
                'name'      => 'Ahmad Rizky Pratama',
                'password'  => Hash::make('password'),
                'role'      => 'murid',
                'nisn'      => '0124891021',
                'is_active' => true,
            ]
        );

        // 2. Data Siswa
        $siswaData = [
            ['nisn' => '0124891021', 'nama' => 'Ahmad Rizky Pratama',    'jenis_kelamin' => 'L', 'kelas' => 'Kelas VI-A', 'rombel' => 'Kelas 6', 'tahun_ajaran' => '2026/2027'],
            ['nisn' => '0124891022', 'nama' => 'Aisyah Putri Maharani',  'jenis_kelamin' => 'P', 'kelas' => 'Kelas VI-A', 'rombel' => 'Kelas 6', 'tahun_ajaran' => '2026/2027'],
            ['nisn' => '0124891023', 'nama' => 'Bagas Adi Nugroho',      'jenis_kelamin' => 'L', 'kelas' => 'Kelas VI-A', 'rombel' => 'Kelas 6', 'tahun_ajaran' => '2026/2027'],
            ['nisn' => '0124891024', 'nama' => 'Citra Lestari Dewi',     'jenis_kelamin' => 'P', 'kelas' => 'Kelas VI-A', 'rombel' => 'Kelas 6', 'tahun_ajaran' => '2026/2027'],
            ['nisn' => '0124891025', 'nama' => 'Dimas Fajar Ramadhan',   'jenis_kelamin' => 'L', 'kelas' => 'Kelas VI-A', 'rombel' => 'Kelas 6', 'tahun_ajaran' => '2026/2027'],
            ['nisn' => '0124891031', 'nama' => 'Fani Rahmawati',         'jenis_kelamin' => 'P', 'kelas' => 'Kelas V-B',  'rombel' => 'Kelas 5', 'tahun_ajaran' => '2026/2027'],
            ['nisn' => '0124891032', 'nama' => 'Gilang Ramadhan',        'jenis_kelamin' => 'L', 'kelas' => 'Kelas V-B',  'rombel' => 'Kelas 5', 'tahun_ajaran' => '2026/2027'],
            ['nisn' => '0124891033', 'nama' => 'Hana Safitri',           'jenis_kelamin' => 'P', 'kelas' => 'Kelas IV-A', 'rombel' => 'Kelas 4', 'tahun_ajaran' => '2026/2027'],
        ];

        $createdSiswa = [];
        foreach ($siswaData as $sd) {
            $createdSiswa[] = Siswa::firstOrCreate(['nisn' => $sd['nisn']], $sd);
        }

        // 3. Data Nilai Siswa
        $nilaiNilai = [
            ['tugas' => 88, 'uts' => 90, 'status' => 'terverifikasi'],
            ['tugas' => 92, 'uts' => 94, 'status' => 'terverifikasi'],
            ['tugas' => 84, 'uts' => 82, 'status' => 'terverifikasi'],
            ['tugas' => 89, 'uts' => 87, 'status' => 'menunggu'],
            ['tugas' => 80, 'uts' => 85, 'status' => 'menunggu'],
            ['tugas' => 91, 'uts' => 89, 'status' => 'terverifikasi'],
            ['tugas' => 78, 'uts' => 80, 'status' => 'terverifikasi'],
            ['tugas' => 95, 'uts' => 93, 'status' => 'menunggu'],
        ];

        foreach ($createdSiswa as $idx => $s) {
            $conf = $nilaiNilai[$idx] ?? ['tugas' => 85, 'uts' => 85, 'status' => 'menunggu'];
            Nilai::firstOrCreate(
                [
                    'siswa_id'       => $s->id,
                    'mata_pelajaran' => 'Matematika',
                    'semester'       => 'Ganjil 2026/2027',
                ],
                [
                    'guru_id'     => $guru->id,
                    'kelas'       => $s->kelas,
                    'nilai_tugas' => $conf['tugas'],
                    'nilai_uts'   => $conf['uts'],
                    'nilai_uas'   => 0,
                    'status'      => $conf['status'],
                    'verified_by' => $conf['status'] === 'terverifikasi' ? $admin->id : null,
                    'verified_at' => $conf['status'] === 'terverifikasi' ? now() : null,
                ]
            );
        }

        // 4. Data Upload Nilai (Guru Minta Upload ke Admin)
        $uploads = [
            [
                'guru_id'        => $guru->id,
                'kelas'          => 'Kelas VI-A',
                'mata_pelajaran' => 'Matematika',
                'semester'       => 'Ganjil 2026/2027',
                'nama_file'      => 'nilai-uts-matematika-vi-a.xlsx',
                'path_file'      => 'upload_nilai/demo-uts.xlsx',
                'ukuran_file'    => '48 KB',
                'catatan_guru'   => 'Nilai UTS Matematika — 32 siswa. Mohon diverifikasi dan diinput ke rapor.',
                'status'         => 'menunggu',
            ],
            [
                'guru_id'        => $guru->id,
                'kelas'          => 'Kelas V-B',
                'mata_pelajaran' => 'Bahasa Indonesia',
                'semester'       => 'Ganjil 2026/2027',
                'nama_file'      => 'nilai-bahasa-indonesia-v-b.xlsx',
                'path_file'      => 'upload_nilai/demo-bindo.xlsx',
                'ukuran_file'    => '36 KB',
                'catatan_guru'   => 'Nilai tugas + harian Bahasa Indonesia periode Oktober–November.',
                'status'         => 'menunggu',
            ],
            [
                'guru_id'        => $guru->id,
                'kelas'          => 'Kelas IV-A',
                'mata_pelajaran' => 'IPAS',
                'semester'       => 'Ganjil 2026/2027',
                'nama_file'      => 'nilai-projek-ipas-iv-a.xlsx',
                'path_file'      => 'upload_nilai/demo-ipas.xlsx',
                'ukuran_file'    => '55 KB',
                'catatan_guru'   => 'Nilai projek P5 terintegrasi IPAS.',
                'status'         => 'menunggu',
            ],
            [
                'guru_id'        => $guru->id,
                'kelas'          => 'Kelas III-B',
                'mata_pelajaran' => 'Pendidikan Agama',
                'semester'       => 'Ganjil 2026/2027',
                'nama_file'      => 'nilai-agama-iii-b.xlsx',
                'path_file'      => 'upload_nilai/demo-agama.xlsx',
                'ukuran_file'    => '30 KB',
                'catatan_guru'   => 'Nilai harian dan hafalan surat pendek.',
                'status'         => 'diterima',
            ],
            [
                'guru_id'        => $guru->id,
                'kelas'          => 'Kelas II-A',
                'mata_pelajaran' => 'SBdP',
                'semester'       => 'Ganjil 2026/2027',
                'nama_file'      => 'nilai-sbdp-ii-a.xlsx',
                'path_file'      => 'upload_nilai/demo-sbdp.xlsx',
                'ukuran_file'    => '22 KB',
                'catatan_guru'   => 'Format mohon disesuaikan kembali.',
                'status'         => 'ditolak',
            ],
        ];

        foreach ($uploads as $u) {
            UploadNilai::firstOrCreate(['nama_file' => $u['nama_file']], $u);
        }

        // 5. Data Evaluasi
        $evaluasis = [
            ['kelas' => 'Kelas VI-A',  'mata_pelajaran' => 'Matematika',       'jenis_evaluasi' => 'Evaluasi Harian',    'jumlah_siswa' => 32, 'status' => 'menunggu'],
            ['kelas' => 'Kelas V-B',   'mata_pelajaran' => 'Bahasa Indonesia', 'jenis_evaluasi' => 'Evaluasi UTS',       'jumlah_siswa' => 30, 'status' => 'menunggu'],
            ['kelas' => 'Kelas IV-A',  'mata_pelajaran' => 'IPAS',             'jenis_evaluasi' => 'Evaluasi Projek P5', 'jumlah_siswa' => 29, 'status' => 'menunggu'],
            ['kelas' => 'Kelas III-B', 'mata_pelajaran' => 'Pendidikan Agama', 'jenis_evaluasi' => 'Evaluasi Harian',    'jumlah_siswa' => 28, 'status' => 'disetujui'],
            ['kelas' => 'Kelas II-A',  'mata_pelajaran' => 'SBdP',             'jenis_evaluasi' => 'Evaluasi Harian',    'jumlah_siswa' => 27, 'status' => 'disetujui'],
            ['kelas' => 'Kelas I-A',   'mata_pelajaran' => 'Matematika',       'jenis_evaluasi' => 'Evaluasi Harian',    'jumlah_siswa' => 26, 'status' => 'menunggu'],
        ];

        foreach ($evaluasis as $e) {
            Evaluasi::firstOrCreate(
                [
                    'guru_id'        => $guru->id,
                    'kelas'          => $e['kelas'],
                    'mata_pelajaran' => $e['mata_pelajaran'],
                    'jenis_evaluasi' => $e['jenis_evaluasi'],
                ],
                array_merge($e, ['semester' => 'Ganjil 2026/2027'])
            );
        }

        // 6. Data Pengarsipan
        $arsipData = [
            ['judul' => 'Rapor Semester Genap 2025/2026 — Kelas VI', 'jenis' => 'Rapor',   'kelas' => 'Kelas VI',    'semester' => 'Genap 2025/2026',  'nama_file' => 'rapor-genap-2526-kelas-vi.pdf',   'ukuran_file' => '2.4 MB',  'format_file' => 'PDF',  'path_file' => 'arsip/demo-rapor6.pdf'],
            ['judul' => 'Rapor Semester Ganjil 2025/2026 — Kelas V',  'jenis' => 'Rapor',   'kelas' => 'Kelas V',     'semester' => 'Ganjil 2025/2026', 'nama_file' => 'rapor-ganjil-2526-kelas-v.pdf',   'ukuran_file' => '1.9 MB',  'format_file' => 'PDF',  'path_file' => 'arsip/demo-rapor5.pdf'],
            ['judul' => 'Berkas PPDB TA 2026/2027 — Semua Kelas',      'jenis' => 'PPDB',    'kelas' => 'Semua Kelas', 'semester' => '—',                'nama_file' => 'berkas-ppdb-2627.zip',            'ukuran_file' => '15.2 MB', 'format_file' => 'ZIP',  'path_file' => 'arsip/demo-ppdb.zip'],
            ['judul' => 'Surat Keputusan Pembagian Tugas Guru 2026',  'jenis' => 'Surat',   'kelas' => '—',           'semester' => 'Ganjil 2026/2027', 'nama_file' => 'sk-pembagian-tugas-2627.pdf',     'ukuran_file' => '540 KB',  'format_file' => 'PDF',  'path_file' => 'arsip/demo-sk.pdf'],
            ['judul' => 'Rekap Nilai UTS Ganjil 2026/2027',           'jenis' => 'Nilai',   'kelas' => 'Semua Kelas', 'semester' => 'Ganjil 2026/2027', 'nama_file' => 'rekap-nilai-uts-ganjil-2627.xlsx', 'ukuran_file' => '890 KB',  'format_file' => 'XLSX', 'path_file' => 'arsip/demo-nilai.xlsx'],
            ['judul' => 'Rekap Absensi Oktober 2026',                  'jenis' => 'Absensi', 'kelas' => 'Semua Kelas', 'semester' => 'Ganjil 2026/2027', 'nama_file' => 'absensi-oktober-2026.xlsx',          'ukuran_file' => '350 KB',  'format_file' => 'XLSX', 'path_file' => 'arsip/demo-absen.xlsx'],
        ];

        foreach ($arsipData as $ar) {
            Arsip::firstOrCreate(
                ['judul' => $ar['judul']],
                array_merge($ar, [
                    'diarsip_oleh' => $admin->id,
                    'tahun_ajaran' => '2026/2027',
                ])
            );
        }
    }
}
