<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMataPelajaranTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('mata_pelajaran')) {
            Schema::create('mata_pelajaran', function (Blueprint $table) {
                $table->id();
                $table->string('kode_mapel', 20)->unique();
                $table->string('nama_mapel', 100)->unique();
                $table->string('kategori', 50)->default('Wajib');
                $table->string('tingkat_kelas', 50)->default('Semua Kelas');
                $table->unsignedTinyInteger('kkm')->default(75);
                $table->unsignedTinyInteger('jam_per_minggu')->default(2);
                $userPk = Schema::hasColumn('users', 'id_user') ? 'id_user' : 'id';
                if ($userPk === 'id_user') {
                    $table->integer('guru_pengampu_id')->nullable();
                } else {
                    $table->unsignedBigInteger('guru_pengampu_id')->nullable();
                }
                $table->text('deskripsi')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->foreign('guru_pengampu_id')
                    ->references($userPk)
                    ->on('users')
                    ->nullOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mata_pelajaran');
    }
}
