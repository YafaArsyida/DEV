<?php

namespace App\Http\Livewire\Gtk\Admin\Rekap;

use App\Http\Livewire\Gtk\Concerns\InteractsWithGtkParameters;
use App\Services\Gtk\RekapDataService;
use Livewire\Component;

class PerJenjang extends Component
{
    use InteractsWithGtkParameters;

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
    ];

    public function render()
    {
        $rows = $this->selectedJenjang && $this->selectedTahunAjar
            ? app(RekapDataService::class)->perJenjang($this->selectedJenjang, $this->selectedTahunAjar)
            : [];

        return view('livewire.gtk.admin.rekap.per-jenjang', [
            'rows' => $rows,
        ]);
    }
}
