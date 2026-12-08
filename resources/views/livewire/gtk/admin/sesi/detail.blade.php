<div wire:ignore.self class="modal fade" id="ModalDetailSesi" tabindex="-1"
    aria-labelledby="ModalDetailSesiLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle">
                            <i class="ri-time-line fs-18"></i>
                        </div>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1" id="ModalDetailSesiLabel">Detail Sesi</h5>
                        <small class="text-muted">Informasi sesi Gelar Tutur Karya.</small>
                    </div>
                </div>
                <button type="button" class="btn btn-light btn-icon rounded-circle ms-auto"
                    data-bs-dismiss="modal" aria-label="Tutup">
                    <i class="ri-close-line fs-18"></i>
                </button>
            </div>

            <div class="modal-body">
                @if ($sesi)
                    @php
                        $periode = $sesi->gtk_periode_jenjang;
                        $statusTone = $sesi->status === 'AKTIF' ? 'success' : 'secondary';
                        $durasi = \Carbon\Carbon::parse($sesi->jam_mulai)
                            ->diffInMinutes(\Carbon\Carbon::parse($sesi->jam_selesai));
                        $jadwals = $sesi->gtk_jadwal->sortBy('nomor_slot');
                    @endphp

                    <div class="text-center mb-4">
                        <div class="avatar-lg mx-auto mb-3">
                            <div class="avatar-title bg-primary-subtle text-primary rounded-circle">
                                <i class="ri-time-line fs-24"></i>
                            </div>
                        </div>
                        <h5 class="fw-bold mb-2">
                            {{ $sesi->tanggal?->locale('id')->translatedFormat('d F Y') ?? 'Tanggal belum ditentukan' }}
                        </h5>
                        <span class="badge bg-{{ $statusTone }}-subtle text-{{ $statusTone }} rounded-pill px-3 py-2">
                            {{ $sesi->status }}
                        </span>
                    </div>

                    <div class="border rounded-4 p-3 mb-3">
                        <div class="text-muted small mb-1">Kegiatan</div>
                        <div class="fw-medium text-dark">
                            <i class="ri-calendar-event-line text-primary me-2"></i>
                            {{ $periode->gtk_kegiatan->nama_kegiatan ?? '-' }}
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <div class="border rounded-4 p-3 h-100">
                                <div class="text-muted small mb-1">Jenjang</div>
                                <div class="fw-medium text-dark">
                                    {{ $periode->ms_jenjang->nama_jenjang ?? '-' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded-4 p-3 h-100">
                                <div class="text-muted small mb-1">Tahun Ajar</div>
                                <div class="fw-medium text-dark">
                                    {{ $periode->gtk_kegiatan->ms_tahun_ajar?->nama_tahun_ajar ?: '-' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <div class="border rounded-4 p-3 h-100">
                                <div class="text-muted small mb-1">Jam Mulai</div>
                                <div class="fw-medium text-dark">
                                    <i class="ri-time-line text-primary me-2"></i>
                                    {{ substr($sesi->jam_mulai, 0, 5) }}
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded-4 p-3 h-100">
                                <div class="text-muted small mb-1">Jam Selesai</div>
                                <div class="fw-medium text-dark">
                                    <i class="ri-time-line text-danger me-2"></i>
                                    {{ substr($sesi->jam_selesai, 0, 5) }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-4">
                            <div class="border rounded-4 p-3 h-100 text-center">
                                <div class="fw-bold text-dark">{{ $sesi->urutan }}</div>
                                <small class="text-muted">Urutan</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="border rounded-4 p-3 h-100 text-center">
                                <div class="fw-bold text-dark">{{ $durasi }}</div>
                                <small class="text-muted">Menit</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="border rounded-4 p-3 h-100 text-center">
                                <div class="fw-bold text-dark">{{ $jadwals->count() }}</div>
                                <small class="text-muted">Slot</small>
                            </div>
                        </div>
                    </div>

                    <div class="border rounded-4 p-3">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div class="avatar-sm flex-shrink-0">
                                <div class="avatar-title bg-primary-subtle text-primary rounded-circle">
                                    <i class="ri-grid-line"></i>
                                </div>
                            </div>
                            <div>
                                <div class="fw-semibold text-dark">Slot Terjadwal</div>
                                <small class="text-muted">Kelas yang sudah dipetakan ke sesi ini.</small>
                            </div>
                        </div>

                        @if ($jadwals->isEmpty())
                            <div class="text-muted small">Belum ada slot kelas yang dijadwalkan pada sesi ini.</div>
                        @else
                            <div class="d-flex flex-column gap-2">
                                @foreach ($jadwals as $jadwal)
                                    <div class="d-flex justify-content-between align-items-center border rounded-3 px-3 py-2">
                                        <span class="fw-medium text-dark">
                                            {{ $jadwal->ms_kelas->nama_kelas ?? 'Kelas tidak ditemukan' }}
                                        </span>
                                        <span class="badge bg-light text-body border">
                                            Slot {{ $jadwal->nomor_slot }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        Data sesi tidak ditemukan pada tahun ajar, jenjang, dan kegiatan yang dipilih.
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
