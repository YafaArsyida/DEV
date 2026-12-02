@extends('template_kepegawaian.v_template')
@section('content')

@php
    $rupiah = fn ($nilai) => 'Rp ' . number_format($nilai, 0, ',', '.');
    $totalGajiPokok = array_sum(array_column($employees, 'gaji_pokok'));
    $totalTunjangan = array_sum(array_column($employees, 'total_tunjangan'));
    $totalPotongan = array_sum(array_column($employees, 'total_potongan'));
    $totalBersih = array_sum(array_column($employees, 'gaji_bersih'));
    $jabatanList = array_values(array_unique(array_column($employees, 'jabatan')));
    $statusList = array_values(array_unique(array_column($employees, 'status_kepegawaian')));
@endphp

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">

        @include('kepegawaian.partials.page-title', [
            'title' => 'Pengaturan Gaji Pegawai',
            'section' => 'Penggajian',
            'subtitle' => 'Komponen pendapatan dan potongan gaji untuk setiap pegawai aktif.',
        ])

        @include('kepegawaian.partials.demo-notice', [
            'message' => 'Nilai gaji pada halaman ini adalah data dummy yang konsisten dengan proses penggajian dan slip gaji. Perubahan belum tersimpan.',
        ])

        <div class="row g-3 g-lg-4">
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Pegawai Aktif',
                'value' => count($employees) . ' Orang',
                'hint' => 'Memiliki pengaturan gaji',
                'icon' => 'ri-team-line',
                'tone' => 'primary',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Total Gaji Pokok',
                'value' => $rupiah($totalGajiPokok),
                'hint' => 'Seluruh pegawai aktif',
                'icon' => 'ri-money-dollar-circle-line',
                'tone' => 'info',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Total Tunjangan',
                'value' => $rupiah($totalTunjangan),
                'hint' => 'Total potongan ' . $rupiah($totalPotongan),
                'icon' => 'ri-add-circle-line',
                'tone' => 'success',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Estimasi Gaji Bersih',
                'value' => $rupiah($totalBersih),
                'hint' => 'Setelah seluruh potongan',
                'icon' => 'ri-wallet-3-line',
                'tone' => 'warning',
            ])
        </div>

        <div class="card border-0 shadow-sm rounded-4 mt-4">
            <div class="card-header border-bottom d-flex flex-column flex-xl-row align-items-xl-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                            <i class="ri-user-settings-line"></i>
                        </div>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Daftar Pengaturan Gaji</h6>
                        <small class="text-muted">Klik detail untuk melihat rincian komponen gaji pegawai.</small>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <div class="input-group" style="max-width: 220px;">
                        <span class="input-group-text bg-light border-end-0"><i class="ri-search-line"></i></span>
                        <input type="text" id="gajiSearch" class="form-control border-start-0" placeholder="Cari nama pegawai">
                    </div>
                    <select id="gajiFilterJabatan" class="form-select" style="max-width: 180px;">
                        <option value="">Semua Jabatan</option>
                        @foreach ($jabatanList as $jabatan)
                            <option value="{{ strtolower($jabatan) }}">{{ $jabatan }}</option>
                        @endforeach
                    </select>
                    <select id="gajiFilterStatus" class="form-select" style="max-width: 190px;">
                        <option value="">Semua Status</option>
                        @foreach ($statusList as $status)
                            <option value="{{ strtolower($status) }}">{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 60px;">No.</th>
                                <th>Nama Pegawai</th>
                                <th>Jabatan</th>
                                <th>Status Kepegawaian</th>
                                <th class="text-end">Gaji Pokok</th>
                                <th class="text-end">Total Tunjangan</th>
                                <th class="text-end">Total Potongan</th>
                                <th class="text-end">Estimasi Gaji Bersih</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($employees as $employee)
                                <tr class="gaji-row"
                                    data-search="{{ strtolower($employee['nama']) }}"
                                    data-jabatan="{{ strtolower($employee['jabatan']) }}"
                                    data-status="{{ strtolower($employee['status_kepegawaian']) }}">
                                    <td class="text-muted fs-13">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @include('kepegawaian.partials.avatar', ['nama' => $employee['nama'], 'tone' => 'primary'])
                                            <div>
                                                <span class="fw-semibold fs-13 d-block">{{ $employee['nama'] }}</span>
                                                <small class="text-muted">{{ $employee['nip'] }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="fs-13">{{ $employee['jabatan'] }}</td>
                                    <td><span class="badge bg-info-subtle text-info">{{ $employee['status_kepegawaian'] }}</span></td>
                                    <td class="text-end fs-13">{{ $rupiah($employee['gaji_pokok']) }}</td>
                                    <td class="text-end fs-13 text-success">{{ $rupiah($employee['total_tunjangan']) }}</td>
                                    <td class="text-end fs-13 text-danger">{{ $rupiah($employee['total_potongan']) }}</td>
                                    <td class="text-end fs-13 fw-semibold">{{ $rupiah($employee['gaji_bersih']) }}</td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-soft-primary" data-bs-toggle="modal"
                                            data-bs-target="#gajiDetail{{ $employee['id'] }}">
                                            <i class="ri-eye-line"></i> Detail
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-transparent border-top d-flex justify-content-between">
                <small class="text-muted" id="gajiCount">Menampilkan {{ count($employees) }} pegawai</small>
                <small class="text-muted">Total gaji bersih: <strong>{{ $rupiah($totalBersih) }}</strong></small>
            </div>
        </div>

        @foreach ($employees as $employee)
            <div class="modal fade" id="gajiDetail{{ $employee['id'] }}" tabindex="-1" aria-hidden="true" wire:ignore.self>
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                        <div class="modal-header bg-primary-subtle border-0">
                            <div class="d-flex align-items-center gap-3">
                                @include('kepegawaian.partials.avatar', [
                                    'nama' => $employee['nama'],
                                    'tone' => 'primary',
                                    'size' => 'avatar-md',
                                ])
                                <div>
                                    <h5 class="modal-title mb-1">{{ $employee['nama'] }}</h5>
                                    <p class="mb-0 fs-13 text-muted">{{ $employee['jabatan'] }} &bull; {{ $employee['status_kepegawaian'] }}</p>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body p-3 p-lg-4">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <h6 class="fw-bold text-uppercase fs-12 text-muted mb-3">Pendapatan</h6>
                                    <ul class="list-unstyled mb-0 fs-13">
                                        <li class="d-flex justify-content-between py-2 border-bottom">
                                            <span class="text-muted">Gaji Pokok</span>
                                            <span class="fw-medium">{{ $rupiah($employee['gaji_pokok']) }}</span>
                                        </li>
                                        @foreach ($employee['tunjangan'] as $nama => $nilai)
                                            <li class="d-flex justify-content-between py-2 border-bottom">
                                                <span class="text-muted">{{ $nama }}</span>
                                                <span class="fw-medium">{{ $rupiah($nilai) }}</span>
                                            </li>
                                        @endforeach
                                        <li class="d-flex justify-content-between py-2">
                                            <span class="fw-semibold">Total Pendapatan</span>
                                            <span class="fw-bold text-success">{{ $rupiah($employee['gaji_bruto']) }}</span>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="fw-bold text-uppercase fs-12 text-muted mb-3">Potongan</h6>
                                    <ul class="list-unstyled mb-0 fs-13">
                                        @foreach ($employee['potongan'] as $nama => $nilai)
                                            <li class="d-flex justify-content-between py-2 border-bottom">
                                                <span class="text-muted">{{ $nama }}</span>
                                                <span class="fw-medium text-danger">{{ $rupiah($nilai) }}</span>
                                            </li>
                                        @endforeach
                                        <li class="d-flex justify-content-between py-2">
                                            <span class="fw-semibold">Total Potongan</span>
                                            <span class="fw-bold text-danger">{{ $rupiah($employee['total_potongan']) }}</span>
                                        </li>
                                    </ul>

                                    <div class="alert alert-success-subtle border-0 rounded-4 mt-3 mb-0">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="fs-13 fw-semibold">Estimasi Gaji Bersih</span>
                                            <span class="fs-16 fw-bold text-success">{{ $rupiah($employee['gaji_bersih']) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-0">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                            <button type="button" class="btn btn-primary"
                                onclick="kepegawaianDemoNotif('Form pengaturan gaji masih berupa demonstrasi.')">
                                <i class="ri-edit-line align-middle me-1"></i> Atur Gaji
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

    </div>
</div>

<script>
    (function () {
        var search = document.getElementById('gajiSearch');
        var filterJabatan = document.getElementById('gajiFilterJabatan');
        var filterStatus = document.getElementById('gajiFilterStatus');
        var rows = document.querySelectorAll('.gaji-row');
        var count = document.getElementById('gajiCount');

        function applyFilter() {
            var keyword = (search.value || '').toLowerCase().trim();
            var jabatan = filterJabatan.value;
            var status = filterStatus.value;
            var visible = 0;

            rows.forEach(function (row) {
                var match = (!keyword || row.dataset.search.indexOf(keyword) !== -1)
                    && (!jabatan || row.dataset.jabatan === jabatan)
                    && (!status || row.dataset.status === status);

                row.style.display = match ? '' : 'none';
                if (match) {
                    visible++;
                }
            });

            if (count) {
                count.textContent = 'Menampilkan ' + visible + ' pegawai';
            }
        }

        [search, filterJabatan, filterStatus].forEach(function (element) {
            if (element) {
                element.addEventListener('input', applyFilter);
                element.addEventListener('change', applyFilter);
            }
        });
    })();
</script>
@endsection
