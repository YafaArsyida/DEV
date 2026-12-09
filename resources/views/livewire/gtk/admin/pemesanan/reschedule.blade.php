<div>
    <div wire:ignore.self class="modal fade" id="ModalReschedule" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header border-bottom">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-warning-subtle text-warning rounded-circle fs-20">
                                <i class="ri-arrow-left-right-line"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Bantu Perubahan Jadwal</h5>
                            <small class="text-muted">{{ $booking?->ms_siswa?->nama_siswa ?? '-' }}</small>
                        </div>
                    </div>
                    <button type="button" class="btn btn-light btn-icon rounded-circle ms-auto" data-bs-dismiss="modal">
                        <i class="ri-close-line fs-18"></i>
                    </button>
                </div>

                <div class="modal-body">
                    @if ($booking)
                        @php
                            $sesi = $booking->gtk_jadwal?->gtk_sesi;
                        @endphp
                        <div class="alert alert-light border rounded-4 fs-13 mb-3">
                            <div class="fw-semibold mb-1">Jadwal saat ini</div>
                            {{ $sesi?->tanggal?->locale('id')->translatedFormat('l, d M Y') ?? '-' }}
                            &bull; {{ $sesi ? 'Sesi '.$sesi->urutan : '-' }}
                            @if ($sesi)
                                ({{ substr($sesi->jam_mulai, 0, 5) }} - {{ substr($sesi->jam_selesai, 0, 5) }})
                            @endif
                            &bull; {{ $booking->gtk_jadwal?->ms_kelas?->nama_kelas ?? '-' }}
                        </div>

                        <label class="form-label">Kuota tujuan</label>
                        @if (count($options) > 0)
                            <select class="form-select" wire:model="newSlotId">
                                <option value="">-- Pilih kuota kosong --</option>
                                @foreach ($options as $option)
                                    <option value="{{ $option['id'] }}">
                                        {{ $option['hari'] }}, {{ $option['tanggal_label'] }}
                                        &bull; {{ $option['sesi_nama'] }} ({{ $option['jam'] }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted d-block mt-2">
                                Kuota tujuan hanya tersedia untuk kelas dan kegiatan yang sama.
                            </small>
                        @else
                            <div class="alert alert-warning border-0 rounded-4 mb-0 fs-13">
                                Tidak ada kuota kosong lain pada kelas ini.
                            </div>
                        @endif
                    @else
                        <div class="text-center text-muted py-4">Data pemesanan tidak ditemukan.</div>
                    @endif
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary rounded-pill px-4"
                        wire:click="confirm" wire:loading.attr="disabled" wire:target="confirm"
                        {{ ! $booking || count($options) === 0 ? 'disabled' : '' }}>
                        <span wire:loading.remove wire:target="confirm"><i class="ri-save-3-line me-1"></i> Proses Perpindahan</span>
                        <span wire:loading wire:target="confirm"><span class="spinner-border spinner-border-sm me-1"></span> Memproses...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
