<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('gtk_jadwal', function (Blueprint $table) {
            $table->bigIncrements('gtk_jadwal_id');

            $table->unsignedBigInteger('gtk_sesi_id');
            $table->unsignedBigInteger('ms_kelas_id');

            $table->unsignedInteger('nomor_slot');

            $table->timestamps();

            $table->unique(
                ['gtk_sesi_id', 'ms_kelas_id', 'nomor_slot'],
                'gtk_jadwal_slot_unique'
            );

            $table->index('ms_kelas_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('gtk_jadwal');
    }
};
