<?php

namespace App\Http\Controllers\Gtk;

use App\Http\Controllers\Controller;
use App\Services\Gtk\GtkDemoStore;
use Illuminate\Http\RedirectResponse;

class GtkPortalController extends Controller
{
    public function landing()
    {
        $store = GtkDemoStore::load();
        $kegiatan = $store->kegiatanAktif();

        return view('gtk.public.landing', [
            'store' => $store,
            'kegiatan' => $kegiatan,
            'jenjang' => $store->data['jenjang'],
            'stats' => $store->stats(),
            'tahunAjaran' => $store->data['tahun_ajaran'] ?? ($kegiatan['tahun_ajaran'] ?? '-'),
            'page' => 'landing',
        ]);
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
        session()->forget(GtkDemoStore::STUDENT_SESSION_KEY);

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
        $store = GtkDemoStore::load();
        $siswa = $this->resolveStudent($store);

        $kegiatan = $store->kegiatanAktif();
        $booking = $siswa ? $store->activeBooking($siswa['id'], $kegiatan['id'] ?? null) : null;
        $slot = $booking ? $store->slotById($booking['slot_id']) : null;

        return [
            'store' => $store,
            'siswa' => $siswa,
            'kelas' => $siswa ? $store->kelas($siswa['kelas_id']) : null,
            'jenjang' => $siswa ? $store->jenjang($siswa['jenjang_id']) : null,
            'kegiatan' => $kegiatan,
            'booking' => $booking,
            'slot' => $slot ? $store->decorateSlot($slot) : null,
        ];
    }

    protected function resolveStudent(GtkDemoStore $store): ?array
    {
        $identity = session(GtkDemoStore::STUDENT_SESSION_KEY);

        if (! $identity) {
            return null;
        }

        // Dukung data session lama yang menyimpan username demo.
        $siswa = $store->siswa($identity) ?: $store->siswaByUsername($identity);

        if (! $siswa) {
            session()->forget(GtkDemoStore::STUDENT_SESSION_KEY);

            return null;
        }

        session([GtkDemoStore::STUDENT_SESSION_KEY => $siswa['id']]);

        return $siswa;
    }
}
