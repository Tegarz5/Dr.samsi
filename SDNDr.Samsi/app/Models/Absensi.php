<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $table = 'absensi';

    protected $fillable = [
        'siswa_id', 'kelas', 'tanggal', 'bulan',
        'semester', 'status', 'keterangan', 'dicatat_oleh',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    // Relasi
    public function siswa()    { return $this->belongsTo(Siswa::class, 'siswa_id'); }
    public function pencatat() { return $this->belongsTo(User::class,  'dicatat_oleh'); }

    // Scope filter bulan
    public function scopeBulan($query, $bulan)
    {
        return $query->where('bulan', $bulan);
    }

    // Scope filter kelas
    public function scopeKelas($query, $kelas)
    {
        return $query->where('kelas', $kelas);
    }
}
