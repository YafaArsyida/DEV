@extends('template_akuntansi.v_template')
@section('content')

@php
    $rupiah = fn ($nilai) => 'Rp ' . number_format($nilai, 0, ',', '.');

    $riwayat = [
        ['tanggal' => '27 Nov 2026', 'nomor' => 'TRX-2026-11-0141', 'jenis' => 'Honor Petugas', 'rekening' => 'Kas Operasional', 'nominal' => 3750000, 'status' => 'Posted'],
        ['tanggal' => '24 Nov 2026', 'nomor' => 'TRX-2026-11-0138', 'jenis' => 'Pembelian ATK', 'rekening' => 'Kas Besar', 'nominal' => 1750000, 'status' => 'Posted'],
        ['tanggal' => '20 Nov 2026', 'nomor' => 'TRX-2026-11-0135', 'jenis' => 'Beban Operasional Kantor', 'rekening' => 'Bank Operasional Yayasan', 'nominal' => 5250000, 'status' => 'Draft'],
        ['tanggal' => '12 Nov 2026', 'nomor' => 'TRX-2026-11-0129', 'jenis' => 'Biaya Administrasi Bank', 'rekening' => 'Bank PPDB', 'nominal' => 6500, 'status' => 'Posted'],
    ];
@endphp

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">

        @include('akuntansi.partials.page-title', [
            'title' => 'Transaksi Pengeluaran',
            'section' => 'Transaksi',
            'subtitle' => 'Pencatatan pengeluaran kas dan bank beserta jurnal otomatis.',
        ])

        <div class="d-flex flex-wrap justify-content-end gap-2 mb-3">
            <a href="{{ route('keuangan.transaksi.pengeluaran') }}" class="btn btn-outline-primary btn-sm">
                <i class="ri-external-link-line align-middle me-1"></i> Buka transaksi aktif
            </a>
        </div>

        @include('akuntansi.partials.demo-notice', [
            'message' => 'Halaman ini adalah tampilan statis untuk modul Akuntansi. Transaksi pengeluaran yang aktif tetap berada pada modul Keuangan dan tidak diubah.',
        ])

        <div class="row g-3 g-lg-4">
            <div class="col-xxl-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header border-bottom">
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar-sm flex-shrink-0">
                                <div class="avatar-title bg-danger-subtle text-danger rounded-circle fs-20">
                                    <i class="ri-arrow-down-circle-line"></i>
                                </div>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Input Pengeluaran</h6>
                                <small class="text-muted">Form demonstrasi tanpa penyimpanan.</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-3 p-lg-4">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Tanggal</label>
                                <input type="date" class="form-control" value="2026-11-30">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Jenis Pengeluaran</label>
                                <select class="form-select">
                                    <option selected>Beban Operasional Kantor</option>
                                    <option>Honor Pegawai</option>
                                    <option>Pembelian Aset</option>
                                    <option>Biaya Administrasi Bank</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Metode Pembayaran</label>
                                <select class="form-select">
                                    <option selected>Kas Operasional — 1-1002</option>
                                    <option>Kas Besar — 1-1001</option>
                                    <option>Bank Operasional Yayasan — 1-1101</option>
                                    <option>Bank PPDB — 1-1102</option>
                                </select>
                                <div class="d-flex justify-content-between align-items-center mt-2 fs-12">
                                    <span class="text-muted">Saldo rekening</span>
                                    <span class="fw-semibold text-success">{{ $rupiah(42500000) }}</span>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Nominal</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" class="form-control" value="3.750.000">
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Deskripsi</label>
                                <textarea class="form-control" rows="2" placeholder="Contoh: Pembayaran honor petugas kebersihan"></textarea>
                            </div>
                        </div>

                        <button type="button" class="btn btn-danger w-100 mt-3" disabled>
                            <i class="ri-save-line align-middle me-1"></i> Simpan Pengeluaran (Demo)
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-xxl-8">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                        <h6 class="fw-bold mb-0">Pratinjau Jurnal Otomatis</h6>
                        <span class="badge bg-danger-subtle text-danger">Pengeluaran</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Akun</th>
                                        <th class="text-end">Debit</th>
                                        <th class="text-end">Kredit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <span class="fw-semibold fs-13 d-block">Beban Operasional Kantor</span>
                                            <small class="text-muted">6-2001 · Beban</small>
                                        </td>
                                        <td class="text-end fs-13 fw-semibold text-primary">{{ $rupiah(3750000) }}</td>
                                        <td class="text-end fs-13 text-muted">—</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <span class="fw-semibold fs-13 d-block">Kas Operasional</span>
                                            <small class="text-muted">1-1002 · Kas</small>
                                        </td>
                                        <td class="text-end fs-13 text-muted">—</td>
                                        <td class="text-end fs-13 fw-semibold text-danger">{{ $rupiah(3750000) }}</td>
                                    </tr>
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <th>Total</th>
                                        <th class="text-end">{{ $rupiah(3750000) }}</th>
                                        <th class="text-end">{{ $rupiah(3750000) }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="fw-bold mb-1">Riwayat Transaksi Pengeluaran</h6>
                            <small class="text-muted">Contoh pengeluaran terakhir.</small>
                        </div>
                        <span class="badge bg-light text-body border">Ilustrasi</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Transaksi</th>
                                        <th>Rekening</th>
                                        <th class="text-end">Nominal</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($riwayat as $row)
                                        @php
                                            $tone = $row['status'] === 'Posted' ? 'success' : 'warning';
                                        @endphp
                                        <tr>
                                            <td class="text-muted fs-13">{{ $row['tanggal'] }}</td>
                                            <td>
                                                <span class="fw-semibold fs-13 d-block">{{ $row['jenis'] }}</span>
                                                <small class="text-muted">{{ $row['nomor'] }}</small>
                                            </td>
                                            <td class="fs-13">{{ $row['rekening'] }}</td>
                                            <td class="text-end fs-13 fw-semibold text-danger">{{ $rupiah($row['nominal']) }}</td>
                                            <td><span class="badge bg-{{ $tone }}-subtle text-{{ $tone }}">{{ $row['status'] }}</span></td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-5">Belum ada transaksi pengeluaran.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
