<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddKurikulumMerdekaFieldsToNilaiTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('nilai')) {
            return;
        }

        Schema::table('nilai', function (Blueprint $table) {
            if (!Schema::hasColumn('nilai', 'tahun_ajaran')) {
                $table->string('tahun_ajaran', 20)->default('2026/2027')->after('semester');
            }
            if (!Schema::hasColumn('nilai', 'nilai_formatif')) {
                $table->decimal('nilai_formatif', 5, 2)->nullable()->after('tahun_ajaran');
            }
            if (!Schema::hasColumn('nilai', 'nilai_slm')) {
                $table->decimal('nilai_slm', 5, 2)->default(0)->after('nilai_formatif');
            }
            if (!Schema::hasColumn('nilai', 'nilai_sas')) {
                $table->decimal('nilai_sas', 5, 2)->default(0)->after('nilai_slm');
            }
        });

        // Migrasi data lama ke skema Kurikulum Merdeka:
        // nilai_tugas -> nilai_formatif (referensi deskripsi, tidak masuk NA)
        // nilai_uts   -> nilai_slm (rata-rata Sumatif Lingkup Materi)
        // nilai_uas   -> nilai_sas (Sumatif Akhir Semester)
        // nilai_akhir = round((nilai_slm + nilai_sas) / 2)
        DB::table('nilai')->orderBy('id')->chunkById(100, function ($rows) {
            foreach ($rows as $row) {
                $slm = (float) ($row->nilai_uts ?? 0);
                $sas = (float) ($row->nilai_uas ?? 0);
                $na = (int) round(($slm + $sas) / 2);
                $predikat = $na >= 90 ? 'A' : ($na >= 80 ? 'B' : ($na >= 70 ? 'C' : 'D'));

                DB::table('nilai')->where('id', $row->id)->update([
                    'nilai_formatif' => $row->nilai_tugas,
                    'nilai_slm'      => $slm,
                    'nilai_sas'      => $sas,
                    'nilai_akhir'    => $na,
                    'predikat'       => $predikat,
                ]);
            }
        });
    }

    public function down()
    {
        if (!Schema::hasTable('nilai')) {
            return;
        }

        Schema::table('nilai', function (Blueprint $table) {
            foreach (['nilai_sas', 'nilai_slm', 'nilai_formatif', 'tahun_ajaran'] as $col) {
                if (Schema::hasColumn('nilai', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
}
