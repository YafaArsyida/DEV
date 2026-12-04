<div>
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-3">
        <div>
            <h5 class="fw-bold mb-1">Ganti Jadwal</h5>
            <small class="text-muted">Pilih sesi pengganti, jadwal lama tetap berlaku sampai perubahan berhasil.</small>
        </div>
        <a href="{{ route('gtk.portal.jadwal') }}" class="btn btn-sm btn-light rounded-pill px-3">
            <i class="ri-arrow-left-line me-1"></i> Kembali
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
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header border-bottom"><h6 class="fw-bold mb-0">Jadwal Saat Ini</h6></div>
                <div class="card-body">
                    @if ($currentSlot)
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="avatar-sm">
                                <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-18">
                                    <i class="ri-calendar-check-line"></i>
                                </div>
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $currentSlot['hari'] }}, {{ \App\Services\Gtk\GtkDemoStore::formatTanggal($currentSlot['tanggal'], false) }}</div>
                                <small class="text-muted">{{ $currentSlot['sesi_nama'] }} &bull; {{ $currentSlot['jam'] }}</small>
                            </div>
                        </div>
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

                    <div class="alert alert-info border-0 rounded-4 fs-13 mt-3 mb-0">
                        <i class="ri-information-line me-1"></i>
                        Sesi yang sedang Anda gunakan tidak ditampilkan pada pilihan pengganti.
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header border-bottom bg-transparent">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0">Pilih Jadwal Pengganti</h6>
                        <span class="spinner-border spinner-border-sm text-primary" wire:loading wire:target="selectedDate,selectSlot,confirm"></span>
                    </div>
                </div>

                <div class="card-body">
                    <label class="form-label fw-semibold">Tanggal</label>
                    <div class="d-flex gap-2 overflow-auto pb-2 mb-2">
                        @foreach ($dates as $date)
                            <button type="button"
                                class="btn text-start flex-shrink-0 rounded-4 px-3 py-2 {{ $selectedDate === $date ? 'btn-primary' : 'btn-light' }}"
                                wire:click="$set('selectedDate', '{{ $date }}')"
                                @if (! $changeOpen) disabled @endif>
                                <span class="d-block fs-12 text-uppercase opacity-75">{{ \App\Services\Gtk\GtkDemoStore::hari($date) }}</span>
                                <span class="d-block fw-semibold">{{ \App\Services\Gtk\GtkDemoStore::formatTanggal($date, false) }}</span>
                            </button>
                        @endforeach
                    </div>

                    <label class="form-label fw-semibold mt-2">Sesi Tersedia</label>
                    <div class="row g-2">
                        @forelse ($slots as $slot)
                            @php
                                $status = $slot['status_key'];
                                $isSelectable = $status === 'tersedia' && $changeOpen;
                                $isSelected = $selectedSlotId === $slot['id'];
                                $label = $status === 'terisi' ? 'Penuh' : $slot['status_label'];
                                $tone = $status === 'tersedia' ? 'success' : ($status === 'terisi' ? 'secondary' : 'danger');
                            @endphp
                            <div class="col-12 col-sm-6" wire:key="ganti-{{ $slot['id'] }}">
                                <button type="button"
                                    class="card border rounded-4 shadow-none w-100 text-start mb-0 gtk-session-card {{ $isSelectable ? 'is-selectable' : '' }} {{ $isSelected ? 'is-selected' : '' }} {{ $status !== 'tersedia' ? 'opacity-75' : '' }}"
                                    wire:click="selectSlot('{{ $slot['id'] }}')"
                                    @if (! $isSelectable) disabled @endif>
                                    <div class="card-body p-3">
                                        <div class="d-flex justify-content-between align-items-start mb-1">
                                            <div>
                                                <div class="fw-semibold">{{ $slot['sesi_nama'] }}</div>
                                                <small class="text-muted">{{ $slot['jam'] }}</small>
                                            </div>
                                            <span class="badge bg-{{ $tone }}-subtle text-{{ $tone }}">{{ $label }}</span>
                                        </div>
                                        @if ($isSelected)
                                            <small class="text-primary fw-semibold"><i class="ri-checkbox-circle-fill me-1"></i>Dipilih sebagai pengganti</small>
                                        @endif
                                    </div>
                                </button>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="text-center text-muted py-4 fs-13">Tidak ada sesi lain pada tanggal ini.</div>
                            </div>
                        @endforelse
                    </div>
                </div>

                @if ($selectedSlot)
                    <div class="card-footer border-top bg-transparent">
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                            <div class="fs-13">
                                <span class="text-muted">Jadwal baru:</span>
                                <span class="fw-semibold">{{ $selectedSlot['hari'] }}, {{ \App\Services\Gtk\GtkDemoStore::formatTanggal($selectedSlot['tanggal'], false) }}</span>
                                &bull; <span class="fw-semibold">{{ $selectedSlot['sesi_nama'] }} ({{ $selectedSlot['jam'] }})</span>
                            </div>
                            <button type="button" class="btn btn-warning rounded-pill px-4"
                                wire:click="confirm" wire:loading.attr="disabled" wire:target="confirm">
                                <span wire:loading.remove wire:target="confirm"><i class="ri-arrow-left-right-line me-1"></i> Konfirmasi Ganti Jadwal</span>
                                <span wire:loading wire:target="confirm"><span class="spinner-border spinner-border-sm me-1"></span> Memproses...</span>
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
