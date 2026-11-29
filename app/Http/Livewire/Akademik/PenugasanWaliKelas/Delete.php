<?php

namespace App\Http\Livewire\Akademik\PenugasanWaliKelas;

use App\Models\PenugasanWaliKelas;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Delete extends Component
{
    public $penugasanWaliKelasId;

    public $namaGuru = '';

    public $namaKelas = '';

    public $selectedJenjang = null;

    public $selectedTahunAjar = null;

    protected $listeners = ['confirmDeletePenugasanWaliKelas'];

    public function confirmDeletePenugasanWaliKelas($params)
    {
        $assignment = PenugasanWaliKelas::query()
            ->whereKey($params['id'])
            ->whereHas('ms_kelas', function ($query) use ($params) {
                $query->where('ms_jenjang_id', $params['jenjang'])
                    ->where('ms_tahun_ajar_id', $params['tahunAjar']);
            })
            ->with(['ms_pegawai', 'ms_kelas'])
            ->firstOrFail();

        $this->penugasanWaliKelasId = $assignment->ms_penugasan_wali_kelas_id;
        $this->selectedJenjang = $params['jenjang'];
        $this->selectedTahunAjar = $params['tahunAjar'];
        $this->namaGuru = $assignment->ms_pegawai->nama_pegawai;
        $this->namaKelas = $assignment->ms_kelas->nama_kelas;
    }

    public function deletePenugasanWaliKelas()
    {
        abort_unless($this->penugasanWaliKelasId, 404);

        DB::beginTransaction();

        try {
            $assignment = PenugasanWaliKelas::query()
                ->whereKey($this->penugasanWaliKelasId)
                ->whereHas('ms_kelas', function ($query) {
                    $query->where('ms_jenjang_id', $this->selectedJenjang)
                        ->where('ms_tahun_ajar_id', $this->selectedTahunAjar);
                })
                ->lockForUpdate()
                ->first();

            if (! $assignment) {
                DB::rollBack();

                $this->dispatchBrowserEvent('alertify-error', [
                    'message' => 'Penugasan wali kelas tidak ditemukan.',
                ]);

                return;
            }

            $assignment->delete();

            DB::commit();

            $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalDeletePenugasanWaliKelas']);
            $this->dispatchBrowserEvent('alertify-success', [
                'message' => 'Penugasan wali kelas berhasil dihapus.',
            ]);
            $this->reset([
                'penugasanWaliKelasId',
                'namaGuru',
                'namaKelas',
                'selectedJenjang',
                'selectedTahunAjar',
            ]);
            $this->emit('refreshPenugasanWaliKelas');
        } catch (\Throwable $e) {
            DB::rollBack();

            report($e);

            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Penugasan wali kelas gagal dihapus. Silakan coba kembali.',
            ]);
        }
    }

    public function render()
    {
        return view('livewire.akademik.penugasan-wali-kelas.delete');
    }
}
