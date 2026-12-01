<div class="row mt-4">
    <div class="col-xl-7">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                            <i class="mdi mdi-chart-bar"></i>
                        </div>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Distribusi Siswa per Kelas</h6>
                        <small class="text-muted">Sebaran siswa ditempatkan pada kelas di jenjang terpilih.</small>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if ($hasContext && count($distribusi['values'] ?? []))
                    <div wire:ignore id="akademik-chart-distribusi-siswa"></div>
                @else
                    <div class="text-center py-5">
                        <div class="avatar-sm mx-auto mb-3">
                            <div class="avatar-title bg-light text-muted rounded-circle fs-20">
                                <i class="mdi mdi-chart-bar"></i>
                            </div>
                        </div>
                        <p class="text-muted mb-0 fs-13">Belum ada distribusi siswa untuk parameter yang dipilih.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-xl-5">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-success-subtle text-success rounded-circle fs-20">
                            <i class="mdi mdi-account-multiple-outline"></i>
                        </div>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Komposisi Guru</h6>
                        <small class="text-muted">Perbandingan status kepegawaian guru.</small>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if ($hasContext && count($komposisi['values'] ?? []))
                    <div wire:ignore id="akademik-chart-komposisi-guru"></div>
                    <div class="d-flex flex-wrap justify-content-center gap-3 mt-2">
                        @foreach ($komposisi['details'] as $item)
                            <div class="d-flex align-items-center fs-13">
                                <span class="d-inline-block rounded-circle me-2" style="width: 8px; height: 8px; background-color: {{ $item['color'] }};"></span>
                                <span class="text-muted me-1">{{ $item['label'] }}</span>
                                <span class="fw-semibold">{{ number_format($item['value'], 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <div class="avatar-sm mx-auto mb-3">
                            <div class="avatar-title bg-light text-muted rounded-circle fs-20">
                                <i class="mdi mdi-account-multiple-outline"></i>
                            </div>
                        </div>
                        <p class="text-muted mb-0 fs-13">Belum ada komposisi guru untuk parameter yang dipilih.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        if (typeof window.akademikOverviewCharts === 'undefined') {
            window.akademikOverviewCharts = {
                distribusi: null,
                komposisi: null
            };
        }

        if (typeof window.akademikOverviewTotals === 'undefined') {
            window.akademikOverviewTotals = {
                guru: 0
            };
        }

        var charts = window.akademikOverviewCharts;

        function destroyChart(key) {
            if (charts[key]) {
                charts[key].destroy();
                charts[key] = null;
            }
        }

        function renderDistribusi(payload) {
            var element = document.getElementById('akademik-chart-distribusi-siswa');

            if (!element || typeof ApexCharts === 'undefined' || !payload || !payload.labels || payload.labels.length === 0) {
                destroyChart('distribusi');
                return;
            }

            if (charts.distribusi) {
                charts.distribusi.updateOptions({
                    xaxis: { categories: payload.labels },
                    colors: ['#405189', '#299cdb', '#0ab39c', '#f7b84b', '#f06548', '#6f42c1']
                }, false, true);
                charts.distribusi.updateSeries([{
                    name: 'Jumlah Siswa',
                    data: payload.values
                }]);
                return;
            }

            charts.distribusi = new ApexCharts(element, {
                series: [{
                    name: 'Jumlah Siswa',
                    data: payload.values
                }],
                chart: {
                    type: 'bar',
                    height: 260,
                    toolbar: { show: false },
                    fontFamily: 'inherit'
                },
                plotOptions: {
                    bar: {
                        horizontal: true,
                        distributed: true,
                        borderRadius: 6,
                        barHeight: '55%'
                    }
                },
                colors: ['#405189', '#299cdb', '#0ab39c', '#f7b84b', '#f06548', '#6f42c1'],
                dataLabels: {
                    enabled: true,
                    style: { fontSize: '12px', fontWeight: 600, colors: ['#ffffff'] }
                },
                xaxis: {
                    categories: payload.labels,
                    labels: { style: { colors: '#878a99', fontSize: '12px' } }
                },
                yaxis: {
                    labels: { style: { colors: '#495057', fontSize: '12px', fontWeight: 600 } }
                },
                grid: {
                    borderColor: '#eff2f7',
                    strokeDashArray: 4
                },
                legend: { show: false },
                tooltip: {
                    y: {
                        formatter: function (value) {
                            return value + ' siswa';
                        }
                    }
                }
            });

            charts.distribusi.render();
        }

        function renderKomposisi(payload) {
            var element = document.getElementById('akademik-chart-komposisi-guru');

            if (!element || typeof ApexCharts === 'undefined' || !payload || !payload.labels || payload.labels.length === 0) {
                destroyChart('komposisi');
                return;
            }

            window.akademikOverviewTotals.guru = Number(payload.total) || 0;

            if (charts.komposisi) {
                charts.komposisi.updateOptions({
                    labels: payload.labels,
                    colors: payload.colors
                }, false, true);
                charts.komposisi.updateSeries(payload.values);
                return;
            }

            charts.komposisi = new ApexCharts(element, {
                series: payload.values,
                labels: payload.labels,
                chart: {
                    type: 'donut',
                    height: 260,
                    fontFamily: 'inherit'
                },
                colors: payload.colors,
                dataLabels: { enabled: false },
                stroke: { width: 2, colors: ['#ffffff'] },
                legend: { show: false },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '68%',
                            labels: {
                                show: true,
                                name: {
                                    show: true,
                                    fontSize: '13px',
                                    color: '#878a99',
                                    offsetY: -4
                                },
                                value: {
                                    show: true,
                                    fontSize: '24px',
                                    fontWeight: 600,
                                    color: '#212529',
                                    offsetY: 4
                                },
                                total: {
                                    show: true,
                                    label: 'Total Guru',
                                    fontSize: '13px',
                                    color: '#878a99',
                                    formatter: function () {
                                        return window.akademikOverviewTotals.guru || 0;
                                    }
                                }
                            }
                        }
                    }
                },
                tooltip: {
                    y: {
                        formatter: function (value) {
                            return value + ' guru';
                        }
                    }
                }
            });

            charts.komposisi.render();
        }

        function applyChartPayload(payload) {
            if (!payload) {
                return;
            }

            renderDistribusi(payload.distribusi);
            renderKomposisi(payload.komposisi);
        }

        if (!window.akademikOverviewChartsBound) {
            window.akademikOverviewChartsBound = true;
            window.addEventListener('akademik-overview-chart-updated', function (event) {
                var payload = event.detail || {};

                setTimeout(function () {
                    applyChartPayload(payload);
                }, 0);
            });
        }

        applyChartPayload(@json($chartPayload));
    })();
</script>
