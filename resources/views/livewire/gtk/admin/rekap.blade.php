<div>
    <div class="card border-0 shadow-sm rounded-4 mb-3 gtk-no-print">
        <div class="card-body p-3 p-lg-4">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                            <i class="ri-file-chart-line"></i>
                        </div>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">{{ $kegiatan['nama'] ?? 'Rekapitulasi GTK' }}</h5>
                        <small class="text-muted">{{ $kegiatan['tahun_ajaran'] ?? '' }} &bull; Data demo</small>
                    </div>
                </div>

                <div class="d-flex gap-2 flex-wrap align-items-end">
                    <div>
                        <label class="form-label fs-12 text-muted text-uppercase fw-medium mb-1">Jenjang</label>
                        <select class="form-select form-select-sm" wire:model="jenjang_id" style="min-width: 150px;">
                            <option value="">Semua jenjang</option>
                            @foreach ($jenjangList as $jenjang)
                                <option value="{{ $jenjang['id'] }}">{{ $jenjang['nama'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <a href="{{ route('gtk.rekap.export') }}" class="btn btn-success btn-sm rounded-pill px-3">
                        <i class="ri-file-excel-2-line me-1"></i> Export CSV
                    </a>
                    <button type="button" class="btn btn-primary btn-sm rounded-pill px-3" onclick="window.print()">
                        <i class="ri-printer-line me-1"></i> Cetak Rekap
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 g-lg-4 mb-1">
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3">
                    <small class="text-muted text-uppercase fw-medium">Siswa Sasaran</small>
                    <h4 class="fw-semibold mb-0">{{ $stats['total_siswa'] }}</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3">
                    <small class="text-muted text-uppercase fw-medium">Sudah Memilih</small>
                    <h4 class="fw-semibold mb-0 text-success">{{ $stats['sudah_memilih'] }}</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3">
                    <small class="text-muted text-uppercase fw-medium">Belum Memilih</small>
                    <h4 class="fw-semibold mb-0 text-warning">{{ $stats['belum_memilih'] }}</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3">
                    <small class="text-muted text-uppercase fw-medium">Keterisian</small>
                    <h4 class="fw-semibold mb-0 text-primary">{{ $stats['persentase'] }}%</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 g-lg-4 mt-1">
        <div class="col-xl-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header border-bottom"><h6 class="fw-bold mb-0">Rekap per Jenjang</h6></div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Jenjang</th>
                                    <th class="text-center">Siswa</th>
                                    <th class="text-center">Sudah</th>
                                    <th class="text-center">Belum</th>
                                    <th class="text-center">Slot</th>
                                    <th class="text-center">Terisi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($perJenjang as $row)
                                    <tr>
                                        <td>
                                            <span class="badge bg-{{ $row['jenjang']['warna'] }}-subtle text-{{ $row['jenjang']['warna'] }}">{{ $row['jenjang']['nama'] }}</span>
                                        </td>
                                        <td class="text-center">{{ $row['total_siswa'] }}</td>
                                        <td class="text-center text-success">{{ $row['sudah_memilih'] }}</td>
                                        <td class="text-center text-warning">{{ $row['belum_memilih'] }}</td>
                                        <td class="text-center">{{ $row['total_slot'] }}</td>
                                        <td class="text-center">{{ $row['terisi'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">Rekap per Tanggal</h6>
                    <span class="badge bg-primary-subtle text-primary">{{ count($perTanggal) }} hari</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th class="text-center">Total Slot</th>
                                    <th class="text-center">Terisi</th>
                                    <th class="text-center">Keterisian</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($perTanggal as $row)
                                    <tr>
                                        <td>{{ $row['hari'] }}, {{ $row['label'] }}</td>
                                        <td class="text-center">{{ $row['total'] }}</td>
                                        <td class="text-center">{{ $row['terisi'] }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-{{ $row['persentase'] > 50 ? 'success' : 'warning' }}-subtle text-{{ $row['persentase'] > 50 ? 'success' : 'warning' }}">
                                                {{ $row['persentase'] }}%
                                            </span>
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

    <div class="card border-0 shadow-sm rounded-4 mt-3">
        <div class="card-header border-bottom"><h6 class="fw-bold mb-0">Rekap per Kelas</h6></div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-nowrap align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Jenjang</th>
                            <th>Kelas</th>
                            <th class="text-center">Siswa</th>
                            <th class="text-center">Sudah Memilih</th>
                            <th class="text-center">Belum Memilih</th>
                            <th class="text-center">Total Slot</th>
                            <th class="text-center">Terisi</th>
                            <th class="text-center">Tersedia</th>
                            <th style="min-width: 150px;">Keterisian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($perKelas as $row)
                            <tr>
                                <td>{{ $row['jenjang_id'] }}</td>
                                <td class="fw-semibold">{{ $row['kelas']['nama'] }}</td>
                                <td class="text-center">{{ $row['total_siswa'] }}</td>
                                <td class="text-center text-success">{{ $row['sudah_memilih'] }}</td>
                                <td class="text-center text-warning">{{ $row['belum_memilih'] }}</td>
                                <td class="text-center">{{ $row['total_slot'] }}</td>
                                <td class="text-center">{{ $row['terisi'] }}</td>
                                <td class="text-center">{{ $row['tersedia'] }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height: 6px;">
                                            <div class="progress-bar bg-primary" style="width: {{ min(100, $row['persentase']) }}%"></div>
                                        </div>
                                        <span class="fs-12 fw-semibold">{{ $row['persentase'] }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center text-muted py-4">Tidak ada data kelas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="row g-3 g-lg-4 mt-1">
        <div class="col-xl-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">Siswa Sudah Memilih</h6>
                    <span class="badge bg-success-subtle text-success">{{ count($selected) }}</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive" style="max-height: 360px;">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>Siswa</th>
                                    <th>Kelas</th>
                                    <th class="text-center">Jenjang</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($selected as $siswa)
                                    <tr>
                                        <td>
                                            <div class="fw-medium fs-13">{{ $siswa['nama'] }}</div>
                                            <small class="text-muted">{{ $siswa['nomor_induk'] }}</small>
                                        </td>
                                        <td>{{ $siswa['kelas_id'] }}</td>
                                        <td class="text-center">{{ $siswa['jenjang_id'] }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted py-4">Belum ada siswa memilih.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">Siswa Belum Memilih</h6>
                    <span class="badge bg-warning-subtle text-warning">{{ count($unselected) }}</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive" style="max-height: 360px;">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>Siswa</th>
                                    <th>Kelas</th>
                                    <th class="text-center">Jenjang</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($unselected as $siswa)
                                    <tr>
                                        <td>
                                            <div class="fw-medium fs-13">{{ $siswa['nama'] }}</div>
                                            <small class="text-muted">{{ $siswa['nomor_induk'] }}</small>
                                        </td>
                                        <td>{{ $siswa['kelas_id'] }}</td>
                                        <td class="text-center">{{ $siswa['jenjang_id'] }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted py-4">Seluruh siswa sudah memilih.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mt-3">
        <div class="card-body p-3 d-flex flex-wrap gap-3 fs-13">
            <span><i class="ri-checkbox-blank-circle-line text-success me-1"></i>{{ $slotStats['tersedia'] }} slot tersedia</span>
            <span><i class="ri-checkbox-blank-circle-line text-primary me-1"></i>{{ $slotStats['terisi'] }} slot terisi</span>
            <span><i class="ri-checkbox-blank-circle-line text-danger me-1"></i>{{ $slotStats['dinonaktifkan'] }} slot dinonaktifkan</span>
            <span class="ms-auto text-muted">Total {{ $slotStats['total'] }} slot</span>
        </div>
    </div>
</div>
