<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('gtk_periode_jenjang', function (Blueprint $table) {
            $table->bigIncrements('gtk_periode_jenjang_id');

            $table->unsignedBigInteger('gtk_kegiatan_id');
            $table->unsignedBigInteger('ms_jenjang_id');

            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');

            $table->string('status', 20)->default('AKTIF');

            $table->timestamps();

            $table->foreign('gtk_kegiatan_id')
                ->references('gtk_kegiatan_id')
                ->on('gtk_kegiatan')
                ->cascadeOnDelete();

            $table->foreign('ms_jenjang_id')
                ->references('ms_jenjang_id')
                ->on('ms_jenjang')
                ->restrictOnDelete();

            $table->unique(
                ['gtk_kegiatan_id', 'ms_jenjang_id'],
                'gtk_periode_kegiatan_jenjang_unique'
            );

            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('gtk_periode_jenjang');
    }
};
