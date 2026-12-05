<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSupervisiGuruTable extends Migration
{
    public function up()
    {
        Schema::dropIfExists('supervisi_guru');

        Schema::create('supervisi_guru', function (Blueprint $table) {
            $table->id();
            $table->integer('guru_id')->index();
            $table->integer('kepsek_id')->index();
            $table->date('tanggal');
            $table->unsignedTinyInteger('skor');
            $table->string('aspek');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('supervisi_guru');
    }
}
