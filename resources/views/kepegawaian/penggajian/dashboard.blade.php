@extends('template_kepegawaian.v_template')
@section('content')

<link href="{{ asset('assets/libs/apexcharts/apexcharts.css') }}" rel="stylesheet" type="text/css" />
<script src="{{ asset('assets/libs/apexcharts/apexcharts.min.js') }}"></script>

@php
    $rupiah = fn ($nilai) => 'Rp ' . number_format($nilai, 0, ',', '.');
@endphp

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">

        @include('kepegawaian.partials.page-title', [
            'title' => 'Dashboard Penggajian',
            'section' => 'Penggajian',
            'subtitle' => 'Ringkasan estimasi gaji, tunjangan, potongan, dan status proses penggajian.',
        ])

        @include('kepegawaian.partials.demo-notice', [
            'message' => 'Seluruh nilai penggajian adalah simulasi. Tidak ada pembayaran atau pencatatan transaksi keuangan pada modul ini.',
        ])

        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-3 p-lg-4">
                <form method="GET" action="{{ route('kepegawaian.penggajian.dashboard') }}" class="d-flex flex-column flex-xl-row align-items-xl-center justify-content-between gap-3">
                    <div>
                        <h6 class="fw-bold mb-1">Periode Penggajian</h6>
                        <p class="text-muted fs-13 mb-0">Pilih periode untuk melihat ringkasan penggajian.</p>
                    </div>
                    <div class="d-flex flex-wrap align-items-end gap-2">
                        <select name="periode" class="form-select" style="min-width: 190px;">
                            @foreach ($periodes as $item)
                                <option value="{{ $item['kode'] }}" {{ $item['kode'] === $periode ? 'selected' : '' }}>{{ $item['label'] }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-filter-3-line align-middle me-1"></i> Tampilkan
                        </button>
                        <a href="{{ route('kepegawaian.penggajian.proses', ['periode' => $periode]) }}" class="btn btn-outline-primary">
                            <i class="ri-play-circle-line align-middle me-1"></i> Proses Penggajian
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="row g-3 g-lg-4">
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Total Pegawai',
                'value' => $dashboard['jumlah_pegawai'] . ' Orang',
                'hint' => $dashboard['sudah_diproses'] . ' sudah diproses',
                'icon' => 'ri-team-line',
                'tone' => 'primary',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Estimasi Gaji Bruto',
                'value' => $rupiah($dashboard['gaji_bruto']),
                'hint' => 'Gaji pokok + tunjangan',
                'icon' => 'ri-money-dollar-circle-line',
                'tone' => 'info',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Total Tunjangan',
                'value' => $rupiah($dashboard['total_tunjangan']),
                'hint' => 'Seluruh komponen pendapatan',
                'icon' => 'ri-add-circle-line',
                'tone' => 'success',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Total Potongan',
                'value' => $rupiah($dashboard['total_potongan']),
                'hint' => 'BPJS dan potongan lain',
                'icon' => 'ri-subtract-line',
                'tone' => 'danger',
            ])
        </div>

        <div class="row g-3 g-lg-4 mt-1">
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Total Gaji Bersih',
                'value' => $rupiah($dashboard['gaji_bersih']),
                'hint' => 'Bruto dikurangi potongan',
                'icon' => 'ri-wallet-3-line',
                'tone' => 'success',
                'col' => 'col-xl-4 col-md-6',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Sudah Diproses',
                'value' => $dashboard['sudah_diproses'] . ' Pegawai',
                'hint' => 'Termasuk yang sudah dibayarkan',
                'icon' => 'ri-checkbox-circle-line',
                'tone' => 'info',
                'col' => 'col-xl-4 col-md-6',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Belum Diproses',
                'value' => $dashboard['belum_diproses'] . ' Pegawai',
                'hint' => 'Menunggu proses penggajian',
                'icon' => 'ri-time-line',
                'tone' => 'warning',
                'col' => 'col-xl-4 col-md-6',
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
                                <h6 class="fw-bold mb-1">Grafik Pengeluaran Gaji Bulanan</h6>
                                <small class="text-muted">Gaji bruto dan gaji bersih enam periode terakhir (juta rupiah).</small>
                            </div>
                        </div>
                        <span class="badge bg-light text-body border">Ilustrasi</span>
                    </div>
                    <div class="card-body">
                        <div id="kepegawaian-chart-gaji"></div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header border-bottom">
                        <h6 class="fw-bold mb-0">Ringkasan Periode {{ $dashboard['periode_label'] }}</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between fs-13 mb-2">
                            <span class="text-muted">Gaji pokok</span>
                            <span class="fw-semibold">{{ $rupiah($dashboard['gaji_pokok']) }}</span>
                        </div>
                        <div class="d-flex justify-content-between fs-13 mb-2">
                            <span class="text-muted">Tunjangan</span>
                            <span class="fw-semibold text-success">{{ $rupiah($dashboard['total_tunjangan']) }}</span>
                        </div>
                        <div class="d-flex justify-content-between fs-13 mb-2">
                            <span class="text-muted">Gaji bruto</span>
                            <span class="fw-semibold">{{ $rupiah($dashboard['gaji_bruto']) }}</span>
                        </div>
                        <div class="d-flex justify-content-between fs-13 mb-2">
                            <span class="text-muted">Potongan</span>
                            <span class="fw-semibold text-danger">{{ $rupiah($dashboard['total_potongan']) }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fs-13 mb-3">
                            <span class="fw-semibold">Gaji bersih</span>
                            <span class="fw-bold text-success">{{ $rupiah($dashboard['gaji_bersih']) }}</span>
                        </div>
                        <div class="alert alert-light border rounded-4 mb-0 fs-12 text-muted">
                            Perhitungan: <strong>Gaji Bruto = Gaji Pokok + Tunjangan</strong> dan
                            <strong>Gaji Bersih = Gaji Bruto - Potongan</strong>.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 mt-4">
            <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                <h6 class="fw-bold mb-0">Ringkasan Penggajian per Bulan</h6>
                <a href="{{ route('kepegawaian.penggajian.riwayat') }}" class="fs-13 text-primary text-decoration-none">
                    Riwayat lengkap <i class="ri-arrow-right-line align-middle"></i>
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Periode</th>
                                <th class="text-center">Jumlah Pegawai</th>
                                <th class="text-end">Gaji Bruto</th>
                                <th class="text-end">Potongan</th>
                                <th class="text-end">Gaji Bersih</th>
                                <th>Tanggal Proses</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dashboard['history'] as $item)
                                <tr>
                                    <td class="fw-semibold fs-13">{{ $item['label'] }}</td>
                                    <td class="text-center fs-13">{{ $item['jumlah_pegawai'] }}</td>
                                    <td class="text-end fs-13">{{ $rupiah($item['gaji_bruto']) }}</td>
                                    <td class="text-end fs-13 text-danger">{{ $rupiah($item['total_potongan']) }}</td>
                                    <td class="text-end fs-13 fw-semibold text-success">{{ $rupiah($item['gaji_bersih']) }}</td>
                                    <td class="fs-13">{{ \Carbon\Carbon::parse($item['tanggal_proses'])->format('d M Y') }}</td>
                                    <td>@include('kepegawaian.partials.status-badge', ['status' => $item['status']])</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    (function () {
        var element = document.getElementById('kepegawaian-chart-gaji');

        if (!element || typeof ApexCharts === 'undefined') {
            return;
        }

        var chart = new ApexCharts(element, {
            series: [
                { name: 'Gaji Bruto', data: @json($dashboard['chart_bruto']) },
                { name: 'Gaji Bersih', data: @json($dashboard['chart_bersih']) }
            ],
            chart: {
                type: 'area',
                height: 330,
                toolbar: { show: false },
                fontFamily: 'inherit',
                parentHeightOffset: 0
            },
            colors: ['#405189', '#0ab39c'],
            stroke: { curve: 'smooth', width: 2 },
            fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.35, opacityTo: 0.05 } },
            dataLabels: { enabled: false },
            grid: { borderColor: '#eff2f7', strokeDashArray: 4 },
            legend: { position: 'top', horizontalAlign: 'right', markers: { radius: 6 } },
            xaxis: {
                categories: @json($dashboard['chart_labels']),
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
