<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEvaluasiTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('evaluasi')) {
            $usesIntIdUser = Schema::hasColumn('users', 'id_user');
            $userPk = $usesIntIdUser ? 'id_user' : 'id';

            Schema::create('evaluasi', function (Blueprint $table) use ($usesIntIdUser, $userPk) {
                $table->id();

                if ($usesIntIdUser) {
                    $table->integer('guru_id');
                } else {
                    $table->unsignedBigInteger('guru_id');
                }

                $table->string('kelas');
                $table->string('mata_pelajaran');
                $table->string('jenis_evaluasi');
                $table->string('semester');
                $table->integer('jumlah_siswa')->default(0);
                $table->text('deskripsi')->nullable();
                $table->enum('status', ['menunggu', 'disetujui'])->default('menunggu');
                $table->text('catatan_admin')->nullable();

                if ($usesIntIdUser) {
                    $table->integer('diproses_oleh')->nullable();
                } else {
                    $table->unsignedBigInteger('diproses_oleh')->nullable();
                }

                $table->timestamp('diproses_at')->nullable();
                $table->timestamps();

                $table->foreign('guru_id')
                    ->references($userPk)
                    ->on('users')
                    ->onDelete('cascade');

                $table->foreign('diproses_oleh')
                    ->references($userPk)
                    ->on('users')
                    ->nullOnDelete();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('evaluasi');
    }
}
