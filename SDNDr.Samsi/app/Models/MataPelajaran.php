<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    use HasFactory;

    protected $table = 'mata_pelajaran';

    protected $fillable = [
        'kode_mapel',
        'nama_mapel',
        'kategori',
        'tingkat_kelas',
        'kkm',
        'jam_per_minggu',
        'guru_pengampu_id',
        'deskripsi',
        'is_active',
    ];

    protected $casts = [
        'kkm'            => 'integer',
        'jam_per_minggu' => 'integer',
        'is_active'      => 'boolean',
    ];

    public function scopeAktif($query)
    {
        return $query->where('is_active', true);
    }

    public function guruPengampu()
    {
        return $this->belongsTo(User::class, 'guru_pengampu_id', 'id_user');
    }
}
