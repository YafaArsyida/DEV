@php
    $labels = array_map(fn ($row) => $row['hari'].' '.$row['label'], $rows);
    $totals = array_column($rows, 'total_kuota');
    $filled = array_column($rows, 'kuota_terisi');
@endphp

<div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
    <div class="card-header border-bottom">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="avatar-sm flex-shrink-0">
                    <div class="avatar-title bg-info-subtle text-info rounded-circle fs-20">
                        <i class="ri-line-chart-line"></i>
                    </div>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">Keterisian per Tanggal</h5>
                    <small class="text-muted">Perbandingan kuota terisi dan total kuota per hari.</small>
                </div>
            </div>

            <span class="badge bg-primary-subtle text-primary">{{ count($rows) }} hari</span>
        </div>
    </div>

    <div class="card-body">
        @if (empty($rows))
            <div class="text-center text-muted py-5">
                <i class="ri-calendar-event-line fs-32 d-block mb-2 text-primary"></i>
                <div class="fw-semibold text-dark">Belum ada data kuota</div>
                <small>Tidak ada kuota pada jenjang dan tahun ajar yang dipilih.</small>
            </div>
        @else
            <div style="height: 280px;">
                <canvas id="gtkDashboardPerTanggal"
                    data-labels="{{ json_encode($labels) }}"
                    data-totals="{{ json_encode($totals) }}"
                    data-filled="{{ json_encode($filled) }}"
                    aria-label="Grafik keterisian per tanggal"
                    role="img"></canvas>
            </div>
        @endif
    </div>
</div>

@push('gtk-scripts')
    <script src="{{ asset('assets/libs/chart.js/chart.umd.js') }}"></script>
    <script>
        window.gtkDrawDashboardPerTanggal = function () {
            const canvas = document.getElementById('gtkDashboardPerTanggal');

            if (!canvas || typeof Chart === 'undefined') {
                return;
            }

            const labels = JSON.parse(canvas.dataset.labels || '[]');
            const totals = JSON.parse(canvas.dataset.totals || '[]');
            const filled = JSON.parse(canvas.dataset.filled || '[]');

            if (canvas._gtkChart) {
                canvas._gtkChart.destroy();
            }

            canvas._gtkChart = new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Kuota terisi',
                            data: filled,
                            backgroundColor: '#405189',
                            borderRadius: 6,
                            maxBarThickness: 34
                        },
                        {
                            label: 'Total kuota',
                            data: totals,
                            backgroundColor: '#d6e0ff',
                            borderRadius: 6,
                            maxBarThickness: 34
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } },
                    scales: {
                        x: { grid: { display: false } },
                        y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#eff2f7' } }
                    }
                }
            });
        };

        document.addEventListener('DOMContentLoaded', window.gtkDrawDashboardPerTanggal);

        document.addEventListener('livewire:load', function () {
            Livewire.hook('message.processed', function () {
                window.gtkDrawDashboardPerTanggal();
            });
        });
    </script>
@endpush
