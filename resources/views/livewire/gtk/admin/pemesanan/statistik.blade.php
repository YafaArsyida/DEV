<div class="row g-3">
    <div class="col-xl-3 col-md-6">
        <div class="card border rounded-4 mb-0 h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-md flex-shrink-0">
                            <div class="avatar-title bg-light text-primary rounded-circle fs-4">
                                <i class="ri-file-list-3-line"></i>
                            </div>
                        </div>
                        <div>
                            <div class="text-muted small mb-1">TOTAL PESANAN</div>
                            <div class="fs-5 fw-semibold text-dark">Seluruh Pesanan</div>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="fs-3 fw-bold text-dark">
                            {{ number_format($summary['total'], 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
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
                            <div class="text-muted small mb-1">AKTIF</div>
                            <div class="fs-5 fw-semibold text-dark">Pesanan Aktif</div>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="fs-3 fw-bold text-dark">
                            {{ number_format($summary['aktif'], 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border rounded-4 mb-0 h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-md flex-shrink-0">
                            <div class="avatar-title bg-light text-warning rounded-circle fs-4">
                                <i class="ri-arrow-left-right-line"></i>
                            </div>
                        </div>
                        <div>
                            <div class="text-muted small mb-1">DIPINDAHKAN</div>
                            <div class="fs-5 fw-semibold text-dark">Jadwal Dipindahkan</div>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="fs-3 fw-bold text-dark">
                            {{ number_format($summary['dipindahkan'], 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border rounded-4 mb-0 h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-md flex-shrink-0">
                            <div class="avatar-title bg-light text-danger rounded-circle fs-4">
                                <i class="ri-close-circle-line"></i>
                            </div>
                        </div>
                        <div>
                            <div class="text-muted small mb-1">DIBATALKAN</div>
                            <div class="fs-5 fw-semibold text-dark">Pesanan Dibatalkan</div>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="fs-3 fw-bold text-dark">
                            {{ number_format($summary['dibatalkan'], 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
