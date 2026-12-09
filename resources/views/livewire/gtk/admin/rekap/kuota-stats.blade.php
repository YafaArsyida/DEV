
<div class="card border-0 shadow-sm rounded-4 overflow-hidden mt-3">
    <div class="card-header border-bottom">
        <div class="d-flex align-items-center gap-3">
            <div class="avatar-sm flex-shrink-0">
                <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                    <i class="ri-pie-chart-line"></i>
                </div>
            </div>
            <div>
                <h5 class="fw-bold mb-1">Ringkasan Kuota</h5>
                <small class="text-muted">Ketersediaan kuota pada jadwal di parameter terpilih.</small>
            </div>
        </div>
    </div>

    <div class="card-body p-3 p-lg-4">
        <div class="row g-3">
            <div class="col-lg-4 col-md-6">
                <div class="border rounded-4 p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-md flex-shrink-0">
                            <div class="avatar-title bg-light text-primary rounded-circle fs-4">
                                <i class="ri-stack-line"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="text-muted small mb-1">Total Kuota</div>
                            <div class="fs-4 fw-bold text-dark">
                                {{ number_format($stats['total_kuota'], 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="border rounded-4 p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-md flex-shrink-0">
                            <div class="avatar-title bg-light text-primary rounded-circle fs-4">
                                <i class="ri-checkbox-circle-line"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="text-muted small mb-1">Kuota Terisi</div>
                            <div class="fs-4 fw-bold text-dark">
                                {{ number_format($stats['kuota_terisi'], 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="border rounded-4 p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-md flex-shrink-0">
                            <div class="avatar-title bg-light text-success rounded-circle fs-4">
                                <i class="ri-calendar-check-line"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="text-muted small mb-1">Kuota Tersedia</div>
                            <div class="fs-4 fw-bold text-dark">
                                {{ number_format($stats['kuota_tersedia'], 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
