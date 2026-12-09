<div wire:ignore.self class="modal fade" id="ModalDetailMonitoring" tabindex="-1"
    aria-labelledby="ModalDetailMonitoringLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle">
                            <i class="ri-eye-line fs-18"></i>
                        </div>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1" id="ModalDetailMonitoringLabel">Detail Kuota Jadwal</h5>
                        <small class="text-muted">Informasi kuota pada kombinasi sesi dan kelas.</small>
                    </div>
                </div>
                <button type="button" class="btn btn-light btn-icon rounded-circle ms-auto"
                    data-bs-dismiss="modal" aria-label="Tutup">
                    <i class="ri-close-line fs-18"></i>
                </button>
            </div>

            <div class="modal-body">
                @if ($sesi && $kelas)
                    @php
                        $periode = $sesi->gtk_periode_jenjang;
                    @endphp

                    <div class="border rounded-4 p-3 mb-3">
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <div class="text-muted small mb-1">Kegiatan</div>
                                <div class="fw-medium text-dark">
                                    <i class="ri-calendar-event-line text-primary me-2"></i>
                                    {{ $periode->gtk_kegiatan->nama_kegiatan ?? '-' }}
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="text-muted small mb-1">Jenjang</div>
                                <div class="fw-medium text-dark">
                                    <i class="ri-building-2-line text-primary me-2"></i>
                                    {{ $periode->ms_jenjang->nama_jenjang ?? '-' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6 col-md-3">
                            <div class="border rounded-4 p-3 h-100 text-center">
                                <div class="text-muted small mb-1">Tanggal</div>
                                <div class="fw-semibold text-dark">
                                    {{ $sesi->tanggal?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="border rounded-4 p-3 h-100 text-center">
                                <div class="text-muted small mb-1">Jam</div>
                                <div class="fw-semibold text-dark">
                                    {{ substr($sesi->jam_mulai, 0, 5) }} - {{ substr($sesi->jam_selesai, 0, 5) }}
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="border rounded-4 p-3 h-100 text-center">
                                <div class="text-muted small mb-1">Kelas</div>
                                <div class="fw-semibold text-dark">{{ $kelas->nama_kelas ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="border rounded-4 p-3 h-100 text-center">
                                <div class="text-muted small mb-1">Keterisian</div>
                                <div class="fw-semibold text-dark">{{ $bookedKuota }}/{{ $totalKuota }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-4">
                            <div class="border rounded-4 p-3 h-100 text-center">
                                <div class="fs-5 fw-bold text-dark">{{ $totalKuota }}</div>
                                <small class="text-muted">Total Kuota</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="border rounded-4 p-3 h-100 text-center">
                                <div class="fs-5 fw-bold text-warning">{{ $bookedKuota }}</div>
                                <small class="text-muted">Terpesan</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="border rounded-4 p-3 h-100 text-center">
                                <div class="fs-5 fw-bold text-success">{{ $availableKuota }}</div>
                                <small class="text-muted">Tersedia</small>
                            </div>
                        </div>
                    </div>

                    <div class="border rounded-4 p-3">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="avatar-sm flex-shrink-0">
                                <div class="avatar-title bg-primary-subtle text-primary rounded-circle">
                                    <i class="ri-grid-line"></i>
                                </div>
                            </div>
                            <div>
                                <div class="fw-semibold text-dark">Daftar Kuota</div>
                                <small class="text-muted">Nomor kuota dan status pemesanannya.</small>
                            </div>
                        </div>

                        @if ($kuotaList->isEmpty())
                            <div class="text-center text-muted py-4">
                                <i class="ri-inbox-line fs-24 d-block mb-2"></i>
                                <span class="fs-13">Belum ada kuota untuk kombinasi sesi dan kelas ini.</span>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-sm table-nowrap align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-uppercase">Kuota</th>
                                            <th class="text-uppercase text-center">Status</th>
                                            <th class="text-uppercase">Informasi Pemesanan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($kuotaList as $kuota)
                                            <tr wire:key="gtk-monitoring-kuota-{{ $kuota->gtk_jadwal_id }}">
                                                <td class="fw-medium">Kuota {{ $kuota->nomor_slot }}</td>
                                                <td class="text-center">
                                                    @if ($kuota->gtk_pemesanan)
                                                        <span class="badge bg-warning-subtle text-warning">
                                                            <i class="ri-user-check-line me-1"></i> Terisi
                                                        </span>
                                                    @else
                                                        <span class="badge bg-success-subtle text-success">
                                                            <i class="ri-checkbox-circle-line me-1"></i> Tersedia
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($kuota->gtk_pemesanan)
                                                        <div class="fw-medium text-dark">
                                                            {{ $siswaNames[$kuota->gtk_pemesanan->ms_siswa_id] ?? ('Siswa #'.$kuota->gtk_pemesanan->ms_siswa_id) }}
                                                        </div>
                                                        @if ($kuota->gtk_pemesanan->dipesan_pada)
                                                            <small class="text-muted">
                                                                Dipesan pada
                                                                {{ $kuota->gtk_pemesanan->dipesan_pada->locale('id')->translatedFormat('d M Y H:i') }}
                                                            </small>
                                                        @else
                                                            <small class="text-muted">Sudah dipesan.</small>
                                                        @endif
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="ri-inbox-line fs-24 d-block mb-2"></i>
                        Data detail tidak ditemukan pada tahun ajar dan jenjang yang dipilih.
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
