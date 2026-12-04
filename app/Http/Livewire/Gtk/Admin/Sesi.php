<?php

namespace App\Http\Livewire\Gtk\Admin;

use App\Http\Livewire\Gtk\Concerns\InteractsWithGtkDemo;
use Livewire\Component;

class Sesi extends Component
{
    use InteractsWithGtkDemo;

    public $editingId = null;

    public $form = [
        'nama' => '',
        'jam_mulai' => '07:00',
        'jam_selesai' => '08:00',
        'urutan' => 1,
        'aktif' => true,
    ];

    protected $messages = [
        'form.nama.required' => 'Nama sesi wajib diisi.',
        'form.jam_mulai.required' => 'Jam mulai wajib diisi.',
        'form.jam_mulai.date_format' => 'Format jam mulai harus HH:MM.',
        'form.jam_selesai.required' => 'Jam selesai wajib diisi.',
        'form.jam_selesai.date_format' => 'Format jam selesai harus HH:MM.',
        'form.urutan.required' => 'Urutan wajib diisi.',
        'form.urutan.integer' => 'Urutan harus berupa angka.',
    ];

    protected function rules(): array
    {
        return [
            'form.nama' => 'required|string|max:50',
            'form.jam_mulai' => 'required|date_format:H:i',
            'form.jam_selesai' => [
                'required',
                'date_format:H:i',
                function ($attribute, $value, $fail) {
                    if ($value <= $this->form['jam_mulai']) {
                        $fail('Jam selesai harus lebih besar dari jam mulai.');
                    }
                },
            ],
            'form.urutan' => 'required|integer|min:1',
            'form.aktif' => 'boolean',
        ];
    }

    public function updated($field): void
    {
        $this->validateOnly($field);
    }

    public function openCreate(): void
    {
        $store = $this->demo();
        $this->editingId = null;
        $this->resetErrorBag();
        $this->form = [
            'nama' => 'Sesi '.(count($store->data['sesi']) + 1),
            'jam_mulai' => '07:00',
            'jam_selesai' => '08:00',
            'urutan' => count($store->data['sesi']) + 1,
            'aktif' => true,
        ];
    }

    public function openEdit($id): void
    {
        $store = $this->demo();
        $sesi = $store->sesi($id);

        if (! $sesi) {
            $this->notifyError('Sesi tidak ditemukan.');

            return;
        }

        $this->editingId = $sesi['id'];
        $this->resetErrorBag();
        $this->form = [
            'nama' => $sesi['nama'],
            'jam_mulai' => $sesi['jam_mulai'],
            'jam_selesai' => $sesi['jam_selesai'],
            'urutan' => $sesi['urutan'],
            'aktif' => $sesi['aktif'],
        ];

        $this->dispatchBrowserEvent('show-modal', ['modalId' => 'ModalSesi']);
    }

    public function save(): void
    {
        $this->validate();

        $store = $this->demo();

        if ($this->editingId) {
            $store->updateSesi($this->editingId, $this->form);
            $this->notifySuccess('Sesi berhasil diperbarui.');
        } else {
            $store->addSesi($this->form);
            $this->notifySuccess('Sesi baru berhasil ditambahkan.');
        }

        $this->editingId = null;
        $this->closeModal('ModalSesi');
    }

    public function toggleActive($id): void
    {
        $store = $this->demo();
        $sesi = $store->sesi($id);

        if (! $sesi) {
            $this->notifyError('Sesi tidak ditemukan.');

            return;
        }

        $store->updateSesi($id, array_merge($sesi, ['aktif' => ! $sesi['aktif']]));
        $this->notifySuccess('Status sesi diperbarui.');
    }

    public function render()
    {
        $store = $this->demo();
        $rows = [];

        foreach ($store->data['sesi'] as $sesi) {
            $used = count(array_filter(
                $store->data['slots'],
                static fn (array $slot) => (int) $slot['sesi_id'] === (int) $sesi['id']
            ));

            $rows[] = $sesi + [
                'jumlah_slot' => $used,
                'jam_label' => \App\Services\Gtk\GtkDemoStore::formatJam($sesi['jam_mulai']).' - '.\App\Services\Gtk\GtkDemoStore::formatJam($sesi['jam_selesai']),
            ];
        }

        usort($rows, static fn (array $a, array $b) => $a['urutan'] <=> $b['urutan']);

        return view('livewire.gtk.admin.sesi', [
            'rows' => $rows,
        ]);
    }
}
