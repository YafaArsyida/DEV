@extends('template_akuntansi.v_template')
@section('content')

@php
    $rupiah = fn ($nilai) => 'Rp ' . number_format($nilai, 0, ',', '.');

    $mutasiAkun = [
        ['tanggal' => '03 Nov 2026', 'nomor' => 'JU-2026-11-0121', 'deskripsi' => 'Penerimaan SPMB Gelombang 2', 'debit' => 12000000, 'kredit' => 0, 'saldo' => 112000000],
        ['tanggal' => '12 Nov 2026', 'nomor' => 'JU-2026-11-0128', 'deskripsi' => 'Transfer keluar ke Bank Operasional', 'debit' => 0, 'kredit' => 25000000, 'saldo' => 87000000],
        ['tanggal' => '14 Nov 2026', 'nomor' => 'JU-2026-11-0130', 'deskripsi' => 'Penerimaan pendaftaran ulang', 'debit' => 8500000, 'kredit' => 0, 'saldo' => 95500000],
        ['tanggal' => '20 Nov 2026', 'nomor' => 'JU-2026-11-0135', 'deskripsi' => 'Biaya administrasi bank', 'debit' => 0, 'kredit' => 6500, 'saldo' => 95493500],
        ['tanggal' => '28 Nov 2026', 'nomor' => 'JU-2026-11-0142', 'deskripsi' => 'Penerimaan SPMB Gelombang 2', 'debit' => 12000000, 'kredit' => 0, 'saldo' => 107493500],
    ];
@endphp

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">

        @include('akuntansi.partials.page-title', [
            'title' => 'Buku Besar',
            'section' => 'Akuntansi',
            'subtitle' => 'Mutasi dan saldo per akun COA pada periode laporan.',
        ])

        @include('akuntansi.partials.demo-notice', [
            'message' => 'Pemilihan akun dan periode masih berupa tampilan demonstrasi. Mutasi akun di bawah adalah contoh.',
        ])

        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-3 p-lg-4">
                <div class="row g-3 align-items-end">
                    <div class="col-xl-5 col-md-6">
                        <label class="form-label">Akun COA</label>
                        <select class="form-select">
                            <option selected>1-1102 · Bank PPDB</option>
                            <option>1-1101 · Bank Operasional Yayasan</option>
                            <option>1-1001 · Kas Besar</option>
                            <option>1-1002 · Kas Operasional</option>
                            <option>4-1001 · Pendapatan Pendataan SPMB</option>
                            <option>6-2001 · Beban Operasional Kantor</option>
                        </select>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <label class="form-label">Periode Laporan</label>
                        <input type="month" class="form-control" value="2026-11">
                    </div>
                    <div class="col-xl-2">
                        <button type="button" class="btn btn-primary w-100" disabled>
                            <i class="ri-filter-3-line align-middle me-1"></i> Tampilkan
                        </button>
                    </div>
                    <div class="col-xl-2">
                        <button type="button" class="btn btn-outline-secondary w-100" disabled>
                            <i class="ri-printer-line align-middle me-1"></i> Cetak
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 g-lg-4 mb-4">
            @include('akuntansi.partials.stat-card', [
                'label' => 'Saldo Awal',
                'value' => $rupiah(100000000),
                'hint' => 'Per 01 Nov 2026',
                'icon' => 'ri-play-circle-line',
                'tone' => 'secondary',
            ])
            @include('akuntansi.partials.stat-card', [
                'label' => 'Total Debit',
                'value' => $rupiah(32500000),
                'hint' => 'Mutasi debit periode ini',
                'icon' => 'ri-add-circle-line',
                'tone' => 'primary',
            ])
            @include('akuntansi.partials.stat-card', [
                'label' => 'Total Kredit',
                'value' => $rupiah(25006500),
                'hint' => 'Mutasi kredit periode ini',
                'icon' => 'ri-indeterminate-circle-line',
                'tone' => 'danger',
            ])
            @include('akuntansi.partials.stat-card', [
                'label' => 'Saldo Akhir',
                'value' => $rupiah(107493500),
                'hint' => 'Per 30 Nov 2026',
                'icon' => 'ri-wallet-3-line',
                'tone' => 'success',
            ])
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                            <i class="ri-book-open-line"></i>
                        </div>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Buku Besar — Bank PPDB</h6>
                        <small class="text-muted">1-1102 · Bank · November 2026</small>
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
                                <th>Nomor Jurnal</th>
                                <th>Deskripsi</th>
                                <th class="text-end">Debit</th>
                                <th class="text-end">Kredit</th>
                                <th class="text-end">Saldo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="table-light">
                                <td colspan="5" class="fw-semibold fs-13">Saldo awal periode</td>
                                <td class="text-end fw-semibold fs-13">{{ $rupiah(100000000) }}</td>
                            </tr>
                            @forelse ($mutasiAkun as $row)
                                <tr>
                                    <td class="text-muted fs-13">{{ $row['tanggal'] }}</td>
                                    <td class="fs-13 fw-medium">{{ $row['nomor'] }}</td>
                                    <td class="fs-13">{{ $row['deskripsi'] }}</td>
                                    <td class="text-end fs-13 text-primary fw-semibold">
                                        {{ $row['debit'] > 0 ? $rupiah($row['debit']) : '—' }}
                                    </td>
                                    <td class="text-end fs-13 text-danger fw-semibold">
                                        {{ $row['kredit'] > 0 ? $rupiah($row['kredit']) : '—' }}
                                    </td>
                                    <td class="text-end fs-13 fw-semibold">{{ $rupiah($row['saldo']) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="text-center py-5">
                                            <div class="avatar-sm mx-auto mb-3">
                                                <div class="avatar-title bg-light text-muted rounded-circle fs-20">
                                                    <i class="ri-book-open-line"></i>
                                                </div>
                                            </div>
                                            <p class="text-muted mb-1">Belum ada mutasi untuk akun ini.</p>
                                            <small class="text-muted">Pilih akun atau periode lain untuk melihat mutasi.</small>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3" class="text-end">Total mutasi</th>
                                <th class="text-end text-primary">{{ $rupiah(32500000) }}</th>
                                <th class="text-end text-danger">{{ $rupiah(25006500) }}</th>
                                <th class="text-end">{{ $rupiah(107493500) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-light-subtle border-top">
                <p class="fs-12 text-muted mb-0">
                    <i class="ri-information-line align-middle me-1"></i>
                    Buku besar menampilkan seluruh mutasi akun COA terpilih beserta saldo berjalan.
                </p>
            </div>
        </div>

    </div>
</div>
@endsection
