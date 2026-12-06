<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropUploadNilaiTable extends Migration
{
    public function up()
    {
        Schema::dropIfExists('upload_nilai');
    }

    public function down()
    {
        Schema::create('upload_nilai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guru_id')->constrained('users')->onDelete('cascade');
            $table->string('kelas');
            $table->string('mata_pelajaran');
            $table->enum('semester', ['Ganjil', 'Genap']);
            $table->string('tahun_ajaran');
            $table->string('nama_file');
            $table->string('path_file');
            $table->string('ukuran_file');
            $table->text('catatan_guru')->nullable();
            $table->enum('status', ['menunggu', 'diterima', 'ditolak'])->default('menunggu');
            $table->text('catatan_admin')->nullable();
            $table->foreignId('diproses_oleh')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('diproses_at')->nullable();
            $table->timestamps();
        });
    }
}
