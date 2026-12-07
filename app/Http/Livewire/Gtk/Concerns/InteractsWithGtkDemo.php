<?php

namespace App\Http\Livewire\Gtk\Concerns;

use App\Services\Gtk\GtkDemoStore;

trait InteractsWithGtkDemo
{
    protected function demo(): GtkDemoStore
    {
        return GtkDemoStore::load();
    }

    protected function notifySuccess(string $message): void
    {
        $this->dispatchBrowserEvent('alertify-success', ['message' => $message]);
    }

    protected function notifyError(string $message): void
    {
        $this->dispatchBrowserEvent('alertify-error', ['message' => $message]);
    }

    protected function closeModal(string $modalId): void
    {
        $this->dispatchBrowserEvent('hide-modal', ['modalId' => $modalId]);
    }

    /**
     * Ambil siswa aktif dari session portal. Identitas tidak pernah diambil
     * dari parameter URL/frontend agar tidak dapat dimanipulasi.
     */
    protected function currentStudent(GtkDemoStore $store): ?array
    {
        $identity = session(GtkDemoStore::STUDENT_SESSION_KEY);

        if (! $identity) {
            return null;
        }

        $siswa = $store->siswa($identity) ?: $store->siswaByUsername($identity);

        if (! $siswa) {
            session()->forget(GtkDemoStore::STUDENT_SESSION_KEY);

            return null;
        }

        session([GtkDemoStore::STUDENT_SESSION_KEY => $siswa['id']]);

        return $siswa;
    }

    protected function requireStudent(GtkDemoStore $store): array
    {
        $siswa = $this->currentStudent($store);

        if (! $siswa) {
            abort(redirect()->route('gtk.public.landing')
                ->with('gtk_error', 'Sesi siswa tidak ditemukan. Silakan pilih siswa kembali.'));
        }

        return $siswa;
    }
}
