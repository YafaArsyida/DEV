<?php

namespace App\Http\Livewire\Akademik\Dashboard;

use App\Http\Livewire\Akademik\Dashboard\Concerns\InteractsWithDashboardParameters;
use App\Services\Akademik\AkademikDashboardDataService;
use Livewire\Component;

class StatistikAkademik extends Component
{
    use InteractsWithDashboardParameters;

    public $statistik = [];

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
    ];

    protected function hydrateDashboardData(): void
    {
        $this->statistik = AkademikDashboardDataService::statistik(
            $this->selectedJenjang,
            $this->selectedTahunAjar
        );
    }

    public function render()
    {
        return view('livewire.akademik.dashboard.statistik-akademik');
    }
}
