<div>
    <div wire:ignore.self class="modal fade" id="ModalCancelPemesanan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header border-bottom">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-danger-subtle text-danger rounded-circle fs-20">
                                <i class="ri-error-warning-line"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Batalkan Pemesanan</h5>
                            <small class="text-muted">Tindakan ini akan mengosongkan slot.</small>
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
                        <p class="mb-2">Batalkan pemesanan berikut?</p>
                        <div class="border rounded-4 p-3">
                            <div class="fw-semibold">{{ $booking->ms_siswa?->nama_siswa ?? 'Siswa #'.$booking->ms_siswa_id }}</div>
                            <small class="text-muted d-block">
                                {{ $booking->ms_siswa?->nisn ?: '-' }}
                                &bull; {{ $booking->gtk_jadwal?->ms_kelas?->nama_kelas ?? '-' }}
                            </small>
                            <div class="fs-13 mt-2">
                                {{ $sesi?->tanggal?->locale('id')->translatedFormat('l, d M Y') ?? '-' }}
                                &bull; {{ $sesi ? 'Sesi '.$sesi->urutan : '-' }}
                                @if ($sesi)
                                    ({{ substr($sesi->jam_mulai, 0, 5) }} - {{ substr($sesi->jam_selesai, 0, 5) }})
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="text-center text-muted py-4">Data pemesanan tidak ditemukan.</div>
                    @endif
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Kembali</button>
                    <button type="button" class="btn btn-danger rounded-pill px-4"
                        wire:click="confirm" wire:loading.attr="disabled" wire:target="confirm"
                        {{ ! $booking ? 'disabled' : '' }}>
                        <span wire:loading.remove wire:target="confirm"><i class="ri-delete-bin-5-line me-1"></i> Ya, Batalkan</span>
                        <span wire:loading wire:target="confirm"><span class="spinner-border spinner-border-sm me-1"></span> Membatalkan...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
