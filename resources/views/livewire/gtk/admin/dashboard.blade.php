<div>
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-3">
        <div class="d-flex align-items-center gap-3">
            <div class="avatar-sm flex-shrink-0">
                <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                    <i class="ri-dashboard-3-line"></i>
                </div>
            </div>
            <div>
                <h5 class="fw-bold mb-1">Ringkasan Gelar Tutur Karya</h5>
                <small class="text-muted">{{ $kegiatan['nama'] ?? 'Belum ada kegiatan aktif' }}</small>
            </div>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('gtk.generator') }}" class="btn btn-sm btn-soft-primary rounded-pill px-3">
                <i class="ri-magic-line me-1"></i> Generator Slot
            </a>
            <button type="button" class="btn btn-sm btn-light rounded-pill px-3"
                wire:click="resetDemo" wire:loading.attr="disabled" wire:target="resetDemo">
                <i class="ri-restart-line me-1"></i> Reset Data Demo
            </button>
        </div>
    </div>

    <div class="row g-3 g-lg-4">
        @include('gtk.partials.stat-card', [
            'label' => 'Total Kegiatan',
            'value' => $stats['total_kegiatan'],
            'hint' => 'Termasuk kegiatan draft',
            'icon' => 'ri-calendar-event-line',
            'tone' => 'primary',
        ])
        @include('gtk.partials.stat-card', [
            'label' => 'Siswa Sasaran',
            'value' => $stats['total_siswa'],
            'hint' => 'Seluruh jenjang',
            'icon' => 'ri-team-line',
            'tone' => 'info',
        ])
        @include('gtk.partials.stat-card', [
            'label' => 'Sudah Memilih',
            'value' => $stats['sudah_memilih'],
            'hint' => 'Memiliki jadwal aktif',
            'icon' => 'ri-calendar-check-line',
            'tone' => 'success',
        ])
        @include('gtk.partials.stat-card', [
            'label' => 'Belum Memilih',
            'value' => $stats['belum_memilih'],
            'hint' => 'Menunggu memilih jadwal',
            'icon' => 'ri-calendar-close-line',
            'tone' => 'warning',
        ])
        @include('gtk.partials.stat-card', [
            'label' => 'Total Slot',
            'value' => $stats['total_slot'],
            'hint' => $rekapSlot['tersedia'] . ' tersedia, ' . $rekapSlot['dinonaktifkan'] . ' nonaktif',
            'icon' => 'ri-layout-grid-line',
            'tone' => 'secondary',
        ])
        @include('gtk.partials.stat-card', [
            'label' => 'Slot Terisi',
            'value' => $stats['slot_terisi'],
            'hint' => 'Pemesanan aktif',
            'icon' => 'ri-user-follow-line',
            'tone' => 'success',
        ])
        @include('gtk.partials.stat-card', [
            'label' => 'Keterisian Jadwal',
            'value' => $stats['persentase'] . '%',
            'hint' => 'Dari total slot tersedia',
            'icon' => 'ri-pie-chart-2-line',
            'tone' => 'primary',
        ])
    </div>

    <div class="row g-3 g-lg-4 mt-1">
        <div class="col-xl-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="fw-bold mb-1">Keterisian per Jenjang</h6>
                        <small class="text-muted">Perbandingan slot terisi dan total slot.</small>
                    </div>
                    <span class="badge bg-primary-subtle text-primary">Chart.js</span>
                </div>
                <div class="card-body">
                    <div style="height: 260px;">
                        <canvas id="gtkChartJenjang" aria-label="Grafik keterisian per jenjang" role="img"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="fw-bold mb-1">Keterisian per Hari</h6>
                        <small class="text-muted">Jumlah slot terisi setiap tanggal kegiatan.</small>
                    </div>
                    <span class="badge bg-primary-subtle text-primary">Chart.js</span>
                </div>
                <div class="card-body">
                    <div style="height: 260px;">
                        <canvas id="gtkChartHari" aria-label="Grafik keterisian per hari" role="img"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 g-lg-4 mt-1">
        <div class="col-xl-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                    <h6 class="fw-bold mb-0">Jadwal Terdekat</h6>
                    <a href="{{ route('gtk.monitoring') }}" class="fs-13 text-primary text-decoration-none">
                        Monitoring <i class="ri-arrow-right-line align-middle"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse ($upcoming as $item)
                            <div class="list-group-item d-flex align-items-center gap-3 py-3">
                                <div class="avatar-sm flex-shrink-0">
                                    <div class="avatar-title bg-{{ $item['jenjang_warna'] }}-subtle text-{{ $item['jenjang_warna'] }} rounded-circle fw-semibold">
                                        {{ $item['jenjang_nama'] }}
                                    </div>
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <h6 class="fw-semibold mb-0 fs-13 text-truncate">{{ $item['siswa_nama'] ?? '-' }}</h6>
                                    <small class="text-muted">{{ $item['kelas_nama'] }} &bull; {{ $item['sesi_nama'] }} ({{ $item['jam'] }})</small>
                                </div>
                                <div class="text-end">
                                    <small class="text-muted d-block">{{ $item['hari'] }}</small>
                                    <span class="fs-13 fw-medium">{{ \App\Services\Gtk\GtkDemoStore::formatTanggal($item['tanggal'], false) }}</span>
                                </div>
                            </div>
                        @empty
                            <div class="list-group-item text-center text-muted py-5">
                                Belum ada jadwal terisi.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                    <h6 class="fw-bold mb-0">Aktivitas Pemesanan Terbaru</h6>
                    <a href="{{ route('gtk.pemesanan') }}" class="fs-13 text-primary text-decoration-none">
                        Data Pemesanan <i class="ri-arrow-right-line align-middle"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse ($recent as $item)
                            <div class="list-group-item d-flex align-items-center gap-3 py-3">
                                <div class="avatar-sm flex-shrink-0">
                                    <div class="avatar-title bg-light text-primary rounded-circle fw-semibold">
                                        {{ strtoupper(substr($item['siswa_nama'], 0, 1)) }}
                                    </div>
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <h6 class="fw-semibold mb-0 fs-13 text-truncate">{{ $item['siswa_nama'] }}</h6>
                                    <small class="text-muted">{{ $item['kelas_nama'] }} &bull; {{ $item['sesi_nama'] }}</small>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-success-subtle text-success">Aktif</span>
                                    <small class="text-muted d-block mt-1">{{ \Carbon\Carbon::parse($item['waktu_pemesanan'])->format('d M H:i') }}</small>
                                </div>
                            </div>
                        @empty
                            <div class="list-group-item text-center text-muted py-5">
                                Belum ada aktivitas pemesanan.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('gtk-scripts')
        <script src="{{ asset('assets/libs/chart.js/chart.umd.js') }}"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (typeof Chart === 'undefined') {
                    return;
                }

                const jenjangCanvas = document.getElementById('gtkChartJenjang');
                const hariCanvas = document.getElementById('gtkChartHari');

                if (jenjangCanvas) {
                    new Chart(jenjangCanvas, {
                        type: 'bar',
                        data: {
                            labels: @json(array_map(fn ($row) => $row['jenjang']['nama'], $perJenjang)),
                            datasets: [
                                {
                                    label: 'Slot terisi',
                                    data: @json(array_column($perJenjang, 'terisi')),
                                    backgroundColor: '#405189',
                                    borderRadius: 6,
                                    maxBarThickness: 34
                                },
                                {
                                    label: 'Total slot',
                                    data: @json(array_column($perJenjang, 'total_slot')),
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
                }

                if (hariCanvas) {
                    new Chart(hariCanvas, {
                        type: 'line',
                        data: {
                            labels: @json(array_map(fn ($row) => $row['hari'] . ' ' . $row['label'], $perHari)),
                            datasets: [{
                                label: 'Slot terisi',
                                data: @json(array_column($perHari, 'terisi')),
                                borderColor: '#0ab39c',
                                backgroundColor: 'rgba(10, 179, 156, .12)',
                                fill: true,
                                tension: .35,
                                pointRadius: 3
                            }]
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
                }
            });
        </script>
    @endpush
</div>
