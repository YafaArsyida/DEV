@extends('template_kepegawaian.v_template')
@section('content')

@php
    $hadir = count(array_filter($records, fn ($item) => $item['status'] === 'Hadir'));
    $terlambat = count(array_filter($records, fn ($item) => $item['status'] === 'Terlambat'));
    $izin = count(array_filter($records, fn ($item) => $item['status'] === 'Izin'));
    $sakit = count(array_filter($records, fn ($item) => $item['status'] === 'Sakit'));
    $cutiCount = count(array_filter($records, fn ($item) => $item['status'] === 'Cuti'));
    $alpha = count(array_filter($records, fn ($item) => $item['status'] === 'Alpha'));
@endphp

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">

        @include('kepegawaian.partials.page-title', [
            'title' => 'Presensi Pegawai',
            'section' => 'Kehadiran',
            'subtitle' => 'Rekap presensi harian pegawai berdasarkan tanggal dan status kehadiran.',
        ])

        @include('kepegawaian.partials.demo-notice', [
            'message' => 'Presensi pada halaman ini adalah data dummy yang dibangkitkan dari data pegawai dan cuti yang disetujui. Tidak ada integrasi mesin presensi.',
        ])

        <div class="row g-3 g-lg-4">
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Hadir',
                'value' => $hadir . ' Pegawai',
                'hint' => 'Tepat waktu',
                'icon' => 'ri-checkbox-circle-line',
                'tone' => 'success',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Terlambat',
                'value' => $terlambat . ' Pegawai',
                'hint' => 'Melewati jam masuk',
                'icon' => 'ri-time-line',
                'tone' => 'warning',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Izin / Sakit',
                'value' => ($izin + $sakit) . ' Pegawai',
                'hint' => $izin . ' izin, ' . $sakit . ' sakit',
                'icon' => 'ri-hospital-line',
                'tone' => 'info',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Cuti / Alpha',
                'value' => ($cutiCount + $alpha) . ' Pegawai',
                'hint' => $cutiCount . ' cuti, ' . $alpha . ' alpha',
                'icon' => 'ri-calendar-close-line',
                'tone' => 'danger',
            ])
        </div>

        <div class="card border-0 shadow-sm rounded-4 mt-4">
            <div class="card-header border-bottom">
                <form method="GET" action="{{ route('kepegawaian.presensi.index') }}" class="d-flex flex-column flex-xl-row align-items-xl-end justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                <i class="ri-fingerprint-line"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Presensi Harian</h6>
                            <small class="text-muted">Pilih tanggal dan status untuk menyaring data.</small>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap align-items-end gap-2">
                        <div>
                            <label class="form-label fs-12 text-muted mb-1">Tanggal</label>
                            <select name="tanggal" class="form-select" style="min-width: 190px;">
                                @foreach ($dates as $date)
                                    <option value="{{ $date }}" {{ $date === $tanggal ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label fs-12 text-muted mb-1">Status</label>
                            <select name="status" class="form-select" style="min-width: 150px;">
                                <option value="">Semua Status</option>
                                @foreach (['Hadir', 'Terlambat', 'Izin', 'Sakit', 'Cuti', 'Alpha'] as $option)
                                    <option value="{{ $option }}" {{ $status === $option ? 'selected' : '' }}>{{ $option }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-filter-3-line align-middle me-1"></i> Terapkan
                        </button>
                        <a href="{{ route('kepegawaian.presensi.rekap') }}" class="btn btn-outline-primary">
                            <i class="ri-file-chart-2-line align-middle me-1"></i> Rekapitulasi
                        </a>
                    </div>
                </form>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 60px;">No.</th>
                                <th>Tanggal</th>
                                <th>Nama Pegawai</th>
                                <th>Jabatan</th>
                                <th>Jam Masuk</th>
                                <th>Jam Pulang</th>
                                <th>Status Presensi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($records as $item)
                                <tr>
                                    <td class="text-muted fs-13">{{ $loop->iteration }}</td>
                                    <td class="fs-13">{{ \Carbon\Carbon::parse($item['tanggal'])->translatedFormat('d M Y') }}</td>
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
                                    <td class="fs-13">
                                        @if ($item['jam_masuk'] !== '-')
                                            <span class="badge bg-light text-body border">{{ $item['jam_masuk'] }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="fs-13">
                                        @if ($item['jam_pulang'] !== '-')
                                            <span class="badge bg-light text-body border">{{ $item['jam_pulang'] }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>@include('kepegawaian.partials.status-badge', ['status' => $item['status']])</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-5">Tidak ada data presensi pada filter ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-transparent border-top d-flex justify-content-between align-items-center">
                <small class="text-muted">Menampilkan {{ count($records) }} baris presensi</small>
                <small class="text-muted">Tanggal: {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}</small>
            </div>
        </div>

    </div>
</div>
@endsection
