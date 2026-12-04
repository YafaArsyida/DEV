<div>
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-3">
        <div>
            <h5 class="fw-bold mb-1">Pilih Jadwal Presentasi</h5>
            <small class="text-muted">{{ $jenjang['sekolah'] ?? '-' }} &bull; {{ $kelas['nama'] ?? '-' }} &bull; {{ $siswa['nama'] }}</small>
        </div>
        <div class="badge bg-primary-subtle text-primary px-3 py-2">
            {{ $kegiatan['nama'] ?? '-' }}
        </div>
    </div>

    @if (! $selectionOpen)
        <div class="alert alert-secondary border-0 rounded-4 d-flex align-items-start gap-2">
            <i class="ri-lock-line fs-18 lh-1 mt-1"></i>
            <div class="fs-13">Periode pemilihan jadwal sedang tidak dibuka. Silakan hubungi admin GTK.</div>
        </div>
    @endif

    @if ($booking)
        <div class="alert alert-warning border-0 rounded-4 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
            <div class="d-flex align-items-start gap-2">
                <i class="ri-checkbox-circle-line fs-18 lh-1 mt-1"></i>
                <div class="fs-13">
                    Anda sudah memiliki jadwal aktif.
                    <span class="fw-semibold">{{ $booking['hari'] }}, {{ \App\Services\Gtk\GtkDemoStore::formatTanggal($booking['tanggal'], false) }} &bull; {{ $booking['sesi_nama'] }}</span>
                </div>
            </div>
            <a href="{{ route('gtk.portal.jadwal') }}" class="btn btn-sm btn-primary rounded-pill px-3">Lihat Jadwal</a>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 mb-3">
        <div class="card-body">
            <label class="form-label fw-semibold">1. Pilih Tanggal</label>
            <div class="d-flex gap-2 overflow-auto pb-1">
                @forelse ($dates as $date)
                    @php
                        $stats = $dateStats[$date] ?? ['tersedia' => 0, 'total' => 0];
                        $active = $selectedDate === $date;
                    @endphp
                    <button type="button"
                        class="btn text-start flex-shrink-0 rounded-4 px-3 py-2 {{ $active ? 'btn-primary' : 'btn-light' }}"
                        wire:click="$set('selectedDate', '{{ $date }}')"
                        @if ($booking || ! $selectionOpen) disabled @endif>
                        <span class="d-block fs-12 text-uppercase opacity-75">{{ \App\Services\Gtk\GtkDemoStore::hari($date) }}</span>
                        <span class="d-block fw-semibold">{{ \App\Services\Gtk\GtkDemoStore::formatTanggal($date, false) }}</span>
                        <small class="{{ $active ? 'text-white-50' : 'text-muted' }}">{{ $stats['tersedia'] }} sesi tersedia</small>
                    </button>
                @empty
                    <div class="text-muted fs-13 py-2">Belum ada tanggal kegiatan untuk jenjang Anda.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header border-bottom bg-transparent">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-1">
                        2. Pilih Sesi — {{ $selectedDate ? \App\Services\Gtk\GtkDemoStore::formatTanggal($selectedDate) : '-' }}
                    </h6>
                    <small class="text-muted">Sesi penuh atau nonaktif tidak dapat dipilih.</small>
                </div>
                <span class="spinner-border spinner-border-sm text-primary" wire:loading wire:target="selectedDate,selectSlot,confirm"></span>
            </div>
        </div>

        <div class="card-body">
            <div class="row g-2">
                @forelse ($slots as $slot)
                    @php
                        $status = $slot['status_key'];
                        $isSelectable = $status === 'tersedia' && ! $booking && $selectionOpen;
                        $isSelected = $selectedSlotId === $slot['id'];
                        $label = $status === 'terisi' ? 'Penuh' : $slot['status_label'];
                        $tone = $status === 'tersedia' ? 'success' : ($status === 'terisi' ? 'secondary' : 'danger');
                    @endphp

                    <div class="col-12 col-sm-6 col-lg-4" wire:key="pilih-{{ $slot['id'] }}">
                        <button type="button"
                            class="card border rounded-4 shadow-none w-100 text-start mb-0 gtk-session-card {{ $isSelectable ? 'is-selectable' : '' }} {{ $isSelected ? 'is-selected' : '' }} {{ $status !== 'tersedia' ? 'opacity-75' : '' }}"
                            wire:click="selectSlot('{{ $slot['id'] }}')"
                            @if (! $isSelectable) disabled @endif>
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <div class="fw-semibold">{{ $slot['sesi_nama'] }}</div>
                                        <small class="text-muted">{{ $slot['jam'] }}</small>
                                    </div>
                                    <span class="badge bg-{{ $tone }}-subtle text-{{ $tone }}">{{ $label }}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">{{ $slot['kelas_nama'] }}</small>
                                    @if ($isSelected)
                                        <span class="text-primary fw-semibold fs-12"><i class="ri-checkbox-circle-fill me-1"></i>Dipilih</span>
                                    @endif
                                </div>
                            </div>
                        </button>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center text-muted py-4">
                            <i class="ri-calendar-close-line fs-32 d-block mb-2"></i>
                            Tidak ada sesi untuk tanggal ini.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        @if ($selectedSlot)
            <div class="card-footer border-top bg-transparent">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                    <div class="fs-13">
                        <span class="text-muted">Pilihan Anda:</span>
                        <span class="fw-semibold">{{ $selectedSlot['hari'] }}, {{ \App\Services\Gtk\GtkDemoStore::formatTanggal($selectedSlot['tanggal'], false) }}</span>
                        &bull; <span class="fw-semibold">{{ $selectedSlot['sesi_nama'] }} ({{ $selectedSlot['jam'] }})</span>
                    </div>
                    <button type="button" class="btn btn-primary rounded-pill px-4"
                        wire:click="confirm" wire:loading.attr="disabled" wire:target="confirm">
                        <span wire:loading.remove wire:target="confirm"><i class="ri-check-line me-1"></i> Konfirmasi Pilihan</span>
                        <span wire:loading wire:target="confirm"><span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...</span>
                    </button>
                </div>
            </div>
        @endif
    </div>
</div>
