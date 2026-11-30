<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSiswaTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('siswa')) {
            Schema::create('siswa', function (Blueprint $table) {
                $table->id();
                $table->string('nisn', 20)->unique();
                $table->string('nama');
                $table->enum('jenis_kelamin', ['L', 'P']);
                $table->string('kelas');
                $table->string('rombel');
                $table->string('tahun_ajaran');
                $table->string('tempat_lahir')->nullable();
                $table->date('tanggal_lahir')->nullable();
                $table->string('nama_ortu')->nullable();
                $table->string('no_hp_ortu')->nullable();
                $table->string('alamat')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('siswa');
    }
}
