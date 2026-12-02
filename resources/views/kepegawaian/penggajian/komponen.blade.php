@extends('template_kepegawaian.v_template')
@section('content')

@php
    $rupiah = fn ($nilai) => 'Rp ' . number_format($nilai, 0, ',', '.');
    $pendapatan = array_values(array_filter($komponen, fn ($item) => $item['kategori'] === 'Pendapatan'));
    $potongan = array_values(array_filter($komponen, fn ($item) => $item['kategori'] === 'Potongan'));
    $aktif = count(array_filter($komponen, fn ($item) => $item['status'] === 'Aktif'));
@endphp

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">

        @include('kepegawaian.partials.page-title', [
            'title' => 'Komponen Gaji',
            'section' => 'Penggajian',
            'subtitle' => 'Master komponen pendapatan dan potongan yang digunakan dalam penggajian pegawai.',
        ])

        @include('kepegawaian.partials.demo-notice', [
            'message' => 'Master komponen gaji bersifat statis. Perubahan komponen belum tersimpan ke database dan belum memengaruhi slip gaji secara dinamis.',
        ])

        <div class="row g-3 g-lg-4">
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Total Komponen',
                'value' => count($komponen) . ' Komponen',
                'hint' => 'Pendapatan dan potongan',
                'icon' => 'ri-list-settings-line',
                'tone' => 'primary',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Komponen Pendapatan',
                'value' => count($pendapatan) . ' Komponen',
                'hint' => 'Menambah gaji bruto',
                'icon' => 'ri-add-circle-line',
                'tone' => 'success',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Komponen Potongan',
                'value' => count($potongan) . ' Komponen',
                'hint' => 'Mengurangi gaji bruto',
                'icon' => 'ri-subtract-line',
                'tone' => 'danger',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Komponen Aktif',
                'value' => $aktif . ' Komponen',
                'hint' => 'Digunakan pada perhitungan',
                'icon' => 'ri-toggle-fill',
                'tone' => 'info',
            ])
        </div>

        <div class="row g-3 g-lg-4 mt-1">
            <div class="col-xl-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar-sm flex-shrink-0">
                                <div class="avatar-title bg-success-subtle text-success rounded-circle fs-20">
                                    <i class="ri-add-circle-line"></i>
                                </div>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Komponen Pendapatan</h6>
                                <small class="text-muted">Gaji pokok dan seluruh tunjangan.</small>
                            </div>
                        </div>
                        <span class="badge bg-success-subtle text-success">{{ count($pendapatan) }} komponen</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 50px;">No.</th>
                                        <th>Nama Komponen</th>
                                        <th>Jenis Perhitungan</th>
                                        <th class="text-end">Nominal Default</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pendapatan as $item)
                                        <tr>
                                            <td class="text-muted fs-13">{{ $loop->iteration }}</td>
                                            <td>
                                                <span class="fw-semibold fs-13 d-block">{{ $item['nama'] }}</span>
                                                <small class="text-muted">{{ $item['kode'] }} &bull; {{ $item['kategori'] }}</small>
                                            </td>
                                            <td class="fs-13">{{ $item['jenis_perhitungan'] }}</td>
                                            <td class="text-end fs-13 fw-semibold text-success">
                                                {{ $item['jenis_perhitungan'] === 'Persentase' ? $item['nominal'] . '%' : $rupiah($item['nominal']) }}
                                            </td>
                                            <td>@include('kepegawaian.partials.status-badge', ['status' => $item['status']])</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar-sm flex-shrink-0">
                                <div class="avatar-title bg-danger-subtle text-danger rounded-circle fs-20">
                                    <i class="ri-subtract-line"></i>
                                </div>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Komponen Potongan</h6>
                                <small class="text-muted">BPJS dan potongan lainnya.</small>
                            </div>
                        </div>
                        <span class="badge bg-danger-subtle text-danger">{{ count($potongan) }} komponen</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 50px;">No.</th>
                                        <th>Nama Komponen</th>
                                        <th>Jenis Perhitungan</th>
                                        <th class="text-end">Nominal Default</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($potongan as $item)
                                        <tr>
                                            <td class="text-muted fs-13">{{ $loop->iteration }}</td>
                                            <td>
                                                <span class="fw-semibold fs-13 d-block">{{ $item['nama'] }}</span>
                                                <small class="text-muted">{{ $item['kode'] }} &bull; {{ $item['kategori'] }}</small>
                                            </td>
                                            <td class="fs-13">{{ $item['jenis_perhitungan'] }}</td>
                                            <td class="text-end fs-13 fw-semibold text-danger">
                                                {{ $item['jenis_perhitungan'] === 'Persentase' ? $item['nominal'] . '%' : $rupiah($item['nominal']) }}
                                            </td>
                                            <td>@include('kepegawaian.partials.status-badge', ['status' => $item['status']])</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 mt-4">
            <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="fw-bold mb-1">Keterangan Perhitungan</h6>
                    <small class="text-muted">Panduan singkat jenis perhitungan komponen gaji.</small>
                </div>
                <button type="button" class="btn btn-primary"
                    onclick="kepegawaianDemoNotif('Form tambah komponen gaji masih berupa demonstrasi.')">
                    <i class="ri-add-line align-middle me-1"></i> Tambah Komponen
                </button>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="alert alert-light border rounded-4 mb-0">
                            <h6 class="fw-semibold fs-13 mb-1"><i class="ri-checkbox-circle-line text-success me-1"></i> Nominal Tetap</h6>
                            <p class="text-muted fs-13 mb-0">Nilai komponen langsung digunakan sesuai nominal yang ditetapkan pada pengaturan pegawai.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="alert alert-light border rounded-4 mb-0">
                            <h6 class="fw-semibold fs-13 mb-1"><i class="ri-percent-line text-primary me-1"></i> Persentase</h6>
                            <p class="text-muted fs-13 mb-0">Nilai komponen dihitung sebagai persentase dari gaji pokok pegawai pada saat proses penggajian.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
