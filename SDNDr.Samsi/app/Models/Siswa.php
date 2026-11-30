<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';

    protected $fillable = [
        'nisn', 'nama', 'jenis_kelamin', 'kelas', 'rombel',
        'tahun_ajaran', 'tempat_lahir', 'tanggal_lahir',
        'nama_ortu', 'no_hp_ortu', 'alamat', 'is_active',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'is_active'     => 'boolean',
    ];

    // Relasi
    public function nilai()   { return $this->hasMany(Nilai::class, 'siswa_id'); }
    public function absensi() { return $this->hasMany(Absensi::class, 'siswa_id'); }

    // Hitung kehadiran bulan tertentu
    public function rekapAbsensi($bulan = null)
    {
        $query = $this->absensi();
        if ($bulan) {
            $query->where('bulan', $bulan);
        }
        return [
            'hadir' => (clone $query)->where('status', 'hadir')->count(),
            'izin'  => (clone $query)->where('status', 'izin')->count(),
            'sakit' => (clone $query)->where('status', 'sakit')->count(),
            'alpha' => (clone $query)->where('status', 'alpha')->count(),
        ];
    }
}
