<?php

namespace App\Models\GelarTuturKarya;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    use HasFactory;
    protected $table = 'gtk_pemesanan';
    protected $primaryKey = 'gtk_pemesanan_id';

    protected $fillable = [
        'gtk_kegiatan_id',
        'gtk_jadwal_id',
        'ms_siswa_id',
        'status',
        'dipesan_pada',
    ];

    protected $casts = [
        'dipesan_pada' => 'datetime',
    ];

    public function gtk_kegiatan()
    {
        return $this->belongsTo(
            Kegiatan::class,
            'gtk_kegiatan_id',
            'gtk_kegiatan_id'
        );
    }

    public function ms_siswa()
    {
        return $this->belongsTo(
            \App\Models\Siswa::class,
            'ms_siswa_id',
            'ms_siswa_id'
        );
    }

    public function gtk_jadwal()
    {
        return $this->belongsTo(
            Jadwal::class,
            'gtk_jadwal_id',
            'gtk_jadwal_id'
        );
    }

    public function gtk_riwayat_pemesanan()
    {
        return $this->hasMany(
            RiwayatPemesanan::class,
            'gtk_pemesanan_id',
            'gtk_pemesanan_id'
        );
    }
}
