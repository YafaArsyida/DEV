<?php

namespace App\Http\Livewire\Gtk\Admin\Dashboard;

use App\Http\Livewire\Gtk\Concerns\InteractsWithGtkParameters;
use App\Services\Gtk\GtkDashboardService;
use Livewire\Component;

class JadwalTerdekat extends Component
{
    use InteractsWithGtkParameters;

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
    ];

    public function render()
    {
        $rows = app(GtkDashboardService::class)->upcomingSchedules(
            $this->selectedJenjang,
            $this->selectedTahunAjar
        );

        return view('livewire.gtk.admin.dashboard.jadwal-terdekat', [
            'rows' => $rows,
        ]);
    }
}
