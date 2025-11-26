<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLayanansTable extends Migration
{
    public function up()
    {
        Schema::create('layanans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // sekolah
            $table->string('jenis_layanan');
            $table->string('dokumen_persyaratan')->nullable();
            $table->string('dokumen_hasil')->nullable();
            $table->enum('status', ['menunggu','diproses','selesai','ditolak'])->default('menunggu');
            $table->string('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    public function down()
    {
        Schema::dropIfExists('layanans');
    }
}
