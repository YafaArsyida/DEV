<?php

namespace App\Http\Livewire\Akademik\Dashboard;

use App\Http\Livewire\Akademik\Dashboard\Concerns\InteractsWithDashboardParameters;
use App\Services\Akademik\AkademikDashboardDataService;
use Livewire\Component;

class OverviewAkademik extends Component
{
    use InteractsWithDashboardParameters;

    public $distribusi = [];

    public $komposisi = [];

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
    ];

    protected function hydrateDashboardData(): void
    {
        $this->distribusi = AkademikDashboardDataService::distribusiKelas(
            $this->selectedJenjang,
            $this->selectedTahunAjar
        );
        $this->komposisi = AkademikDashboardDataService::komposisiGuru(
            $this->selectedJenjang,
            $this->selectedTahunAjar
        );
    }

    protected function afterParametersUpdated(): void
    {
        $this->dispatchBrowserEvent('akademik-overview-chart-updated', $this->chartPayload());
    }

    public function render()
    {
        return view('livewire.akademik.dashboard.overview-akademik', [
            'chartPayload' => $this->chartPayload(),
        ]);
    }

    private function chartPayload(): array
    {
        return [
            'distribusi' => $this->distribusi,
            'komposisi' => $this->komposisi,
        ];
    }
}
