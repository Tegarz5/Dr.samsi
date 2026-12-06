<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddSiswaIdIndexToNilaiTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('nilai')) {
            $indexes = DB::select("SHOW INDEX FROM `nilai` WHERE Column_name = 'siswa_id'");
            if (empty($indexes)) {
                Schema::table('nilai', function (Blueprint $table) {
                    $table->index('siswa_id', 'nilai_siswa_id_index');
                });
            }
        }
    }

    public function down()
    {
        if (Schema::hasTable('nilai')) {
            $indexes = DB::select("SHOW INDEX FROM `nilai` WHERE Key_name = 'nilai_siswa_id_index'");
            if (!empty($indexes)) {
                Schema::table('nilai', function (Blueprint $table) {
                    $table->dropIndex('nilai_siswa_id_index');
                });
            }
        }
    }
}
