<div>
    @if (! $selectedJenjang || ! $selectedTahunAjar)
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body text-center text-muted py-5">
                <i class="ri-filter-3-line fs-32 d-block mb-2"></i>
                <h6 class="mb-1">Parameter belum lengkap</h6>
                <p class="mb-0">Pilih jenjang dan tahun ajar untuk menampilkan laporan jadwal per kelas.</p>
            </div>
        </div>
    @elseif ($classes->isEmpty())
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body text-center text-muted py-5">
                <i class="ri-building-2-line fs-32 d-block mb-2"></i>
                <h6 class="mb-1">Belum ada kelas aktif</h6>
                <p class="mb-0">Tidak ada kelas aktif pada jenjang dan tahun ajar yang dipilih.</p>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header border-bottom">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                <i class="ri-calendar-todo-line"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Laporan Jadwal per Kelas</h5>
                            <small class="text-muted">
                                Daftar sesi dan keterisian jadwal kelas pada hari yang dipilih.
                            </small>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-2">
                        @if ($report)
                            <span class="badge bg-light text-body border rounded-pill px-3 py-2">
                                {{ $report['summary']['total'] }} sesi
                            </span>
                        @endif

                        <button type="button"
                            class="btn btn-primary rounded-pill px-3 d-inline-flex align-items-center gap-2 {{ $selectedKelas ? '' : 'disabled' }}"
                            wire:click="unduhLaporan"
                            wire:loading.attr="disabled"
                            wire:target="unduhLaporan"
                            {{ $selectedKelas ? '' : 'disabled' }}>
                            <span wire:loading.remove wire:target="unduhLaporan">
                                <i class="ri-printer-line"></i>
                                Cetak PDF
                            </span>
                            <span wire:loading wire:target="unduhLaporan">
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                Menyiapkan PDF...
                            </span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="row g-3 mb-4 align-items-end">
                    <div class="col-12 col-lg-4">
                        <label for="gtk-report-kelas" class="form-label small text-muted text-uppercase fw-medium mb-2">
                            Kelas
                        </label>
                        <select id="gtk-report-kelas" class="form-select rounded-3" wire:model="selectedKelas">
                            @foreach ($classes as $kelas)
                                <option value="{{ $kelas->ms_kelas_id }}">{{ $kelas->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-lg-3">
                        <label for="gtk-report-hari" class="form-label small text-muted text-uppercase fw-medium mb-2">
                            Hari
                        </label>
                        <select id="gtk-report-hari" class="form-select rounded-3" wire:model="filterHari">
                            <option value="">Semua Hari</option>
                            @foreach ($days as $day)
                                <option value="{{ $day['tanggal'] }}">{{ $day['label'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-lg-3">
                        <label for="gtk-report-status" class="form-label small text-muted text-uppercase fw-medium mb-2">
                            Status
                        </label>
                        <select id="gtk-report-status" class="form-select rounded-3" wire:model="filterStatus">
                            <option value="">Semua Status</option>
                            <option value="tersedia">Tersedia</option>
                            <option value="terisi">Terisi</option>
                            <option value="belum_dibuat">Belum Dibuat</option>
                        </select>
                    </div>

                    <div class="col-12 col-lg-2">
                        <div class="d-flex gap-2">
                            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                                {{ $report['summary']['terisi'] ?? 0 }} terisi
                            </span>
                            <span class="badge bg-warning-subtle text-warning rounded-pill px-3 py-2">
                                {{ $report['summary']['belum_dibuat'] ?? 0 }} kosong
                            </span>
                        </div>
                    </div>
                </div>

                <div wire:loading.delay
                    wire:target="selectedKelas,filterHari,filterStatus,parameterUpdated"
                    class="text-muted small mb-3">
                    <span class="spinner-border spinner-border-sm me-1"></span> Memuat laporan...
                </div>

                @if ($report)
                    <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                        <div class="fw-semibold text-dark">
                            {{ $report['kelas'] }}
                        </div>
                        <span class="text-muted">&middot;</span>
                        <div class="text-muted">{{ $report['jenjang'] }} / {{ $report['tahunAjar'] }}</div>
                        <span class="text-muted">&middot;</span>
                        <div class="text-muted">{{ $report['kegiatan'] }}</div>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover table-nowrap align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-uppercase" style="width: 60px;">No</th>
                                <th class="text-uppercase">Tanggal</th>
                                <th class="text-uppercase">Hari</th>
                                <th class="text-uppercase">Sesi</th>
                                <th class="text-uppercase">Jam</th>
                                <th class="text-uppercase">Nama Siswa</th>
                                <th class="text-uppercase text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($report['rows'] ?? [] as $row)
                                @php
                                    $statusTone = match ($row['status']) {
                                        'terisi' => 'warning',
                                        'tersedia' => 'success',
                                        default => 'secondary',
                                    };
                                @endphp
                                <tr wire:key="gtk-report-{{ $row['sesi_id'] }}">
                                    <td class="text-muted">{{ $loop->iteration }}</td>
                                    <td>{{ $row['tanggal_label'] }}</td>
                                    <td>{{ $row['hari'] }}</td>
                                    <td class="fw-medium">{{ $row['sesi'] }}</td>
                                    <td>{{ $row['jam'] }}</td>
                                    <td>
                                        @if ($row['siswa_nama'] !== '-')
                                            <span class="fw-medium text-dark">
                                                <i class="ri-user-3-line text-primary me-1"></i>{{ $row['siswa_nama'] }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-{{ $statusTone }}-subtle text-{{ $statusTone }}">
                                            {{ $row['status_label'] }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="text-center text-muted py-4">
                                            <i class="ri-calendar-close-line fs-32 d-block mb-2 text-primary"></i>
                                            <div class="fw-semibold text-dark">Belum ada data jadwal</div>
                                            <small>Tidak ada sesi pada hari dan kriteria laporan ini.</small>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>
