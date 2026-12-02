<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $table = 'absensi';
    protected $primaryKey = 'id_absensi';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'id_target',
        'id_guru_penginput',
        'tanggal',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    /**
     * Relasi ke user target (siswa yang diabsen).
     */
    public function siswa()
    {
        return $this->belongsTo(User::class, 'id_target', 'id_user');
    }

    /**
     * Relasi ke user penginput (admin/guru yang mencatat).
     */
    public function pencatat()
    {
        return $this->belongsTo(User::class, 'id_guru_penginput', 'id_user');
    }
}
