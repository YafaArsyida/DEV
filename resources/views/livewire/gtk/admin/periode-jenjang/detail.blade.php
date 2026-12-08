<div wire:ignore.self class="modal fade" id="ModalDetailPeriodeJenjang" tabindex="-1"
    aria-labelledby="ModalDetailPeriodeJenjangLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle">
                            <i class="ri-calendar-2-line fs-18"></i>
                        </div>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1" id="ModalDetailPeriodeJenjangLabel">Detail Periode Jenjang</h5>
                        <small class="text-muted">Informasi periode pelaksanaan jenjang.</small>
                    </div>
                </div>
                <button type="button" class="btn btn-light btn-icon rounded-circle ms-auto"
                    data-bs-dismiss="modal" aria-label="Tutup">
                    <i class="ri-close-line fs-18"></i>
                </button>
            </div>

            <div class="modal-body">
                @if ($periode)
                    @php
                        $statusTone = $periode->status === 'AKTIF' ? 'success' : 'secondary';
                        $durasi = $periode->tanggal_mulai && $periode->tanggal_selesai
                            ? $periode->tanggal_mulai->diffInDays($periode->tanggal_selesai) + 1
                            : 0;
                    @endphp

                    <div class="text-center mb-4">
                        <div class="avatar-lg mx-auto mb-3">
                            <div class="avatar-title bg-primary-subtle text-primary rounded-circle">
                                <i class="ri-building-2-line fs-24"></i>
                            </div>
                        </div>
                        <h5 class="fw-bold mb-2">{{ $periode->ms_jenjang->nama_jenjang ?? '-' }}</h5>
                        <span class="badge bg-{{ $statusTone }}-subtle text-{{ $statusTone }} rounded-pill px-3 py-2">
                            {{ $periode->status }}
                        </span>
                    </div>

                    <div class="border rounded-4 p-3 mb-3">
                        <div class="text-muted small mb-1">Kegiatan</div>
                        <div class="fw-medium text-dark">
                            <i class="ri-calendar-event-line text-primary me-2"></i>
                            {{ $periode->gtk_kegiatan->nama_kegiatan ?? '-' }}
                        </div>
                    </div>

                    <div class="border rounded-4 p-3 mb-3">
                        <div class="text-muted small mb-1">Tahun Ajar</div>
                        <div class="fw-medium text-dark">
                            <i class="ri-calendar-line text-success me-2"></i>
                            {{ $periode->gtk_kegiatan->ms_tahun_ajar?->nama_tahun_ajar ?: '-' }}
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <div class="border rounded-4 p-3 h-100">
                                <div class="text-muted small mb-1">Tanggal Mulai</div>
                                <div class="fw-medium text-dark">
                                    {{ $periode->tanggal_mulai?->locale('id')->translatedFormat('d F Y') ?? '-' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded-4 p-3 h-100">
                                <div class="text-muted small mb-1">Tanggal Selesai</div>
                                <div class="fw-medium text-dark">
                                    {{ $periode->tanggal_selesai?->locale('id')->translatedFormat('d F Y') ?? '-' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-4">
                            <div class="border rounded-4 p-3 h-100 text-center">
                                <div class="avatar-sm mx-auto mb-2">
                                    <div class="avatar-title bg-primary-subtle text-primary rounded-circle">
                                        <i class="ri-calendar-line"></i>
                                    </div>
                                </div>
                                <div class="fw-bold text-dark">{{ $durasi }}</div>
                                <small class="text-muted">Hari</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="border rounded-4 p-3 h-100 text-center">
                                <div class="avatar-sm mx-auto mb-2">
                                    <div class="avatar-title bg-success-subtle text-success rounded-circle">
                                        <i class="ri-time-line"></i>
                                    </div>
                                </div>
                                <div class="fw-bold text-dark">{{ $periode->gtk_sesi_count ?? 0 }}</div>
                                <small class="text-muted">Sesi</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="border rounded-4 p-3 h-100 text-center">
                                <div class="avatar-sm mx-auto mb-2">
                                    <div class="avatar-title bg-info-subtle text-info rounded-circle">
                                        <i class="ri-door-open-line"></i>
                                    </div>
                                </div>
                                <div class="fw-bold text-dark">{{ $jumlahKelas }}</div>
                                <small class="text-muted">Kelas</small>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        Data periode jenjang tidak ditemukan pada tahun ajar terpilih.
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
