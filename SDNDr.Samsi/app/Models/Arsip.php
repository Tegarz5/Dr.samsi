<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Arsip extends Model
{
    protected $table = 'arsip';

    protected $fillable = [
        'judul',
        'jenis',
        'kelas',
        'semester',
        'tahun_ajaran',
        'nama_file',
        'path_file',
        'ukuran_file',
        'format_file',
        'keterangan',
        'diarsip_oleh',
    ];

    public function pengarsip()
    {
        return $this->belongsTo(User::class, 'diarsip_oleh');
    }

    public function getIkonFormatAttribute()
    {
        return match (strtoupper((string) $this->format_file)) {
            'PDF'                => 'fa-file-pdf-o',
            'XLSX', 'XLS'        => 'fa-file-excel-o',
            'ZIP'                => 'fa-file-archive-o',
            'DOCX', 'DOC'        => 'fa-file-word-o',
            'JPG', 'JPEG', 'PNG' => 'fa-file-image-o',
            default              => 'fa-file-o',
        };
    }

    public function getWarnaFormatAttribute()
    {
        return match (strtoupper((string) $this->format_file)) {
            'PDF'                => '#c62828',
            'XLSX', 'XLS'        => '#2e7d32',
            'ZIP'                => '#6a1b9a',
            'DOCX', 'DOC'        => '#1565c0',
            'JPG', 'JPEG', 'PNG' => '#ef6c00',
            default              => '#888',
        };
    }
}
