<?php

namespace App\Http\Livewire\Gtk\Admin\Rekap;

use App\Http\Livewire\Gtk\Concerns\InteractsWithGtkParameters;
use App\Services\Gtk\RekapDataService;
use Livewire\Component;

class KuotaStats extends Component
{
    use InteractsWithGtkParameters;

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
    ];

    public function render()
    {
        $stats = $this->selectedJenjang && $this->selectedTahunAjar
            ? app(RekapDataService::class)->kuotaStats($this->selectedJenjang, $this->selectedTahunAjar)
            : ['kuota_tersedia' => 0, 'kuota_terisi' => 0, 'total_kuota' => 0];

        return view('livewire.gtk.admin.rekap.kuota-stats', [
            'stats' => $stats,
        ]);
    }
}
