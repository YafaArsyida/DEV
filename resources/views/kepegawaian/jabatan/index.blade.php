@extends('template_kepegawaian.v_template')
@section('content')

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">

        @include('kepegawaian.partials.page-title', [
            'title' => 'Jabatan',
            'section' => 'Data Master',
            'subtitle' => 'Master jabatan beserta jumlah pegawai yang menempati masing-masing jabatan.',
        ])

        @include('kepegawaian.partials.demo-notice', [
            'message' => 'Data jabatan dan jumlah pegawai dihitung dari data pegawai dummy yang sama. Tombol tambah jabatan belum menyimpan data.',
        ])

        <div class="row g-3 g-lg-4">
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Total Jabatan',
                'value' => count($jabatan) . ' Jabatan',
                'hint' => 'Struktur jabatan sekolah',
                'icon' => 'ri-briefcase-4-line',
                'tone' => 'primary',
                'col' => 'col-xl-4 col-md-6',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Total Pegawai',
                'value' => $totalPegawai . ' Orang',
                'hint' => 'Tersebar pada seluruh jabatan',
                'icon' => 'ri-team-line',
                'tone' => 'success',
                'col' => 'col-xl-4 col-md-6',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Jabatan Terisi',
                'value' => count(array_filter($jabatan, fn ($item) => $item['jumlah'] > 0)) . ' Jabatan',
                'hint' => 'Memiliki minimal satu pegawai',
                'icon' => 'ri-checkbox-circle-line',
                'tone' => 'info',
                'col' => 'col-xl-4 col-md-6',
            ])
        </div>

        <div class="card border-0 shadow-sm rounded-4 mt-4">
            <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                            <i class="ri-briefcase-4-line"></i>
                        </div>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Master Jabatan</h6>
                        <small class="text-muted">Jumlah pegawai mengikuti data pegawai pada modul ini.</small>
                    </div>
                </div>
                <button type="button" class="btn btn-primary"
                    onclick="kepegawaianDemoNotif('Form tambah jabatan masih berupa demonstrasi.')">
                    <i class="ri-add-line align-middle me-1"></i> Tambah Jabatan
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 60px;">No.</th>
                                <th>Nama Jabatan</th>
                                <th>Keterangan</th>
                                <th class="text-center">Jumlah Pegawai</th>
                                <th class="text-center">Aktif</th>
                                <th>Komposisi</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($jabatan as $item)
                                <tr>
                                    <td class="text-muted fs-13">{{ $loop->iteration }}</td>
                                    <td class="fw-semibold fs-13">{{ $item['nama'] }}</td>
                                    <td class="fs-13 text-muted">{{ $item['keterangan'] }}</td>
                                    <td class="text-center"><span class="badge bg-primary-subtle text-primary">{{ $item['jumlah'] }} pegawai</span></td>
                                    <td class="text-center"><span class="badge bg-success-subtle text-success">{{ $item['jumlah_aktif'] }} aktif</span></td>
                                    <td style="min-width: 160px;">
                                        <div class="progress" style="height: 8px;">
                                            <div class="progress-bar bg-primary" role="progressbar"
                                                style="width: {{ $totalPegawai > 0 ? round(($item['jumlah'] / $totalPegawai) * 100) : 0 }}%"></div>
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-soft-primary"
                                            onclick="kepegawaianDemoNotif('Detail jabatan {{ $item['nama'] }} masih berupa demonstrasi.')">
                                            <i class="ri-eye-line"></i>
                                        </button>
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
