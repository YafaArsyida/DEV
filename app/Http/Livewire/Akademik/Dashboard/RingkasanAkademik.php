<?php

namespace App\Http\Livewire\Akademik\Dashboard;

use App\Http\Livewire\Akademik\Dashboard\Concerns\InteractsWithDashboardParameters;
use App\Services\Akademik\AkademikDashboardDataService;
use Livewire\Component;

class RingkasanAkademik extends Component
{
    use InteractsWithDashboardParameters;

    public $ringkasan = [];

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
    ];

    protected function hydrateDashboardData(): void
    {
        $this->ringkasan = AkademikDashboardDataService::ringkasanAkademik(
            $this->selectedJenjang,
            $this->selectedTahunAjar
        );
    }

    public function render()
    {
        return view('livewire.akademik.dashboard.ringkasan-akademik');
    }
}
