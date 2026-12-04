<?php

namespace App\Http\Controllers\Gtk;

use App\Http\Controllers\Controller;
use App\Services\Gtk\GtkDemoStore;

class GtkPortalController extends Controller
{
    public function dashboard()
    {
        return view('gtk.portal.dashboard', $this->sharedData() + [
            'page' => 'dashboard',
        ]);
    }

    public function pilih()
    {
        return view('gtk.portal.pilih', $this->sharedData() + [
            'page' => 'pilih',
        ]);
    }

    public function jadwal()
    {
        return view('gtk.portal.jadwal', $this->sharedData() + [
            'page' => 'jadwal',
        ]);
    }

    public function ganti()
    {
        return view('gtk.portal.ganti', $this->sharedData() + [
            'page' => 'ganti',
        ]);
    }

    public function bukti()
    {
        $data = $this->sharedData();

        if (! $data['booking']) {
            return redirect()->route('gtk.portal.dashboard')
                ->with('gtk_error', 'Pilih jadwal terlebih dahulu sebelum mencetak bukti.');
        }

        return view('gtk.portal.bukti', $data + ['page' => 'bukti']);
    }

    protected function sharedData(): array
    {
        $store = GtkDemoStore::load();
        $username = session(GtkDemoStore::STUDENT_SESSION_KEY);
        $siswa = $store->siswaByUsername($username) ?: $store->siswa('S001');

        session([GtkDemoStore::STUDENT_SESSION_KEY => $siswa['username']]);

        $kegiatan = $store->kegiatanAktif();
        $booking = $store->activeBooking($siswa['id'], $kegiatan['id'] ?? null);
        $slot = $booking ? $store->slotById($booking['slot_id']) : null;
        $decoratedSlot = $slot ? $store->decorateSlot($slot) : null;

        return [
            'store' => $store,
            'siswa' => $siswa,
            'kelas' => $store->kelas($siswa['kelas_id']),
            'jenjang' => $store->jenjang($siswa['jenjang_id']),
            'kegiatan' => $kegiatan,
            'booking' => $booking,
            'slot' => $decoratedSlot,
        ];
    }
}
