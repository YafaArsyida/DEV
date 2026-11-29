<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PPDBJadwalKegiatan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'ppdb_jadwal_kegiatan';

    protected $primaryKey = 'ppdb_jadwal_kegiatan_id';

    protected $fillable = [
        'ppdb_periode_id',
        'nama_kegiatan',
        'tanggal_mulai',
        'tanggal_selesai',
        'deskripsi',
        'urutan',
        'status',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'urutan' => 'integer',
    ];

    public function ppdb_periode(): BelongsTo
    {
        return $this->belongsTo(
            PPDBPeriode::class,
            'ppdb_periode_id',
            'ppdb_periode_id'
        );
    }
}
