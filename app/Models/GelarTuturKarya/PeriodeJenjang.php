<?php

namespace App\Models\GelarTuturKarya;

use App\Models\Jenjang;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeriodeJenjang extends Model
{
    use HasFactory;
    protected $table = 'gtk_periode_jenjang';
    protected $primaryKey = 'gtk_periode_jenjang_id';

    protected $fillable = [
        'gtk_kegiatan_id',
        'ms_jenjang_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function gtk_kegiatan()
    {
        return $this->belongsTo(
            Kegiatan::class,
            'gtk_kegiatan_id',
            'gtk_kegiatan_id'
        );
    }

    public function ms_jenjang()
    {
        return $this->belongsTo(
            Jenjang::class,
            'ms_jenjang_id',
            'ms_jenjang_id'
        );
    }

    public function gtk_sesi()
    {
        return $this->hasMany(
            Sesi::class,
            'gtk_periode_jenjang_id',
            'gtk_periode_jenjang_id'
        );
    }
}
