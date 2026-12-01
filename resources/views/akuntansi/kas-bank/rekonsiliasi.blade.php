@extends('template_akuntansi.v_template')
@section('content')

@php
    $rupiah = fn ($nilai) => 'Rp ' . number_format($nilai, 0, ',', '.');

    $barisRekonsiliasi = [
        ['tanggal' => '18 Nov 2026', 'nomor' => 'TRX-2026-11-0135', 'deskripsi' => 'Pembayaran operasional via transfer', 'nominal' => 3750000, 'status' => 'Cocok'],
        ['tanggal' => '20 Nov 2026', 'nomor' => 'TRX-2026-11-0137', 'deskripsi' => 'Setoran tunai belum tercatat di pembukuan', 'nominal' => 2500000, 'status' => 'Belum Cocok'],
        ['tanggal' => '22 Nov 2026', 'nomor' => 'TRX-2026-11-0138', 'deskripsi' => 'Biaya administrasi bank belum dicatat', 'nominal' => 6500, 'status' => 'Belum Cocok'],
        ['tanggal' => '25 Nov 2026', 'nomor' => 'TRX-2026-11-0139', 'deskripsi' => 'Transfer internal belum direkonsiliasi', 'nominal' => 25000000, 'status' => 'Belum Direkonsiliasi'],
        ['tanggal' => '28 Nov 2026', 'nomor' => 'TRX-2026-11-0142', 'deskripsi' => 'Penerimaan SPMB Gelombang 2', 'nominal' => 12000000, 'status' => 'Cocok'],
    ];
@endphp

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">

        @include('akuntansi.partials.page-title', [
            'title' => 'Rekonsiliasi',
            'section' => 'Kas & Bank',
            'subtitle' => 'Pencocokan saldo pembukuan dengan rekening koran bank.',
        ])

        @include('akuntansi.partials.demo-notice', [
            'message' => 'Integrasi rekening koran belum tersedia. Saldo dan status di bawah adalah contoh untuk menggambarkan alur rekonsiliasi.',
        ])

        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-3 p-lg-4">
                <div class="row g-3 align-items-end">
                    <div class="col-xl-3 col-md-6">
                        <label class="form-label">Rekening</label>
                        <select class="form-select">
                            <option selected>Bank Operasional Yayasan — 1-1101</option>
                            <option>Bank PPDB — 1-1102</option>
                            <option>Kas Besar — 1-1001</option>
                            <option>Kas Operasional — 1-1002</option>
                        </select>
                    </div>
                    <div class="col-xl-2 col-md-6">
                        <label class="form-label">Periode</label>
                        <input type="month" class="form-control" value="2026-11">
                    </div>
                    <div class="col-xl-2 col-md-6">
                        <label class="form-label">Saldo Pembukuan</label>
                        <input type="text" class="form-control" value="180.000.000" readonly>
                    </div>
                    <div class="col-xl-2 col-md-6">
                        <label class="form-label">Saldo Rekening Koran</label>
                        <input type="text" class="form-control" value="180.250.000">
                    </div>
                    <div class="col-xl-3">
                        <button type="button" class="btn btn-primary w-100" disabled>
                            <i class="ri-refresh-line align-middle me-1"></i> Mulai Rekonsiliasi
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 g-lg-4 mb-4">
            @include('akuntansi.partials.stat-card', [
                'label' => 'Saldo Menurut Pembukuan',
                'value' => $rupiah(180000000),
                'hint' => 'Bank Operasional Yayasan',
                'icon' => 'ri-book-2-line',
                'tone' => 'primary',
            ])
            @include('akuntansi.partials.stat-card', [
                'label' => 'Saldo Rekening Koran',
                'value' => $rupiah(180250000),
                'hint' => 'Per 30 Nov 2026',
                'icon' => 'ri-bank-line',
                'tone' => 'info',
            ])
            @include('akuntansi.partials.stat-card', [
                'label' => 'Selisih Saldo',
                'value' => $rupiah(250000),
                'hint' => 'Perlu ditelusuri',
                'icon' => 'ri-scales-3-line',
                'tone' => 'danger',
            ])
            @include('akuntansi.partials.stat-card', [
                'label' => 'Status Rekonsiliasi',
                'value' => 'Belum Cocok',
                'hint' => '2 transaksi belum cocok',
                'icon' => 'ri-error-warning-line',
                'tone' => 'warning',
            ])
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header border-bottom d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
                <div>
                    <h6 class="fw-bold mb-1">Transaksi Belum Cocok</h6>
                    <small class="text-muted">Daftar transaksi yang perlu diverifikasi pada periode rekonsiliasi.</small>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge bg-success-subtle text-success">Cocok</span>
                    <span class="badge bg-warning-subtle text-warning">Belum Cocok</span>
                    <span class="badge bg-secondary-subtle text-secondary">Belum Direkonsiliasi</span>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Nomor Transaksi</th>
                                <th>Deskripsi</th>
                                <th class="text-end">Nominal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($barisRekonsiliasi as $row)
                                @php
                                    $tone = match ($row['status']) {
                                        'Cocok' => 'success',
                                        'Belum Cocok' => 'warning',
                                        default => 'secondary',
                                    };
                                @endphp
                                <tr>
                                    <td class="text-muted fs-13">{{ $row['tanggal'] }}</td>
                                    <td class="fs-13 fw-medium">{{ $row['nomor'] }}</td>
                                    <td class="fs-13">{{ $row['deskripsi'] }}</td>
                                    <td class="text-end fs-13 fw-semibold">{{ $rupiah($row['nominal']) }}</td>
                                    <td><span class="badge bg-{{ $tone }}-subtle text-{{ $tone }}">{{ $row['status'] }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="text-center py-5">
                                            <div class="avatar-sm mx-auto mb-3">
                                                <div class="avatar-title bg-light text-muted rounded-circle fs-20">
                                                    <i class="ri-checkbox-circle-line"></i>
                                                </div>
                                            </div>
                                            <p class="text-muted mb-1">Tidak ada transaksi yang perlu direkonsiliasi.</p>
                                            <small class="text-muted">Seluruh transaksi pada periode ini sudah cocok.</small>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-light-subtle border-top">
                <p class="fs-12 text-muted mb-0">
                    <i class="ri-information-line align-middle me-1"></i>
                    Rekonsiliasi belum terhubung dengan rekening koran. Tahap ini hanya menampilkan alur pencocokan secara visual.
                </p>
            </div>
        </div>

    </div>
</div>
@endsection
