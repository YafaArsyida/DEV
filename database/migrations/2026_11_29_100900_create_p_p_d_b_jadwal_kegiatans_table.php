<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ppdb_jadwal_kegiatan', function (Blueprint $table) {
            $table->id('ppdb_jadwal_kegiatan_id');

            $table->unsignedBigInteger('ppdb_periode_id');

            $table->string('nama_kegiatan', 150);
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();

            $table->text('deskripsi')->nullable();

            $table->unsignedInteger('urutan')->default(0);
            $table->string('status', 20)->default('aktif');

            $table->timestamps();
            $table->softDeletes();

            $table->index(
                ['ppdb_periode_id', 'status', 'urutan'],
                'idx_ppdb_jadwal_periode_status_urutan'
            );
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppdb_jadwal_kegiatan');
    }
};
