<?php

namespace App\Http\Livewire\Gtk\Portal;

use App\Http\Livewire\Gtk\Concerns\InteractsWithGtkDemo;
use App\Services\Gtk\GtkDemoStore;
use Livewire\Component;

class AccountBar extends Component
{
    use InteractsWithGtkDemo;

    public $studentUsername = '';

    public function mount(): void
    {
        $store = $this->demo();
        $siswa = $this->currentStudent($store);
        $this->studentUsername = $siswa['username'];
    }

    public function updatedStudentUsername($value): void
    {
        $store = $this->demo();
        $siswa = $store->siswaByUsername($value);

        if (! $siswa) {
            $this->notifyError('Akun siswa demo tidak ditemukan.');

            return;
        }

        session([GtkDemoStore::STUDENT_SESSION_KEY => $siswa['username']]);
        $this->notifySuccess('Beralih ke akun demo: '.$siswa['nama']);
        $this->redirect(request()->fullUrl());
    }

    public function render()
    {
        $store = $this->demo();
        $siswa = $this->currentStudent($store);

        return view('livewire.gtk.portal.account-bar', [
            'store' => $store,
            'siswa' => $siswa,
            'students' => $store->data['siswa'],
            'kelas' => $store->kelas($siswa['kelas_id']),
            'jenjang' => $store->jenjang($siswa['jenjang_id']),
        ]);
    }
}
