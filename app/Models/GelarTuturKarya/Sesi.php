<?php

namespace App\Models\GelarTuturKarya;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sesi extends Model
{
    use HasFactory;
    protected $table = 'gtk_sesi';
    protected $primaryKey = 'gtk_sesi_id';

    protected $fillable = [
        'gtk_periode_jenjang_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'urutan',
        'status',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function gtk_periode_jenjang()
    {
        return $this->belongsTo(
            PeriodeJenjang::class,
            'gtk_periode_jenjang_id',
            'gtk_periode_jenjang_id'
        );
    }

    public function gtk_jadwal()
    {
        return $this->hasMany(
            Jadwal::class,
            'gtk_sesi_id',
            'gtk_sesi_id'
        );
    }
}
