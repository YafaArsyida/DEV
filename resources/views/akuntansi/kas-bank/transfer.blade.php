@extends('template_akuntansi.v_template')
@section('content')

@php
    $rupiah = fn ($nilai) => 'Rp ' . number_format($nilai, 0, ',', '.');
@endphp

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">

        @include('akuntansi.partials.page-title', [
            'title' => 'Transfer Antar Kas/Bank',
            'section' => 'Kas & Bank',
            'subtitle' => 'Pemindahan dana antar rekening internal yayasan.',
        ])

        @include('akuntansi.partials.demo-notice', [
            'message' => 'Form transfer dan pratinjau jurnal masih berupa UI demonstrasi. Belum ada pemindahan saldo atau pencatatan jurnal.',
        ])

        <div class="row g-3 g-lg-4">
            <div class="col-xl-7">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header border-bottom">
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar-sm flex-shrink-0">
                                <div class="avatar-title bg-info-subtle text-info rounded-circle fs-20">
                                    <i class="ri-arrow-left-right-line"></i>
                                </div>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Detail Transfer</h6>
                                <small class="text-muted">Isi data transfer antar rekening.</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-3 p-lg-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Transfer</label>
                                <input type="date" class="form-control" value="2026-11-30">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Referensi Transaksi</label>
                                <input type="text" class="form-control" placeholder="Contoh: TRF/2026/11/0031">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Rekening Asal</label>
                                <select class="form-select">
                                    <option selected>Bank PPDB — 1-1102</option>
                                    <option>Bank Operasional Yayasan — 1-1101</option>
                                    <option>Kas Besar — 1-1001</option>
                                    <option>Kas Operasional — 1-1002</option>
                                </select>
                                <div class="d-flex align-items-center justify-content-between mt-2 fs-12">
                                    <span class="text-muted">Saldo tersedia</span>
                                    <span class="fw-semibold text-success">{{ $rupiah(166700000) }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Rekening Tujuan</label>
                                <select class="form-select">
                                    <option selected>Bank Operasional Yayasan — 1-1101</option>
                                    <option>Bank PPDB — 1-1102</option>
                                    <option>Kas Besar — 1-1001</option>
                                    <option>Kas Operasional — 1-1002</option>
                                </select>
                                <div class="d-flex align-items-center justify-content-between mt-2 fs-12">
                                    <span class="text-muted">Saldo saat ini</span>
                                    <span class="fw-semibold text-primary">{{ $rupiah(862500000) }}</span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Nominal Transfer</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" class="form-control" value="5.000.000">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Biaya Administrasi <span class="text-muted fw-normal">(opsional)</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" class="form-control" value="6.500">
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Deskripsi</label>
                                <textarea class="form-control" rows="2" placeholder="Contoh: Pemindahan dana operasional bulan November"></textarea>
                            </div>
                        </div>

                        <div class="alert alert-info border-0 rounded-4 fs-13 mt-3 mb-0">
                            <i class="ri-information-line align-middle me-1"></i>
                            Transfer antar rekening tidak menambah atau mengurangi total aset kas &amp; bank. Hanya biaya administrasi yang diakui sebagai beban.
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-3">
                            <button type="button" class="btn btn-light">Reset</button>
                            <button type="button" class="btn btn-primary" disabled>
                                <i class="ri-send-plane-line align-middle me-1"></i> Simpan Transfer (Demo)
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-5">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="fw-bold mb-1">Pratinjau Jurnal</h6>
                            <small class="text-muted">Pencatatan otomatis (ilustrasi)</small>
                        </div>
                        <span class="badge bg-warning-subtle text-warning">Demo</span>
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
                                            <span class="fw-semibold fs-13 d-block">Bank Operasional Yayasan</span>
                                            <small class="text-muted">1-1101 · Bank</small>
                                        </td>
                                        <td class="text-end fs-13 text-primary fw-semibold">{{ $rupiah(5000000) }}</td>
                                        <td class="text-end fs-13 text-muted">—</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <span class="fw-semibold fs-13 d-block">Bank PPDB</span>
                                            <small class="text-muted">1-1102 · Bank</small>
                                        </td>
                                        <td class="text-end fs-13 text-muted">—</td>
                                        <td class="text-end fs-13 text-danger fw-semibold">{{ $rupiah(5000000) }}</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <span class="fw-semibold fs-13 d-block">Beban Administrasi Bank</span>
                                            <small class="text-muted">6-2101 · Beban</small>
                                        </td>
                                        <td class="text-end fs-13 text-primary fw-semibold">{{ $rupiah(6500) }}</td>
                                        <td class="text-end fs-13 text-muted">—</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <span class="fw-semibold fs-13 d-block">Bank PPDB</span>
                                            <small class="text-muted">1-1102 · Bank</small>
                                        </td>
                                        <td class="text-end fs-13 text-muted">—</td>
                                        <td class="text-end fs-13 text-danger fw-semibold">{{ $rupiah(6500) }}</td>
                                    </tr>
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <th>Total</th>
                                        <th class="text-end">{{ $rupiah(5006500) }}</th>
                                        <th class="text-end">{{ $rupiah(5006500) }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-light-subtle border-top">
                        <div class="d-flex justify-content-between align-items-center fs-13">
                            <span class="text-muted">Saldo asal setelah transfer</span>
                            <span class="fw-semibold">{{ $rupiah(161693500) }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center fs-13 mt-1">
                            <span class="text-muted">Saldo tujuan setelah transfer</span>
                            <span class="fw-semibold">{{ $rupiah(867500000) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
