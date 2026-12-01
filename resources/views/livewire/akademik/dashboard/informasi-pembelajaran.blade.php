@if (! empty($informasi))
    <div class="row g-3 g-lg-4">
        @foreach (['penugasan_guru', 'wali_kelas'] as $key)
            @php($info = $informasi[$key])
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-3 p-lg-4">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-sm flex-shrink-0">
                                    <div class="avatar-title bg-{{ $info['tone'] }}-subtle text-{{ $info['tone'] }} rounded-circle fs-20">
                                        <i class="mdi {{ $info['icon'] }}"></i>
                                    </div>
                                </div>
                                <h6 class="fw-bold mb-0">{{ $info['judul'] }}</h6>
                            </div>
                            <span class="badge bg-light text-body border fs-12">{{ number_format($info['total'], 0, ',', '.') }} total</span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted fs-13">{{ $info['utama_label'] }}</span>
                            <span class="fw-semibold fs-13">
                                {{ number_format($info['utama_value'], 0, ',', '.') }}
                                <span class="text-muted fw-normal">/ {{ number_format($info['total'], 0, ',', '.') }}</span>
                            </span>
                        </div>

                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-{{ $info['bar'] }}" role="progressbar"
                                style="width: {{ $info['persen'] }}%"
                                aria-valuenow="{{ $info['persen'] }}"
                                aria-valuemin="0" aria-valuemax="100"></div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-3 fs-13">
                            @foreach ($info['rincian'] as $rincian)
                                <span class="text-{{ $rincian['tone'] }}">
                                    <i class="mdi mdi-circle fs-10 align-middle me-1"></i>{{ $rincian['label'] }}:
                                    <span class="fw-semibold">{{ number_format($rincian['value'], 0, ',', '.') }}</span>
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        @php($ekstrakurikuler = $informasi['ekstrakurikuler'])
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 p-lg-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar-sm flex-shrink-0">
                                <div class="avatar-title bg-{{ $ekstrakurikuler['tone'] }}-subtle text-{{ $ekstrakurikuler['tone'] }} rounded-circle fs-20">
                                    <i class="mdi {{ $ekstrakurikuler['icon'] }}"></i>
                                </div>
                            </div>
                            <h6 class="fw-bold mb-0">{{ $ekstrakurikuler['judul'] }}</h6>
                        </div>
                        <span class="badge bg-light text-body border fs-12">{{ number_format($ekstrakurikuler['total_kegiatan'], 0, ',', '.') }} kegiatan</span>
                    </div>

                    <div class="row g-2 text-center">
                        <div class="col-6">
                            <div class="border rounded-3 py-3 bg-light-subtle">
                                <h4 class="fw-semibold mb-1">{{ number_format($ekstrakurikuler['total_kegiatan'], 0, ',', '.') }}</h4>
                                <p class="text-muted mb-0 fs-12">Total kegiatan</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded-3 py-3 bg-light-subtle">
                                <h4 class="fw-semibold mb-1">{{ number_format($ekstrakurikuler['peserta_aktif'], 0, ',', '.') }}</h4>
                                <p class="text-muted mb-0 fs-12">Peserta aktif</p>
                            </div>
                        </div>
                    </div>

                    <p class="text-muted fs-12 mb-0 mt-3">
                        <i class="mdi mdi-information-outline me-1"></i>
                        Kegiatan ekstrakurikuler berjalan pada semester berjalan.
                    </p>
                </div>
            </div>
        </div>
    </div>
@else
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body py-5 text-center">
            <div class="avatar-sm mx-auto mb-3">
                <div class="avatar-title bg-light text-muted rounded-circle fs-20">
                    <i class="mdi mdi-book-account-outline"></i>
                </div>
            </div>
            <p class="text-muted mb-0 fs-13">Informasi pembelajaran akan muncul setelah parameter jenjang dan tahun ajar dipilih.</p>
        </div>
    </div>
@endif
