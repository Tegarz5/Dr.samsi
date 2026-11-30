<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArsipTable extends Migration
{
    public function up()
    {
        // Drop terlebih dahulu jika sebelumnya tabel terbuat tanpa relasi sempurna
        Schema::dropIfExists('arsip');

        $userPk = Schema::hasColumn('users', 'id_user') ? 'id_user' : 'id';

        Schema::create('arsip', function (Blueprint $table) use ($userPk) {
            $table->id();
            $table->string('judul');
            $table->enum('jenis', ['Rapor', 'PPDB', 'Surat', 'Nilai', 'Absensi', 'Lainnya']);
            $table->string('kelas')->nullable();
            $table->string('semester')->nullable();
            $table->string('tahun_ajaran')->nullable();
            $table->string('nama_file');
            $table->string('path_file');
            $table->string('ukuran_file')->nullable();
            $table->string('format_file', 10)->nullable();
            $table->text('keterangan')->nullable();
            $table->foreignId('diarsip_oleh')->constrained('users', $userPk)->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('arsip');
    }
}
