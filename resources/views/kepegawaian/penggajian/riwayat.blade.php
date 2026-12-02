@extends('template_kepegawaian.v_template')
@section('content')

@php
    $rupiah = fn ($nilai) => 'Rp ' . number_format($nilai, 0, ',', '.');
    $totalBersih = array_sum(array_column($history, 'gaji_bersih'));
    $totalBruto = array_sum(array_column($history, 'gaji_bruto'));
    $totalPotongan = array_sum(array_column($history, 'total_potongan'));
    $totalPegawai = array_sum(array_column($history, 'jumlah_pegawai'));
@endphp

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">

        @include('kepegawaian.partials.page-title', [
            'title' => 'Riwayat Penggajian',
            'section' => 'Penggajian',
            'subtitle' => 'Histori penggajian per periode beserta rincian pegawai pada setiap periode.',
        ])

        @include('kepegawaian.partials.demo-notice', [
            'message' => 'Riwayat penggajian merupakan data simulasi. Belum ada pembayaran atau transaksi keuangan yang tercatat.',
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
                'label' => 'Akumulasi Gaji Bruto',
                'value' => $rupiah($totalBruto),
                'hint' => 'Seluruh periode',
                'icon' => 'ri-money-dollar-circle-line',
                'tone' => 'info',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Akumulasi Potongan',
                'value' => $rupiah($totalPotongan),
                'hint' => 'Seluruh periode',
                'icon' => 'ri-subtract-line',
                'tone' => 'danger',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Akumulasi Gaji Bersih',
                'value' => $rupiah($totalBersih),
                'hint' => $totalPegawai . ' baris penggajian',
                'icon' => 'ri-wallet-3-line',
                'tone' => 'success',
            ])
        </div>

        <div class="card border-0 shadow-sm rounded-4 mt-4">
            <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                            <i class="ri-history-line"></i>
                        </div>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Histori Penggajian per Periode</h6>
                        <small class="text-muted">Klik detail untuk melihat rincian seluruh pegawai pada periode tersebut.</small>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 60px;">No.</th>
                                <th>Periode</th>
                                <th class="text-center">Jumlah Pegawai</th>
                                <th class="text-end">Total Gaji Bruto</th>
                                <th class="text-end">Total Potongan</th>
                                <th class="text-end">Total Gaji Bersih</th>
                                <th>Tanggal Proses</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($history as $item)
                                <tr>
                                    <td class="text-muted fs-13">{{ $loop->iteration }}</td>
                                    <td class="fw-semibold fs-13">{{ $item['label'] }}</td>
                                    <td class="text-center fs-13">{{ $item['jumlah_pegawai'] }}</td>
                                    <td class="text-end fs-13">{{ $rupiah($item['gaji_bruto']) }}</td>
                                    <td class="text-end fs-13 text-danger">{{ $rupiah($item['total_potongan']) }}</td>
                                    <td class="text-end fs-13 fw-semibold text-success">{{ $rupiah($item['gaji_bersih']) }}</td>
                                    <td class="fs-13">{{ \Carbon\Carbon::parse($item['tanggal_proses'])->format('d M Y') }}</td>
                                    <td>@include('kepegawaian.partials.status-badge', ['status' => $item['status']])</td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-soft-primary" data-bs-toggle="modal"
                                            data-bs-target="#riwayatDetail{{ $item['periode'] }}">
                                            <i class="ri-eye-line"></i> Detail
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @foreach ($history as $item)
            <div class="modal fade" id="riwayatDetail{{ $item['periode'] }}" tabindex="-1" aria-hidden="true" wire:ignore.self>
                <div class="modal-dialog modal-xl modal-dialog-scrollable">
                    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                        <div class="modal-header bg-primary-subtle border-0">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-sm flex-shrink-0">
                                    <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                        <i class="ri-file-list-3-line"></i>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="modal-title mb-1">Rincian Penggajian {{ $item['label'] }}</h5>
                                    <p class="mb-0 fs-13 text-muted">{{ $item['jumlah_pegawai'] }} pegawai &bull; Diproses {{ \Carbon\Carbon::parse($item['tanggal_proses'])->format('d M Y') }}</p>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 50px;">No.</th>
                                            <th>Pegawai</th>
                                            <th>Jabatan</th>
                                            <th class="text-end">Gaji Pokok</th>
                                            <th class="text-end">Tunjangan</th>
                                            <th class="text-end">Potongan</th>
                                            <th class="text-end">Gaji Bersih</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($item['rows'] as $row)
                                            <tr>
                                                <td class="text-muted fs-13">{{ $loop->iteration }}</td>
                                                <td>
                                                    <span class="fw-semibold fs-13 d-block">{{ $row['pegawai'] }}</span>
                                                    <small class="text-muted">{{ $row['nip'] }}</small>
                                                </td>
                                                <td class="fs-13">{{ $row['jabatan'] }}</td>
                                                <td class="text-end fs-13">{{ $rupiah($row['gaji_pokok']) }}</td>
                                                <td class="text-end fs-13 text-success">{{ $rupiah($row['total_tunjangan']) }}</td>
                                                <td class="text-end fs-13 text-danger">{{ $rupiah($row['total_potongan']) }}</td>
                                                <td class="text-end fs-13 fw-semibold">{{ $rupiah($row['gaji_bersih']) }}</td>
                                                <td>@include('kepegawaian.partials.status-badge', ['status' => $row['status_proses']])</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="table-light">
                                        <tr>
                                            <th colspan="3" class="text-end">Total</th>
                                            <th class="text-end">{{ $rupiah($item['gaji_pokok']) }}</th>
                                            <th class="text-end">{{ $rupiah($item['total_tunjangan']) }}</th>
                                            <th class="text-end">{{ $rupiah($item['total_potongan']) }}</th>
                                            <th class="text-end">{{ $rupiah($item['gaji_bersih']) }}</th>
                                            <th></th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer border-0">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                            <a href="{{ route('kepegawaian.penggajian.slip', ['periode' => $item['periode']]) }}" class="btn btn-primary">
                                <i class="ri-file-text-line align-middle me-1"></i> Buka Slip Gaji
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

    </div>
</div>
@endsection
