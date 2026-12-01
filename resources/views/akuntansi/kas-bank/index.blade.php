@extends('template_akuntansi.v_template')
@section('content')

@php
    $rupiah = fn ($nilai) => 'Rp ' . number_format($nilai, 0, ',', '.');

    $akun = [
        ['kode' => '1-1001', 'nama' => 'Kas Besar', 'jenis' => 'Kas', 'saldo_awal' => 150000000, 'saldo' => 185000000, 'status' => 'Aktif'],
        ['kode' => '1-1002', 'nama' => 'Kas Operasional', 'jenis' => 'Kas', 'saldo_awal' => 35000000, 'saldo' => 42500000, 'status' => 'Aktif'],
        ['kode' => '1-1003', 'nama' => 'Kas Donasi', 'jenis' => 'Kas', 'saldo_awal' => 25000000, 'saldo' => 27800000, 'status' => 'Aktif'],
        ['kode' => '1-1101', 'nama' => 'Bank Operasional Yayasan', 'jenis' => 'Bank', 'saldo_awal' => 800000000, 'saldo' => 862500000, 'status' => 'Aktif'],
        ['kode' => '1-1102', 'nama' => 'Bank PPDB', 'jenis' => 'Bank', 'saldo_awal' => 120000000, 'saldo' => 166700000, 'status' => 'Aktif'],
        ['kode' => '1-1103', 'nama' => 'Bank Cadangan', 'jenis' => 'Bank', 'saldo_awal' => 0, 'saldo' => 0, 'status' => 'Nonaktif'],
    ];
@endphp

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">

        @include('akuntansi.partials.page-title', [
            'title' => 'Daftar Kas & Bank',
            'section' => 'Kas & Bank',
            'subtitle' => 'Pengelolaan akun kas fisik dan rekening bank beserta akun COA masing-masing.',
        ])

        @include('akuntansi.partials.demo-notice', [
            'message' => 'Tabel, pencarian, filter, dan tombol tambah masih berupa tampilan demonstrasi. Belum ada penyimpanan data atau perubahan saldo.',
        ])

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header border-bottom">
                <div class="d-flex flex-column flex-xl-row align-items-xl-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                <i class="ri-wallet-3-line"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Akun Kas &amp; Bank</h6>
                            <small class="text-muted">Setiap kas/bank terhubung dengan satu akun COA.</small>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <div class="input-group" style="max-width: 220px;">
                            <span class="input-group-text bg-light border-end-0"><i class="ri-search-line"></i></span>
                            <input type="text" class="form-control border-start-0" placeholder="Cari kode / nama" aria-label="Cari akun">
                        </div>
                        <select class="form-select" style="max-width: 140px;" aria-label="Filter jenis akun">
                            <option value="">Semua Jenis</option>
                            <option value="kas">Kas</option>
                            <option value="bank">Bank</option>
                        </select>
                        <select class="form-select" style="max-width: 140px;" aria-label="Filter status akun">
                            <option value="">Semua Status</option>
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahKasBank">
                            <i class="ri-add-line align-middle me-1"></i> Tambah Kas/Bank
                        </button>
                    </div>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode Akun</th>
                                <th>Nama Akun</th>
                                <th>Jenis</th>
                                <th class="text-end">Saldo Awal</th>
                                <th class="text-end">Saldo Saat Ini</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($akun as $item)
                                @php
                                    $toneJenis = $item['jenis'] === 'Bank' ? 'primary' : 'success';
                                    $toneStatus = $item['status'] === 'Aktif' ? 'success' : 'secondary';
                                @endphp
                                <tr>
                                    <td><span class="badge bg-light text-body border">{{ $item['kode'] }}</span></td>
                                    <td>
                                        <span class="fw-semibold fs-13 d-block">{{ $item['nama'] }}</span>
                                        <small class="text-muted">Akun COA {{ $item['kode'] }}</small>
                                    </td>
                                    <td><span class="badge bg-{{ $toneJenis }}-subtle text-{{ $toneJenis }}">{{ $item['jenis'] }}</span></td>
                                    <td class="text-end fs-13">{{ $rupiah($item['saldo_awal']) }}</td>
                                    <td class="text-end fw-semibold fs-13">{{ $rupiah($item['saldo']) }}</td>
                                    <td><span class="badge bg-{{ $toneStatus }}-subtle text-{{ $toneStatus }}">{{ $item['status'] }}</span></td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('akuntansi.kas-bank.mutasi') }}"
                                                class="btn btn-sm btn-outline-primary" title="Lihat mutasi">
                                                <i class="ri-list-check-2"></i>
                                            </a>
                                            <a href="{{ route('akuntansi.laporan.buku-besar') }}"
                                                class="btn btn-sm btn-outline-info" title="Lihat buku besar">
                                                <i class="ri-book-open-line"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="text-center py-5">
                                            <div class="avatar-sm mx-auto mb-3">
                                                <div class="avatar-title bg-light text-muted rounded-circle fs-20">
                                                    <i class="ri-wallet-3-line"></i>
                                                </div>
                                            </div>
                                            <p class="text-muted mb-1">Belum ada akun kas atau bank.</p>
                                            <small class="text-muted">Tambahkan akun kas/bank pertama untuk mulai mencatat saldo.</small>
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
                    Setiap kas/bank memiliki akun COA sendiri sehingga mutasi dan buku besar dapat ditelusuri per rekening.
                </p>
            </div>
        </div>

    </div>
</div>

<div class="modal fade zoomIn" id="modalTambahKasBank" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom">
                <div>
                    <h5 class="modal-title mb-1">Tambah Kas/Bank</h5>
                    <p class="text-muted mb-0 fs-13">Form demonstrasi, belum tersambung ke penyimpanan data.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning border-0 rounded-4 fs-13 mb-3">
                    <i class="ri-information-line align-middle me-1"></i>
                    Form ini hanya ilustrasi tampilan. Tombol simpan dinonaktifkan.
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Kode Akun</label>
                        <input type="text" class="form-control" placeholder="1-11xx" value="1-1104">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Nama Akun</label>
                        <input type="text" class="form-control" placeholder="Contoh: Bank BSI Yayasan" value="Bank BSI Yayasan">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Jenis</label>
                        <select class="form-select">
                            <option>Kas</option>
                            <option selected>Bank</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Saldo Awal</label>
                        <input type="text" class="form-control" value="0">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select class="form-select">
                            <option selected>Aktif</option>
                            <option>Nonaktif</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Keterangan</label>
                        <textarea class="form-control" rows="2" placeholder="Catatan tambahan (opsional)"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" disabled>
                    <i class="ri-save-line align-middle me-1"></i> Simpan (Demo)
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
