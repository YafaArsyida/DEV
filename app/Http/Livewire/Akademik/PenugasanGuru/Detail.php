<?php

namespace App\Http\Livewire\Akademik\PenugasanGuru;

use App\Models\PenugasanGuru;
use Livewire\Component;

class Detail extends Component
{
    public $selectedPenugasanGuruId = null;

    public $selectedJenjang = null;

    public $selectedTahunAjar = null;

    protected $listeners = ['loadDetailPenugasanGuru'];

    public function loadDetailPenugasanGuru($id, $jenjang, $tahunAjar)
    {
        $assignment = PenugasanGuru::query()
            ->whereKey($id)
            ->whereHas('ms_pegawai', function ($query) use ($jenjang) {
                $query->where('ms_jenjang_id', $jenjang);
            })
            ->whereHas('ms_kelas', function ($query) use ($jenjang, $tahunAjar) {
                $query->where('ms_jenjang_id', $jenjang)
                    ->where('ms_tahun_ajar_id', $tahunAjar);
            })
            ->firstOrFail();

        $this->selectedPenugasanGuruId = $assignment->ms_penugasan_guru_id;
        $this->selectedJenjang = $jenjang;
        $this->selectedTahunAjar = $tahunAjar;
    }

    public function render()
    {
        $penugasanDetail = null;

        $jumlahJadwal = 0;

        if ($this->selectedPenugasanGuruId) {
            $penugasanDetail = PenugasanGuru::query()
                ->whereKey($this->selectedPenugasanGuruId)
                ->whereHas('ms_pegawai', function ($query) {
                    $query->where('ms_jenjang_id', $this->selectedJenjang);
                })
                ->whereHas('ms_kelas', function ($query) {
                    $query->where('ms_jenjang_id', $this->selectedJenjang)
                        ->where('ms_tahun_ajar_id', $this->selectedTahunAjar);
                })
                ->with(['ms_pegawai', 'ms_kelas.ms_jenjang', 'ms_kelas.ms_tahun_ajar', 'ms_mata_pelajaran', 'ms_tahun_ajar'])
                ->first();

            $jumlahJadwal = $penugasanDetail
                ? $penugasanDetail->jadwal_mengajar()->count()
                : 0;
        }

        return view('livewire.akademik.penugasan-guru.detail', [
            'penugasanDetail' => $penugasanDetail,
            'jumlahJadwal' => $jumlahJadwal,
        ]);
    }
}
