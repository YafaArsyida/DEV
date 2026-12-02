@extends('template_kepegawaian.v_template')
@section('content')

@php
    $disetujui = count(array_filter($cuti, fn ($item) => $item['status'] === 'Disetujui'));
    $menunggu = count(array_filter($cuti, fn ($item) => $item['status'] === 'Menunggu'));
    $ditolak = count(array_filter($cuti, fn ($item) => $item['status'] === 'Ditolak'));
    $totalHari = array_sum(array_column($cuti, 'durasi'));
@endphp

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">

        @include('kepegawaian.partials.page-title', [
            'title' => 'Cuti & Izin',
            'section' => 'Administrasi',
            'subtitle' => 'Pengajuan cuti, izin, dan sakit pegawai beserta status persetujuannya.',
        ])

        @include('kepegawaian.partials.demo-notice', [
            'message' => 'Pengajuan cuti dan izin pada halaman ini adalah data demonstrasi. Persetujuan belum mengubah data presensi secara dinamis.',
        ])

        <div class="row g-3 g-lg-4">
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Total Pengajuan',
                'value' => count($cuti) . ' Pengajuan',
                'hint' => $totalHari . ' hari total',
                'icon' => 'ri-calendar-event-line',
                'tone' => 'primary',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Disetujui',
                'value' => $disetujui . ' Pengajuan',
                'hint' => 'Sudah disetujui',
                'icon' => 'ri-checkbox-circle-line',
                'tone' => 'success',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Menunggu',
                'value' => $menunggu . ' Pengajuan',
                'hint' => 'Menunggu persetujuan',
                'icon' => 'ri-time-line',
                'tone' => 'warning',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Ditolak',
                'value' => $ditolak . ' Pengajuan',
                'hint' => 'Tidak disetujui',
                'icon' => 'ri-close-circle-line',
                'tone' => 'danger',
            ])
        </div>

        <div class="card border-0 shadow-sm rounded-4 mt-4">
            <div class="card-header border-bottom d-flex flex-column flex-xl-row align-items-xl-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                            <i class="ri-calendar-event-line"></i>
                        </div>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Daftar Pengajuan Cuti &amp; Izin</h6>
                        <small class="text-muted">Urut dari tanggal mulai terbaru.</small>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <div class="input-group" style="max-width: 240px;">
                        <span class="input-group-text bg-light border-end-0"><i class="ri-search-line"></i></span>
                        <input type="text" id="cutiSearch" class="form-control border-start-0" placeholder="Cari pegawai / alasan">
                    </div>
                    <select id="cutiFilterStatus" class="form-select" style="max-width: 160px;">
                        <option value="">Semua Status</option>
                        <option value="disetujui">Disetujui</option>
                        <option value="menunggu">Menunggu</option>
                        <option value="ditolak">Ditolak</option>
                    </select>
                    <button type="button" class="btn btn-primary"
                        onclick="kepegawaianDemoNotif('Form pengajuan cuti masih berupa demonstrasi.')">
                        <i class="ri-add-line align-middle me-1"></i> Ajukan Cuti
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 60px;">No.</th>
                                <th>Pegawai</th>
                                <th>Jenis Pengajuan</th>
                                <th>Tanggal Mulai</th>
                                <th>Tanggal Selesai</th>
                                <th class="text-center">Durasi</th>
                                <th>Alasan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cuti as $item)
                                <tr class="cuti-row"
                                    data-search="{{ strtolower($item['pegawai'] . ' ' . $item['jenis'] . ' ' . $item['alasan']) }}"
                                    data-status="{{ strtolower($item['status']) }}">
                                    <td class="text-muted fs-13">{{ $loop->iteration }}</td>
                                    <td>
                                        <span class="fw-semibold fs-13 d-block">{{ $item['pegawai'] }}</span>
                                        <small class="text-muted">{{ $item['jabatan'] }}</small>
                                    </td>
                                    <td><span class="badge bg-info-subtle text-info">{{ $item['jenis'] }}</span></td>
                                    <td class="fs-13">{{ \Carbon\Carbon::parse($item['mulai'])->format('d M Y') }}</td>
                                    <td class="fs-13">{{ \Carbon\Carbon::parse($item['selesai'])->format('d M Y') }}</td>
                                    <td class="text-center fs-13">{{ $item['durasi'] }} hari</td>
                                    <td class="fs-13 text-muted">{{ $item['alasan'] }}</td>
                                    <td>@include('kepegawaian.partials.status-badge', ['status' => $item['status']])</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-transparent border-top">
                <small class="text-muted" id="cutiCount">Menampilkan {{ count($cuti) }} pengajuan</small>
            </div>
        </div>

    </div>
</div>

<script>
    (function () {
        var search = document.getElementById('cutiSearch');
        var filterStatus = document.getElementById('cutiFilterStatus');
        var rows = document.querySelectorAll('.cuti-row');
        var count = document.getElementById('cutiCount');

        function applyFilter() {
            var keyword = (search.value || '').toLowerCase().trim();
            var status = filterStatus.value;
            var visible = 0;

            rows.forEach(function (row) {
                var match = (!keyword || row.dataset.search.indexOf(keyword) !== -1)
                    && (!status || row.dataset.status === status);

                row.style.display = match ? '' : 'none';
                if (match) {
                    visible++;
                }
            });

            if (count) {
                count.textContent = 'Menampilkan ' + visible + ' pengajuan';
            }
        }

        [search, filterStatus].forEach(function (element) {
            if (element) {
                element.addEventListener('input', applyFilter);
                element.addEventListener('change', applyFilter);
            }
        });
    })();
</script>
@endsection
