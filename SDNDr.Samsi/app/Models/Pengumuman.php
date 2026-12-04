<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    use HasFactory;

    protected $table = 'pengumuman';

    protected $fillable = [
        'judul',
        'tanggal',
        'target',
        'isi',
        'dibuat_oleh',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function getLabelTargetAttribute(): string
    {
        return match ($this->target) {
            'semua' => 'Semua (Guru & Murid)',
            'guru'  => 'Guru',
            'murid' => 'Murid',
            default => ucfirst((string) $this->target),
        };
    }
}
