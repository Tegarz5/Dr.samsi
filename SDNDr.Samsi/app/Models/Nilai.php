<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $table = 'nilai_siswa';
    protected $primaryKey = 'id_nilai';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'id_siswa',
        'id_guru',
        'mata_pelajaran',
        'semester',
        'tahun_ajaran',
        'nilai',
        'catatan',
    ];

    protected $casts = [
        'nilai'      => 'float',
        'created_at' => 'datetime',
    ];

    /**
     * Relasi ke user siswa.
     */
    public function siswa()
    {
        return $this->belongsTo(User::class, 'id_siswa', 'id_user');
    }

    /**
     * Relasi ke user guru pengampu.
     */
    public function guru()
    {
        return $this->belongsTo(User::class, 'id_guru', 'id_user');
    }

    /**
     * Hitung predikat huruf otomatis dari nilai akhir.
     */
    public function getPredikatAttribute(): string
    {
        $n = (float) $this->nilai;
        if ($n >= 90) return 'A';
        if ($n >= 80) return 'B';
        if ($n >= 70) return 'C';
        return 'D';
    }
}
