<?php

namespace App\Models\GelarTuturKarya;

use App\Models\TahunAjar;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kegiatan extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'gtk_kegiatan';

    protected $primaryKey = 'gtk_kegiatan_id';

    protected $fillable = [
        'ms_tahun_ajar_id',
        'nama_kegiatan',
        'deskripsi',
        'dibuka_pada',
        'ditutup_pada',
        'status',
    ];

    protected $casts = [
        'dibuka_pada' => 'datetime',
        'ditutup_pada' => 'datetime',
    ];

    public function ms_tahun_ajar()
    {
        return $this->belongsTo(
            TahunAjar::class,
            'ms_tahun_ajar_id',
            'ms_tahun_ajar_id'
        );
    }

    public function gtk_periode_jenjang()
    {
        return $this->hasMany(
            PeriodeJenjang::class,
            'gtk_kegiatan_id',
            'gtk_kegiatan_id'
        );
    }

    public function gtk_pemesanan()
    {
        return $this->hasMany(
            Pemesanan::class,
            'gtk_kegiatan_id',
            'gtk_kegiatan_id'
        );
    }
}
