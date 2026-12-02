@extends('template_kepegawaian.v_template')
@section('content')

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">

        @include('kepegawaian.partials.page-title', [
            'title' => 'Laporan Data Pegawai',
            'section' => 'Laporan',
            'subtitle' => 'Rekapitulasi data seluruh pegawai sekolah berdasarkan data kepegawaian.',
        ])

        @include('kepegawaian.partials.demo-notice', [
            'message' => 'Laporan ini menggunakan data pegawai dummy. Ekspor Excel/PDF belum diimplementasikan.',
        ])

        <div class="row g-3 g-lg-4">
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Total Pegawai',
                'value' => $total . ' Orang',
                'hint' => 'Seluruh pegawai terdaftar',
                'icon' => 'ri-team-line',
                'tone' => 'primary',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Pegawai Aktif',
                'value' => $aktif . ' Orang',
                'hint' => 'Status aktif',
                'icon' => 'ri-user-follow-line',
                'tone' => 'success',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Pegawai Nonaktif',
                'value' => $nonaktif . ' Orang',
                'hint' => 'Tidak aktif',
                'icon' => 'ri-user-unfollow-line',
                'tone' => 'danger',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Guru / Tendik',
                'value' => $guru . ' / ' . $tendik,
                'hint' => 'Komposisi kategori pegawai',
                'icon' => 'ri-group-line',
                'tone' => 'info',
            ])
        </div>

        <div class="card border-0 shadow-sm rounded-4 mt-4">
            <div class="card-header border-bottom d-flex flex-column flex-xl-row align-items-xl-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                            <i class="ri-file-user-line"></i>
                        </div>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Rekapitulasi Data Pegawai</h6>
                        <small class="text-muted">Data per {{ \Carbon\Carbon::parse(\App\Services\Kepegawaian\KepegawaianDemoService::TANGGAL_REFERENSI)->format('d M Y') }}.</small>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <div class="input-group" style="max-width: 220px;">
                        <span class="input-group-text bg-light border-end-0"><i class="ri-search-line"></i></span>
                        <input type="text" id="laporanPegawaiSearch" class="form-control border-start-0" placeholder="Cari nama / NIP">
                    </div>
                    <button type="button" class="btn btn-outline-primary"
                        onclick="kepegawaianDemoNotif('Ekspor laporan belum tersedia pada tahap demonstrasi.')">
                        <i class="ri-download-2-line align-middle me-1"></i> Ekspor
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 60px;">No.</th>
                                <th>NIP</th>
                                <th>Nama Pegawai</th>
                                <th>JK</th>
                                <th>Jabatan</th>
                                <th>Unit Kerja</th>
                                <th>Status Kepegawaian</th>
                                <th>Tanggal Bergabung</th>
                                <th>Masa Kerja</th>
                                <th>Status Aktif</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($employees as $employee)
                                <tr class="laporan-pegawai-row"
                                    data-search="{{ strtolower($employee['nama'] . ' ' . $employee['nip']) }}">
                                    <td class="text-muted fs-13">{{ $loop->iteration }}</td>
                                    <td class="fs-13">{{ $employee['nip'] }}</td>
                                    <td class="fw-semibold fs-13">{{ $employee['nama'] }}</td>
                                    <td class="fs-13">{{ $employee['jenis_kelamin'] }}</td>
                                    <td class="fs-13">{{ $employee['jabatan'] }}</td>
                                    <td class="fs-13">{{ $employee['unit_kerja'] }}</td>
                                    <td class="fs-13">{{ $employee['status_kepegawaian'] }}</td>
                                    <td class="fs-13">{{ \Carbon\Carbon::parse($employee['tanggal_bergabung'])->format('d M Y') }}</td>
                                    <td class="fs-13">{{ $employee['masa_kerja'] }}</td>
                                    <td>@include('kepegawaian.partials.status-badge', ['status' => $employee['status_aktif']])</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-transparent border-top">
                <small class="text-muted" id="laporanPegawaiCount">Menampilkan {{ $total }} pegawai</small>
            </div>
        </div>

    </div>
</div>

<script>
    (function () {
        var search = document.getElementById('laporanPegawaiSearch');
        var rows = document.querySelectorAll('.laporan-pegawai-row');
        var count = document.getElementById('laporanPegawaiCount');

        if (search) {
            search.addEventListener('input', function () {
                var keyword = (search.value || '').toLowerCase().trim();
                var visible = 0;

                rows.forEach(function (row) {
                    var match = !keyword || row.dataset.search.indexOf(keyword) !== -1;
                    row.style.display = match ? '' : 'none';
                    if (match) {
                        visible++;
                    }
                });

                if (count) {
                    count.textContent = 'Menampilkan ' + visible + ' pegawai';
                }
            });
        }
    })();
</script>
@endsection
