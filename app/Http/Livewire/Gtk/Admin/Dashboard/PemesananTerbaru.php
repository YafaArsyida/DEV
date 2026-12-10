<?php

namespace App\Http\Livewire\Gtk\Admin\Dashboard;

use App\Http\Livewire\Gtk\Concerns\InteractsWithGtkParameters;
use App\Services\Gtk\GtkDashboardService;
use Livewire\Component;

class PemesananTerbaru extends Component
{
    use InteractsWithGtkParameters;

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
    ];

    public function render()
    {
        $rows = app(GtkDashboardService::class)->recentBookings(
            $this->selectedJenjang,
            $this->selectedTahunAjar
        );

        return view('livewire.gtk.admin.dashboard.pemesanan-terbaru', [
            'rows' => $rows,
        ]);
    }
}
