<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('gtk_pemesanan', function (Blueprint $table) {
            $table->bigIncrements('gtk_pemesanan_id');

            $table->unsignedBigInteger('gtk_kegiatan_id');
            $table->unsignedBigInteger('gtk_jadwal_id')->nullable();

            // FK siswa ditambahkan setelah struktur master siswa dipastikan.
            $table->unsignedBigInteger('ms_siswa_id');

            $table->string('status', 20)->default('AKTIF');

            $table->dateTime('dipesan_pada')->nullable();

            $table->timestamps();

            $table->foreign('gtk_kegiatan_id')
                ->references('gtk_kegiatan_id')
                ->on('gtk_kegiatan')
                ->restrictOnDelete();

            $table->foreign('gtk_jadwal_id')
                ->references('gtk_jadwal_id')
                ->on('gtk_jadwal')
                ->restrictOnDelete();

            // Satu siswa hanya mempunyai satu record per kegiatan.
            $table->unique(
                ['gtk_kegiatan_id', 'ms_siswa_id'],
                'gtk_pemesanan_siswa_unique'
            );

            // Satu slot hanya boleh dimiliki satu pemesanan.
            // Slot yang dibatalkan memiliki gtk_jadwal_id = NULL.
            $table->unique(
                'gtk_jadwal_id',
                'gtk_pemesanan_jadwal_unique'
            );

            $table->index('status');
            $table->index('ms_siswa_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('gtk_pemesanan');
    }
};
