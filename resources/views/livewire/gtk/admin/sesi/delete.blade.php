<div wire:ignore.self class="modal fade" id="ModalDeleteSesi" tabindex="-1"
    aria-labelledby="deleteSesiLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn btn-light btn-icon rounded-circle ms-auto"
                    data-bs-dismiss="modal" aria-label="Tutup">
                    <i class="ri-close-line fs-18"></i>
                </button>
            </div>

            <div class="modal-body px-4 pb-5 pt-2 text-center">
                <div class="mb-4">
                    <div class="avatar-xl mx-auto">
                        <div class="avatar-title bg-danger-subtle text-danger rounded-circle">
                            <i class="ri-delete-bin-6-line fs-32"></i>
                        </div>
                    </div>
                </div>

                <div class="mb-2">
                    <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill mb-3">
                        Konfirmasi Penghapusan
                    </span>
                    <h3 class="fw-bold mb-2" id="deleteSesiLabel">Hapus Sesi</h3>
                    <p class="text-muted mb-0 lh-lg px-lg-4">
                        Sesi pelaksanaan akan dihapus dari periode jenjang terpilih.
                    </p>
                </div>

                @if ($tanggalLabel)
                    <div class="alert alert-light border rounded-4 text-start mt-4 mb-0">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="ri-calendar-2-line text-primary"></i>
                            <span class="fw-semibold">{{ $tanggalLabel }}</span>
                        </div>
                        <div class="text-muted fs-13 mb-1">{{ $jamLabel }}</div>
                        @if ($jenjangNama || $kegiatanNama)
                            <div class="text-muted fs-13">
                                {{ $jenjangNama ?? '-' }}
                                @if ($kegiatanNama)
                                    &middot; {{ $kegiatanNama }}
                                @endif
                            </div>
                        @endif
                    </div>
                @endif

                <div class="alert alert-light border rounded-4 text-start mt-3 mb-0">
                    <div class="d-flex align-items-start gap-3">
                        <div class="flex-shrink-0">
                            <i class="ri-error-warning-line text-warning fs-20"></i>
                        </div>
                        <div>
                            <h6 class="fw-semibold mb-1">Perhatian</h6>
                            <p class="text-muted mb-0 fs-13">
                                @if ($jadwalCount > 0)
                                    Sesi ini sudah memiliki {{ $jadwalCount }} jadwal sehingga tidak dapat dihapus.
                                @else
                                    Sesi yang sudah memiliki jadwal tidak dapat dihapus.
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer border-0 pt-0 px-4 pb-4 justify-content-center">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                    <i class="ri-close-line me-1"></i> Batal
                </button>
                <button type="button" class="btn btn-danger rounded-pill px-4"
                    wire:click="deleteSesi"
                    wire:loading.attr="disabled" wire:target="deleteSesi"
                    @if ($jadwalCount > 0) disabled @endif>
                    <i class="ri-delete-bin-6-line me-1"></i> Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>
