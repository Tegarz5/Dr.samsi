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
        'tahun_ajaran',
        'nilai_formatif',
        'nilai_slm',
        'nilai_sas',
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
        'nilai_formatif' => 'float',
        'nilai_slm'      => 'float',
        'nilai_sas'      => 'float',
        'nilai_tugas'    => 'float',
        'nilai_uts'      => 'float',
        'nilai_uas'      => 'float',
        'nilai_akhir'    => 'float',
        'verified_at'    => 'datetime',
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

    /**
     * Rumus e-Rapor Kurikulum Merdeka:
     * NA = pembulatan ke bilangan bulat terdekat dari (Rata-rata SLM + SAS) / 2.
     * Nilai formatif tidak masuk rumus NA (hanya untuk pertimbangan deskripsi capaian kompetensi).
     */
    public static function hitungNilaiAkhir(float $slm, float $sas): int
    {
        $slm = min(100, max(0, $slm));
        $sas = min(100, max(0, $sas));

        return (int) round(($slm + $sas) / 2);
    }

    /**
     * Predikat berdasarkan Nilai Akhir.
     */
    public static function hitungPredikat(float $nilaiAkhir): string
    {
        if ($nilaiAkhir >= 90) return 'A';
        if ($nilaiAkhir >= 80) return 'B';
        if ($nilaiAkhir >= 70) return 'C';

        return 'D';
    }

    protected static function boot()
    {
        parent::boot();
        static::saving(function ($model) {
            // Sinkronisasi kolom lama jika hanya kolom lama yang diisi
            if ($model->nilai_slm === null && $model->nilai_uts !== null) {
                $model->nilai_slm = $model->nilai_uts;
            }
            if ($model->nilai_sas === null && $model->nilai_uas !== null) {
                $model->nilai_sas = $model->nilai_uas;
            }
            if ($model->nilai_formatif === null && $model->nilai_tugas !== null) {
                $model->nilai_formatif = $model->nilai_tugas;
            }

            // Sinkronisasi balik agar kolom lama tetap konsisten
            $model->nilai_tugas = $model->nilai_formatif ?? 0;
            $model->nilai_uts   = $model->nilai_slm ?? 0;
            $model->nilai_uas   = $model->nilai_sas ?? 0;

            if ($model->nilai_akhir === null || $model->isDirty(['nilai_slm', 'nilai_sas', 'nilai_uts', 'nilai_uas'])) {
                $model->nilai_akhir = self::hitungNilaiAkhir(
                    (float) ($model->nilai_slm ?? 0),
                    (float) ($model->nilai_sas ?? 0)
                );
            }

            $model->predikat = self::hitungPredikat((float) ($model->nilai_akhir ?? 0));
        });
    }
}
