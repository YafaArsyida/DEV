<?php

namespace App\Http\Livewire\Akademik\PenugasanGuru;

use App\Http\Controllers\HelperController;
use App\Models\Jabatan;
use App\Models\Jenjang;
use App\Models\Kelas;
use App\Models\Pegawai;
use App\Models\PenugasanGuru;
use App\Models\TahunAjar;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';

    public $selectedKelas = '';

    public $selectedGuru = '';

    public $selectedJenjang = null;

    public $selectedTahunAjar = null;

    public $parameterLoaded = false;

    public $namaJenjang = '';

    public $namaTahunAjar = '';

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
        'refreshPenugasanGurus' => '$refresh',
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
        $this->selectedGuru = '';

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

    public function updatingSelectedGuru()
    {
        $this->resetPage();
    }

    public function render()
    {
        $assignments = collect();

        $classFilterOptions = collect();

        $teacherFilterOptions = collect();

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

            $teacherFilterOptions = Pegawai::query()
                ->where('ms_jenjang_id', $this->selectedJenjang)
                ->where(function ($query) use ($guruJabatanIds) {
                    $query->where('jenis_pegawai', 'GURU');

                    if ($guruJabatanIds) {
                        $query->orWhereIn('ms_jabatan_id', $guruJabatanIds);
                    }
                })
                ->orderBy('nama_pegawai')
                ->get();

            $assignments = PenugasanGuru::query()
                ->whereHas('ms_pegawai', function ($query) {
                    $query->where('ms_jenjang_id', $this->selectedJenjang);
                })
                ->whereHas('ms_kelas', function ($query) {
                    $query->where('ms_jenjang_id', $this->selectedJenjang)
                        ->where('ms_tahun_ajar_id', $this->selectedTahunAjar);
                })
                ->where(function ($query) {
                    $query->whereNull('ms_mata_pelajaran_id')
                        ->orWhereHas('ms_mata_pelajaran', function ($related) {
                            $related->where('ms_jenjang_id', $this->selectedJenjang);
                        });
                })
                ->with(['ms_pegawai', 'ms_kelas.ms_tahun_ajar', 'ms_mata_pelajaran', 'ms_tahun_ajar'])
                ->when($this->search, function ($query) {
                    $search = '%'.$this->search.'%';

                    $query->where(function ($query) use ($search) {
                        $query->whereHas('ms_pegawai', function ($related) use ($search) {
                            $related->where('nama_pegawai', 'like', $search)
                                ->orWhere('nip', 'like', $search);
                        })
                            ->orWhereHas('ms_kelas', function ($related) use ($search) {
                                $related->where('nama_kelas', 'like', $search);
                            })
                            ->orWhereHas('ms_mata_pelajaran', function ($related) use ($search) {
                                $related->where('nama_mapel', 'like', $search)
                                    ->orWhere('kode_mapel', 'like', $search);
                            })
                            ->orWhereHas('ms_tahun_ajar', function ($related) use ($search) {
                                $related->where('nama_tahun_ajar', 'like', $search);
                            });
                    });
                })
                ->when($this->selectedKelas, function ($query) {
                    $query->where('ms_kelas_id', $this->selectedKelas);
                })
                ->when($this->selectedGuru, function ($query) {
                    $query->where('ms_pegawai_id', $this->selectedGuru);
                })
                ->orderByDesc('ms_penugasan_guru_id')
                ->paginate(12);
        }

        return view('livewire.akademik.penugasan-guru.index', [
            'assignments' => $assignments,
            'hasParameters' => $this->parameterLoaded && $this->selectedJenjang && $this->selectedTahunAjar,
            'classFilterOptions' => $classFilterOptions,
            'teacherFilterOptions' => $teacherFilterOptions,
        ]);
    }
}
