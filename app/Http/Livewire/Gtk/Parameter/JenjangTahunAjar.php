<?php

namespace App\Http\Livewire\Gtk\Parameter;

use App\Models\Jenjang;
use App\Models\TahunAjar as TahunAjarModel;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class JenjangTahunAjar extends Component
{
    public $showJenjang = false;

    public $selectedJenjang = null;

    public $selectedTahunAjar = null;

    public function mount($showJenjang = false): void
    {
        $this->showJenjang = $showJenjang;
        $this->selectedJenjang = $this->showJenjang
            ? $this->availableJenjangs()->orderBy('urutan')->value('ms_jenjang_id')
            : null;
        $this->selectedTahunAjar = $this->activeTahunAjars()
            ->orderBy('urutan')
            ->value('ms_tahun_ajar_id');
    }

    public function updatedSelectedJenjang($jenjangId): void
    {
        $selectedJenjang = $this->showJenjang
            ? $this->availableJenjangs()->whereKey($jenjangId)->value('ms_jenjang_id')
            : null;

        if ($this->showJenjang && $jenjangId && ! $selectedJenjang) {
            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Jenjang yang dipilih tidak tersedia.',
            ]);
        }

        $this->selectedJenjang = $selectedJenjang;
        $this->emitParameters();
    }

    public function updatedSelectedTahunAjar($tahunAjarId): void
    {
        if (! $tahunAjarId) {
            $this->selectedTahunAjar = null;
            $this->emitParameters();

            return;
        }

        $tahunAjar = $this->activeTahunAjars()
            ->whereKey($tahunAjarId)
            ->first();

        if (! $tahunAjar) {
            $this->selectedTahunAjar = null;
            $this->emitParameters();
            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Tahun ajar yang dipilih tidak tersedia.',
            ]);

            return;
        }

        $this->selectedTahunAjar = $tahunAjar->ms_tahun_ajar_id;
        $this->emitParameters();
    }

    public function render()
    {
        return view('livewire.gtk.parameter.jenjang-tahun-ajar', [
            'tahunAjars' => $this->activeTahunAjars()->orderBy('urutan')->get(),
            'jenjangs' => $this->showJenjang ? $this->availableJenjangs()->orderBy('urutan')->get() : collect(),
        ]);
    }

    private function emitParameters(): void
    {
        $this->emit(
            'parameterUpdated',
            $this->showJenjang ? $this->selectedJenjang : null,
            $this->selectedTahunAjar
        );
    }

    private function availableJenjangs()
    {
        return Jenjang::query()
            ->whereIn('ms_jenjang_id', function ($query) {
                $query->select('ms_jenjang_id')
                    ->from('ms_akses_jenjang')
                    ->where('ms_pengguna_id', Auth::id());
            })
            ->where('status', 'Aktif')
            ->whereNull('deleted_at');
    }

    private function activeTahunAjars()
    {
        return TahunAjarModel::query()
            ->where('status', 'Aktif')
            ->whereNull('deleted_at');
    }
}
