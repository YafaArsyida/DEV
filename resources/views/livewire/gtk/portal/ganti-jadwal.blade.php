<div>
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-2 mb-3">
        <div>
            <h5 class="fw-bold mb-1">Ganti Jadwal</h5>
            <small class="text-muted">{{ $siswa['nama'] }} &bull; {{ $jenjang['nama'] ?? '-' }} {{ $kelas['nama'] ?? '-' }}</small>
        </div>
        <a href="{{ route('gtk.portal.jadwal') }}" class="btn btn-sm btn-light btn-pill px-3">
            <i class="ri-arrow-left-line me-1"></i>Kembali
        </a>
    </div>

    @if (! $changeOpen)
        <div class="alert alert-warning border-0 rounded-4 d-flex align-items-start gap-2">
            <i class="ri-lock-line fs-18 lh-1 mt-1"></i>
            <div class="fs-13">Periode perubahan jadwal sedang tidak dibuka. Jadwal Anda saat ini tetap berlaku.</div>
        </div>
    @endif

    <div class="row g-3 g-lg-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                <div class="card-header border-bottom">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                <i class="ri-calendar-check-line"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Jadwal Saat Ini</h5>
                            <small class="text-muted">Jadwal yang saat ini tersimpan.</small>
                        </div>
                    </div>
                </div>

                <div class="card-body p-3 p-lg-4">
                    @if ($currentSlot)
                        <div class="fw-semibold mb-1">{{ $currentSlot['hari'] }}, {{ \App\Services\Gtk\GtkPublicPortalService::formatTanggal($currentSlot['tanggal'], false) }}</div>
                        <div class="text-muted fs-13 mb-3">{{ $currentSlot['sesi_nama'] }} &bull; {{ $currentSlot['jam'] }}</div>
                        <div class="border rounded-4 p-3 bg-light-subtle">
                            <div class="d-flex justify-content-between fs-13 mb-1">
                                <span class="text-muted">Kelas</span>
                                <span class="fw-semibold">{{ $currentSlot['kelas_nama'] }}</span>
                            </div>
                            <div class="d-flex justify-content-between fs-13 mb-1">
                                <span class="text-muted">Nomor Referensi</span>
                                <span class="fw-semibold">{{ $booking['id'] }}</span>
                            </div>
                            <div class="d-flex justify-content-between fs-13">
                                <span class="text-muted">Status</span>
                                <span class="badge bg-success-subtle text-success">Aktif</span>
                            </div>
                        </div>
                    @else
                        <div class="text-muted fs-13">Jadwal aktif tidak ditemukan.</div>
                    @endif

                    <div class="alert alert-light border rounded-4 fs-13 mt-3 mb-0">
                        <i class="ri-information-line me-1 text-primary"></i>
                        Jadwal lama hanya dilepas setelah jadwal baru berhasil dikonfirmasi.
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                <div class="card-header border-bottom">
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar-sm flex-shrink-0">
                                <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                    <i class="ri-arrow-left-right-line"></i>
                                </div>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">Pilih Jadwal Pengganti</h5>
                                <small class="text-muted">Pilih tanggal dan sesi yang tersedia.</small>
                            </div>
                        </div>
                        <span class="gtk-loading" wire:loading wire:target="selectedDate,selectSlot,confirm">
                            <span class="spinner-border spinner-border-sm"></span> Memproses
                        </span>
                    </div>
                </div>

                <div class="card-body p-3 p-lg-4">
                    <label class="form-label fw-semibold"><span class="badge bg-primary rounded-pill me-1">1</span> Tanggal</label>
                    <div class="d-flex gap-2 overflow-auto pb-2 mb-3">
                        @foreach ($dates as $date)
                            <button type="button"
                                class="gtk-date-chip {{ $selectedDate === $date ? 'active' : '' }}"
                                wire:click="$set('selectedDate', '{{ $date }}')"
                                wire:key="gtk-ganti-date-{{ $date }}"
                                wire:loading.attr="disabled"
                                wire:target="selectedDate"
                                @if (! $changeOpen) disabled @endif>
                                <span class="d-block fs-12 text-uppercase opacity-75">{{ \App\Services\Gtk\GtkPublicPortalService::hari($date) }}</span>
                                <span class="d-block fw-semibold">{{ \App\Services\Gtk\GtkPublicPortalService::formatTanggal($date, false) }}</span>
                            </button>
                        @endforeach
                    </div>

                    <label class="form-label fw-semibold"><span class="badge bg-primary rounded-pill me-1">2</span> Sesi Tersedia</label>
                    <div class="row g-2">
                        @forelse ($slots as $slot)
                            @php
                                $status = $slot['status_key'];
                                $isSelectable = in_array($status, ['tersedia', 'hampir_penuh'], true) && $changeOpen;
                                $isSelected = $selectedSlotId === $slot['id'];
                                $label = $slot['status_label'];
                                $tone = match ($status) {
                                    'tersedia' => 'success',
                                    'hampir_penuh' => 'warning',
                                    'terisi' => 'secondary',
                                    default => 'danger',
                                };
                            @endphp
                            <div class="col-12 col-sm-6" wire:key="gtk-ganti-slot-{{ $slot['id'] }}">
                                <button type="button"
                                    class="gtk-session-card card shadow-none w-100 text-start mb-0 border {{ $isSelectable ? 'is-selectable' : '' }} {{ $isSelected ? 'is-selected' : '' }} {{ $isSelectable ? '' : 'opacity-75' }}"
                                    wire:click="selectSlot('{{ $slot['id'] }}')"
                                    wire:loading.attr="disabled"
                                    wire:target="selectSlot"
                                    @if (! $isSelectable) disabled @endif>
                                    <div class="card-body p-3">
                                        <div class="d-flex justify-content-between align-items-start mb-1">
                                            <div>
                                                <div class="fw-semibold">{{ $slot['sesi_nama'] }}</div>
                                                <small class="text-muted">{{ $slot['jam'] }}</small>
                                            </div>
                                            <span class="badge bg-{{ $tone }}-subtle text-{{ $tone }} rounded-pill">{{ $label }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">sisa {{ $slot['sisa'] }} kuota</small>
                                            @if ($isSelected)
                                                <small class="text-primary fw-semibold"><i class="ri-checkbox-circle-fill me-1"></i>Dipilih</small>
                                            @endif
                                        </div>
                                    </div>
                                </button>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="text-center text-muted py-4 fs-13 border rounded-4 bg-light-subtle">
                                    <i class="ri-calendar-close-line fs-28 d-block mb-2"></i>
                                    Tidak ada sesi lain pada tanggal ini.
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>

                @if ($selectedSlot)
                    <div class="card-footer bg-transparent border-top p-3 p-md-4">
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                            <div class="fs-13">
                                <span class="text-muted">Jadwal baru:</span>
                                <span class="fw-semibold">{{ $selectedSlot['hari'] }}, {{ \App\Services\Gtk\GtkPublicPortalService::formatTanggal($selectedSlot['tanggal'], false) }}</span>
                                &bull; <span class="fw-semibold">{{ $selectedSlot['sesi_nama'] }} ({{ $selectedSlot['jam'] }})</span>
                            </div>
                            <button type="button" class="btn btn-warning btn-pill px-4 py-2"
                                wire:click="confirm" wire:loading.attr="disabled" wire:target="confirm">
                                <span wire:loading.remove wire:target="confirm"><i class="ri-arrow-left-right-line me-1"></i>Konfirmasi Ganti Jadwal</span>
                                <span wire:loading wire:target="confirm"><span class="spinner-border spinner-border-sm me-1"></span>Memproses...</span>
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
