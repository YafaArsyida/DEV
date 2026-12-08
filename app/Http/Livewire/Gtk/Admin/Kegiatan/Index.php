<?php

namespace App\Http\Livewire\Gtk\Admin\Kegiatan;

use App\Models\GelarTuturKarya\Kegiatan as KegiatanModel;
use App\Models\TahunAjar;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $selectedTahunAjar = null;

    public $search = '';

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
        'refreshKegiatans' => '$refresh',
    ];

    public function mount(): void
    {
        $this->selectedTahunAjar = TahunAjar::query()
            ->where('status', 'Aktif')
            ->orderBy('urutan')
            ->value('ms_tahun_ajar_id');
    }

    public function updateParameters($jenjangId = null, $tahunAjarId = null): void
    {
        $this->selectedTahunAjar = TahunAjar::query()
            ->where('status', 'Aktif')
            ->whereNull('deleted_at')
            ->whereKey($tahunAjarId)
            ->value('ms_tahun_ajar_id');

        $this->resetPage();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $kegiatans = KegiatanModel::query()
            ->with('ms_tahun_ajar')
            ->when(
                $this->selectedTahunAjar,
                fn ($query) => $query->where('ms_tahun_ajar_id', $this->selectedTahunAjar),
                fn ($query) => $query->whereNull('ms_tahun_ajar_id')
            )
            ->when($this->search !== '', function ($query) {
                $query->where('nama_kegiatan', 'like', '%'.$this->search.'%');
            })
            ->orderByDesc('gtk_kegiatan_id')
            ->paginate(10);

        return view('livewire.gtk.admin.kegiatan.index', compact('kegiatans'));
    }
}
