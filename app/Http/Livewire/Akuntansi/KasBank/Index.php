<?php

namespace App\Http\Livewire\Akuntansi\KasBank;

use App\Models\AkuntansiRekening;
use Livewire\Component;

class Index extends Component
{
    public $search = '';

    // Listener untuk Livewire
    protected $listeners = [
        'refreshAkuntansiRekening' => '$refresh',
    ];

    public function updatingSearch()
    {
        $this->emitSelf('$refresh'); //lebih ringan
    }

    public function render()
    {
        $query = AkuntansiRekening::with([
            'akuntansi_kelompok_rekening',
        ])->where('tipe_akun', 'Kas & Bank');

        // Pencarian berdasarkan kode atau nama rekening
        if ($this->search) {
            $query->where(function ($subQuery) {
                $subQuery->where('kode_rekening', 'like', '%'.$this->search.'%')
                    ->orWhere('nama_rekening', 'like', '%'.$this->search.'%');
            });
        }

        $rekening = $query->orderBy('kode_rekening', 'ASC')->get();

        return view('livewire.akuntansi.kas-bank.index', [
            'rekening' => $rekening,
        ]);
    }
}
