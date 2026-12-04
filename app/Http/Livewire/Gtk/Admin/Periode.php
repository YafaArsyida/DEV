<?php

namespace App\Http\Livewire\Gtk\Admin;

use App\Http\Livewire\Gtk\Concerns\InteractsWithGtkDemo;
use Carbon\Carbon;
use Livewire\Component;

class Periode extends Component
{
    use InteractsWithGtkDemo;

    public $editingId = null;

    public $form = [
        'kegiatan_id' => 'KG-1',
        'jenjang_id' => 'SD',
        'tanggal_mulai' => '2026-12-01',
        'tanggal_selesai' => '2026-12-03',
        'status' => 'Aktif',
    ];

    protected $messages = [
        'form.kegiatan_id.required' => 'Kegiatan wajib dipilih.',
        'form.jenjang_id.required' => 'Jenjang wajib dipilih.',
        'form.tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
        'form.tanggal_selesai.required' => 'Tanggal selesai wajib diisi.',
        'form.tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
    ];

    protected function rules(): array
    {
        return [
            'form.kegiatan_id' => 'required|string',
            'form.jenjang_id' => 'required|string',
            'form.tanggal_mulai' => 'required|date',
            'form.tanggal_selesai' => 'required|date|after_or_equal:form.tanggal_mulai',
            'form.status' => 'required|in:Aktif,Nonaktif',
        ];
    }

    public function updated($field): void
    {
        $this->validateOnly($field);
    }

    public function openCreate(): void
    {
        $this->editingId = null;
        $this->resetErrorBag();
        $this->form = [
            'kegiatan_id' => $this->demo()->kegiatanAktif()['id'] ?? 'KG-1',
            'jenjang_id' => 'SD',
            'tanggal_mulai' => '2026-12-01',
            'tanggal_selesai' => '2026-12-03',
            'status' => 'Aktif',
        ];
    }

    public function openEdit(string $id): void
    {
        $store = $this->demo();
        $periode = \App\Services\Gtk\GtkDemoStore::findIn($store->data['periode_jenjang'], 'id', $id);

        if (! $periode) {
            $this->notifyError('Periode jenjang tidak ditemukan.');

            return;
        }

        $this->editingId = $id;
        $this->resetErrorBag();
        $this->form = [
            'kegiatan_id' => $periode['kegiatan_id'],
            'jenjang_id' => $periode['jenjang_id'],
            'tanggal_mulai' => $periode['tanggal_mulai'],
            'tanggal_selesai' => $periode['tanggal_selesai'],
            'status' => $periode['status'],
        ];

        $this->dispatchBrowserEvent('show-modal', ['modalId' => 'ModalPeriode']);
    }

    public function save(): void
    {
        $this->validate();

        $store = $this->demo();

        if ($this->editingId) {
            $store->updatePeriode($this->editingId, $this->form);
            $this->notifySuccess('Periode jenjang berhasil diperbarui.');
        } else {
            $store->addPeriode($this->form);
            $this->notifySuccess('Periode jenjang berhasil ditambahkan.');
        }

        $this->editingId = null;
        $this->closeModal('ModalPeriode');
    }

    public function render()
    {
        $store = $this->demo();
        $rows = [];

        foreach ($store->data['periode_jenjang'] as $periode) {
            $jenjang = $store->jenjang($periode['jenjang_id']);
            $kegiatan = $store->kegiatan($periode['kegiatan_id']);
            $start = Carbon::parse($periode['tanggal_mulai']);
            $end = Carbon::parse($periode['tanggal_selesai']);

            $rows[] = $periode + [
                'jenjang_nama' => $jenjang['nama'] ?? $periode['jenjang_id'],
                'jenjang_sekolah' => $jenjang['sekolah'] ?? '-',
                'jenjang_warna' => $jenjang['warna'] ?? 'secondary',
                'kegiatan_nama' => $kegiatan['nama'] ?? '-',
                'jumlah_hari' => $start->diffInDays($end) + 1,
                'jumlah_kelas' => count(array_filter(
                    $store->data['kelas'],
                    static fn (array $kelas) => $kelas['jenjang_id'] === $periode['jenjang_id']
                )),
                'mulai_label' => \App\Services\Gtk\GtkDemoStore::formatTanggal($periode['tanggal_mulai']),
                'selesai_label' => \App\Services\Gtk\GtkDemoStore::formatTanggal($periode['tanggal_selesai']),
            ];
        }

        return view('livewire.gtk.admin.periode', [
            'rows' => $rows,
            'kegiatanList' => $store->data['kegiatan'],
            'jenjangList' => $store->data['jenjang'],
        ]);
    }
}
