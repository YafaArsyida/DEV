<?php

namespace App\Http\Livewire\Akademik\Dashboard\Concerns;

use App\Models\Jenjang;
use App\Models\TahunAjar;

trait InteractsWithDashboardParameters
{
    public $selectedJenjang = null;

    public $selectedTahunAjar = null;

    public $namaJenjang = '';

    public $namaTahunAjar = '';

    public $hasContext = false;

    public $parameterSignature = null;

    public function updateParameters($jenjangId = null, $tahunAjarId = null): void
    {
        $this->selectedJenjang = $jenjangId ?: null;
        $this->selectedTahunAjar = $tahunAjarId ?: null;
        $this->hasContext = $this->selectedJenjang !== null && $this->selectedTahunAjar !== null;

        $signature = ($this->selectedJenjang ?? '').'|'.($this->selectedTahunAjar ?? '');

        if ($signature !== $this->parameterSignature) {
            $this->parameterSignature = $signature;

            $this->namaJenjang = $this->selectedJenjang
                ? (string) Jenjang::whereKey($this->selectedJenjang)->value('nama_jenjang')
                : '';
            $this->namaTahunAjar = $this->selectedTahunAjar
                ? (string) TahunAjar::whereKey($this->selectedTahunAjar)->value('nama_tahun_ajar')
                : '';

            $this->hydrateDashboardData();
        }

        $this->afterParametersUpdated();
    }

    protected function hydrateDashboardData(): void {}

    protected function afterParametersUpdated(): void {}
}
