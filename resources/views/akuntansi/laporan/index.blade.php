@extends('template_akuntansi.v_template')
@section('content')

@php
    $laporan = [
        [
            'judul' => 'Neraca / Laporan Posisi Keuangan',
            'deskripsi' => 'Posisi aset, liabilitas, dan aset neto yayasan pada tanggal tertentu.',
            'icon' => 'ri-scales-3-line',
            'tone' => 'primary',
            'route' => null,
        ],
        [
            'judul' => 'Laporan Aktivitas / Laba Rugi',
            'deskripsi' => 'Pendapatan dan beban selama periode sesuai basis pelaporan yayasan.',
            'icon' => 'ri-line-chart-line',
            'tone' => 'success',
            'route' => null,
        ],
        [
            'judul' => 'Laporan Arus Kas',
            'deskripsi' => 'Arus kas dari aktivitas operasi, investasi, dan pendanaan.',
            'icon' => 'ri-exchange-funds-line',
            'tone' => 'info',
            'route' => null,
        ],
        [
            'judul' => 'Neraca Saldo',
            'deskripsi' => 'Daftar saldo debit dan kredit seluruh akun COA pada akhir periode.',
            'icon' => 'ri-table-line',
            'tone' => 'warning',
            'route' => null,
        ],
        [
            'judul' => 'Buku Besar',
            'deskripsi' => 'Rincian mutasi dan saldo berjalan per akun COA.',
            'icon' => 'ri-book-open-line',
            'tone' => 'secondary',
            'route' => 'akuntansi.laporan.buku-besar',
        ],
        [
            'judul' => 'Rekap Kas & Bank',
            'deskripsi' => 'Ringkasan saldo dan pergerakan seluruh kas dan rekening bank.',
            'icon' => 'ri-wallet-3-line',
            'tone' => 'danger',
            'route' => 'akuntansi.kas-bank.ringkasan',
        ],
    ];
@endphp

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">

        @include('akuntansi.partials.page-title', [
            'title' => 'Laporan Keuangan',
            'section' => 'Laporan',
            'subtitle' => 'Pusat laporan keuangan yayasan beserta parameter periode.',
        ])

        @include('akuntansi.partials.demo-notice', [
            'message' => 'Laporan belum dihasilkan dari data pembukuan. Tombol Lihat dan Cetak di bawah bersifat tampilan demonstrasi.',
        ])

        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                            <i class="ri-filter-3-line"></i>
                        </div>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Parameter Laporan</h6>
                        <small class="text-muted">Tentukan periode laporan yang akan ditampilkan.</small>
                    </div>
                </div>
            </div>
            <div class="card-body p-3 p-lg-4">
                <div class="row g-3 align-items-end">
                    <div class="col-xl-3 col-md-6">
                        <label class="form-label">Jenis Periode</label>
                        <select class="form-select">
                            <option selected>Bulanan</option>
                            <option>Triwulan</option>
                            <option>Semester</option>
                            <option>Tahunan</option>
                        </select>
                    </div>
                    <div class="col-xl-2 col-md-6">
                        <label class="form-label">Tahun</label>
                        <select class="form-select">
                            <option selected>2026</option>
                            <option>2025</option>
                            <option>2024</option>
                        </select>
                    </div>
                    <div class="col-xl-2 col-md-6">
                        <label class="form-label">Tanggal Awal</label>
                        <input type="date" class="form-control" value="2026-11-01">
                    </div>
                    <div class="col-xl-2 col-md-6">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date" class="form-control" value="2026-11-30">
                    </div>
                    <div class="col-xl-3">
                        <button type="button" class="btn btn-primary w-100" disabled>
                            <i class="ri-refresh-line align-middle me-1"></i> Terapkan Parameter
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 g-lg-4">
            @foreach ($laporan as $item)
                <div class="col-xl-4 col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-3 p-lg-4 d-flex flex-column">
                            <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
                                <div class="avatar-md flex-shrink-0">
                                    <div class="avatar-title bg-{{ $item['tone'] }}-subtle text-{{ $item['tone'] }} rounded-3 fs-22">
                                        <i class="{{ $item['icon'] }}"></i>
                                    </div>
                                </div>
                                @if ($item['route'])
                                    <span class="badge bg-success-subtle text-success">Tersedia</span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning">Demo</span>
                                @endif
                            </div>

                            <h6 class="fw-bold mb-2">{{ $item['judul'] }}</h6>
                            <p class="text-muted fs-13 flex-grow-1">{{ $item['deskripsi'] }}</p>

                            <div class="d-flex gap-2 mt-2">
                                @if ($item['route'])
                                    <a href="{{ route($item['route']) }}" class="btn btn-sm btn-primary flex-fill">
                                        <i class="ri-eye-line align-middle me-1"></i> Lihat
                                    </a>
                                @else
                                    <button type="button" class="btn btn-sm btn-primary flex-fill" disabled>
                                        <i class="ri-eye-line align-middle me-1"></i> Lihat
                                    </button>
                                @endif
                                <button type="button" class="btn btn-sm btn-outline-secondary flex-fill" disabled>
                                    <i class="ri-printer-line align-middle me-1"></i> Cetak
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="alert alert-light border rounded-4 mt-4 mb-0 d-flex align-items-start gap-2">
            <i class="ri-information-line fs-18 text-primary mt-1"></i>
            <p class="fs-12 text-muted mb-0">
                Tombol <strong>Cetak</strong> belum aktif. Laporan akan dihasilkan setelah modul akuntansi
                terhubung dengan data pembukuan pada tahap berikutnya.
            </p>
        </div>

    </div>
</div>
@endsection
