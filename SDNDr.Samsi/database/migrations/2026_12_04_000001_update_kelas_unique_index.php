<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateKelasUniqueIndex extends Migration
{
    public function up()
    {
        if (Schema::hasTable('kelas')) {
            Schema::table('kelas', function (Blueprint $table) {
                $table->dropUnique('kelas_nama_kelas_unique');
                $table->unique(['nama_kelas', 'tahun_ajaran'], 'kelas_nama_tahun_unique');
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('kelas')) {
            Schema::table('kelas', function (Blueprint $table) {
                $table->dropUnique('kelas_nama_tahun_unique');
                $table->unique('nama_kelas', 'kelas_nama_kelas_unique');
            });
        }
    }
}
