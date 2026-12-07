<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('gtk_sesi', function (Blueprint $table) {
            $table->bigIncrements('gtk_sesi_id');

            $table->unsignedBigInteger('gtk_periode_jenjang_id');

            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');

            $table->unsignedInteger('urutan')->default(1);

            $table->string('status', 20)->default('AKTIF');

            $table->timestamps();

            $table->foreign('gtk_periode_jenjang_id')
                ->references('gtk_periode_jenjang_id')
                ->on('gtk_periode_jenjang')
                ->cascadeOnDelete();

            $table->unique(
                [
                    'gtk_periode_jenjang_id',
                    'tanggal',
                    'jam_mulai',
                    'jam_selesai'
                ],
                'gtk_sesi_waktu_unique'
            );

            $table->index(['tanggal', 'status']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('gtk_sesi');
    }
};
