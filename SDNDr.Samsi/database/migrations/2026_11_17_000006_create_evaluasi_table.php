<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEvaluasiTable extends Migration
{
    public function up()
    {
        // Drop terlebih dahulu jika sebelumnya gagal saat pembuatan foreign key
        Schema::dropIfExists('evaluasi');

        $userPk = Schema::hasColumn('users', 'id_user') ? 'id_user' : 'id';

        Schema::create('evaluasi', function (Blueprint $table) use ($userPk) {
            $table->id();
            $table->foreignId('guru_id')->constrained('users', $userPk)->onDelete('cascade');
            $table->string('kelas');
            $table->string('mata_pelajaran');
            $table->string('jenis_evaluasi');
            $table->string('semester');
            $table->integer('jumlah_siswa')->default(0);
            $table->text('deskripsi')->nullable();
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->text('catatan_admin')->nullable();
            $table->foreignId('diproses_oleh')->nullable()->constrained('users', $userPk)->nullOnDelete();
            $table->timestamp('diproses_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('evaluasi');
    }
}
