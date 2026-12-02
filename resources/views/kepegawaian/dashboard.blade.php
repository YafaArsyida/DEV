@extends('template_kepegawaian.v_template')
@section('content')

<link href="{{ asset('assets/libs/apexcharts/apexcharts.css') }}" rel="stylesheet" type="text/css" />
<script src="{{ asset('assets/libs/apexcharts/apexcharts.min.js') }}"></script>

@php
    $rupiah = fn ($nilai) => 'Rp ' . number_format($nilai, 0, ',', '.');

    $unitTone = ['primary', 'info', 'success', 'warning', 'danger', 'secondary', 'dark'];
    $statusTone = ['success', 'info', 'primary', 'warning', 'dark', 'secondary'];
    $maxUnit = max(1, max(array_column($stats['unit'], 'jumlah')));
@endphp

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">

        @include('kepegawaian.partials.page-title', [
            'title' => 'Dashboard Kepegawaian',
            'subtitle' => 'Ringkasan kondisi kepegawaian, kehadiran, dan penggajian sekolah.',
        ])

        @include('kepegawaian.partials.demo-notice', [
            'message' => 'Seluruh statistik pada dashboard ini dihitung dari data pegawai, presensi, dan penggajian dummy yang sama dengan halaman lain pada modul Kepegawaian.',
        ])

        <div class="row g-3 g-lg-4">
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Total Pegawai',
                'value' => $stats['total'] . ' Orang',
                'hint' => 'Seluruh pegawai terdaftar',
                'icon' => 'ri-team-line',
                'tone' => 'primary',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Pegawai Aktif',
                'value' => $stats['aktif'] . ' Orang',
                'hint' => $stats['guru_aktif'] . ' guru, ' . $stats['tendik_aktif'] . ' tenaga kependidikan',
                'icon' => 'ri-user-follow-line',
                'tone' => 'success',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Pegawai Nonaktif',
                'value' => $stats['nonaktif'] . ' Orang',
                'hint' => 'Cuti panjang / berhenti',
                'icon' => 'ri-user-unfollow-line',
                'tone' => 'danger',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Total Guru',
                'value' => $stats['guru'] . ' Orang',
                'hint' => 'Tenaga pendidik',
                'icon' => 'ri-graduation-cap-line',
                'tone' => 'info',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Tenaga Kependidikan',
                'value' => $stats['tendik'] . ' Orang',
                'hint' => 'Administrasi & pendukung',
                'icon' => 'ri-briefcase-4-line',
                'tone' => 'warning',
            ])
        </div>

        <div class="row g-3 g-lg-4 mt-1">
            <div class="col-xl-8">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar-sm flex-shrink-0">
                                <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                    <i class="ri-line-chart-line"></i>
                                </div>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Tren Penggajian Enam Bulan Terakhir</h6>
                                <small class="text-muted">Perbandingan gaji bruto dan gaji bersih bulanan (dalam juta rupiah).</small>
                            </div>
                        </div>
                        <span class="badge bg-light text-body border">Ilustrasi</span>
                    </div>
                    <div class="card-body">
                        <div id="kepegawaian-chart-payroll"></div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                        <h6 class="fw-bold mb-0">Ringkasan Penggajian</h6>
                        <a href="{{ route('kepegawaian.penggajian.dashboard') }}" class="fs-13 text-primary text-decoration-none">
                            Detail <i class="ri-arrow-right-up-line align-middle"></i>
                        </a>
                    </div>
                    <div class="card-body">
                        <p class="text-muted fs-12 text-uppercase fw-medium mb-1">Periode {{ $stats['payroll']['periode_label'] }}</p>
                        <h4 class="fw-semibold mb-3">{{ $rupiah($stats['payroll']['gaji_bersih']) }}</h4>
                        <div class="d-flex justify-content-between fs-13 mb-2">
                            <span class="text-muted">Gaji bruto</span>
                            <span class="fw-semibold">{{ $rupiah($stats['payroll']['gaji_bruto']) }}</span>
                        </div>
                        <div class="d-flex justify-content-between fs-13 mb-2">
                            <span class="text-muted">Total tunjangan</span>
                            <span class="fw-semibold text-success">{{ $rupiah($stats['payroll']['total_tunjangan']) }}</span>
                        </div>
                        <div class="d-flex justify-content-between fs-13 mb-2">
                            <span class="text-muted">Total potongan</span>
                            <span class="fw-semibold text-danger">{{ $rupiah($stats['payroll']['total_potongan']) }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fs-13 mb-1">
                            <span class="text-muted">Sudah diproses</span>
                            <span class="fw-semibold">{{ $stats['payroll']['sudah_diproses'] }} pegawai</span>
                        </div>
                        <div class="d-flex justify-content-between fs-13">
                            <span class="text-muted">Belum diproses</span>
                            <span class="fw-semibold">{{ $stats['payroll']['belum_diproses'] }} pegawai</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 g-lg-4 mt-1">
            <div class="col-xl-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header border-bottom">
                        <h6 class="fw-bold mb-0">Komposisi Pegawai per Unit Kerja</h6>
                    </div>
                    <div class="card-body">
                        @foreach ($stats['unit'] as $index => $item)
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fs-13 fw-medium">{{ $item['nama'] }}</span>
                                    <span class="fs-13 text-muted">{{ $item['jumlah'] }} pegawai</span>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-{{ $unitTone[$index % count($unitTone)] }}" role="progressbar"
                                        style="width: {{ round(($item['jumlah'] / $maxUnit) * 100) }}%"
                                        aria-valuenow="{{ $item['jumlah'] }}" aria-valuemin="0" aria-valuemax="{{ $maxUnit }}"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header border-bottom">
                        <h6 class="fw-bold mb-0">Komposisi Status Kepegawaian</h6>
                    </div>
                    <div class="card-body">
                        @foreach ($stats['status'] as $index => $item)
                            <div class="d-flex align-items-center justify-content-between py-2 {{ ! $loop->last ? 'border-bottom' : '' }}">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge rounded-pill bg-{{ $statusTone[$index % count($statusTone)] }}-subtle text-{{ $statusTone[$index % count($statusTone)] }}">&nbsp;</span>
                                    <span class="fs-13">{{ $item['nama'] }}</span>
                                </div>
                                <div class="text-end">
                                    <span class="fw-semibold fs-13">{{ $item['jumlah'] }} pegawai</span>
                                    <small class="text-muted d-block">{{ $item['aktif'] }} aktif</small>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 g-lg-4 mt-1">
            <div class="col-xl-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                        <h6 class="fw-bold mb-0">Pegawai Terbaru</h6>
                        <a href="{{ route('kepegawaian.pegawai.index') }}" class="fs-13 text-primary text-decoration-none">
                            Semua pegawai <i class="ri-arrow-right-line align-middle"></i>
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            @foreach ($stats['terbaru'] as $employee)
                                <div class="list-group-item d-flex align-items-center gap-3 py-3">
                                    @include('kepegawaian.partials.avatar', ['nama' => $employee['nama'], 'tone' => 'primary'])
                                    <div class="flex-grow-1">
                                        <h6 class="fw-semibold mb-0 fs-13">{{ $employee['nama'] }}</h6>
                                        <small class="text-muted">{{ $employee['jabatan'] }} &bull; {{ $employee['unit_kerja'] }}</small>
                                    </div>
                                    <div class="text-end">
                                        <small class="text-muted d-block">Bergabung</small>
                                        <span class="fs-13 fw-medium">{{ \Carbon\Carbon::parse($employee['tanggal_bergabung'])->format('d M Y') }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header border-bottom">
                        <h6 class="fw-bold mb-0">Mendekati Masa Pensiun</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            @forelse ($stats['pensiun'] as $employee)
                                <div class="list-group-item d-flex align-items-center gap-3 py-3">
                                    <div class="avatar-sm flex-shrink-0">
                                        <div class="avatar-title rounded-circle bg-warning-subtle text-warning fw-semibold">
                                            {{ $employee['umur'] }}
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="fw-semibold mb-0 fs-13">{{ $employee['nama'] }}</h6>
                                        <small class="text-muted">{{ $employee['jabatan'] }} &bull; {{ $employee['unit_kerja'] }}</small>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-warning-subtle text-warning">{{ $employee['umur'] }} tahun</span>
                                        <small class="text-muted d-block mt-1">Pensiun bertahap</small>
                                    </div>
                                </div>
                            @empty
                                <div class="list-group-item text-center text-muted py-5">
                                    Belum ada pegawai yang mendekati masa pensiun.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    (function () {
        var element = document.getElementById('kepegawaian-chart-payroll');

        if (!element || typeof ApexCharts === 'undefined') {
            return;
        }

        var chart = new ApexCharts(element, {
            series: [
                { name: 'Gaji Bruto', data: @json($stats['payroll']['chart_bruto']) },
                { name: 'Gaji Bersih', data: @json($stats['payroll']['chart_bersih']) }
            ],
            chart: {
                type: 'bar',
                height: 320,
                toolbar: { show: false },
                fontFamily: 'inherit',
                parentHeightOffset: 0
            },
            colors: ['#405189', '#0ab39c'],
            plotOptions: {
                bar: { borderRadius: 5, columnWidth: '48%' }
            },
            dataLabels: { enabled: false },
            grid: { borderColor: '#eff2f7', strokeDashArray: 4 },
            legend: { position: 'top', horizontalAlign: 'right', markers: { radius: 6 } },
            xaxis: {
                categories: @json($stats['payroll']['chart_labels']),
                labels: { style: { colors: '#878a99', fontSize: '12px' } },
                axisBorder: { show: false },
                axisTicks: { show: false }
            },
            yaxis: {
                labels: {
                    style: { colors: '#878a99', fontSize: '12px' },
                    formatter: function (value) { return 'Rp ' + value + ' jt'; }
                }
            },
            tooltip: {
                y: { formatter: function (value) { return 'Rp ' + value + ' juta'; } }
            }
        });

        chart.render();
    })();
</script>
@endsection
