<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $table = 'nilai';

    protected $fillable = [
        'siswa_id',
        'guru_id',
        'mata_pelajaran',
        'kelas',
        'semester',
        'nilai_tugas',
        'nilai_uts',
        'nilai_uas',
        'nilai_akhir',
        'predikat',
        'catatan',
        'status',
        'verified_by',
        'verified_at',
    ];

    protected $casts = [
        'nilai_tugas' => 'float',
        'nilai_uts'   => 'float',
        'nilai_uas'   => 'float',
        'nilai_akhir' => 'float',
        'verified_at' => 'datetime',
    ];

    /**
     * Relasi ke data siswa.
     */
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    /**
     * Relasi ke user guru pengampu.
     */
    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    /**
     * Relasi ke user verifikator.
     */
    public function verifikator()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function getNilaiAttribute()
    {
        return $this->attributes['nilai_akhir'] ?? 0;
    }

    protected static function boot()
    {
        parent::boot();
        static::saving(function ($model) {
            if ($model->nilai_akhir === null || $model->isDirty(['nilai_tugas', 'nilai_uts', 'nilai_uas'])) {
                if (($model->nilai_uas ?? 0) > 0) {
                    $model->nilai_akhir = round(
                        (($model->nilai_tugas ?? 0) * 0.3) +
                        (($model->nilai_uts   ?? 0) * 0.3) +
                        (($model->nilai_uas   ?? 0) * 0.4),
                        2
                    );
                } else {
                    $model->nilai_akhir = round(
                        (($model->nilai_tugas ?? 0) * 0.4) +
                        (($model->nilai_uts   ?? 0) * 0.6),
                        2
                    );
                }
            }
            $na = (float) ($model->nilai_akhir ?? 0);
            $model->predikat = $na >= 90 ? 'A' : ($na >= 80 ? 'B' : ($na >= 70 ? 'C' : 'D'));
        });
    }
}
