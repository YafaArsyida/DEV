<?php

namespace App\Models\GelarTuturKarya;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatPemesanan extends Model
{
    use HasFactory;
    protected $table = 'gtk_riwayat_pemesanan';
    protected $primaryKey = 'gtk_riwayat_pemesanan_id';

    public $timestamps = false;

    protected $fillable = [
        'gtk_pemesanan_id',
        'gtk_jadwal_lama_id',
        'gtk_jadwal_baru_id',
        'aksi',
        'keterangan',
        'created_by',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function gtk_pemesanan()
    {
        return $this->belongsTo(
            Pemesanan::class,
            'gtk_pemesanan_id',
            'gtk_pemesanan_id'
        );
    }

    public function jadwalLama()
    {
        return $this->belongsTo(
            Jadwal::class,
            'gtk_jadwal_lama_id',
            'gtk_jadwal_id'
        );
    }

    public function jadwalBaru()
    {
        return $this->belongsTo(
            Jadwal::class,
            'gtk_jadwal_baru_id',
            'gtk_jadwal_id'
        );
    }
}
