<?php

namespace App\Http\Livewire\Gtk\Admin\Rekap;

use App\Http\Livewire\Gtk\Concerns\InteractsWithGtkParameters;
use App\Services\Gtk\RekapDataService;
use Livewire\Component;

class Statistik extends Component
{
    use InteractsWithGtkParameters;

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
    ];

    public function render()
    {
        $summary = $this->selectedJenjang && $this->selectedTahunAjar
            ? app(RekapDataService::class)->summary($this->selectedJenjang, $this->selectedTahunAjar)
            : [
                'total_siswa' => 0,
                'sudah_memilih' => 0,
                'belum_memilih' => 0,
                'total_kuota' => 0,
                'kuota_terisi' => 0,
                'kuota_tersedia' => 0,
                'persentase' => 0,
            ];

        return view('livewire.gtk.admin.rekap.statistik', [
            'summary' => $summary,
        ]);
    }
}
