<?php

namespace App\Http\Livewire\Gtk\Admin\Rekap;

use App\Http\Livewire\Gtk\Concerns\InteractsWithGtkParameters;
use App\Services\Gtk\RekapDataService;
use Livewire\Component;

class DaftarSiswa extends Component
{
    use InteractsWithGtkParameters;

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
    ];

    public function render()
    {
        $lists = $this->selectedJenjang && $this->selectedTahunAjar
            ? app(RekapDataService::class)->students($this->selectedJenjang, $this->selectedTahunAjar)
            : ['selected' => [], 'unselected' => []];

        return view('livewire.gtk.admin.rekap.daftar-siswa', $lists);
    }
}
