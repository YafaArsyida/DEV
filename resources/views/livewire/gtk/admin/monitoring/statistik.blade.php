<div>
    @if (! $selectedJenjang || ! $selectedTahunAjar)
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <div class="card-body text-center text-muted py-5">
                <i class="ri-filter-3-line fs-32 d-block mb-2"></i>
                <h6 class="mb-1">Parameter belum lengkap</h6>
                <p class="mb-0">Pilih jenjang dan tahun ajar untuk melihat statistik monitoring.</p>
            </div>
        </div>
    @else
        <div class="row g-3">
            <div class="col-xl-4 col-md-6">
                <div class="card border rounded-4 mb-0 h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-md flex-shrink-0">
                                    <div class="avatar-title bg-light text-primary rounded-circle fs-4">
                                        <i class="ri-time-line"></i>
                                    </div>
                                </div>
                                <div>
                                    <div class="text-muted small mb-1">JUMLAH SESI</div>
                                    <div class="fs-5 fw-semibold text-dark">Sesi Terjadwal</div>
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="fs-3 fw-bold text-dark">
                                    {{ number_format($summary['sessions'], 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="card border rounded-4 mb-0 h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-md flex-shrink-0">
                                    <div class="avatar-title bg-light text-info rounded-circle fs-4">
                                        <i class="ri-group-line"></i>
                                    </div>
                                </div>
                                <div>
                                    <div class="text-muted small mb-1">JUMLAH KELAS</div>
                                    <div class="fs-5 fw-semibold text-dark">Kelas Aktif</div>
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="fs-3 fw-bold text-dark">
                                    {{ number_format($summary['classes'], 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="card border rounded-4 mb-0 h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-md flex-shrink-0">
                                    <div class="avatar-title bg-light text-dark rounded-circle fs-4">
                                        <i class="ri-grid-line"></i>
                                    </div>
                                </div>
                                <div>
                                    <div class="text-muted small mb-1">TOTAL KUOTA</div>
                                    <div class="fs-5 fw-semibold text-dark">Kapasitas Keseluruhan</div>
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="fs-3 fw-bold text-dark">
                                    {{ number_format($summary['total_kuota'], 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="card border rounded-4 mb-0 h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-md flex-shrink-0">
                                    <div class="avatar-title bg-light text-success rounded-circle fs-4">
                                        <i class="ri-checkbox-circle-line"></i>
                                    </div>
                                </div>
                                <div>
                                    <div class="text-muted small mb-1">KUOTA TERSEDIA</div>
                                    <div class="fs-5 fw-semibold text-dark">Belum Dipesan</div>
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="fs-3 fw-bold text-dark">
                                    {{ number_format($summary['available_kuota'], 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="card border rounded-4 mb-0 h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-md flex-shrink-0">
                                    <div class="avatar-title bg-light text-warning rounded-circle fs-4">
                                        <i class="ri-check-line"></i>
                                    </div>
                                </div>
                                <div>
                                    <div class="text-muted small mb-1">KUOTA DIPESAN</div>
                                    <div class="fs-5 fw-semibold text-dark">Sudah Terisi</div>
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="fs-3 fw-bold text-dark">
                                    {{ number_format($summary['booked_kuota'], 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="card border rounded-4 mb-0 h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-md flex-shrink-0">
                                    <div class="avatar-title bg-light text-danger rounded-circle fs-4">
                                        <i class="ri-error-warning-line"></i>
                                    </div>
                                </div>
                                <div>
                                    <div class="text-muted small mb-1">KELAS TANPA JADWAL</div>
                                    <div class="fs-5 fw-semibold text-dark">Perlu Dibuatkan Jadwal</div>
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="fs-3 fw-bold text-dark">
                                    {{ number_format($summary['classes_without_jadwal'], 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
