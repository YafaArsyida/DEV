<?php

namespace App\Http\Livewire\Gtk\Parameter;

use App\Models\TahunAjar as TahunAjarModel;
use Livewire\Component;

class TahunAjar extends Component
{
    public $selectedTahunAjar = null;

    public function mount(): void
    {
        $this->selectedTahunAjar = $this->activeTahunAjars()
            ->orderBy('urutan')
            ->value('ms_tahun_ajar_id');
    }

    public function updatedSelectedTahunAjar($tahunAjarId): void
    {
        if (! $tahunAjarId) {
            $this->emit('parameterUpdated', null, null);

            return;
        }

        $tahunAjar = $this->activeTahunAjars()
            ->whereKey($tahunAjarId)
            ->first();

        if (! $tahunAjar) {
            $this->selectedTahunAjar = null;
            $this->emit('parameterUpdated', null, null);
            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Tahun ajar yang dipilih tidak tersedia.',
            ]);

            return;
        }

        $this->emit('parameterUpdated', null, $tahunAjar->ms_tahun_ajar_id);
    }

    public function render()
    {
        return view('livewire.gtk.parameter.tahun-ajar', [
            'tahunAjars' => $this->activeTahunAjars()->orderBy('urutan')->get(),
        ]);
    }

    private function activeTahunAjars()
    {
        return TahunAjarModel::query()
            ->where('status', 'Aktif')
            ->whereNull('deleted_at');
    }
}
