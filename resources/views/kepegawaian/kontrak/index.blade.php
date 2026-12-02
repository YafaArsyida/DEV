@extends('template_kepegawaian.v_template')
@section('content')

@php
    $aktif = count(array_filter($kontrak, fn ($item) => $item['status'] === 'Aktif'));
    $akanBerakhir = count(array_filter($kontrak, fn ($item) => $item['status'] === 'Akan Berakhir'));
    $selesai = count(array_filter($kontrak, fn ($item) => $item['status'] === 'Selesai'));
    $referensi = \Carbon\Carbon::parse(\App\Services\Kepegawaian\KepegawaianDemoService::TANGGAL_REFERENSI);
@endphp

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">

        @include('kepegawaian.partials.page-title', [
            'title' => 'Kontrak Kerja',
            'section' => 'Administrasi',
            'subtitle' => 'Daftar kontrak kerja pegawai beserta masa berlaku dan status kontrak.',
        ])

        @include('kepegawaian.partials.demo-notice', [
            'message' => 'Data kontrak kerja merupakan data demonstrasi. Pembuatan dan perpanjangan kontrak belum tersedia.',
        ])

        <div class="row g-3 g-lg-4">
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Total Kontrak',
                'value' => count($kontrak) . ' Kontrak',
                'hint' => 'Seluruh perjanjian kerja',
                'icon' => 'ri-file-paper-2-line',
                'tone' => 'primary',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Kontrak Aktif',
                'value' => $aktif . ' Kontrak',
                'hint' => 'Masih berlaku',
                'icon' => 'ri-checkbox-circle-line',
                'tone' => 'success',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Akan Berakhir',
                'value' => $akanBerakhir . ' Kontrak',
                'hint' => 'Perlu perpanjangan',
                'icon' => 'ri-alarm-warning-line',
                'tone' => 'warning',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Kontrak Selesai',
                'value' => $selesai . ' Kontrak',
                'hint' => 'Sudah berakhir',
                'icon' => 'ri-archive-line',
                'tone' => 'secondary',
            ])
        </div>

        <div class="card border-0 shadow-sm rounded-4 mt-4">
            <div class="card-header border-bottom d-flex flex-column flex-xl-row align-items-xl-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                            <i class="ri-file-paper-2-line"></i>
                        </div>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Daftar Kontrak Kerja</h6>
                        <small class="text-muted">Status kontrak dihitung dari tanggal berlaku pada data demonstrasi.</small>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <div class="input-group" style="max-width: 240px;">
                        <span class="input-group-text bg-light border-end-0"><i class="ri-search-line"></i></span>
                        <input type="text" id="kontrakSearch" class="form-control border-start-0" placeholder="Cari pegawai / nomor kontrak">
                    </div>
                    <select id="kontrakFilterStatus" class="form-select" style="max-width: 180px;">
                        <option value="">Semua Status</option>
                        <option value="aktif">Aktif</option>
                        <option value="akan berakhir">Akan Berakhir</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 60px;">No.</th>
                                <th>Nomor Kontrak</th>
                                <th>Pegawai</th>
                                <th>Jenis Kontrak</th>
                                <th>Tanggal Mulai</th>
                                <th>Tanggal Berakhir</th>
                                <th>Status</th>
                                <th>Sisa Masa</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kontrak as $item)
                                @php
                                    $akhir = \Carbon\Carbon::parse($item['akhir']);
                                    $sisa = $referensi->diffInDays($akhir, false);
                                @endphp
                                <tr class="kontrak-row"
                                    data-search="{{ strtolower($item['pegawai'] . ' ' . $item['nomor']) }}"
                                    data-status="{{ strtolower($item['status']) }}">
                                    <td class="text-muted fs-13">{{ $loop->iteration }}</td>
                                    <td class="fs-13 fw-semibold">{{ $item['nomor'] }}</td>
                                    <td>
                                        <span class="fw-semibold fs-13 d-block">{{ $item['pegawai'] }}</span>
                                        <small class="text-muted">{{ $item['jabatan'] }}</small>
                                    </td>
                                    <td class="fs-13">{{ $item['jenis'] }}</td>
                                    <td class="fs-13">{{ \Carbon\Carbon::parse($item['mulai'])->format('d M Y') }}</td>
                                    <td class="fs-13">{{ $akhir->format('d M Y') }}</td>
                                    <td>@include('kepegawaian.partials.status-badge', ['status' => $item['status']])</td>
                                    <td class="fs-13">
                                        @if ($sisa >= 0)
                                            <span class="text-success fw-medium">{{ $sisa }} hari</span>
                                        @else
                                            <span class="text-muted">Berakhir {{ abs($sisa) }} hari lalu</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-soft-primary"
                                            onclick="kepegawaianDemoNotif('Detail kontrak {{ $item['nomor'] }} masih berupa demonstrasi.')">
                                            <i class="ri-eye-line"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-soft-warning"
                                            onclick="kepegawaianDemoNotif('Perpanjangan kontrak masih berupa demonstrasi.')">
                                            <i class="ri-refresh-line"></i>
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

<script>
    (function () {
        var search = document.getElementById('kontrakSearch');
        var filterStatus = document.getElementById('kontrakFilterStatus');
        var rows = document.querySelectorAll('.kontrak-row');

        function applyFilter() {
            var keyword = (search.value || '').toLowerCase().trim();
            var status = filterStatus.value;

            rows.forEach(function (row) {
                var match = (!keyword || row.dataset.search.indexOf(keyword) !== -1)
                    && (!status || row.dataset.status === status);

                row.style.display = match ? '' : 'none';
            });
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
