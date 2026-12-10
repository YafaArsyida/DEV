<?php

namespace App\Http\Livewire\Gtk\Concerns;

use App\Services\Gtk\GtkPublicPortalService;

trait InteractsWithGtkPortal
{
    protected function portal(): GtkPublicPortalService
    {
        return app(GtkPublicPortalService::class);
    }

    protected function currentStudentContext(): ?array
    {
        $studentId = session(GtkPublicPortalService::STUDENT_SESSION_KEY);

        if (! $studentId) {
            return null;
        }

        $context = $this->portal()->studentContext($studentId);

        if (! $context) {
            session()->forget(GtkPublicPortalService::STUDENT_SESSION_KEY);

            return null;
        }

        return $context;
    }

    protected function requireStudentContext(): array
    {
        $context = $this->currentStudentContext();

        if (! $context) {
            abort(redirect()->route('gtk.public.landing')
                ->with('gtk_error', 'Sesi siswa tidak ditemukan. Silakan pilih siswa kembali.'));
        }

        return $context;
    }

    protected function notifySuccess(string $message): void
    {
        $this->dispatchBrowserEvent('alertify-success', ['message' => $message]);
    }

    protected function notifyError(string $message): void
    {
        $this->dispatchBrowserEvent('alertify-error', ['message' => $message]);
    }
}
