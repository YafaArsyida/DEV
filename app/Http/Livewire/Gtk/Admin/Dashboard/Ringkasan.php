<?php

namespace App\Http\Livewire\Gtk\Admin\Dashboard;

use App\Http\Livewire\Gtk\Concerns\InteractsWithGtkParameters;
use App\Services\Gtk\GtkDashboardService;
use Livewire\Component;

class Ringkasan extends Component
{
    use InteractsWithGtkParameters;

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
    ];

    public function render()
    {
        $summary = app(GtkDashboardService::class)->summary(
            $this->selectedJenjang,
            $this->selectedTahunAjar
        );

        return view('livewire.gtk.admin.dashboard.ringkasan', [
            'summary' => $summary,
        ]);
    }
}
