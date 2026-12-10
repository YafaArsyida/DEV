<div>
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-2 mb-3">
        <div>
            <h5 class="fw-bold mb-1">Pilih Jadwal Presentasi</h5>
            <small class="text-muted">
                {{ $siswa['nama'] }} &bull; {{ $jenjang['nama'] ?? '-' }} {{ $kelas['nama'] ?? '-' }}
            </small>
        </div>
        <a href="{{ route('gtk.portal.dashboard') }}" class="btn btn-sm btn-light btn-pill px-3">
            <i class="ri-arrow-left-line me-1"></i>Kembali
        </a>
    </div>

    @if ($booking)
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-3">
            <div class="card-header border-bottom">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-success-subtle text-success rounded-circle fs-20">
                                <i class="ri-checkbox-circle-line"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Jadwal Terpilih</h5>
                            <small class="text-muted">Jadwal pertemuan yang tersimpan untuk siswa.</small>
                        </div>
                    </div>
                    <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">Sudah Memilih Jadwal</span>
                </div>
            </div>

            <div class="card-body p-3 p-lg-4">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                    <div>
                        <div class="fw-semibold">
                            {{ $booking['hari'] }}, {{ \App\Services\Gtk\GtkPublicPortalService::formatTanggal($booking['tanggal'], false) }}
                            &bull; {{ $booking['sesi_nama'] }} ({{ $booking['jam'] }})
                        </div>
                        <small class="text-muted">Gunakan menu Ganti Jadwal untuk memindahkan jadwal.</small>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('gtk.portal.jadwal') }}" class="btn btn-sm btn-light btn-pill px-3">Lihat Jadwal</a>
                        @if ($changeOpen)
                            <a href="{{ route('gtk.portal.ganti') }}" class="btn btn-sm btn-primary btn-pill px-3">Ganti Jadwal</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if (! $selectionOpen)
        <div class="alert alert-secondary border-0 rounded-4 d-flex align-items-start gap-2">
            <i class="ri-lock-line fs-18 lh-1 mt-1"></i>
            <div class="fs-13">
                Periode pemilihan jadwal sedang tidak dibuka.
                @if ($periode)
                    Rentang jadwal kegiatan {{ \App\Services\Gtk\GtkPublicPortalService::formatTanggal($periode['tanggal_mulai'], false) }}
                    sampai {{ \App\Services\Gtk\GtkPublicPortalService::formatTanggal($periode['tanggal_selesai'], false) }}.
                @endif
            </div>
        </div>
    @endif

    @if (empty($dates))
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-warning-subtle text-warning rounded-circle fs-20">
                            <i class="ri-calendar-close-line"></i>
                        </div>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Jadwal Belum Tersedia</h5>
                        <small class="text-muted">Belum ada sesi untuk jenjang atau periode ini.</small>
                    </div>
                </div>
            </div>
            <div class="card-body text-center p-3 p-lg-4">
                <div class="gtk-soft-icon warning mx-auto mb-3">
                    <i class="ri-calendar-close-line"></i>
                </div>
                <p class="text-muted fs-13 mb-0">Silakan cek kembali nanti.</p>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-3">
            <div class="card-header border-bottom">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                <i class="ri-calendar-event-line"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1"><span class="badge bg-primary rounded-pill me-1">1</span> Pilih Tanggal</h5>
                            <small class="text-muted">Pilih tanggal sesi yang tersedia.</small>
                        </div>
                    </div>
                    <span class="gtk-loading" wire:loading wire:target="selectedDate">
                        <span class="spinner-border spinner-border-sm"></span> Memuat
                    </span>
                </div>
            </div>
            <div class="card-body p-3 p-lg-4">
                <div class="d-flex gap-2 overflow-auto pb-1">
                    @foreach ($dates as $date)
                        @php
                            $stats = $dateStats[$date] ?? ['tersedia' => 0, 'total' => 0];
                            $active = $selectedDate === $date;
                        @endphp
                        <button type="button"
                            class="gtk-date-chip {{ $active ? 'active' : '' }}"
                            wire:click="$set('selectedDate', '{{ $date }}')"
                            wire:key="gtk-date-{{ $date }}"
                            wire:loading.attr="disabled"
                            wire:target="selectedDate"
                            @if ($booking || ! $selectionOpen) disabled @endif>
                            <span class="d-block fs-12 text-uppercase opacity-75">{{ \App\Services\Gtk\GtkPublicPortalService::hari($date) }}</span>
                            <span class="d-block fw-semibold">{{ \App\Services\Gtk\GtkPublicPortalService::formatTanggal($date, false) }}</span>
                            <small class="{{ $active ? 'text-white-50' : 'text-muted' }}">{{ $stats['tersedia'] }} sesi tersedia</small>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header border-bottom">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                <i class="ri-time-line"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1"><span class="badge bg-primary rounded-pill me-1">2</span> Pilih Sesi</h5>
                            @if ($selectedDate)
                                <small class="text-muted">{{ \App\Services\Gtk\GtkPublicPortalService::formatTanggal($selectedDate) }}</small>
                            @endif
                        </div>
                    </div>
                    <span class="gtk-loading" wire:loading wire:target="selectSlot,confirm">
                        <span class="spinner-border spinner-border-sm"></span> Memproses
                    </span>
                </div>
            </div>

            <div class="card-body p-3 p-lg-4">
                <p class="text-muted fs-12 mb-3">Sesi penuh atau nonaktif tidak dapat dipilih.</p>

                <div class="row g-2">
                    @forelse ($slots as $slot)
                        @php
                            $status = $slot['status_key'];
                            $isSelectable = in_array($status, ['tersedia', 'hampir_penuh'], true) && ! $booking && $selectionOpen;
                            $isSelected = $selectedSlotId === $slot['id'];
                            $label = $slot['status_label'];
                            $tone = match ($status) {
                                'tersedia' => 'success',
                                'hampir_penuh' => 'warning',
                                'terisi' => 'secondary',
                                default => 'danger',
                            };
                        @endphp

                        <div class="col-12 col-sm-6" wire:key="gtk-pilih-slot-{{ $slot['id'] }}">
                            <button type="button"
                                class="gtk-session-card card shadow-none w-100 text-start mb-0 border {{ $isSelectable ? 'is-selectable' : '' }} {{ $isSelected ? 'is-selected' : '' }} {{ $isSelectable ? '' : 'opacity-75' }}"
                                wire:click="selectSlot('{{ $slot['id'] }}')"
                                wire:loading.attr="disabled"
                                wire:target="selectSlot"
                                @if (! $isSelectable) disabled @endif>
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <div class="fw-semibold">{{ $slot['sesi_nama'] }}</div>
                                            <small class="text-muted">{{ $slot['jam'] }}</small>
                                        </div>
                                        <span class="badge bg-{{ $tone }}-subtle text-{{ $tone }} rounded-pill">{{ $label }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">{{ $slot['kelas_nama'] }} &bull; sisa {{ $slot['sisa'] }} kuota</small>
                                        @if ($isSelected)
                                            <span class="text-primary fw-semibold fs-12"><i class="ri-checkbox-circle-fill me-1"></i>Dipilih</span>
                                        @endif
                                    </div>
                                </div>
                            </button>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="text-center text-muted py-4 border rounded-4 bg-light-subtle">
                                <i class="ri-calendar-close-line fs-28 d-block mb-2"></i>
                                <div class="fw-semibold">Tidak ada sesi untuk tanggal ini</div>
                                <small>Silakan pilih tanggal lain.</small>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

            @if ($selectedSlot)
                <div class="card-footer bg-transparent border-top p-3 p-md-4">
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                        <div class="fs-13">
                            <span class="text-muted">Pilihan Anda:</span>
                            <span class="fw-semibold">{{ $selectedSlot['hari'] }}, {{ \App\Services\Gtk\GtkPublicPortalService::formatTanggal($selectedSlot['tanggal'], false) }}</span>
                            &bull; <span class="fw-semibold">{{ $selectedSlot['sesi_nama'] }} ({{ $selectedSlot['jam'] }})</span>
                        </div>
                        <button type="button" class="btn btn-primary btn-pill px-4 py-2"
                            wire:click="confirm" wire:loading.attr="disabled" wire:target="confirm">
                            <span wire:loading.remove wire:target="confirm"><i class="ri-check-line me-1"></i>Konfirmasi Pilihan</span>
                            <span wire:loading wire:target="confirm"><span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...</span>
                        </button>
                    </div>
                </div>
            @endif
        </div>
    @endif
</div>
