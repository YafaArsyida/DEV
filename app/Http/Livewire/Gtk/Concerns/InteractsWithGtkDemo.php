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

    protected function currentStudent(GtkDemoStore $store): array
    {
        $username = session(GtkDemoStore::STUDENT_SESSION_KEY);
        $siswa = $store->siswaByUsername($username) ?: $store->siswa('S001');

        session([GtkDemoStore::STUDENT_SESSION_KEY => $siswa['username']]);

        return $siswa;
    }
}
