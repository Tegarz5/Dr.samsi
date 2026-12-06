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
    ];

    protected $casts = [
        'jumlah_siswa' => 'integer',
    ];

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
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
