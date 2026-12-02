@extends('template_kepegawaian.v_template')
@section('content')

@php
    $rupiah = fn ($nilai) => 'Rp ' . number_format($nilai, 0, ',', '.');
@endphp

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">

        <div class="no-print">
            @include('kepegawaian.partials.page-title', [
                'title' => 'Slip Gaji',
                'section' => 'Penggajian',
                'subtitle' => 'Pilih periode dan pegawai untuk menampilkan preview slip gaji.',
            ])

            @include('kepegawaian.partials.demo-notice', [
                'message' => 'Slip gaji ini adalah dokumen simulasi. Nilai, tanggal pembayaran, dan tanda tangan belum berasal dari proses resmi.',
            ])
        </div>

        <div class="card border-0 shadow-sm rounded-4 slip-filter no-print mb-4">
            <div class="card-body p-3 p-lg-4">
                <form method="GET" action="{{ route('kepegawaian.penggajian.slip') }}" class="d-flex flex-column flex-xl-row align-items-xl-end justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                <i class="ri-file-text-line"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Pilih Slip Gaji</h6>
                            <p class="text-muted fs-13 mb-0">Slip mengikuti data pengaturan gaji dan proses penggajian.</p>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap align-items-end gap-2">
                        <div>
                            <label class="form-label fs-12 text-muted mb-1">Periode</label>
                            <select name="periode" class="form-select" style="min-width: 190px;">
                                @foreach ($periodes as $item)
                                    <option value="{{ $item['kode'] }}" {{ $item['kode'] === $periode ? 'selected' : '' }}>{{ $item['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label fs-12 text-muted mb-1">Pegawai</label>
                            <select name="pegawai" class="form-select" style="min-width: 250px;">
                                @foreach ($pegawaiList as $employee)
                                    <option value="{{ $employee['id'] }}" {{ (int) $pegawaiId === (int) $employee['id'] ? 'selected' : '' }}>
                                        {{ $employee['nama'] }} &mdash; {{ $employee['jabatan'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-eye-line align-middle me-1"></i> Tampilkan
                        </button>
                        <button type="button" class="btn btn-success" onclick="window.print()">
                            <i class="ri-printer-line align-middle me-1"></i> Cetak Slip Gaji
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @if ($slip)
            <div class="row justify-content-center">
                <div class="col-xxl-9 col-xl-10">
                    <div class="card border-0 shadow-sm rounded-4 slip-card">
                        <div class="card-body p-4 p-lg-5">

                            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 pb-4 border-bottom">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ asset('assets/logo/atas.jpg') }}" alt="Logo Sekolah" height="48">
                                    <div>
                                        <h4 class="fw-bold mb-1">TemanSekolah</h4>
                                        <p class="text-muted fs-13 mb-0">Jl. Pendidikan No. 1, Jakarta &bull; (021) 555-0123</p>
                                    </div>
                                </div>
                                <div class="text-md-end">
                                    <h5 class="fw-bold text-uppercase mb-1">Slip Gaji Pegawai</h5>
                                    <p class="text-muted fs-13 mb-0">Periode {{ $slip['periode_label'] }}</p>
                                    <span class="badge bg-primary-subtle text-primary mt-2">Dokumen Simulasi</span>
                                </div>
                            </div>

                            <div class="row g-4 py-4">
                                <div class="col-md-6">
                                    <h6 class="fw-bold text-uppercase fs-12 text-muted mb-3">Identitas Pegawai</h6>
                                    <ul class="list-unstyled mb-0 fs-13">
                                        <li class="d-flex justify-content-between py-1"><span class="text-muted">Nama</span><span class="fw-semibold text-end">{{ $slip['pegawai'] }}</span></li>
                                        <li class="d-flex justify-content-between py-1"><span class="text-muted">NIP</span><span class="fw-medium">{{ $slip['nip'] }}</span></li>
                                        <li class="d-flex justify-content-between py-1"><span class="text-muted">Jabatan</span><span class="fw-medium text-end">{{ $slip['jabatan'] }}</span></li>
                                        <li class="d-flex justify-content-between py-1"><span class="text-muted">Unit Kerja</span><span class="fw-medium text-end">{{ $slip['unit_kerja'] }}</span></li>
                                        <li class="d-flex justify-content-between py-1"><span class="text-muted">Status Kepegawaian</span><span class="fw-medium text-end">{{ $slip['status_kepegawaian'] }}</span></li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="fw-bold text-uppercase fs-12 text-muted mb-3">Informasi Pembayaran</h6>
                                    <ul class="list-unstyled mb-0 fs-13">
                                        <li class="d-flex justify-content-between py-1"><span class="text-muted">Periode</span><span class="fw-medium">{{ $slip['periode_label'] }}</span></li>
                                        <li class="d-flex justify-content-between py-1"><span class="text-muted">Tanggal Pembayaran</span><span class="fw-medium">{{ $slip['tanggal_pembayaran'] }}</span></li>
                                        <li class="d-flex justify-content-between py-1"><span class="text-muted">Bank</span><span class="fw-medium">{{ $slip['bank'] }}</span></li>
                                        <li class="d-flex justify-content-between py-1"><span class="text-muted">No. Rekening</span><span class="fw-medium">{{ $slip['no_rekening'] }}</span></li>
                                        <li class="d-flex justify-content-between py-1"><span class="text-muted">Status Proses</span><span class="fw-medium">{{ $slip['status_proses'] }}</span></li>
                                    </ul>
                                </div>
                            </div>

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="border rounded-4 overflow-hidden">
                                        <div class="bg-success-subtle px-3 py-2">
                                            <h6 class="fw-bold mb-0 fs-13 text-success">PENDAPATAN</h6>
                                        </div>
                                        <table class="table table-sm mb-0">
                                            <tbody>
                                                <tr>
                                                    <td class="text-muted fs-13">Gaji Pokok</td>
                                                    <td class="text-end fs-13 fw-medium">{{ $rupiah($slip['gaji_pokok']) }}</td>
                                                </tr>
                                                @foreach ($slip['tunjangan'] as $nama => $nilai)
                                                    <tr>
                                                        <td class="text-muted fs-13">{{ $nama }}</td>
                                                        <td class="text-end fs-13 fw-medium">{{ $rupiah($nilai) }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot class="table-light">
                                                <tr>
                                                    <th class="fs-13">Total Pendapatan</th>
                                                    <th class="text-end fs-13">{{ $rupiah($slip['gaji_bruto']) }}</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="border rounded-4 overflow-hidden">
                                        <div class="bg-danger-subtle px-3 py-2">
                                            <h6 class="fw-bold mb-0 fs-13 text-danger">POTONGAN</h6>
                                        </div>
                                        <table class="table table-sm mb-0">
                                            <tbody>
                                                @foreach ($slip['potongan'] as $nama => $nilai)
                                                    <tr>
                                                        <td class="text-muted fs-13">{{ $nama }}</td>
                                                        <td class="text-end fs-13 fw-medium">{{ $rupiah($nilai) }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot class="table-light">
                                                <tr>
                                                    <th class="fs-13">Total Potongan</th>
                                                    <th class="text-end fs-13">{{ $rupiah($slip['total_potongan']) }}</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-success border-0 rounded-4 mt-4 mb-0">
                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
                                    <div>
                                        <p class="text-uppercase fw-medium fs-12 mb-1">Gaji Bersih Diterima</p>
                                        <h3 class="fw-bold mb-0 text-success">{{ $rupiah($slip['gaji_bersih']) }}</h3>
                                    </div>
                                    <div class="text-md-end fs-13 text-muted">
                                        <div>Gaji Bruto: <strong>{{ $rupiah($slip['gaji_bruto']) }}</strong></div>
                                        <div>Total Potongan: <strong>{{ $rupiah($slip['total_potongan']) }}</strong></div>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-4 mt-4 pt-4 border-top">
                                <div class="col-md-7">
                                    <h6 class="fw-bold fs-13 mb-2">Keterangan</h6>
                                    <p class="text-muted fs-13 mb-0">{{ $slip['keterangan'] }}</p>
                                </div>
                                <div class="col-md-5">
                                    <div class="text-center">
                                        <p class="text-muted fs-13 mb-5">Jakarta, {{ $slip['tanggal_pembayaran'] }}</p>
                                        <p class="fw-semibold fs-13 mb-1">Bagian Kepegawaian</p>
                                        <div style="height: 56px;"></div>
                                        <p class="fw-semibold fs-13 mb-0 border-top d-inline-block px-4 pt-1">TemanSekolah</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="alert alert-warning border-0 rounded-4">Data slip gaji tidak ditemukan untuk pilihan ini.</div>
        @endif

    </div>
</div>

<style>
    @media print {
        #page-topbar,
        .app-menu,
        .vertical-overlay,
        #back-to-top,
        .footer,
        .page-title-box,
        .demo-notice,
        .slip-filter,
        .no-print {
            display: none !important;
        }

        .main-content {
            margin-left: 0 !important;
        }

        .page-content {
            padding: 0 !important;
        }

        .container-fluid {
            padding: 0 !important;
        }

        body {
            background: #ffffff !important;
        }

        .slip-card {
            box-shadow: none !important;
            border: 1px solid #dee2e6 !important;
        }
    }
</style>
@endsection
