<div wire:ignore.self class="modal fade" id="ModalDetailKegiatan" tabindex="-1"
    aria-labelledby="ModalDetailKegiatanLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle">
                            <i class="ri-calendar-event-line fs-18"></i>
                        </div>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1" id="ModalDetailKegiatanLabel">Detail Kegiatan</h5>
                        <small class="text-muted">Informasi kegiatan Gelar Tutur Karya.</small>
                    </div>
                </div>
                <button type="button" class="btn btn-light btn-icon rounded-circle ms-auto"
                    data-bs-dismiss="modal" aria-label="Tutup">
                    <i class="ri-close-line fs-18"></i>
                </button>
            </div>

            <div class="modal-body">
                @if ($kegiatan)
                    @php
                        $statusTone = match ($kegiatan->status) {
                            'AKTIF' => 'success',
                            'SELESAI' => 'dark',
                            'NONAKTIF' => 'danger',
                            default => 'secondary',
                        };
                    @endphp

                    <div class="text-center mb-4">
                        <div class="avatar-lg mx-auto mb-3">
                            <div class="avatar-title bg-primary-subtle text-primary rounded-circle">
                                <i class="ri-calendar-event-line fs-24"></i>
                            </div>
                        </div>
                        <h5 class="fw-bold mb-2">{{ $kegiatan->nama_kegiatan }}</h5>
                        <span class="badge bg-{{ $statusTone }}-subtle text-{{ $statusTone }} rounded-pill px-3 py-2">
                            {{ $kegiatan->status }}
                        </span>
                    </div>

                    <div class="border rounded-4 p-3 mb-3">
                        <div class="text-muted small mb-1">Tahun Ajar</div>
                        <div class="fw-medium text-dark">
                            <i class="ri-calendar-line text-success me-2"></i>
                            {{ $kegiatan->ms_tahun_ajar?->nama_tahun_ajar ?: '-' }}
                        </div>
                    </div>

                    <div class="border rounded-4 p-3 mb-3">
                        <div class="text-muted small mb-1">Dibuka Pada</div>
                        <div class="fw-medium text-dark">
                            <i class="ri-time-line text-primary me-2"></i>
                            {{ optional($kegiatan->dibuka_pada)->format('d M Y H:i') ?? 'Belum ditentukan' }}
                        </div>
                    </div>

                    <div class="border rounded-4 p-3 mb-3">
                        <div class="text-muted small mb-1">Ditutup Pada</div>
                        <div class="fw-medium text-dark">
                            <i class="ri-time-line text-danger me-2"></i>
                            {{ optional($kegiatan->ditutup_pada)->format('d M Y H:i') ?? 'Belum ditentukan' }}
                        </div>
                    </div>

                    <div class="border rounded-4 p-3">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div class="avatar-sm flex-shrink-0">
                                <div class="avatar-title bg-primary-subtle text-primary rounded-circle">
                                    <i class="ri-file-text-line"></i>
                                </div>
                            </div>
                            <div>
                                <div class="fw-semibold text-dark">Deskripsi Kegiatan</div>
                                <small class="text-muted">Keterangan tambahan mengenai kegiatan.</small>
                            </div>
                        </div>
                        <div class="text-muted small text-break">
                            {{ $kegiatan->deskripsi ?: 'Tidak ada deskripsi kegiatan.' }}
                        </div>
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        Data kegiatan tidak ditemukan pada tahun ajar terpilih.
                    </div>
                @endif
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                    <i class="ri-close-line me-1"></i> Tutup
                </button>
            </div>
        </div>
    </div>
</div>
