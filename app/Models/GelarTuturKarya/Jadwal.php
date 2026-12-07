<?php

namespace App\Models\GelarTuturKarya;

use App\Models\Kelas;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;
    protected $table = 'gtk_jadwal';
    protected $primaryKey = 'gtk_jadwal_id';

    protected $fillable = [
        'gtk_sesi_id',
        'ms_kelas_id',
        'nomor_slot',
    ];

    public function gtk_sesi()
    {
        return $this->belongsTo(
            Sesi::class,
            'gtk_sesi_id',
            'gtk_sesi_id'
        );
    }

    public function ms_kelas()
    {
        return $this->belongsTo(
            Kelas::class,
            'ms_kelas_id',
            'ms_kelas_id'
        );
    }

    public function gtk_pemesanan()
    {
        return $this->hasOne(
            Pemesanan::class,
            'gtk_jadwal_id',
            'gtk_jadwal_id'
        );
    }
}
