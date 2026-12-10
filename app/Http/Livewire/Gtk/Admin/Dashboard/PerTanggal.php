<?php

namespace App\Http\Livewire\Gtk\Admin\Dashboard;

use App\Http\Livewire\Gtk\Concerns\InteractsWithGtkParameters;
use App\Services\Gtk\GtkDashboardService;
use Livewire\Component;

class PerTanggal extends Component
{
    use InteractsWithGtkParameters;

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
    ];

    public function render()
    {
        $rows = app(GtkDashboardService::class)->perTanggal(
            $this->selectedJenjang,
            $this->selectedTahunAjar
        );

        return view('livewire.gtk.admin.dashboard.per-tanggal', [
            'rows' => $rows,
        ]);
    }
}
