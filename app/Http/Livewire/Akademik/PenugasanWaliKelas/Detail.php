<?php

namespace App\Http\Livewire\Akademik\PenugasanWaliKelas;

use App\Models\PenugasanWaliKelas;
use Livewire\Component;

class Detail extends Component
{
    public $selectedPenugasanWaliKelasId = null;

    public $selectedJenjang = null;

    public $selectedTahunAjar = null;

    protected $listeners = ['loadDetailPenugasanWaliKelas'];

    public function loadDetailPenugasanWaliKelas($params)
    {
        $assignment = PenugasanWaliKelas::query()
            ->whereKey($params['id'])
            ->whereHas('ms_kelas', function ($query) use ($params) {
                $query->where('ms_jenjang_id', $params['jenjang'])
                    ->where('ms_tahun_ajar_id', $params['tahunAjar']);
            })
            ->firstOrFail();

        $this->selectedPenugasanWaliKelasId = $assignment->ms_penugasan_wali_kelas_id;
        $this->selectedJenjang = $params['jenjang'];
        $this->selectedTahunAjar = $params['tahunAjar'];
    }

    public function render()
    {
        $penugasanDetail = null;

        if ($this->selectedPenugasanWaliKelasId) {
            $penugasanDetail = PenugasanWaliKelas::with(['ms_pegawai', 'ms_kelas.ms_jenjang', 'ms_kelas.ms_tahun_ajar', 'ms_tahun_ajar'])
                ->whereKey($this->selectedPenugasanWaliKelasId)
                ->whereHas('ms_kelas', function ($query) {
                    $query->where('ms_jenjang_id', $this->selectedJenjang)
                        ->where('ms_tahun_ajar_id', $this->selectedTahunAjar);
                })
                ->first();
        }

        return view('livewire.akademik.penugasan-wali-kelas.detail', [
            'penugasanDetail' => $penugasanDetail,
        ]);
    }
}
