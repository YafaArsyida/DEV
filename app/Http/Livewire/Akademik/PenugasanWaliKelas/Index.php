<?php

namespace App\Http\Livewire\Akademik\PenugasanWaliKelas;

use App\Http\Controllers\HelperController;
use App\Models\Jabatan;
use App\Models\Jenjang;
use App\Models\Kelas;
use App\Models\Pegawai;
use App\Models\PenugasanWaliKelas;
use App\Models\TahunAjar;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $selectedJenjang = null;

    public $selectedTahunAjar = null;

    public $parameterLoaded = false;

    public $search = '';

    public $selectedKelas = '';

    public $selectedPegawai = '';

    public $namaJenjang = '';

    public $namaTahunAjar = '';

    protected $listeners = [
        'refreshPenugasanWaliKelas' => '$refresh',
        'parameterUpdated' => 'updateParameters',
    ];

    public function updateParameters($jenjang, $tahunAjar)
    {
        $this->selectedJenjang = $jenjang;
        $this->selectedTahunAjar = $tahunAjar;

        $this->namaJenjang = $jenjang
            ? Jenjang::whereKey($jenjang)->value('nama_jenjang') ?? ''
            : '';
        $this->namaTahunAjar = $tahunAjar
            ? TahunAjar::whereKey($tahunAjar)->value('nama_tahun_ajar') ?? ''
            : '';

        $this->selectedKelas = '';
        $this->selectedPegawai = '';
        $this->parameterLoaded = true;

        $this->resetPage();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingSelectedKelas()
    {
        $this->resetPage();
    }

    public function updatingSelectedPegawai()
    {
        $this->resetPage();
    }

    public function render()
    {
        $assignments = collect();

        $classFilterOptions = collect();

        $pegawaiFilterOptions = collect();

        if ($this->parameterLoaded && $this->selectedJenjang && $this->selectedTahunAjar) {
            $classFilterOptions = Kelas::query()
                ->where('ms_jenjang_id', $this->selectedJenjang)
                ->where('ms_tahun_ajar_id', $this->selectedTahunAjar)
                ->orderBy('urutan')
                ->orderBy('nama_kelas')
                ->get();

            $guruJabatanIds = Jabatan::query()
                ->get()
                ->filter(fn (Jabatan $jabatan) => HelperController::mapRoleDariJabatan($jabatan->ms_jabatan_id) === 'GURU')
                ->modelKeys();

            $pegawaiFilterOptions = Pegawai::query()
                ->where('ms_jenjang_id', $this->selectedJenjang)
                ->where(function ($query) use ($guruJabatanIds) {
                    $query->where('jenis_pegawai', 'GURU');

                    if ($guruJabatanIds) {
                        $query->orWhereIn('ms_jabatan_id', $guruJabatanIds);
                    }
                })
                ->orderBy('nama_pegawai')
                ->get();

            $assignments = PenugasanWaliKelas::query()
                ->whereHas('ms_pegawai', function ($query) {
                    $query->where('ms_jenjang_id', $this->selectedJenjang);
                })
                ->whereHas('ms_kelas', function ($query) {
                    $query->where('ms_jenjang_id', $this->selectedJenjang)
                        ->where('ms_tahun_ajar_id', $this->selectedTahunAjar);
                })
                ->with(['ms_pegawai', 'ms_kelas.ms_jenjang', 'ms_kelas.ms_tahun_ajar', 'ms_tahun_ajar'])
                ->when($this->search, function ($query) {
                    $query->where(function ($query) {
                        $query->whereHas('ms_pegawai', function ($related) {
                            $related->where('nama_pegawai', 'like', '%'.$this->search.'%')
                                ->orWhere('nip', 'like', '%'.$this->search.'%');
                        })
                            ->orWhereHas('ms_kelas', function ($related) {
                                $related->where('nama_kelas', 'like', '%'.$this->search.'%');
                            })
                            ->orWhereHas('ms_tahun_ajar', function ($related) {
                                $related->where('nama_tahun_ajar', 'like', '%'.$this->search.'%');
                            });
                    });
                })
                ->when($this->selectedKelas, function ($query) {
                    $query->where('ms_kelas_id', $this->selectedKelas);
                })
                ->when($this->selectedPegawai, function ($query) {
                    $query->where('ms_pegawai_id', $this->selectedPegawai);
                })
                ->orderByDesc('ms_penugasan_wali_kelas_id')
                ->paginate(12);
        }

        return view('livewire.akademik.penugasan-wali-kelas.index', [
            'assignments' => $assignments,
            'hasParameters' => $this->parameterLoaded && $this->selectedJenjang && $this->selectedTahunAjar,
            'classFilterOptions' => $classFilterOptions,
            'pegawaiFilterOptions' => $pegawaiFilterOptions,
        ]);
    }
}
