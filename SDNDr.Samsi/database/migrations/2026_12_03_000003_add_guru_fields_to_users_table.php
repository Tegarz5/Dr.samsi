<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddGuruFieldsToUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'username')) {
                $table->string('username', 100)->nullable()->unique()->after('email');
            }
            if (!Schema::hasColumn('users', 'mapel_id')) {
                $table->foreignId('mapel_id')->nullable()->after('jabatan')->constrained('mata_pelajaran')->nullOnDelete();
            }
            if (!Schema::hasColumn('users', 'kelas_diajar')) {
                $table->json('kelas_diajar')->nullable()->after('mapel_id');
            }
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'kelas_diajar')) {
                $table->dropColumn('kelas_diajar');
            }
            if (Schema::hasColumn('users', 'mapel_id')) {
                $table->dropForeign(['mapel_id']);
                $table->dropColumn('mapel_id');
            }
            if (Schema::hasColumn('users', 'username')) {
                $table->dropUnique(['username']);
                $table->dropColumn('username');
            }
        });
    }
}
