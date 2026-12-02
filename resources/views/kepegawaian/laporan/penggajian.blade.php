@extends('template_kepegawaian.v_template')
@section('content')

@php
    $rupiah = fn ($nilai) => 'Rp ' . number_format($nilai, 0, ',', '.');
    $totalBruto = array_sum(array_column($history, 'gaji_bruto'));
    $totalTunjangan = array_sum(array_column($history, 'total_tunjangan'));
    $totalPotongan = array_sum(array_column($history, 'total_potongan'));
    $totalBersih = array_sum(array_column($history, 'gaji_bersih'));
@endphp

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">

        @include('kepegawaian.partials.page-title', [
            'title' => 'Laporan Penggajian',
            'section' => 'Laporan',
            'subtitle' => 'Laporan penggajian per periode beserta total gaji pokok, tunjangan, potongan, dan gaji bersih.',
        ])

        @include('kepegawaian.partials.demo-notice', [
            'message' => 'Laporan penggajian menggunakan data simulasi. Tidak ada transaksi keuangan atau pembayaran yang dicatat.',
        ])

        <div class="row g-3 g-lg-4">
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Total Periode',
                'value' => count($history) . ' Periode',
                'hint' => 'Enam bulan terakhir',
                'icon' => 'ri-calendar-2-line',
                'tone' => 'primary',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Total Gaji Bruto',
                'value' => $rupiah($totalBruto),
                'hint' => 'Akumulasi seluruh periode',
                'icon' => 'ri-money-dollar-circle-line',
                'tone' => 'info',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Total Tunjangan',
                'value' => $rupiah($totalTunjangan),
                'hint' => 'Akumulasi seluruh periode',
                'icon' => 'ri-add-circle-line',
                'tone' => 'success',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Total Gaji Bersih',
                'value' => $rupiah($totalBersih),
                'hint' => 'Potongan ' . $rupiah($totalPotongan),
                'icon' => 'ri-wallet-3-line',
                'tone' => 'warning',
            ])
        </div>

        <div class="card border-0 shadow-sm rounded-4 mt-4">
            <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                            <i class="ri-file-chart-line"></i>
                        </div>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Rekapitulasi Penggajian</h6>
                        <small class="text-muted">Perhitungan mengikuti komponen gaji dan pengaturan pegawai.</small>
                    </div>
                </div>
                <button type="button" class="btn btn-outline-primary"
                    onclick="kepegawaianDemoNotif('Ekspor laporan belum tersedia pada tahap demonstrasi.')">
                    <i class="ri-download-2-line align-middle me-1"></i> Ekspor
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 60px;">No.</th>
                                <th>Periode</th>
                                <th class="text-center">Jumlah Pegawai</th>
                                <th class="text-end">Gaji Pokok</th>
                                <th class="text-end">Total Tunjangan</th>
                                <th class="text-end">Total Potongan</th>
                                <th class="text-end">Total Gaji Bruto</th>
                                <th class="text-end">Total Gaji Bersih</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($history as $item)
                                <tr>
                                    <td class="text-muted fs-13">{{ $loop->iteration }}</td>
                                    <td class="fw-semibold fs-13">{{ $item['label'] }}</td>
                                    <td class="text-center fs-13">{{ $item['jumlah_pegawai'] }}</td>
                                    <td class="text-end fs-13">{{ $rupiah($item['gaji_pokok']) }}</td>
                                    <td class="text-end fs-13 text-success">{{ $rupiah($item['total_tunjangan']) }}</td>
                                    <td class="text-end fs-13 text-danger">{{ $rupiah($item['total_potongan']) }}</td>
                                    <td class="text-end fs-13">{{ $rupiah($item['gaji_bruto']) }}</td>
                                    <td class="text-end fs-13 fw-semibold text-primary">{{ $rupiah($item['gaji_bersih']) }}</td>
                                    <td>@include('kepegawaian.partials.status-badge', ['status' => $item['status']])</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3" class="text-end">Akumulasi</th>
                                <th class="text-end">{{ $rupiah(array_sum(array_column($history, 'gaji_pokok'))) }}</th>
                                <th class="text-end">{{ $rupiah($totalTunjangan) }}</th>
                                <th class="text-end">{{ $rupiah($totalPotongan) }}</th>
                                <th class="text-end">{{ $rupiah($totalBruto) }}</th>
                                <th class="text-end">{{ $rupiah($totalBersih) }}</th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
