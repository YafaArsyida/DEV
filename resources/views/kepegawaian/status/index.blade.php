@extends('template_kepegawaian.v_template')
@section('content')

@php
    $tone = ['success', 'info', 'primary', 'warning', 'dark', 'secondary'];
@endphp

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">

        @include('kepegawaian.partials.page-title', [
            'title' => 'Status Kepegawaian',
            'section' => 'Data Master',
            'subtitle' => 'Kategori status kepegawaian beserta jumlah pegawai pada masing-masing status.',
        ])

        @include('kepegawaian.partials.demo-notice', [
            'message' => 'Kategori status kepegawaian dan jumlah pegawai dihitung dari data pegawai dummy yang sama. Perubahan status belum tersimpan.',
        ])

        <div class="row g-3 g-lg-4">
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Total Kategori Status',
                'value' => count($statusKepegawaian) . ' Kategori',
                'hint' => 'Kategori status kepegawaian',
                'icon' => 'ri-shield-user-line',
                'tone' => 'primary',
                'col' => 'col-xl-4 col-md-6',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Total Pegawai',
                'value' => $totalPegawai . ' Orang',
                'hint' => 'Seluruh pegawai terdaftar',
                'icon' => 'ri-team-line',
                'tone' => 'success',
                'col' => 'col-xl-4 col-md-6',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Status Terisi',
                'value' => count(array_filter($statusKepegawaian, fn ($item) => $item['jumlah'] > 0)) . ' Kategori',
                'hint' => 'Memiliki minimal satu pegawai',
                'icon' => 'ri-checkbox-circle-line',
                'tone' => 'info',
                'col' => 'col-xl-4 col-md-6',
            ])
        </div>

        <div class="row g-3 g-lg-4 mt-1">
            @foreach ($statusKepegawaian as $item)
                <div class="col-xl-4 col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-3 p-lg-4">
                            <div class="d-flex align-items-start justify-content-between gap-3">
                                <div>
                                    <span class="badge bg-{{ $tone[$loop->index % count($tone)] }}-subtle text-{{ $tone[$loop->index % count($tone)] }} mb-2">{{ $item['nama'] }}</span>
                                    <h3 class="fw-semibold mb-1">{{ $item['jumlah'] }} <span class="fs-14 text-muted fw-normal">pegawai</span></h3>
                                    <p class="text-muted fs-13 mb-0">{{ $item['keterangan'] }}</p>
                                </div>
                                <div class="avatar-sm flex-shrink-0">
                                    <div class="avatar-title bg-{{ $tone[$loop->index % count($tone)] }}-subtle text-{{ $tone[$loop->index % count($tone)] }} rounded-3 fs-20">
                                        <i class="ri-shield-user-line"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                                <small class="text-muted">{{ $item['jumlah_aktif'] }} pegawai aktif</small>
                                <button type="button" class="btn btn-sm btn-soft-primary"
                                    onclick="kepegawaianDemoNotif('Detail status {{ $item['nama'] }} masih berupa demonstrasi.')">
                                    Lihat <i class="ri-arrow-right-line align-middle"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="card border-0 shadow-sm rounded-4 mt-4">
            <div class="card-header border-bottom">
                <h6 class="fw-bold mb-0">Rekapitulasi Status Kepegawaian</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 60px;">No.</th>
                                <th>Status Kepegawaian</th>
                                <th>Keterangan</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-center">Aktif</th>
                                <th>Komposisi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($statusKepegawaian as $item)
                                <tr>
                                    <td class="text-muted fs-13">{{ $loop->iteration }}</td>
                                    <td class="fw-semibold fs-13">{{ $item['nama'] }}</td>
                                    <td class="fs-13 text-muted">{{ $item['keterangan'] }}</td>
                                    <td class="text-center"><span class="badge bg-primary-subtle text-primary">{{ $item['jumlah'] }}</span></td>
                                    <td class="text-center"><span class="badge bg-success-subtle text-success">{{ $item['jumlah_aktif'] }}</span></td>
                                    <td style="min-width: 200px;">
                                        <div class="progress" style="height: 8px;">
                                            <div class="progress-bar bg-{{ $tone[$loop->index % count($tone)] }}" role="progressbar"
                                                style="width: {{ $totalPegawai > 0 ? round(($item['jumlah'] / $totalPegawai) * 100) : 0 }}%"></div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
