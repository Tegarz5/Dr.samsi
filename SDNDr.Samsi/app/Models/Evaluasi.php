<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluasi extends Model
{
    protected $table = 'evaluasi';

    protected $fillable = [
        'guru_id', 'kelas', 'mata_pelajaran', 'jenis_evaluasi',
        'semester', 'jumlah_siswa', 'deskripsi', 'status',
        'catatan_admin', 'diproses_oleh', 'diproses_at',
    ];

    protected $casts = [
        'diproses_at' => 'datetime',
    ];

    // Relasi
    public function guru()     { return $this->belongsTo(User::class, 'guru_id'); }
    public function prosesor() { return $this->belongsTo(User::class, 'diproses_oleh'); }

    // Label status badge CSS class
    public function getStatusClassAttribute()
    {
        return match($this->status) {
            'menunggu'  => 'menunggu',
            'disetujui' => 'diterima',
            'ditolak'   => 'ditolak',
            default     => '',
        };
    }

    public function getLabelStatusAttribute()
    {
        return match($this->status) {
            'menunggu'  => 'Menunggu',
            'disetujui' => 'Disetujui',
            'ditolak'   => 'Ditolak',
            default     => ucfirst($this->status),
        };
    }
}
