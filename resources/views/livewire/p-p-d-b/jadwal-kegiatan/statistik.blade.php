<div class="row g-3">

    {{-- TOTAL KEGIATAN --}}
    <div class="col-xl-4 col-md-6">
        <div class="card border rounded-4 mb-0 h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between gap-3">

                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-md flex-shrink-0">
                            <div class="avatar-title bg-light text-primary rounded-circle fs-4">
                                <i class="ri-calendar-2-line"></i>
                            </div>
                        </div>

                        <div>
                            <div class="text-muted small mb-1">
                                TOTAL KEGIATAN
                            </div>
                            <div class="fs-5 fw-semibold text-dark">
                                Seluruh Kegiatan
                            </div>
                        </div>
                    </div>

                    <div class="text-end">
                        <div class="fs-3 fw-bold text-dark">
                            {{ number_format($totalKegiatan, 0, ',', '.') }}
                        </div>
                        <div class="text-muted small">
                            Jadwal
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- KEGIATAN AKTIF --}}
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
                            <div class="text-muted small mb-1">
                                KEGIATAN AKTIF
                            </div>
                            <div class="fs-5 fw-semibold text-dark">
                                Tampil di Timeline
                            </div>
                        </div>
                    </div>

                    <div class="text-end">
                        <div class="fs-3 fw-bold text-dark">
                            {{ number_format($totalAktif, 0, ',', '.') }}
                        </div>
                        <div class="text-muted small">
                            Jadwal
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- KEGIATAN NONAKTIF --}}
    <div class="col-xl-4 col-md-6">
        <div class="card border rounded-4 mb-0 h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between gap-3">

                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-md flex-shrink-0">
                            <div class="avatar-title bg-light text-secondary rounded-circle fs-4">
                                <i class="ri-close-circle-line"></i>
                            </div>
                        </div>

                        <div>
                            <div class="text-muted small mb-1">
                                KEGIATAN NONAKTIF
                            </div>
                            <div class="fs-5 fw-semibold text-dark">
                                Tidak Ditampilkan
                            </div>
                        </div>
                    </div>

                    <div class="text-end">
                        <div class="fs-3 fw-bold text-dark">
                            {{ number_format($totalNonaktif, 0, ',', '.') }}
                        </div>
                        <div class="text-muted small">
                            Jadwal
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>
