@extends('template_kepegawaian.v_template')
@section('content')

@php
    $rupiah = fn ($nilai) => 'Rp ' . number_format($nilai, 0, ',', '.');
@endphp

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">

        @include('kepegawaian.partials.page-title', [
            'title' => 'Data Pegawai',
            'section' => 'Data Master',
            'subtitle' => 'Daftar seluruh pegawai sekolah beserta informasi kepegawaian dan kontak.',
        ])

        @include('kepegawaian.partials.demo-notice', [
            'message' => 'Pencarian, filter, dan detail pegawai bekerja pada data dummy. Tombol tambah dan edit belum menyimpan ke database.',
        ])

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header border-bottom">
                <div class="d-flex flex-column flex-xl-row align-items-xl-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                <i class="ri-team-line"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Daftar Pegawai</h6>
                            <small class="text-muted">{{ count($employees) }} pegawai terdaftar pada data demonstrasi.</small>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <div class="input-group" style="max-width: 240px;">
                            <span class="input-group-text bg-light border-end-0"><i class="ri-search-line"></i></span>
                            <input type="text" id="pegawaiSearch" class="form-control border-start-0" placeholder="Cari nama / NIP / NIK">
                        </div>
                        <button type="button" class="btn btn-primary"
                            onclick="kepegawaianDemoNotif('Form tambah pegawai masih berupa demonstrasi.')">
                            <i class="ri-add-line align-middle me-1"></i> Tambah Pegawai
                        </button>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="row g-2 mb-3">
                    <div class="col-md-3">
                        <select id="pegawaiFilterJabatan" class="form-select">
                            <option value="">Semua Jabatan</option>
                            @foreach ($jabatan as $item)
                                <option value="{{ strtolower($item['nama']) }}">{{ $item['nama'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select id="pegawaiFilterUnit" class="form-select">
                            <option value="">Semua Unit Kerja</option>
                            @foreach ($unitKerja as $item)
                                <option value="{{ strtolower($item['nama']) }}">{{ $item['nama'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select id="pegawaiFilterStatus" class="form-select">
                            <option value="">Semua Status Kepegawaian</option>
                            @foreach ($statusKepegawaian as $item)
                                <option value="{{ strtolower($item['nama']) }}">{{ $item['nama'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select id="pegawaiFilterAktif" class="form-select">
                            <option value="">Semua Status Aktif</option>
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="pegawaiTable">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 46px;">No.</th>
                                <th>Foto</th>
                                <th>NIP / NIK</th>
                                <th>Nama Pegawai</th>
                                <th>Jenis Kelamin</th>
                                <th>Jabatan</th>
                                <th>Unit Kerja</th>
                                <th>Status Kepegawaian</th>
                                <th>Tanggal Bergabung</th>
                                <th>Status Aktif</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($employees as $employee)
                                <tr class="pegawai-row"
                                    data-nama="{{ strtolower($employee['nama']) }}"
                                    data-search="{{ strtolower($employee['nama'] . ' ' . $employee['nip'] . ' ' . $employee['nik']) }}"
                                    data-jabatan="{{ strtolower($employee['jabatan']) }}"
                                    data-unit="{{ strtolower($employee['unit_kerja']) }}"
                                    data-status="{{ strtolower($employee['status_kepegawaian']) }}"
                                    data-aktif="{{ strtolower($employee['status_aktif']) }}">
                                    <td class="text-muted fs-13">{{ $loop->iteration }}</td>
                                    <td>
                                        @include('kepegawaian.partials.avatar', [
                                            'nama' => $employee['nama'],
                                            'tone' => $employee['status_aktif'] === 'Aktif' ? 'primary' : 'secondary',
                                        ])
                                    </td>
                                    <td>
                                        <span class="fw-semibold fs-13 d-block">{{ $employee['nip'] }}</span>
                                        <small class="text-muted">NIK {{ $employee['nik'] }}</small>
                                    </td>
                                    <td>
                                        <span class="fw-semibold fs-13 d-block">{{ $employee['nama'] }}</span>
                                        <small class="text-muted">{{ $employee['email'] }}</small>
                                    </td>
                                    <td class="fs-13">{{ $employee['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                    <td class="fs-13">{{ $employee['jabatan'] }}</td>
                                    <td class="fs-13">{{ $employee['unit_kerja'] }}</td>
                                    <td>
                                        <span class="badge bg-info-subtle text-info">{{ $employee['status_kepegawaian'] }}</span>
                                    </td>
                                    <td class="fs-13">{{ \Carbon\Carbon::parse($employee['tanggal_bergabung'])->format('d M Y') }}</td>
                                    <td>
                                        @include('kepegawaian.partials.status-badge', ['status' => $employee['status_aktif']])
                                    </td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-soft-primary" data-bs-toggle="modal"
                                            data-bs-target="#pegawaiDetail{{ $employee['id'] }}">
                                            <i class="ri-eye-line"></i> Detail
                                        </button>
                                        <button type="button" class="btn btn-sm btn-soft-warning"
                                            onclick="kepegawaianDemoNotif('Form edit pegawai masih berupa demonstrasi.')">
                                            <i class="ri-edit-line"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center text-muted py-5">Belum ada data pegawai.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <small class="text-muted" id="pegawaiCount">Menampilkan {{ count($employees) }} pegawai</small>
                    <nav aria-label="Pagination demonstrasi">
                        <ul class="pagination pagination-sm mb-0">
                            <li class="page-item disabled"><a class="page-link" href="#">Sebelumnya</a></li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item disabled"><a class="page-link" href="#">Berikutnya</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>

        {{-- Modal detail pegawai --}}
        @foreach ($employees as $employee)
            <div class="modal fade" id="pegawaiDetail{{ $employee['id'] }}" tabindex="-1" aria-hidden="true" wire:ignore.self>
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
                                    <p class="mb-0 fs-13 text-muted">{{ $employee['jabatan'] }} &bull; {{ $employee['unit_kerja'] }}</p>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body p-3 p-lg-4">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <h6 class="fw-bold text-uppercase fs-12 text-muted mb-3">Identitas Pribadi</h6>
                                    <ul class="list-unstyled mb-0 fs-13">
                                        <li class="d-flex justify-content-between py-1"><span class="text-muted">NIK</span><span class="fw-medium">{{ $employee['nik'] }}</span></li>
                                        <li class="d-flex justify-content-between py-1"><span class="text-muted">Tempat, Tanggal Lahir</span><span class="fw-medium text-end">{{ $employee['tempat_lahir'] }}, {{ \Carbon\Carbon::parse($employee['tanggal_lahir'])->format('d M Y') }}</span></li>
                                        <li class="d-flex justify-content-between py-1"><span class="text-muted">Usia</span><span class="fw-medium">{{ $employee['umur'] }} tahun</span></li>
                                        <li class="d-flex justify-content-between py-1"><span class="text-muted">Jenis Kelamin</span><span class="fw-medium">{{ $employee['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' }}</span></li>
                                        <li class="d-flex justify-content-between py-1"><span class="text-muted">Agama</span><span class="fw-medium">{{ $employee['agama'] }}</span></li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="fw-bold text-uppercase fs-12 text-muted mb-3">Informasi Kepegawaian</h6>
                                    <ul class="list-unstyled mb-0 fs-13">
                                        <li class="d-flex justify-content-between py-1"><span class="text-muted">NIP</span><span class="fw-medium">{{ $employee['nip'] }}</span></li>
                                        <li class="d-flex justify-content-between py-1"><span class="text-muted">Jabatan</span><span class="fw-medium text-end">{{ $employee['jabatan'] }}</span></li>
                                        <li class="d-flex justify-content-between py-1"><span class="text-muted">Unit Kerja</span><span class="fw-medium text-end">{{ $employee['unit_kerja'] }}</span></li>
                                        <li class="d-flex justify-content-between py-1"><span class="text-muted">Status</span><span class="fw-medium text-end">{{ $employee['status_kepegawaian'] }}</span></li>
                                        <li class="d-flex justify-content-between py-1"><span class="text-muted">Status Aktif</span><span class="fw-medium">{{ $employee['status_aktif'] }}</span></li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="fw-bold text-uppercase fs-12 text-muted mb-3">Informasi Pendidikan</h6>
                                    <ul class="list-unstyled mb-0 fs-13">
                                        <li class="d-flex justify-content-between py-1"><span class="text-muted">Pendidikan</span><span class="fw-medium">{{ $employee['pendidikan'] }}</span></li>
                                        <li class="d-flex justify-content-between py-1"><span class="text-muted">Jurusan</span><span class="fw-medium text-end">{{ $employee['jurusan'] }}</span></li>
                                    </ul>
                                    <h6 class="fw-bold text-uppercase fs-12 text-muted mt-4 mb-3">Informasi Kontak</h6>
                                    <ul class="list-unstyled mb-0 fs-13">
                                        <li class="d-flex justify-content-between py-1"><span class="text-muted">Email</span><span class="fw-medium text-end">{{ $employee['email'] }}</span></li>
                                        <li class="d-flex justify-content-between py-1"><span class="text-muted">Telepon</span><span class="fw-medium">{{ $employee['telepon'] }}</span></li>
                                        <li class="d-flex justify-content-between py-1"><span class="text-muted">Alamat</span><span class="fw-medium text-end">{{ $employee['alamat'] }}</span></li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="fw-bold text-uppercase fs-12 text-muted mb-3">Informasi Masa Kerja</h6>
                                    <ul class="list-unstyled mb-0 fs-13">
                                        <li class="d-flex justify-content-between py-1"><span class="text-muted">Tanggal Bergabung</span><span class="fw-medium">{{ \Carbon\Carbon::parse($employee['tanggal_bergabung'])->format('d M Y') }}</span></li>
                                        <li class="d-flex justify-content-between py-1"><span class="text-muted">Masa Kerja</span><span class="fw-medium">{{ $employee['masa_kerja'] }}</span></li>
                                        <li class="d-flex justify-content-between py-1"><span class="text-muted">Bank</span><span class="fw-medium">{{ $employee['bank'] }}</span></li>
                                        <li class="d-flex justify-content-between py-1"><span class="text-muted">No. Rekening</span><span class="fw-medium">{{ $employee['no_rekening'] }}</span></li>
                                        <li class="d-flex justify-content-between py-1"><span class="text-muted">NPWP</span><span class="fw-medium">{{ $employee['npwp'] }}</span></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-0">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                            <button type="button" class="btn btn-primary"
                                onclick="kepegawaianDemoNotif('Form edit pegawai masih berupa demonstrasi.')">
                                <i class="ri-edit-line align-middle me-1"></i> Edit Pegawai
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
        var search = document.getElementById('pegawaiSearch');
        var filterJabatan = document.getElementById('pegawaiFilterJabatan');
        var filterUnit = document.getElementById('pegawaiFilterUnit');
        var filterStatus = document.getElementById('pegawaiFilterStatus');
        var filterAktif = document.getElementById('pegawaiFilterAktif');
        var rows = document.querySelectorAll('.pegawai-row');
        var count = document.getElementById('pegawaiCount');

        function applyFilter() {
            var keyword = (search.value || '').toLowerCase().trim();
            var jabatan = filterJabatan.value;
            var unit = filterUnit.value;
            var status = filterStatus.value;
            var aktif = filterAktif.value;
            var visible = 0;

            rows.forEach(function (row) {
                var match = (!keyword || row.dataset.search.indexOf(keyword) !== -1)
                    && (!jabatan || row.dataset.jabatan === jabatan)
                    && (!unit || row.dataset.unit === unit)
                    && (!status || row.dataset.status === status)
                    && (!aktif || row.dataset.aktif === aktif);

                row.style.display = match ? '' : 'none';
                if (match) {
                    visible++;
                }
            });

            if (count) {
                count.textContent = 'Menampilkan ' + visible + ' pegawai';
            }
        }

        [search, filterJabatan, filterUnit, filterStatus, filterAktif].forEach(function (element) {
            if (element) {
                element.addEventListener('input', applyFilter);
                element.addEventListener('change', applyFilter);
            }
        });
    })();
</script>
@endsection
