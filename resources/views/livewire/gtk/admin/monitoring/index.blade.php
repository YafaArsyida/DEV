<div>
    @if (! $selectedJenjang || ! $selectedTahunAjar)
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <div class="card-body text-center text-muted py-5">
                <i class="ri-filter-3-line fs-32 d-block mb-2"></i>
                <h6 class="mb-1">Parameter belum lengkap</h6>
                <p class="mb-0">Pilih jenjang dan tahun ajar untuk memantau jadwal Gelar Tutur Karya.</p>
            </div>
        </div>
    @else
        {{-- Tabel Monitoring --}}
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header border-bottom">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                <i class="ri-calendar-check-line"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Monitoring Jadwal</h5>
                            <small class="text-muted">Distribusi kuota per sesi dan kelas pada parameter terpilih.</small>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="badge bg-light text-body border rounded-pill px-3 py-2">
                            {{ $summary['percentage'] }}% keterisian
                        </span>
                        <button type="button" class="btn btn-success rounded-pill px-3"
                            wire:click="cetakLaporanKelas"
                            wire:loading.attr="disabled"
                            wire:target="cetakLaporanKelas">
                            <i class="ri-printer-line me-1"></i> Cetak Jadwal Kelas
                        </button>
                        <a href="{{ route('gtk.jadwal') }}" class="btn btn-primary rounded-pill px-3">
                            <i class="ri-magic-line me-1"></i> Generator Jadwal
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="row g-3 mb-4 align-items-end">
                    <div class="col-12 col-lg-3">
                        <label for="gtk-monitoring-search" class="form-label small text-muted text-uppercase fw-medium mb-2">
                            Pencarian Kelas
                        </label>
                        <div class="search-box">
                            <input id="gtk-monitoring-search" type="text" class="form-control search"
                                wire:model.debounce.300ms="search" placeholder="Cari nama kelas...">
                            <i class="ri-search-line search-icon"></i>
                        </div>
                    </div>

                    <div class="col-12 col-lg-3">
                        <label for="gtk-monitoring-filter-sesi" class="form-label small text-muted text-uppercase fw-medium mb-2">
                            Filter Sesi
                        </label>
                        <select id="gtk-monitoring-filter-sesi" class="form-select rounded-3" wire:model="filterSesi">
                            <option value="">Semua Sesi</option>
                            @foreach ($sessions as $sesi)
                                <option value="{{ $sesi->gtk_sesi_id }}">
                                    {{ $sesi->tanggal?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                    &middot; {{ substr($sesi->jam_mulai, 0, 5) }}-{{ substr($sesi->jam_selesai, 0, 5) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-lg-3">
                        <label for="gtk-monitoring-filter-kelas" class="form-label small text-muted text-uppercase fw-medium mb-2">
                            Filter Kelas
                        </label>
                        <select id="gtk-monitoring-filter-kelas" class="form-select rounded-3" wire:model="filterKelas">
                            <option value="">Semua Kelas</option>
                            @foreach ($classes as $kelas)
                                <option value="{{ $kelas->ms_kelas_id }}">{{ $kelas->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-lg-3">
                        <label for="gtk-monitoring-filter-status" class="form-label small text-muted text-uppercase fw-medium mb-2">
                            Filter Status
                        </label>
                        <select id="gtk-monitoring-filter-status" class="form-select rounded-3" wire:model="filterStatus">
                            <option value="">Semua Status</option>
                            <option value="tersedia">Tersedia</option>
                            <option value="terisi">Terisi</option>
                            <option value="belum_dibuat">Belum Dibuat</option>
                        </select>
                    </div>
                </div>

                <div wire:loading.delay
                    wire:target="search,filterSesi,filterKelas,filterStatus,parameterUpdated,gotoPage,nextPage,previousPage,refreshMonitoring"
                    class="text-muted small mb-3">
                    <span class="spinner-border spinner-border-sm me-1"></span> Memuat data...
                </div>

                @if ($summary['total_kuota'] === 0)
                    <div class="alert alert-light border rounded-4 d-flex align-items-start gap-3 mb-3">
                        <i class="ri-information-line text-primary fs-20"></i>
                        <div>
                            <h6 class="fw-semibold mb-1">Belum ada kuota terbentuk</h6>
                            <p class="mb-0 fs-13">
                                Belum ada kuota pada parameter ini. Jalankan
                                <a href="{{ route('gtk.jadwal') }}" class="fw-semibold">Generator Jadwal</a>
                                terlebih dahulu untuk membuat kuota.
                            </p>
                        </div>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover table-nowrap align-middle mb-0" style="width:100%">
                        <thead class="table-light">
                            <tr>
                                <th class="text-uppercase" style="width: 60px;">No</th>
                                <th class="text-uppercase">Sesi</th>
                                <th class="text-uppercase">Tanggal</th>
                                <th class="text-uppercase">Jam</th>
                                <th class="text-uppercase">Kelas</th>
                                <th class="text-uppercase">Nama Siswa</th>
                                <th class="text-uppercase text-center">Status</th>
                                <th class="text-uppercase text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rows as $key => $row)
                                @php
                                    $sesi = $row['sesi'];
                                    $kelas = $row['kelas'];
                                    $statusMap = [
                                        'tersedia' => ['label' => 'Tersedia', 'tone' => 'success'],
                                        'terisi' => ['label' => 'Terisi', 'tone' => 'warning'],
                                        'belum_dibuat' => ['label' => 'Belum Dibuat', 'tone' => 'secondary'],
                                    ];
                                    $status = $statusMap[$row['status']] ?? $statusMap['belum_dibuat'];
                                @endphp
                                <tr wire:key="gtk-monitoring-{{ $sesi->gtk_sesi_id }}-{{ $kelas->ms_kelas_id }}">
                                    <td>{{ ($rows->firstItem() ?? 1) + $key }}</td>
                                    <td>
                                        <div class="fw-medium text-dark">Sesi {{ $sesi->urutan }}</div>
                                        <small class="text-muted">
                                            {{ $sesi->gtk_periode_jenjang->gtk_kegiatan->nama_kegiatan ?? '-' }}
                                        </small>
                                    </td>
                                    <td>{{ $sesi->tanggal?->locale('id')->translatedFormat('d F Y') ?? '-' }}</td>
                                    <td>
                                        <span class="fw-medium">
                                            {{ substr($sesi->jam_mulai, 0, 5) }} - {{ substr($sesi->jam_selesai, 0, 5) }}
                                        </span>
                                    </td>
                                    <td class="fw-semibold">{{ $kelas->nama_kelas ?? '-' }}</td>
                                    <td>
                                        @if ($row['siswa_nama'])
                                            <div class="fw-medium text-dark">
                                                <i class="ri-user-3-line text-primary me-1"></i>{{ $row['siswa_nama'] }}
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-{{ $status['tone'] }}-subtle text-{{ $status['tone'] }}">
                                            {{ $status['label'] }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="#ModalDetailMonitoring" data-bs-toggle="modal"
                                            class="btn btn-soft-primary btn-sm rounded-pill px-3"
                                            title="Detail Kuota"
                                            wire:click.prevent="$emit('loadDetailMonitoring', {{ $sesi->gtk_sesi_id }}, {{ $kelas->ms_kelas_id }})">
                                            <i class="ri-eye-line me-1"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8">
                                        <div class="text-center text-muted py-5">
                                            <i class="ri-inbox-line fs-32 d-block mb-2"></i>
                                            @if ($sessions->isEmpty())
                                                <h6 class="mb-1">Belum ada sesi</h6>
                                                <p class="mb-3">Belum ada sesi pada jenjang dan tahun ajar ini.</p>
                                                <a href="{{ route('gtk.sesi') }}" class="btn btn-soft-primary rounded-pill px-4">
                                                    <i class="ri-settings-3-line me-1"></i> Atur Sesi
                                                </a>
                                            @elseif ($classes->isEmpty())
                                                <h6 class="mb-1">Belum ada kelas aktif</h6>
                                                <p class="mb-0">Belum ada kelas aktif pada jenjang dan tahun ajar ini.</p>
                                            @else
                                                <h6 class="mb-1">Tidak ada data</h6>
                                                <p class="mb-0">Tidak ada kombinasi sesi dan kelas yang cocok dengan filter atau pencarian.</p>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($rows && $rows->hasPages())
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                        <div class="text-muted fs-13">
                            Menampilkan {{ $rows->firstItem() ?? 0 }}-{{ $rows->lastItem() ?? 0 }}
                            dari {{ $rows->total() }} baris
                        </div>
                        {{ $rows->links() }}
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
