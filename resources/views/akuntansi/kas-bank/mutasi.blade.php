@extends('template_akuntansi.v_template')
@section('content')

@php
    $rupiah = fn ($nilai) => 'Rp ' . number_format($nilai, 0, ',', '.');

    $mutasi = [
        ['tanggal' => '03 Nov 2026', 'nomor' => 'TRX-2026-11-0121', 'deskripsi' => 'Penerimaan SPMB Gelombang 2', 'jenis' => 'Masuk', 'masuk' => 12000000, 'keluar' => 0, 'saldo' => 162000000],
        ['tanggal' => '07 Nov 2026', 'nomor' => 'TRX-2026-11-0124', 'deskripsi' => 'Penerimaan donasi komite sekolah', 'jenis' => 'Masuk', 'masuk' => 8500000, 'keluar' => 0, 'saldo' => 170500000],
        ['tanggal' => '12 Nov 2026', 'nomor' => 'TRX-2026-11-0128', 'deskripsi' => 'Transfer masuk dari Bank PPDB', 'jenis' => 'Transfer Masuk', 'masuk' => 25000000, 'keluar' => 0, 'saldo' => 195500000],
        ['tanggal' => '15 Nov 2026', 'nomor' => 'TRX-2026-11-0131', 'deskripsi' => 'Transfer keluar ke Bank Operasional', 'jenis' => 'Transfer Keluar', 'masuk' => 0, 'keluar' => 10000000, 'saldo' => 185500000],
        ['tanggal' => '18 Nov 2026', 'nomor' => 'TRX-2026-11-0135', 'deskripsi' => 'Pembayaran operasional kantor', 'jenis' => 'Keluar', 'masuk' => 0, 'keluar' => 3750000, 'saldo' => 181750000],
        ['tanggal' => '22 Nov 2026', 'nomor' => 'TRX-2026-11-0138', 'deskripsi' => 'Pembelian alat tulis kantor', 'jenis' => 'Keluar', 'masuk' => 0, 'keluar' => 1750000, 'saldo' => 180000000],
    ];
@endphp

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">

        @include('akuntansi.partials.page-title', [
            'title' => 'Mutasi Kas & Bank',
            'section' => 'Kas & Bank',
            'subtitle' => 'Pergerakan dana pada rekening kas/bank terpilih beserta saldo berjalan.',
        ])

        @include('akuntansi.partials.demo-notice', [
            'message' => 'Pemilihan rekening dan filter tanggal masih berupa tampilan demonstrasi. Data mutasi di bawah adalah contoh.',
        ])

        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-3 p-lg-4">
                <div class="row g-3 align-items-end">
                    <div class="col-xl-4 col-md-6">
                        <label class="form-label">Akun Kas/Bank</label>
                        <select class="form-select">
                            <option selected>Kas Besar — 1-1001</option>
                            <option>Kas Operasional — 1-1002</option>
                            <option>Kas Donasi — 1-1003</option>
                            <option>Bank Operasional Yayasan — 1-1101</option>
                            <option>Bank PPDB — 1-1102</option>
                        </select>
                    </div>
                    <div class="col-xl-2 col-md-6">
                        <label class="form-label">Dari Tanggal</label>
                        <input type="date" class="form-control" value="2026-11-01">
                    </div>
                    <div class="col-xl-2 col-md-6">
                        <label class="form-label">Sampai Tanggal</label>
                        <input type="date" class="form-control" value="2026-11-30">
                    </div>
                    <div class="col-xl-2 col-md-6">
                        <label class="form-label">Jenis Transaksi</label>
                        <select class="form-select">
                            <option selected>Semua Jenis</option>
                            <option>Masuk</option>
                            <option>Keluar</option>
                            <option>Transfer Masuk</option>
                            <option>Transfer Keluar</option>
                        </select>
                    </div>
                    <div class="col-xl-2">
                        <button type="button" class="btn btn-primary w-100" disabled>
                            <i class="ri-filter-3-line align-middle me-1"></i> Tampilkan
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 g-lg-4 mb-4">
            @include('akuntansi.partials.stat-card', [
                'label' => 'Saldo Awal',
                'value' => $rupiah(150000000),
                'hint' => 'Per 01 Nov 2026',
                'icon' => 'ri-play-circle-line',
                'tone' => 'secondary',
            ])
            @include('akuntansi.partials.stat-card', [
                'label' => 'Total Masuk',
                'value' => $rupiah(45500000),
                'hint' => 'Penerimaan dan transfer masuk',
                'icon' => 'ri-arrow-up-circle-line',
                'tone' => 'success',
            ])
            @include('akuntansi.partials.stat-card', [
                'label' => 'Total Keluar',
                'value' => $rupiah(15500000),
                'hint' => 'Pengeluaran dan transfer keluar',
                'icon' => 'ri-arrow-down-circle-line',
                'tone' => 'danger',
            ])
            @include('akuntansi.partials.stat-card', [
                'label' => 'Saldo Akhir',
                'value' => $rupiah(180000000),
                'hint' => 'Per 30 Nov 2026',
                'icon' => 'ri-wallet-3-line',
                'tone' => 'primary',
            ])
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                            <i class="ri-list-check-2"></i>
                        </div>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Mutasi Kas Besar</h6>
                        <small class="text-muted">1-1001 · Kas · Periode November 2026</small>
                    </div>
                </div>
                <span class="badge bg-light text-body border">Contoh data</span>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Nomor Transaksi</th>
                                <th>Deskripsi</th>
                                <th class="text-end">Masuk</th>
                                <th class="text-end">Keluar</th>
                                <th class="text-end">Saldo Berjalan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($mutasi as $row)
                                @php
                                    $tone = match ($row['jenis']) {
                                        'Masuk' => 'success',
                                        'Keluar' => 'danger',
                                        'Transfer Masuk' => 'info',
                                        default => 'warning',
                                    };
                                @endphp
                                <tr>
                                    <td class="text-muted fs-13">{{ $row['tanggal'] }}</td>
                                    <td><span class="fs-13 fw-medium">{{ $row['nomor'] }}</span></td>
                                    <td>
                                        <span class="fs-13 d-block">{{ $row['deskripsi'] }}</span>
                                        <span class="badge bg-{{ $tone }}-subtle text-{{ $tone }} mt-1">{{ $row['jenis'] }}</span>
                                    </td>
                                    <td class="text-end fw-semibold fs-13 text-success">
                                        {{ $row['masuk'] > 0 ? $rupiah($row['masuk']) : '—' }}
                                    </td>
                                    <td class="text-end fw-semibold fs-13 text-danger">
                                        {{ $row['keluar'] > 0 ? $rupiah($row['keluar']) : '—' }}
                                    </td>
                                    <td class="text-end fw-semibold fs-13">{{ $rupiah($row['saldo']) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="text-center py-5">
                                            <div class="avatar-sm mx-auto mb-3">
                                                <div class="avatar-title bg-light text-muted rounded-circle fs-20">
                                                    <i class="ri-inbox-line"></i>
                                                </div>
                                            </div>
                                            <p class="text-muted mb-1">Belum ada mutasi pada periode ini.</p>
                                            <small class="text-muted">Ubah rekening atau rentang tanggal untuk melihat data lain.</small>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3" class="text-end">Total</th>
                                <th class="text-end text-success">{{ $rupiah(45500000) }}</th>
                                <th class="text-end text-danger">{{ $rupiah(15500000) }}</th>
                                <th class="text-end">{{ $rupiah(180000000) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
