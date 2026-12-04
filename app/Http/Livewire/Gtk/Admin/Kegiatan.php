<?php

namespace App\Http\Livewire\Gtk\Admin;

use App\Http\Livewire\Gtk\Concerns\InteractsWithGtkDemo;
use Livewire\Component;

class Kegiatan extends Component
{
    use InteractsWithGtkDemo;

    public $editingId = null;

    public $detailId = null;

    public $search = '';

    public $form = [
        'nama' => '',
        'tahun_ajaran' => '2026/2027',
        'deskripsi' => '',
        'pemilihan_mulai' => '2026-11-15T08:00',
        'pemilihan_selesai' => '2026-12-06T23:59',
        'perubahan_selesai' => '2026-12-06T23:59',
        'status' => 'Draft',
    ];

    protected $messages = [
        'form.nama.required' => 'Nama kegiatan wajib diisi.',
        'form.tahun_ajaran.required' => 'Tahun ajaran wajib diisi.',
        'form.pemilihan_mulai.required' => 'Waktu mulai pemilihan wajib diisi.',
        'form.pemilihan_selesai.required' => 'Waktu akhir pemilihan wajib diisi.',
        'form.pemilihan_selesai.after_or_equal' => 'Waktu akhir pemilihan tidak boleh sebelum waktu mulai.',
        'form.perubahan_selesai.required' => 'Waktu akhir perubahan wajib diisi.',
        'form.perubahan_selesai.after_or_equal' => 'Waktu akhir perubahan tidak boleh sebelum waktu akhir pemilihan.',
    ];

    protected function rules(): array
    {
        return [
            'form.nama' => 'required|string|max:150',
            'form.tahun_ajaran' => 'required|string|max:20',
            'form.deskripsi' => 'nullable|string|max:500',
            'form.pemilihan_mulai' => 'required|date',
            'form.pemilihan_selesai' => 'required|date|after_or_equal:form.pemilihan_mulai',
            'form.perubahan_selesai' => 'required|date|after_or_equal:form.pemilihan_selesai',
            'form.status' => 'required|in:Draft,Aktif,Nonaktif,Ditutup',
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
            'nama' => '',
            'tahun_ajaran' => '2026/2027',
            'deskripsi' => '',
            'pemilihan_mulai' => '2026-11-15T08:00',
            'pemilihan_selesai' => '2026-12-06T23:59',
            'perubahan_selesai' => '2026-12-06T23:59',
            'status' => 'Draft',
        ];
    }

    public function openEdit(string $id): void
    {
        $store = $this->demo();
        $kegiatan = $store->kegiatan($id);

        if (! $kegiatan) {
            $this->notifyError('Kegiatan tidak ditemukan.');

            return;
        }

        $this->editingId = $id;
        $this->resetErrorBag();
        $this->form = [
            'nama' => $kegiatan['nama'],
            'tahun_ajaran' => $kegiatan['tahun_ajaran'],
            'deskripsi' => $kegiatan['deskripsi'],
            'pemilihan_mulai' => str_replace(' ', 'T', $kegiatan['pemilihan_mulai']),
            'pemilihan_selesai' => str_replace(' ', 'T', $kegiatan['pemilihan_selesai']),
            'perubahan_selesai' => str_replace(' ', 'T', $kegiatan['perubahan_selesai']),
            'status' => $kegiatan['status'],
        ];

        $this->dispatchBrowserEvent('show-modal', ['modalId' => 'ModalKegiatan']);
    }

    public function save(): void
    {
        $this->validate();

        $store = $this->demo();
        $payload = $this->form;
        $payload['pemilihan_mulai'] = str_replace('T', ' ', $payload['pemilihan_mulai']);
        $payload['pemilihan_selesai'] = str_replace('T', ' ', $payload['pemilihan_selesai']);
        $payload['perubahan_selesai'] = str_replace('T', ' ', $payload['perubahan_selesai']);

        if ($this->editingId) {
            $store->updateKegiatan($this->editingId, $payload);
            $this->notifySuccess('Kegiatan berhasil diperbarui.');
        } else {
            $store->addKegiatan($payload);
            $this->notifySuccess('Kegiatan baru berhasil ditambahkan.');
        }

        $this->editingId = null;
        $this->closeModal('ModalKegiatan');
    }

    public function toggleStatus(string $id): void
    {
        $store = $this->demo();
        $kegiatan = $store->kegiatan($id);

        if (! $kegiatan) {
            $this->notifyError('Kegiatan tidak ditemukan.');

            return;
        }

        $next = $kegiatan['status'] === 'Aktif' ? 'Nonaktif' : 'Aktif';
        $store->setKegiatanStatus($id, $next);
        $this->notifySuccess('Status kegiatan diubah menjadi '.$next.'.');
    }

    public function tutup(string $id): void
    {
        $store = $this->demo();
        $store->setKegiatanStatus($id, 'Ditutup');
        $this->notifySuccess('Kegiatan berhasil ditutup.');
    }

    public function showDetail(string $id): void
    {
        $this->detailId = $id;
        $this->dispatchBrowserEvent('show-modal', ['modalId' => 'ModalDetailKegiatan']);
    }

    public function render()
    {
        $store = $this->demo();
        $search = mb_strtolower(trim($this->search));
        $rows = [];

        foreach ($store->data['kegiatan'] as $kegiatan) {
            if ($search !== '' && ! str_contains(mb_strtolower($kegiatan['nama'].' '.$kegiatan['tahun_ajaran']), $search)) {
                continue;
            }

            $periodes = array_values(array_filter(
                $store->data['periode_jenjang'],
                static fn (array $periode) => $periode['kegiatan_id'] === $kegiatan['id']
            ));

            $jenjangIds = array_values(array_unique(array_column($periodes, 'jenjang_id')));
            $siswa = array_values(array_filter(
                $store->data['siswa'],
                static fn (array $item) => in_array($item['jenjang_id'], $jenjangIds, true)
            ));

            $slots = $store->slotsForKegiatan($kegiatan['id']);
            $filled = 0;
            foreach ($slots as $slot) {
                if ($store->bookingForSlot($slot['id'])) {
                    $filled++;
                }
            }

            $rows[] = $kegiatan + [
                'jumlah_jenjang' => count($jenjangIds),
                'jumlah_siswa' => count($siswa),
                'jumlah_slot' => count($slots),
                'slot_terisi' => $filled,
                'persentase' => count($slots) > 0 ? round(($filled / count($slots)) * 100, 1) : 0,
                'periodes' => $periodes,
            ];
        }

        $detail = $this->detailId ? $store->kegiatan($this->detailId) : null;
        $detailPeriodes = [];
        $detailSlots = [];

        if ($detail) {
            $detailPeriodes = array_values(array_filter(
                $store->data['periode_jenjang'],
                static fn (array $periode) => $periode['kegiatan_id'] === $detail['id']
            ));

            $detailSlots = $store->slotsForKegiatan($detail['id']);
        }

        return view('livewire.gtk.admin.kegiatan', [
            'rows' => $rows,
            'detail' => $detail,
            'detailPeriodes' => $detailPeriodes,
            'detailSlotCount' => count($detailSlots),
        ]);
    }
}
