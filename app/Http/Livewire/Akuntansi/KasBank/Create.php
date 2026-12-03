<?php

namespace App\Http\Livewire\Akuntansi\KasBank;

use App\Models\AkuntansiKelompokRekening;
use App\Models\AkuntansiRekening;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Create extends Component
{
    public $akuntansi_kelompok_rekening_id;

    public $kode_rekening;

    public $nama_rekening;

    public $deskripsi;

    public $posisi_normal = 'debit';

    protected $listeners = [
        'CreateAkuntansiKasBank',
    ];

    public function CreateAkuntansiKasBank()
    {
        $this->resetInput();
        $this->resetValidation();
        $this->emitSelf('render');
    }

    protected function rules()
    {
        return [
            'nama_rekening' => 'required|string|max:100',
            'posisi_normal' => 'required|string|in:debit,kredit',
            'kode_rekening' => [
                'required', 'string', 'max:20',
                Rule::unique('akuntansi_rekening', 'kode_rekening'),
            ],
            'akuntansi_kelompok_rekening_id' => 'required|exists:akuntansi_kelompok_rekening,akuntansi_kelompok_rekening_id',
            'deskripsi' => 'nullable|string|max:500',
        ];
    }

    protected $messages = [
        'nama_rekening.required' => 'Nama rekening tidak boleh kosong',
        'nama_rekening.max' => 'Nama rekening maksimal 100 karakter',
        'kode_rekening.required' => 'Kode rekening tidak boleh kosong',
        'kode_rekening.max' => 'Kode rekening maksimal 20 karakter',
        'kode_rekening.unique' => 'Kode rekening sudah digunakan',
        'akuntansi_kelompok_rekening_id.required' => 'Pilih kelompok rekening',
        'akuntansi_kelompok_rekening_id.exists' => 'Kelompok rekening tidak valid',
        'posisi_normal.required' => 'Posisi normal tidak boleh kosong',
        'posisi_normal.in' => 'Posisi normal harus debit atau kredit',
        'deskripsi.max' => 'Deskripsi maksimal 500 karakter',
    ];

    public function updated($fields)
    {
        $this->validateOnly($fields);
    }

    public function save()
    {
        $this->validate();

        try {
            DB::transaction(function () {
                AkuntansiRekening::create([
                    'akuntansi_kelompok_rekening_id' => $this->akuntansi_kelompok_rekening_id,
                    'kode_rekening' => $this->kode_rekening,
                    'nama_rekening' => $this->nama_rekening,
                    'tipe_akun' => 'Kas & Bank',
                    'posisi_normal' => $this->posisi_normal,
                    'deskripsi' => $this->deskripsi,
                ]);
            });

            $this->dispatchBrowserEvent('alertify-success', ['message' => 'Berhasil menambahkan rekening Kas & Bank']);
            $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'CreateAkuntansiKasBank']);
            $this->resetInput();
            $this->emit('refreshAkuntansiRekening');
        } catch (\Exception $e) {
            $this->dispatchBrowserEvent('alertify-error', ['message' => 'Terjadi kesalahan: '.$e->getMessage()]);
        }
    }

    public function resetInput()
    {
        $this->nama_rekening = '';
        $this->kode_rekening = '';
        $this->deskripsi = '';
        $this->akuntansi_kelompok_rekening_id = '';
        $this->posisi_normal = 'debit';
    }

    public function render()
    {
        $select_kelompok = AkuntansiKelompokRekening::orderBy('nama_kelompok_rekening')->get();

        return view('livewire.akuntansi.kas-bank.create', [
            'select_kelompok' => $select_kelompok,
        ]);
    }
}
