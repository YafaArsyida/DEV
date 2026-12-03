<?php

namespace App\Http\Livewire\Akuntansi\KasBank;

use App\Models\AkuntansiJurnalDetail;
use App\Models\AkuntansiKelompokRekening;
use App\Models\AkuntansiRekening;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Edit extends Component
{
    public $akuntansi_rekening_id;

    public $akuntansi_kelompok_rekening_id;

    public $kode_rekening;

    public $nama_rekening;

    public $deskripsi;

    public $posisi_normal = 'debit';

    public $isUsed = false;

    protected $listeners = [
        'loadDataAkuntansiKasBank',
    ];

    public function loadDataAkuntansiKasBank($akuntansi_rekening_id)
    {
        $rekening = AkuntansiRekening::with(['akuntansi_kelompok_rekening'])
            ->where('tipe_akun', 'Kas & Bank')
            ->findOrFail($akuntansi_rekening_id);

        $this->akuntansi_rekening_id = $rekening->akuntansi_rekening_id;
        $this->akuntansi_kelompok_rekening_id = $rekening->akuntansi_kelompok_rekening_id;
        $this->kode_rekening = $rekening->kode_rekening;
        $this->nama_rekening = $rekening->nama_rekening;
        $this->posisi_normal = $rekening->posisi_normal;
        $this->deskripsi = $rekening->deskripsi;
        $this->isUsed = AkuntansiJurnalDetail::where('kode_rekening', $rekening->kode_rekening)->exists();

        $this->resetValidation();
    }

    protected function rules()
    {
        return [
            'nama_rekening' => 'required|string|max:100',
            'posisi_normal' => 'required|string|in:debit,kredit',
            'kode_rekening' => [
                'required', 'string', 'max:20',
                Rule::unique('akuntansi_rekening', 'kode_rekening')
                    ->ignore($this->akuntansi_rekening_id, 'akuntansi_rekening_id'),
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

    public function update()
    {
        $this->validate();

        try {
            DB::transaction(function () {
                $rekening = AkuntansiRekening::where('tipe_akun', 'Kas & Bank')
                    ->lockForUpdate()
                    ->findOrFail($this->akuntansi_rekening_id);

                $isUsed = AkuntansiJurnalDetail::where('kode_rekening', $rekening->kode_rekening)->exists();

                // Rekening yang sudah dipakai pada jurnal tidak boleh diubah kode rekeningnya
                // agar detail jurnal yang sudah tercatat tetap konsisten.
                $kode_rekening = $isUsed ? $rekening->kode_rekening : $this->kode_rekening;

                $rekening->update([
                    'akuntansi_kelompok_rekening_id' => $this->akuntansi_kelompok_rekening_id,
                    'kode_rekening' => $kode_rekening,
                    'nama_rekening' => $this->nama_rekening,
                    'posisi_normal' => $this->posisi_normal,
                    'deskripsi' => $this->deskripsi,
                ]);
            });

            $this->dispatchBrowserEvent('alertify-success', ['message' => 'Berhasil memperbarui rekening Kas & Bank']);
            $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'EditAkuntansiKasBank']);
            $this->emit('refreshAkuntansiRekening');
        } catch (\Exception $e) {
            $this->dispatchBrowserEvent('alertify-error', ['message' => 'Terjadi kesalahan: '.$e->getMessage()]);
        }
    }

    public function render()
    {
        $select_kelompok = AkuntansiKelompokRekening::orderBy('nama_kelompok_rekening')->get();

        return view('livewire.akuntansi.kas-bank.edit', [
            'select_kelompok' => $select_kelompok,
        ]);
    }
}
