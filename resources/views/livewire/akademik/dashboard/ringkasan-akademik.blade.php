<div class="row">
    @forelse ($ringkasan as $item)
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 p-lg-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-{{ $item['tone'] }}-subtle text-{{ $item['tone'] }} rounded-circle fs-20">
                                <i class="mdi {{ $item['icon'] }}"></i>
                            </div>
                        </div>
                        <p class="text-muted mb-0 fs-13">{{ $item['label'] }}</p>
                    </div>

                    <h3 class="fw-semibold mb-0">{{ $item['value'] }}</h3>

                    @isset($item['persen'])
                        <div class="progress mt-3" style="height: 6px;">
                            <div class="progress-bar bg-{{ $item['tone'] }}" role="progressbar"
                                style="width: {{ $item['persen'] }}%"
                                aria-valuenow="{{ $item['persen'] }}"
                                aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <p class="text-muted fs-12 mb-0 mt-2">{{ $item['persen'] }}% mata pelajaran memiliki penugasan.</p>
                    @endisset
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body py-5 text-center">
                    <div class="avatar-sm mx-auto mb-3">
                        <div class="avatar-title bg-light text-muted rounded-circle fs-20">
                            <i class="mdi mdi-clipboard-check-outline"></i>
                        </div>
                    </div>
                    <p class="text-muted mb-0 fs-13">Ringkasan akademik akan muncul setelah parameter jenjang dan tahun ajar dipilih.</p>
                </div>
            </div>
        </div>
    @endforelse
</div>
