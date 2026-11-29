<?php

namespace App\Http\Livewire\Akademik\PenugasanGuru;

use App\Models\PenugasanGuru;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Delete extends Component
{
    public $penugasanGuruId;

    public $namaGuru = '';

    public $namaKelas = '';

    public $namaMapel = '';

    public $selectedJenjang = null;

    public $selectedTahunAjar = null;

    protected $listeners = ['confirmDeletePenugasanGuru'];

    public function confirmDeletePenugasanGuru($id, $jenjang, $tahunAjar)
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
            ->with(['ms_pegawai', 'ms_kelas', 'ms_mata_pelajaran'])
            ->firstOrFail();

        $this->penugasanGuruId = $assignment->ms_penugasan_guru_id;
        $this->selectedJenjang = $jenjang;
        $this->selectedTahunAjar = $tahunAjar;
        $this->namaGuru = $assignment->ms_pegawai->nama_pegawai;
        $this->namaKelas = $assignment->ms_kelas->nama_kelas;
        $this->namaMapel = $assignment->ms_mata_pelajaran?->nama_mapel;
    }

    public function deletePenugasanGuru()
    {
        abort_unless($this->penugasanGuruId, 404);

        DB::beginTransaction();

        try {
            $assignment = PenugasanGuru::query()
                ->whereKey($this->penugasanGuruId)
                ->whereHas('ms_pegawai', function ($query) {
                    $query->where('ms_jenjang_id', $this->selectedJenjang);
                })
                ->whereHas('ms_kelas', function ($query) {
                    $query->where('ms_jenjang_id', $this->selectedJenjang)
                        ->where('ms_tahun_ajar_id', $this->selectedTahunAjar);
                })
                ->withCount('jadwal_mengajar')
                ->lockForUpdate()
                ->first();

            if (! $assignment) {
                DB::rollBack();

                $this->dispatchBrowserEvent('alertify-error', [
                    'message' => 'Penugasan guru tidak ditemukan.',
                ]);

                return;
            }

            if ($assignment->jadwal_mengajar_count > 0) {
                DB::rollBack();

                $this->dispatchBrowserEvent('alertify-error', [
                    'message' => 'Penugasan tidak dapat dihapus karena sudah memiliki jadwal mengajar.',
                ]);

                return;
            }

            $assignment->delete();

            DB::commit();

            $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalDeletePenugasanGuru']);
            $this->dispatchBrowserEvent('alertify-success', [
                'message' => 'Penugasan guru berhasil dihapus.',
            ]);
            $this->reset([
                'penugasanGuruId',
                'namaGuru',
                'namaKelas',
                'namaMapel',
                'selectedJenjang',
                'selectedTahunAjar',
            ]);
            $this->emit('refreshPenugasanGurus');
        } catch (\Throwable $e) {
            DB::rollBack();

            report($e);

            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Penugasan guru gagal dihapus. Silakan coba kembali.',
            ]);
        }
    }

    public function render()
    {
        return view('livewire.akademik.penugasan-guru.delete');
    }
}
