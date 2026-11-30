<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUploadNilaiTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('upload_nilai')) {
            $userPk = Schema::hasColumn('users', 'id_user') ? 'id_user' : 'id';

            Schema::create('upload_nilai', function (Blueprint $table) use ($userPk) {
                $table->id();

                // Relasi dengan tabel users
                $table->foreignId('guru_id')
                    ->constrained('users', $userPk)
                    ->onDelete('cascade');

                $table->string('kelas');
                $table->string('mata_pelajaran');
                $table->string('semester');
                $table->string('nama_file');
                $table->string('path_file');
                $table->string('ukuran_file')->nullable();
                $table->text('catatan_guru')->nullable();

                $table->enum('status', [
                    'menunggu',
                    'diterima',
                    'ditolak'
                ])->default('menunggu');

                $table->text('catatan_admin')->nullable();

                // Relasi admin yang memproses upload
                $table->foreignId('diproses_oleh')
                    ->nullable()
                    ->constrained('users', $userPk)
                    ->nullOnDelete();

                $table->timestamp('diproses_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('upload_nilai');
    }
}