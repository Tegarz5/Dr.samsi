<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UploadNilai extends Model
{
    protected $table = 'upload_nilai';

    protected $fillable = [
        'guru_id', 'kelas', 'mata_pelajaran', 'semester',
        'nama_file', 'path_file', 'ukuran_file',
        'catatan_guru', 'status', 'catatan_admin',
        'diproses_oleh', 'diproses_at',
    ];

    protected $casts = [
        'diproses_at' => 'datetime',
    ];

    // Relasi
    public function guru()     { return $this->belongsTo(User::class, 'guru_id'); }
    public function prosesor() { return $this->belongsTo(User::class, 'diproses_oleh'); }

    // Label status
    public function getLabelStatusAttribute()
    {
        return match($this->status) {
            'menunggu' => 'Menunggu',
            'diterima' => 'Diterima',
            'ditolak'  => 'Ditolak',
            default    => ucfirst($this->status),
        };
    }
}
