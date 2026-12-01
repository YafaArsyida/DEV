<?php

namespace App\Http\Livewire\Akademik\Dashboard;

use App\Http\Livewire\Akademik\Dashboard\Concerns\InteractsWithDashboardParameters;
use App\Services\Akademik\AkademikDashboardDataService;
use Livewire\Component;

class InformasiPembelajaran extends Component
{
    use InteractsWithDashboardParameters;

    public $informasi = [];

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
    ];

    protected function hydrateDashboardData(): void
    {
        $this->informasi = AkademikDashboardDataService::informasiPembelajaran(
            $this->selectedJenjang,
            $this->selectedTahunAjar
        );
    }

    public function render()
    {
        return view('livewire.akademik.dashboard.informasi-pembelajaran');
    }
}
