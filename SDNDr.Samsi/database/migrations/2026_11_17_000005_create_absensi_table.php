<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAbsensiTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('absensi')) {
            $userPk = Schema::hasColumn('users', 'id_user') ? 'id_user' : 'id';

            Schema::create('absensi', function (Blueprint $table) use ($userPk) {
                $table->id();
                $table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
                $table->string('kelas');
                $table->date('tanggal');
                $table->string('bulan');
                $table->string('semester');
                $table->enum('status', ['hadir', 'izin', 'sakit', 'alpha'])->default('hadir');
                $table->text('keterangan')->nullable();
                $table->foreignId('dicatat_oleh')->nullable()->constrained('users', $userPk)->nullOnDelete();
                $table->timestamps();

                $table->unique(['siswa_id', 'tanggal']);
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('absensi');
    }
}
