@extends('template_akuntansi.v_template')
@section('content')

<link href="{{ asset('assets/libs/apexcharts/apexcharts.css') }}" rel="stylesheet" type="text/css" />
<script src="{{ asset('assets/libs/apexcharts/apexcharts.min.js') }}"></script>

@php
    $rupiah = fn ($nilai) => 'Rp ' . number_format($nilai, 0, ',', '.');

    $rekening = [
        ['nama' => 'Kas Besar', 'kode' => '1-1001', 'jenis' => 'Kas', 'saldo' => 185000000, 'tone' => 'success', 'icon' => 'ri-safe-2-line'],
        ['nama' => 'Kas Operasional', 'kode' => '1-1002', 'jenis' => 'Kas', 'saldo' => 42500000, 'tone' => 'success', 'icon' => 'ri-wallet-3-line'],
        ['nama' => 'Kas Donasi', 'kode' => '1-1003', 'jenis' => 'Kas', 'saldo' => 27800000, 'tone' => 'info', 'icon' => 'ri-hand-heart-line'],
        ['nama' => 'Bank Operasional Yayasan', 'kode' => '1-1101', 'jenis' => 'Bank', 'saldo' => 862500000, 'tone' => 'primary', 'icon' => 'ri-bank-line'],
        ['nama' => 'Bank PPDB', 'kode' => '1-1102', 'jenis' => 'Bank', 'saldo' => 166700000, 'tone' => 'warning', 'icon' => 'ri-bank-card-line'],
    ];

    $transaksiTerbaru = [
        ['tanggal' => '28 Nov 2026', 'nomor' => 'TRX-2026-11-0142', 'deskripsi' => 'Penerimaan SPMB Gelombang 2', 'akun' => 'Bank PPDB', 'jenis' => 'Penerimaan', 'nominal' => 12000000],
        ['tanggal' => '27 Nov 2026', 'nomor' => 'TRX-2026-11-0141', 'deskripsi' => 'Pembayaran honor petugas kebersihan', 'akun' => 'Kas Operasional', 'jenis' => 'Pengeluaran', 'nominal' => 3750000],
        ['tanggal' => '26 Nov 2026', 'nomor' => 'TRX-2026-11-0140', 'deskripsi' => 'Penerimaan donasi komite sekolah', 'akun' => 'Kas Donasi', 'jenis' => 'Penerimaan', 'nominal' => 8500000],
        ['tanggal' => '25 Nov 2026', 'nomor' => 'TRX-2026-11-0139', 'deskripsi' => 'Transfer ke Bank Operasional Yayasan', 'akun' => 'Bank Operasional', 'jenis' => 'Transfer', 'nominal' => 25000000],
        ['tanggal' => '24 Nov 2026', 'nomor' => 'TRX-2026-11-0138', 'deskripsi' => 'Pembelian alat tulis kantor', 'akun' => 'Kas Besar', 'jenis' => 'Pengeluaran', 'nominal' => 1750000],
    ];

    $shortcut = [
        ['label' => 'Daftar Kas & Bank', 'icon' => 'ri-wallet-3-line', 'route' => 'akuntansi.kas-bank.index', 'tone' => 'primary'],
        ['label' => 'Transaksi Pendapatan', 'icon' => 'ri-arrow-up-circle-line', 'route' => 'akuntansi.transaksi.pendapatan-lainnya', 'tone' => 'success'],
        ['label' => 'Transaksi Pengeluaran', 'icon' => 'ri-arrow-down-circle-line', 'route' => 'akuntansi.transaksi.pengeluaran', 'tone' => 'danger'],
        ['label' => 'Jurnal Umum', 'icon' => 'ri-book-2-line', 'route' => 'akuntansi.jurnal.index', 'tone' => 'info'],
    ];
@endphp

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">

        @include('akuntansi.partials.page-title', [
            'title' => 'Dashboard Keuangan',
            'subtitle' => 'Ringkasan kondisi kas dan bank yayasan pada periode berjalan.',
        ])

        @include('akuntansi.partials.demo-notice')

        <div class="row g-3 g-lg-4">
            @include('akuntansi.partials.stat-card', [
                'label' => 'Total Saldo Kas & Bank',
                'value' => $rupiah(1284500000),
                'hint' => 'Gabungan seluruh rekening aktif',
                'icon' => 'ri-wallet-3-line',
                'tone' => 'primary',
            ])
            @include('akuntansi.partials.stat-card', [
                'label' => 'Penerimaan Periode',
                'value' => $rupiah(326750000),
                'hint' => 'November 2026',
                'icon' => 'ri-arrow-up-circle-line',
                'tone' => 'success',
            ])
            @include('akuntansi.partials.stat-card', [
                'label' => 'Pengeluaran Periode',
                'value' => $rupiah(198400000),
                'hint' => 'November 2026',
                'icon' => 'ri-arrow-down-circle-line',
                'tone' => 'danger',
            ])
            @include('akuntansi.partials.stat-card', [
                'label' => 'Rekening Aktif',
                'value' => '5 Rekening',
                'hint' => '3 bank · 2 kas',
                'icon' => 'ri-bank-line',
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
                                <h6 class="fw-bold mb-1">Arus Kas Enam Bulan Terakhir</h6>
                                <small class="text-muted">Perbandingan penerimaan dan pengeluaran bulanan.</small>
                            </div>
                        </div>
                        <span class="badge bg-light text-body border">Ilustrasi</span>
                    </div>
                    <div class="card-body">
                        <div id="akuntansi-chart-arus-kas"></div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                        <h6 class="fw-bold mb-0">Saldo per Kas & Bank</h6>
                        <a href="{{ route('akuntansi.kas-bank.ringkasan') }}" class="fs-13 text-primary text-decoration-none">
                            Ringkasan <i class="ri-arrow-right-up-line align-middle"></i>
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            @foreach ($rekening as $item)
                                <div class="list-group-item d-flex align-items-center gap-3 py-3">
                                    <div class="avatar-sm flex-shrink-0">
                                        <div class="avatar-title bg-{{ $item['tone'] }}-subtle text-{{ $item['tone'] }} rounded-3 fs-18">
                                            <i class="{{ $item['icon'] }}"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="fw-semibold mb-0 fs-13">{{ $item['nama'] }}</h6>
                                        <small class="text-muted">{{ $item['kode'] }} · {{ $item['jenis'] }}</small>
                                    </div>
                                    <div class="text-end">
                                        <span class="fw-semibold fs-13">{{ $rupiah($item['saldo']) }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 g-lg-4 mt-1">
            <div class="col-xl-7">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                        <h6 class="fw-bold mb-0">Transaksi Terbaru</h6>
                        <a href="{{ route('akuntansi.jurnal.index') }}" class="fs-13 text-primary text-decoration-none">
                            Lihat jurnal <i class="ri-arrow-right-line align-middle"></i>
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Transaksi</th>
                                        <th>Akun</th>
                                        <th class="text-end">Nominal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($transaksiTerbaru as $trx)
                                        @php
                                            $tone = match ($trx['jenis']) {
                                                'Penerimaan' => 'success',
                                                'Pengeluaran' => 'danger',
                                                default => 'info',
                                            };
                                        @endphp
                                        <tr>
                                            <td class="text-muted fs-13">{{ $trx['tanggal'] }}</td>
                                            <td>
                                                <span class="fw-semibold fs-13 d-block">{{ $trx['deskripsi'] }}</span>
                                                <small class="text-muted">{{ $trx['nomor'] }}</small>
                                            </td>
                                            <td class="fs-13">{{ $trx['akun'] }}</td>
                                            <td class="text-end">
                                                <span class="fw-semibold fs-13 text-{{ $tone }}">{{ $rupiah($trx['nominal']) }}</span>
                                                <span class="badge bg-{{ $tone }}-subtle text-{{ $tone }} d-block mt-1">{{ $trx['jenis'] }}</span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-5">Belum ada transaksi pada periode ini.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-5">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header border-bottom">
                        <h6 class="fw-bold mb-0">Akses Cepat</h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            @foreach ($shortcut as $item)
                                <div class="col-6">
                                    <a href="{{ route($item['route']) }}"
                                        class="card border-0 shadow-sm rounded-4 h-100 text-reset text-decoration-none card-animate">
                                        <div class="card-body p-3 text-center">
                                            <div class="avatar-sm mx-auto mb-2">
                                                <div class="avatar-title bg-{{ $item['tone'] }}-subtle text-{{ $item['tone'] }} rounded-3 fs-20">
                                                    <i class="{{ $item['icon'] }}"></i>
                                                </div>
                                            </div>
                                            <h6 class="fw-semibold mb-0 fs-13">{{ $item['label'] }}</h6>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>

                        <div class="alert alert-light border rounded-4 mt-3 mb-0 d-flex align-items-start gap-2">
                            <i class="ri-lightbulb-line fs-18 text-warning mt-1"></i>
                            <p class="fs-12 text-muted mb-0">
                                Gunakan menu <strong>Kas &amp; Bank</strong> untuk menelusuri mutasi,
                                transfer, dan rekonsiliasi setiap rekening.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    (function () {
        var element = document.getElementById('akuntansi-chart-arus-kas');

        if (!element || typeof ApexCharts === 'undefined') {
            return;
        }

        var chart = new ApexCharts(element, {
            series: [
                { name: 'Penerimaan', data: [248, 275, 301, 288, 314, 327] },
                { name: 'Pengeluaran', data: [192, 205, 187, 221, 176, 198] }
            ],
            chart: {
                type: 'bar',
                height: 320,
                toolbar: { show: false },
                fontFamily: 'inherit',
                parentHeightOffset: 0
            },
            colors: ['#0ab39c', '#f06548'],
            plotOptions: {
                bar: {
                    borderRadius: 5,
                    columnWidth: '48%'
                }
            },
            dataLabels: { enabled: false },
            grid: {
                borderColor: '#eff2f7',
                strokeDashArray: 4
            },
            legend: {
                position: 'top',
                horizontalAlign: 'right',
                markers: { radius: 6 }
            },
            xaxis: {
                categories: ['Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov'],
                labels: { style: { colors: '#878a99', fontSize: '12px' } },
                axisBorder: { show: false },
                axisTicks: { show: false }
            },
            yaxis: {
                labels: {
                    style: { colors: '#878a99', fontSize: '12px' },
                    formatter: function (value) {
                        return value + ' jt';
                    }
                }
            },
            tooltip: {
                y: {
                    formatter: function (value) {
                        return 'Rp ' + value + ' juta';
                    }
                }
            }
        });

        chart.render();
    })();
</script>
@endsection
