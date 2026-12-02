@extends('template_kepegawaian.v_template')
@section('content')

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">

        @include('kepegawaian.partials.page-title', [
            'title' => 'Laporan Kehadiran',
            'section' => 'Laporan',
            'subtitle' => 'Laporan rekapitulasi kehadiran pegawai periode ' . $periode . '.',
        ])

        @include('kepegawaian.partials.demo-notice', [
            'message' => 'Laporan kehadiran dihitung dari data presensi dummy. Ekspor Excel/PDF belum diimplementasikan.',
        ])

        <div class="row g-3 g-lg-4">
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Jumlah Pegawai',
                'value' => $summary['jumlah_pegawai'] . ' Orang',
                'hint' => 'Pegawai aktif',
                'icon' => 'ri-team-line',
                'tone' => 'primary',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Total Hadir',
                'value' => number_format($summary['hadir'], 0, ',', '.') . ' Kali',
                'hint' => $summary['terlambat'] . ' kali terlambat',
                'icon' => 'ri-checkbox-circle-line',
                'tone' => 'success',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Izin / Sakit / Cuti',
                'value' => number_format($summary['izin'] + $summary['sakit'] + $summary['cuti'], 0, ',', '.') . ' Kali',
                'hint' => 'Tidak masuk dengan keterangan',
                'icon' => 'ri-hospital-line',
                'tone' => 'info',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Rata-rata Kehadiran',
                'value' => $summary['persentase'] . '%',
                'hint' => $summary['alpha'] . ' kali alpha',
                'icon' => 'ri-percent-line',
                'tone' => 'warning',
            ])
        </div>

        <div class="card border-0 shadow-sm rounded-4 mt-4">
            <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                            <i class="ri-file-list-3-line"></i>
                        </div>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Rekap Kehadiran per Pegawai</h6>
                        <small class="text-muted">Periode {{ $periode }} &bull; {{ $summary['hari_kerja'] }} hari kerja.</small>
                    </div>
                </div>
                <button type="button" class="btn btn-outline-primary"
                    onclick="kepegawaianDemoNotif('Ekspor laporan belum tersedia pada tahap demonstrasi.')">
                    <i class="ri-download-2-line align-middle me-1"></i> Ekspor
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 60px;">No.</th>
                                <th>Pegawai</th>
                                <th>Jabatan</th>
                                <th class="text-center">Hadir</th>
                                <th class="text-center">Terlambat</th>
                                <th class="text-center">Izin</th>
                                <th class="text-center">Sakit</th>
                                <th class="text-center">Cuti</th>
                                <th class="text-center">Alpha</th>
                                <th class="text-center">Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rekap as $item)
                                <tr>
                                    <td class="text-muted fs-13">{{ $loop->iteration }}</td>
                                    <td>
                                        <span class="fw-semibold fs-13 d-block">{{ $item['pegawai'] }}</span>
                                        <small class="text-muted">{{ $item['unit_kerja'] }}</small>
                                    </td>
                                    <td class="fs-13">{{ $item['jabatan'] }}</td>
                                    <td class="text-center"><span class="badge bg-success-subtle text-success">{{ $item['hadir'] }}</span></td>
                                    <td class="text-center"><span class="badge bg-warning-subtle text-warning">{{ $item['terlambat'] }}</span></td>
                                    <td class="text-center"><span class="badge bg-info-subtle text-info">{{ $item['izin'] }}</span></td>
                                    <td class="text-center"><span class="badge bg-primary-subtle text-primary">{{ $item['sakit'] }}</span></td>
                                    <td class="text-center"><span class="badge bg-secondary-subtle text-secondary">{{ $item['cuti'] }}</span></td>
                                    <td class="text-center"><span class="badge bg-danger-subtle text-danger">{{ $item['alpha'] }}</span></td>
                                    <td class="text-center fw-semibold fs-13">{{ $item['persentase'] }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3" class="text-end">Total</th>
                                <th class="text-center">{{ $summary['hadir'] }}</th>
                                <th class="text-center">{{ $summary['terlambat'] }}</th>
                                <th class="text-center">{{ $summary['izin'] }}</th>
                                <th class="text-center">{{ $summary['sakit'] }}</th>
                                <th class="text-center">{{ $summary['cuti'] }}</th>
                                <th class="text-center">{{ $summary['alpha'] }}</th>
                                <th class="text-center">{{ $summary['persentase'] }}%</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
