<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('gtk_kegiatan', function (Blueprint $table) {
            $table->bigIncrements('gtk_kegiatan_id');

            $table->unsignedBigInteger('ms_tahun_ajar_id');

            $table->string('nama_kegiatan', 150);
            $table->text('deskripsi')->nullable();

            $table->dateTime('dibuka_pada')->nullable();
            $table->dateTime('ditutup_pada')->nullable();

            $table->string('status', 20)->default('DRAFT');

            $table->timestamps();

            $table->foreign('ms_tahun_ajar_id')
                ->references('ms_tahun_ajar_id')
                ->on('ms_tahun_ajar')
                ->restrictOnDelete();

            $table->index('status');
            $table->index('ms_tahun_ajar_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('gtk_kegiatan');
    }
};
