<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluasi extends Model
{
    protected $table = 'evaluasi';

    protected $fillable = [
        'guru_id',
        'kelas',
        'mata_pelajaran',
        'jenis_evaluasi',
        'semester',
        'jumlah_siswa',
        'deskripsi',
        'status',
        'catatan_admin',
        'diproses_oleh',
        'diproses_at',
    ];

    protected $casts = [
        'jumlah_siswa' => 'integer',
        'diproses_at'  => 'datetime',
    ];

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id', 'id_user');
    }

    public function prosesor()
    {
        return $this->belongsTo(User::class, 'diproses_oleh', 'id_user');
    }

    public function getStatusClassAttribute()
    {
        return match ($this->status) {
            'menunggu'  => 'menunggu',
            'disetujui' => 'diterima',
            default     => '',
        };
    }

    public function getLabelStatusAttribute()
    {
        return match ($this->status) {
            'menunggu'  => 'Menunggu',
            'disetujui' => 'Disetujui',
            default     => ucfirst((string) $this->status),
        };
    }
}
