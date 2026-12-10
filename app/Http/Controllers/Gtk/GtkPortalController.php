<?php

namespace App\Http\Controllers\Gtk;

use App\Http\Controllers\Controller;
use App\Services\Gtk\GtkPublicPortalService;
use Illuminate\Http\RedirectResponse;

class GtkPortalController extends Controller
{
    public function landing()
    {
        $data = app(GtkPublicPortalService::class)->landingData();

        session()->forget('gtk_demo_student');

        return view('gtk.public.landing', $data + ['page' => 'landing']);
    }

    public function dashboard()
    {
        return $this->portalPage('gtk.portal.dashboard', 'dashboard');
    }

    public function pilih()
    {
        return $this->portalPage('gtk.portal.pilih', 'pilih');
    }

    public function jadwal()
    {
        return $this->portalPage('gtk.portal.jadwal', 'jadwal');
    }

    public function ganti()
    {
        return $this->portalPage('gtk.portal.ganti', 'ganti');
    }

    public function bukti()
    {
        $data = $this->sharedData();

        if (! $data['siswa']) {
            return $this->redirectToLanding('Silakan pilih siswa terlebih dahulu.');
        }

        if (! $data['booking']) {
            return redirect()->route('gtk.portal.dashboard')
                ->with('gtk_error', 'Pilih jadwal terlebih dahulu sebelum mencetak bukti.');
        }

        return view('gtk.portal.bukti', $data + ['page' => 'bukti']);
    }

    public function leave(): RedirectResponse
    {
        session()->forget([
            GtkPublicPortalService::STUDENT_SESSION_KEY,
            'gtk_demo_student',
        ]);

        return redirect()->route('gtk.public.landing')
            ->with('gtk_success', 'Konteks siswa telah dihapus. Silakan cari siswa kembali.');
    }

    protected function portalPage(string $view, string $page)
    {
        $data = $this->sharedData();

        if (! $data['siswa']) {
            return $this->redirectToLanding('Silakan cari dan pilih siswa terlebih dahulu.');
        }

        return view($view, $data + ['page' => $page]);
    }

    protected function redirectToLanding(string $message): RedirectResponse
    {
        return redirect()->route('gtk.public.landing')->with('gtk_error', $message);
    }

    protected function sharedData(): array
    {
        $context = $this->resolveStudent();

        if (! $context) {
            return ['siswa' => null];
        }

        $portal = app(GtkPublicPortalService::class);
        $siswa = $context['siswa'];
        $booking = $portal->bookingForStudent($siswa['id'], (int) $context['kegiatan']['id']);

        return [
            'siswa' => $siswa,
            'kelas' => $context['kelas'],
            'jenjang' => $context['jenjang'],
            'kegiatan' => $context['kegiatan'],
            'periode' => $context['periode'],
            'booking' => $booking,
            'slot' => $booking['slot'] ?? null,
        ];
    }

    protected function resolveStudent(): ?array
    {
        $identity = session(GtkPublicPortalService::STUDENT_SESSION_KEY);

        if (! $identity) {
            return null;
        }

        $context = app(GtkPublicPortalService::class)->studentContext($identity);

        if (! $context) {
            session()->forget(GtkPublicPortalService::STUDENT_SESSION_KEY);

            return null;
        }

        return $context;
    }
}
