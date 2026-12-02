@extends('template_kepegawaian.v_template')
@section('content')

@php
    $jenisList = array_values(array_unique(array_column($riwayat, 'jenis')));
@endphp

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">

        @include('kepegawaian.partials.page-title', [
            'title' => 'Riwayat Kepegawaian',
            'section' => 'Administrasi',
            'subtitle' => 'Catatan riwayat mulai bekerja, pengangkatan, dan perubahan kepegawaian pegawai.',
        ])

        @include('kepegawaian.partials.demo-notice', [
            'message' => 'Riwayat pada halaman ini merupakan data demonstrasi dan belum terhubung dengan riwayat kepegawaian sebenarnya.',
        ])

        <div class="row g-3 g-lg-4">
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Total Riwayat',
                'value' => count($riwayat) . ' Catatan',
                'hint' => 'Seluruh peristiwa kepegawaian',
                'icon' => 'ri-history-line',
                'tone' => 'primary',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Mulai Bekerja',
                'value' => count(array_filter($riwayat, fn ($item) => $item['jenis'] === 'Mulai Bekerja')) . ' Catatan',
                'hint' => 'Pegawai yang tercatat mulai bertugas',
                'icon' => 'ri-user-add-line',
                'tone' => 'success',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Pengangkatan',
                'value' => count(array_filter($riwayat, fn ($item) => $item['jenis'] === 'Pengangkatan')) . ' Catatan',
                'hint' => 'Pengangkatan pada jabatan',
                'icon' => 'ri-award-line',
                'tone' => 'info',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Perubahan',
                'value' => count(array_filter($riwayat, fn ($item) => str_starts_with($item['jenis'], 'Perubahan'))) . ' Catatan',
                'hint' => 'Jabatan, unit kerja, dan status',
                'icon' => 'ri-loop-left-line',
                'tone' => 'warning',
            ])
        </div>

        <div class="card border-0 shadow-sm rounded-4 mt-4">
            <div class="card-header border-bottom d-flex flex-column flex-xl-row align-items-xl-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                            <i class="ri-history-line"></i>
                        </div>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Riwayat Perubahan Kepegawaian</h6>
                        <small class="text-muted">Urut dari catatan terbaru.</small>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <div class="input-group" style="max-width: 240px;">
                        <span class="input-group-text bg-light border-end-0"><i class="ri-search-line"></i></span>
                        <input type="text" id="riwayatSearch" class="form-control border-start-0" placeholder="Cari pegawai / nomor SK">
                    </div>
                    <select id="riwayatFilterJenis" class="form-select" style="max-width: 200px;">
                        <option value="">Semua Jenis</option>
                        @foreach ($jenisList as $jenis)
                            <option value="{{ strtolower($jenis) }}">{{ $jenis }}</option>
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
                                <th>Tanggal</th>
                                <th>Pegawai</th>
                                <th>Jenis</th>
                                <th>Keterangan</th>
                                <th>No. SK</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($riwayat as $item)
                                <tr class="riwayat-row"
                                    data-search="{{ strtolower($item['pegawai'] . ' ' . $item['no_sk'] . ' ' . $item['keterangan']) }}"
                                    data-jenis="{{ strtolower($item['jenis']) }}">
                                    <td class="text-muted fs-13">{{ $loop->iteration }}</td>
                                    <td class="fs-13">{{ \Carbon\Carbon::parse($item['tanggal'])->format('d M Y') }}</td>
                                    <td>
                                        <span class="fw-semibold fs-13 d-block">{{ $item['pegawai'] }}</span>
                                        <small class="text-muted">{{ $item['jabatan'] }}</small>
                                    </td>
                                    <td><span class="badge bg-primary-subtle text-primary">{{ $item['jenis'] }}</span></td>
                                    <td class="fs-13 text-muted">{{ $item['keterangan'] }}</td>
                                    <td class="fs-13">{{ $item['no_sk'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-transparent border-top">
                <small class="text-muted" id="riwayatCount">Menampilkan {{ count($riwayat) }} catatan</small>
            </div>
        </div>

    </div>
</div>

<script>
    (function () {
        var search = document.getElementById('riwayatSearch');
        var filterJenis = document.getElementById('riwayatFilterJenis');
        var rows = document.querySelectorAll('.riwayat-row');
        var count = document.getElementById('riwayatCount');

        function applyFilter() {
            var keyword = (search.value || '').toLowerCase().trim();
            var jenis = filterJenis.value;
            var visible = 0;

            rows.forEach(function (row) {
                var match = (!keyword || row.dataset.search.indexOf(keyword) !== -1)
                    && (!jenis || row.dataset.jenis === jenis);

                row.style.display = match ? '' : 'none';
                if (match) {
                    visible++;
                }
            });

            if (count) {
                count.textContent = 'Menampilkan ' + visible + ' catatan';
            }
        }

        [search, filterJenis].forEach(function (element) {
            if (element) {
                element.addEventListener('input', applyFilter);
                element.addEventListener('change', applyFilter);
            }
        });
    })();
</script>
@endsection
