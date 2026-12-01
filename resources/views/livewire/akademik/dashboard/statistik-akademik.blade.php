<div class="row">
    @forelse ($statistik as $item)
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 p-lg-4">
                    <div class="d-flex align-items-start justify-content-between gap-3">
                        <div>
                            <p class="text-muted text-uppercase fw-medium fs-12 mb-2">{{ $item['label'] }}</p>
                            <h2 class="fw-semibold mb-1">{{ number_format($item['value'], 0, ',', '.') }}</h2>
                            <p class="text-muted mb-0 fs-13">{{ $item['deskripsi'] }}</p>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-{{ $item['tone'] }}-subtle text-{{ $item['tone'] }} rounded-3 fs-20">
                                <i class="mdi {{ $item['icon'] }}"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body py-5 text-center">
                    <div class="avatar-sm mx-auto mb-3">
                        <div class="avatar-title bg-light text-muted rounded-circle fs-20">
                            <i class="mdi mdi-filter-outline"></i>
                        </div>
                    </div>
                    <p class="text-muted mb-0 fs-13">Statistik akademik akan muncul setelah parameter jenjang dan tahun ajar dipilih.</p>
                </div>
            </div>
        </div>
    @endforelse
</div>
