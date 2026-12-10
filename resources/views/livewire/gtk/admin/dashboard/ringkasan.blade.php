<div class="row g-3">
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-0 h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-md flex-shrink-0">
                            <div class="avatar-title bg-light text-primary rounded-circle fs-4">
                                <i class="ri-group-line"></i>
                            </div>
                        </div>
                        <div>
                            <div class="text-muted small mb-1">SISWA SASARAN</div>
                            <div class="fs-5 fw-semibold text-dark">Seluruh Siswa</div>
                        </div>
                    </div>
                    <div class="text-end fs-3 fw-bold text-dark">
                        {{ number_format($summary['total_siswa'], 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-0 h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-md flex-shrink-0">
                            <div class="avatar-title bg-light text-success rounded-circle fs-4">
                                <i class="ri-checkbox-circle-line"></i>
                            </div>
                        </div>
                        <div>
                            <div class="text-muted small mb-1">SUDAH MEMILIH</div>
                            <div class="fs-5 fw-semibold text-dark">Pesanan Aktif</div>
                        </div>
                    </div>
                    <div class="text-end fs-3 fw-bold text-dark">
                        {{ number_format($summary['sudah_memilih'], 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-0 h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-md flex-shrink-0">
                            <div class="avatar-title bg-light text-warning rounded-circle fs-4">
                                <i class="ri-time-line"></i>
                            </div>
                        </div>
                        <div>
                            <div class="text-muted small mb-1">BELUM MEMILIH</div>
                            <div class="fs-5 fw-semibold text-dark">Belum Ada Pesanan</div>
                        </div>
                    </div>
                    <div class="text-end fs-3 fw-bold text-dark">
                        {{ number_format($summary['belum_memilih'], 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-0 h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-md flex-shrink-0">
                            <div class="avatar-title bg-light text-info rounded-circle fs-4">
                                <i class="ri-pie-chart-line"></i>
                            </div>
                        </div>
                        <div>
                            <div class="text-muted small mb-1">KETERISIAN KUOTA</div>
                            <div class="fs-5 fw-semibold text-dark">Kuota Terisi</div>
                        </div>
                    </div>
                    <div class="text-end fs-3 fw-bold text-dark">
                        {{ $summary['persentase'] }}%
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
