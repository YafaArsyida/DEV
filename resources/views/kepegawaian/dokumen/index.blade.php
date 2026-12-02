@extends('template_kepegawaian.v_template')
@section('content')

@php
    $semuaJenis = array_values(array_unique(array_column($dokumen, 'jenis')));
    $tersedia = count(array_filter($dokumen, fn ($item) => $item['status'] === 'Tersedia'));
    $menunggu = count(array_filter($dokumen, fn ($item) => $item['status'] === 'Menunggu Verifikasi'));
    $tidakAda = count(array_filter($dokumen, fn ($item) => $item['status'] === 'Tidak Ada'));
@endphp

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">

        @include('kepegawaian.partials.page-title', [
            'title' => 'Dokumen Pegawai',
            'section' => 'Administrasi',
            'subtitle' => 'Arsip dokumen kepegawaian seperti SK, ijazah, KTP, dan sertifikat pegawai.',
        ])

        @include('kepegawaian.partials.demo-notice', [
            'message' => 'Daftar dan status dokumen merupakan data demonstrasi. Unggah dan verifikasi dokumen belum tersedia.',
        ])

        <div class="row g-3 g-lg-4">
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Total Dokumen',
                'value' => count($dokumen) . ' Dokumen',
                'hint' => 'Seluruh arsip dummy',
                'icon' => 'ri-folder-2-line',
                'tone' => 'primary',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Tersedia',
                'value' => $tersedia . ' Dokumen',
                'hint' => 'Sudah terverifikasi',
                'icon' => 'ri-checkbox-circle-line',
                'tone' => 'success',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Menunggu Verifikasi',
                'value' => $menunggu . ' Dokumen',
                'hint' => 'Perlu ditinjau',
                'icon' => 'ri-time-line',
                'tone' => 'warning',
            ])
            @include('kepegawaian.partials.stat-card', [
                'label' => 'Belum Tersedia',
                'value' => $tidakAda . ' Dokumen',
                'hint' => 'Belum diunggah',
                'icon' => 'ri-file-unknow-line',
                'tone' => 'danger',
            ])
        </div>

        <div class="card border-0 shadow-sm rounded-4 mt-4">
            <div class="card-header border-bottom">
                <div class="d-flex flex-column flex-xl-row align-items-xl-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                <i class="ri-folder-2-line"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Arsip Dokumen Kepegawaian</h6>
                            <small class="text-muted">Cari berdasarkan pegawai atau jenis dokumen.</small>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <div class="input-group" style="max-width: 240px;">
                            <span class="input-group-text bg-light border-end-0"><i class="ri-search-line"></i></span>
                            <input type="text" id="dokumenSearch" class="form-control border-start-0" placeholder="Cari pegawai / nomor">
                        </div>
                        <select id="dokumenFilterJenis" class="form-select" style="max-width: 190px;">
                            <option value="">Semua Jenis</option>
                            @foreach ($semuaJenis as $jenis)
                                <option value="{{ strtolower($jenis) }}">{{ $jenis }}</option>
                            @endforeach
                        </select>
                        <select id="dokumenFilterStatus" class="form-select" style="max-width: 180px;">
                            <option value="">Semua Status</option>
                            <option value="tersedia">Tersedia</option>
                            <option value="menunggu verifikasi">Menunggu Verifikasi</option>
                            <option value="tidak ada">Tidak Ada</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 60px;">No.</th>
                                <th>Pegawai</th>
                                <th>Jenis Dokumen</th>
                                <th>Nomor Dokumen</th>
                                <th>Tanggal Unggah</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dokumen as $item)
                                <tr class="dokumen-row"
                                    data-search="{{ strtolower($item['pegawai'] . ' ' . $item['nomor'] . ' ' . $item['jenis']) }}"
                                    data-jenis="{{ strtolower($item['jenis']) }}"
                                    data-status="{{ strtolower($item['status']) }}">
                                    <td class="text-muted fs-13">{{ $loop->iteration }}</td>
                                    <td>
                                        <span class="fw-semibold fs-13 d-block">{{ $item['pegawai'] }}</span>
                                        <small class="text-muted">{{ $item['jabatan'] }}</small>
                                    </td>
                                    <td class="fs-13">{{ $item['jenis'] }}</td>
                                    <td class="fs-13">{{ $item['nomor'] }}</td>
                                    <td class="fs-13">{{ \Carbon\Carbon::parse($item['tanggal'])->format('d M Y') }}</td>
                                    <td>@include('kepegawaian.partials.status-badge', ['status' => $item['status']])</td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-soft-primary dokumen-detail"
                                            data-bs-toggle="modal" data-bs-target="#dokumenDetailModal"
                                            data-pegawai="{{ $item['pegawai'] }}"
                                            data-jabatan="{{ $item['jabatan'] }}"
                                            data-jenis="{{ $item['jenis'] }}"
                                            data-nomor="{{ $item['nomor'] }}"
                                            data-tanggal="{{ \Carbon\Carbon::parse($item['tanggal'])->format('d M Y') }}"
                                            data-status="{{ $item['status'] }}"
                                            data-keterangan="{{ $item['keterangan'] }}">
                                            <i class="ri-eye-line"></i> Lihat
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-transparent border-top">
                <small class="text-muted" id="dokumenCount">Menampilkan {{ count($dokumen) }} dokumen</small>
            </div>
        </div>

        <div class="modal fade" id="dokumenDetailModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header bg-primary-subtle border-0">
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar-sm flex-shrink-0">
                                <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                    <i class="ri-file-text-line"></i>
                                </div>
                            </div>
                            <div>
                                <h5 class="modal-title mb-1" id="dokumenModalJenis">Detail Dokumen</h5>
                                <p class="mb-0 fs-13 text-muted" id="dokumenModalPegawai">-</p>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body p-3 p-lg-4">
                        <ul class="list-unstyled fs-13 mb-0">
                            <li class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Jabatan</span><span class="fw-medium" id="dokumenModalJabatan">-</span></li>
                            <li class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Nomor Dokumen</span><span class="fw-medium" id="dokumenModalNomor">-</span></li>
                            <li class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Tanggal Unggah</span><span class="fw-medium" id="dokumenModalTanggal">-</span></li>
                            <li class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Status</span><span class="fw-medium" id="dokumenModalStatus">-</span></li>
                            <li class="pt-3"><span class="text-muted d-block mb-1">Keterangan</span><span id="dokumenModalKeterangan">-</span></li>
                        </ul>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                        <button type="button" class="btn btn-primary"
                            onclick="kepegawaianDemoNotif('Preview dokumen masih berupa demonstrasi.')">
                            <i class="ri-eye-line align-middle me-1"></i> Preview Dokumen
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    (function () {
        var search = document.getElementById('dokumenSearch');
        var filterJenis = document.getElementById('dokumenFilterJenis');
        var filterStatus = document.getElementById('dokumenFilterStatus');
        var rows = document.querySelectorAll('.dokumen-row');
        var count = document.getElementById('dokumenCount');

        function applyFilter() {
            var keyword = (search.value || '').toLowerCase().trim();
            var jenis = filterJenis.value;
            var status = filterStatus.value;
            var visible = 0;

            rows.forEach(function (row) {
                var match = (!keyword || row.dataset.search.indexOf(keyword) !== -1)
                    && (!jenis || row.dataset.jenis === jenis)
                    && (!status || row.dataset.status === status);

                row.style.display = match ? '' : 'none';
                if (match) {
                    visible++;
                }
            });

            if (count) {
                count.textContent = 'Menampilkan ' + visible + ' dokumen';
            }
        }

        [search, filterJenis, filterStatus].forEach(function (element) {
            if (element) {
                element.addEventListener('input', applyFilter);
                element.addEventListener('change', applyFilter);
            }
        });

        document.querySelectorAll('.dokumen-detail').forEach(function (button) {
            button.addEventListener('click', function () {
                document.getElementById('dokumenModalJenis').textContent = button.dataset.jenis;
                document.getElementById('dokumenModalPegawai').textContent = button.dataset.pegawai;
                document.getElementById('dokumenModalJabatan').textContent = button.dataset.jabatan;
                document.getElementById('dokumenModalNomor').textContent = button.dataset.nomor;
                document.getElementById('dokumenModalTanggal').textContent = button.dataset.tanggal;
                document.getElementById('dokumenModalStatus').textContent = button.dataset.status;
                document.getElementById('dokumenModalKeterangan').textContent = button.dataset.keterangan;
            });
        });
    })();
</script>
@endsection
