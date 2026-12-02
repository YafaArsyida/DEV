@extends('template_kepegawaian.v_template')
@section('content')

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">

        @include('kepegawaian.partials.page-title', [
            'title' => 'Rekapitulasi Kehadiran',
            'section' => 'Kehadiran',
            'subtitle' => 'Rekap kehadiran seluruh pegawai aktif pada periode ' . $periode . '.',
        ])

        @include('kepegawaian.partials.demo-notice', [
            'message' => 'Rekap kehadiran dihitung dari data presensi dummy periode November 2026. Persentase kehadiran menggabungkan status Hadir dan Terlambat.',
        ])

        <div class="row g-3 g-lg-4">
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Hari Kerja',
                'value' => $summary['hari_kerja'] . ' Hari',
                'hint' => 'Hari kerja efektif',
                'icon' => 'ri-calendar-2-line',
                'tone' => 'primary',
                'col' => 'col-xl-3 col-md-6',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Total Hadir',
                'value' => number_format($summary['hadir'], 0, ',', '.') . ' Kali',
                'hint' => $summary['terlambat'] . ' kali terlambat',
                'icon' => 'ri-checkbox-circle-line',
                'tone' => 'success',
                'col' => 'col-xl-3 col-md-6',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Izin, Sakit & Cuti',
                'value' => number_format($summary['izin'] + $summary['sakit'] + $summary['cuti'], 0, ',', '.') . ' Kali',
                'hint' => $summary['izin'] . ' izin, ' . $summary['sakit'] . ' sakit, ' . $summary['cuti'] . ' cuti',
                'icon' => 'ri-hospital-line',
                'tone' => 'info',
                'col' => 'col-xl-3 col-md-6',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Rata-rata Kehadiran',
                'value' => $summary['persentase'] . '%',
                'hint' => $summary['alpha'] . ' kali alpha',
                'icon' => 'ri-percent-line',
                'tone' => 'warning',
                'col' => 'col-xl-3 col-md-6',
            ])
        </div>

        <div class="card border-0 shadow-sm rounded-4 mt-4">
            <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                            <i class="ri-file-chart-2-line"></i>
                        </div>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Rekap per Pegawai</h6>
                        <small class="text-muted">Periode {{ $periode }} &bull; {{ $summary['jumlah_pegawai'] }} pegawai aktif.</small>
                    </div>
                </div>
                <a href="{{ route('kepegawaian.presensi.index') }}" class="btn btn-outline-primary btn-sm">
                    <i class="ri-arrow-left-line align-middle me-1"></i> Presensi Harian
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 60px;">No.</th>
                                <th>Pegawai</th>
                                <th>Jabatan</th>
                                <th class="text-center">Hari Kerja</th>
                                <th class="text-center">Hadir</th>
                                <th class="text-center">Terlambat</th>
                                <th class="text-center">Izin</th>
                                <th class="text-center">Sakit</th>
                                <th class="text-center">Cuti</th>
                                <th class="text-center">Alpha</th>
                                <th>Persentase Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rekap as $item)
                                @php
                                    $tone = $item['persentase'] >= 90 ? 'success' : ($item['persentase'] >= 75 ? 'warning' : 'danger');
                                @endphp
                                <tr>
                                    <td class="text-muted fs-13">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @include('kepegawaian.partials.avatar', ['nama' => $item['pegawai'], 'tone' => 'primary'])
                                            <div>
                                                <span class="fw-semibold fs-13 d-block">{{ $item['pegawai'] }}</span>
                                                <small class="text-muted">{{ $item['unit_kerja'] }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="fs-13">{{ $item['jabatan'] }}</td>
                                    <td class="text-center fs-13">{{ $item['hari_kerja'] }}</td>
                                    <td class="text-center"><span class="badge bg-success-subtle text-success">{{ $item['hadir'] }}</span></td>
                                    <td class="text-center"><span class="badge bg-warning-subtle text-warning">{{ $item['terlambat'] }}</span></td>
                                    <td class="text-center"><span class="badge bg-info-subtle text-info">{{ $item['izin'] }}</span></td>
                                    <td class="text-center"><span class="badge bg-primary-subtle text-primary">{{ $item['sakit'] }}</span></td>
                                    <td class="text-center"><span class="badge bg-secondary-subtle text-secondary">{{ $item['cuti'] }}</span></td>
                                    <td class="text-center"><span class="badge bg-danger-subtle text-danger">{{ $item['alpha'] }}</span></td>
                                    <td style="min-width: 150px;">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1" style="height: 8px;">
                                                <div class="progress-bar bg-{{ $tone }}" role="progressbar"
                                                    style="width: {{ $item['persentase'] }}%"></div>
                                            </div>
                                            <span class="fs-13 fw-semibold text-{{ $tone }}">{{ $item['persentase'] }}%</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3" class="text-end">Total</th>
                                <th class="text-center">{{ $summary['hari_kerja'] }}</th>
                                <th class="text-center">{{ $summary['hadir'] }}</th>
                                <th class="text-center">{{ $summary['terlambat'] }}</th>
                                <th class="text-center">{{ $summary['izin'] }}</th>
                                <th class="text-center">{{ $summary['sakit'] }}</th>
                                <th class="text-center">{{ $summary['cuti'] }}</th>
                                <th class="text-center">{{ $summary['alpha'] }}</th>
                                <th>{{ $summary['persentase'] }}%</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
