<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('gtk_riwayat_pemesanan', function (Blueprint $table) {
            $table->bigIncrements('gtk_riwayat_pemesanan_id');

            $table->unsignedBigInteger('gtk_pemesanan_id');

            $table->unsignedBigInteger('gtk_jadwal_lama_id')->nullable();
            $table->unsignedBigInteger('gtk_jadwal_baru_id')->nullable();

            $table->string('aksi', 20);
            $table->string('keterangan', 255)->nullable();

            // Pengguna yang melakukan perubahan, jika tersedia.
            $table->unsignedBigInteger('created_by')->nullable();

            $table->timestamp('created_at')->useCurrent();

            $table->foreign('gtk_pemesanan_id')
                ->references('gtk_pemesanan_id')
                ->on('gtk_pemesanan')
                ->cascadeOnDelete();

            $table->foreign('gtk_jadwal_lama_id')
                ->references('gtk_jadwal_id')
                ->on('gtk_jadwal')
                ->restrictOnDelete();

            $table->foreign('gtk_jadwal_baru_id')
                ->references('gtk_jadwal_id')
                ->on('gtk_jadwal')
                ->restrictOnDelete();

            $table->index(['gtk_pemesanan_id', 'created_at']);
            $table->index('aksi');
        });
    }

    public function down()
    {
        Schema::dropIfExists('gtk_riwayat_pemesanan');
    }
};
