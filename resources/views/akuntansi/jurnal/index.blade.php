@extends('template_akuntansi.v_template')
@section('content')

@php
    $rupiah = fn ($nilai) => 'Rp ' . number_format($nilai, 0, ',', '.');

    $jurnal = [
        ['tanggal' => '28 Nov 2026', 'nomor' => 'JU-2026-11-0042', 'deskripsi' => 'Penerimaan SPMB Gelombang 2', 'debit' => 12000000, 'kredit' => 12000000, 'status' => 'Posted'],
        ['tanggal' => '27 Nov 2026', 'nomor' => 'JU-2026-11-0041', 'deskripsi' => 'Pembayaran honor petugas kebersihan', 'debit' => 3750000, 'kredit' => 3750000, 'status' => 'Posted'],
        ['tanggal' => '25 Nov 2026', 'nomor' => 'JU-2026-11-0040', 'deskripsi' => 'Transfer antar rekening bank', 'debit' => 25000000, 'kredit' => 25000000, 'status' => 'Posted'],
        ['tanggal' => '22 Nov 2026', 'nomor' => 'JU-2026-11-0039', 'deskripsi' => 'Pembelian alat tulis kantor', 'debit' => 1750000, 'kredit' => 1750000, 'status' => 'Draft'],
        ['tanggal' => '20 Nov 2026', 'nomor' => 'JU-2026-11-0038', 'deskripsi' => 'Koreksi jurnal administrasi bank', 'debit' => 6500, 'kredit' => 6500, 'status' => 'Reversed'],
    ];
@endphp

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">

        @include('akuntansi.partials.page-title', [
            'title' => 'Jurnal Umum',
            'section' => 'Akuntansi',
            'subtitle' => 'Seluruh pencatatan akuntansi beserta status posting jurnal.',
        ])

        @include('akuntansi.partials.demo-notice', [
            'message' => 'Daftar jurnal, filter, dan detail jurnal masih berupa tampilan demonstrasi. Belum ada proses posting atau pembalik jurnal.',
        ])

        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-3 p-lg-4">
                <div class="row g-3 align-items-end">
                    <div class="col-xl-2 col-md-6">
                        <label class="form-label">Dari Tanggal</label>
                        <input type="date" class="form-control" value="2026-11-01">
                    </div>
                    <div class="col-xl-2 col-md-6">
                        <label class="form-label">Sampai Tanggal</label>
                        <input type="date" class="form-control" value="2026-11-30">
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <label class="form-label">Cari Nomor Jurnal</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="ri-search-line"></i></span>
                            <input type="text" class="form-control border-start-0" placeholder="Contoh: JU-2026-11-0042">
                        </div>
                    </div>
                    <div class="col-xl-2 col-md-6">
                        <label class="form-label">Status</label>
                        <select class="form-select">
                            <option selected>Semua Status</option>
                            <option>Draft</option>
                            <option>Posted</option>
                            <option>Reversed</option>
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

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="fw-bold mb-1">Daftar Jurnal</h6>
                    <small class="text-muted">Periode November 2026 · 5 jurnal ilustrasi</small>
                </div>
                <span class="badge bg-light text-body border">Ilustrasi</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Nomor Jurnal</th>
                                <th>Deskripsi</th>
                                <th class="text-end">Total Debit</th>
                                <th class="text-end">Total Kredit</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($jurnal as $row)
                                @php
                                    $tone = match ($row['status']) {
                                        'Posted' => 'success',
                                        'Draft' => 'warning',
                                        default => 'danger',
                                    };
                                @endphp
                                <tr>
                                    <td class="text-muted fs-13">{{ $row['tanggal'] }}</td>
                                    <td class="fs-13 fw-medium">{{ $row['nomor'] }}</td>
                                    <td class="fs-13">{{ $row['deskripsi'] }}</td>
                                    <td class="text-end fs-13 fw-semibold">{{ $rupiah($row['debit']) }}</td>
                                    <td class="text-end fs-13 fw-semibold">{{ $rupiah($row['kredit']) }}</td>
                                    <td><span class="badge bg-{{ $tone }}-subtle text-{{ $tone }}">{{ $row['status'] }}</span></td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-outline-primary"
                                            data-bs-toggle="modal" data-bs-target="#modalDetailJurnal">
                                            <i class="ri-eye-line align-middle"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="text-center py-5">
                                            <div class="avatar-sm mx-auto mb-3">
                                                <div class="avatar-title bg-light text-muted rounded-circle fs-20">
                                                    <i class="ri-book-2-line"></i>
                                                </div>
                                            </div>
                                            <p class="text-muted mb-1">Belum ada jurnal pada periode ini.</p>
                                            <small class="text-muted">Ubah rentang tanggal atau status untuk melihat jurnal lain.</small>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<div class="modal fade zoomIn" id="modalDetailJurnal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom">
                <div>
                    <h5 class="modal-title mb-1">Detail Jurnal — JU-2026-11-0042</h5>
                    <p class="text-muted mb-0 fs-13">28 Nov 2026 · Penerimaan SPMB Gelombang 2</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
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
                                    <span class="fw-semibold fs-13 d-block">Bank PPDB</span>
                                    <small class="text-muted">1-1102 · Bank</small>
                                </td>
                                <td class="text-end fs-13 fw-semibold text-primary">{{ $rupiah(120000) }}</td>
                                <td class="text-end fs-13 text-muted">—</td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="fw-semibold fs-13 d-block">Pendapatan Pendataan SPMB</span>
                                    <small class="text-muted">4-1001 · Pendapatan</small>
                                </td>
                                <td class="text-end fs-13 text-muted">—</td>
                                <td class="text-end fs-13 fw-semibold text-success">{{ $rupiah(120000) }}</td>
                            </tr>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th>Total</th>
                                <th class="text-end">{{ $rupiah(120000) }}</th>
                                <th class="text-end">{{ $rupiah(120000) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="alert alert-info border-0 rounded-0 fs-13 mb-0">
                    <i class="ri-information-line align-middle me-1"></i>
                    Detail jurnal ini hanya contoh tampilan. Belum ada aksi posting atau pembalik jurnal.
                </div>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" disabled>Posting (Demo)</button>
            </div>
        </div>
    </div>
</div>
@endsection
