<div>
    <div class="card border-0 shadow-sm rounded-4 mb-3">
        <div class="card-header border-bottom">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                            <i class="ri-calendar-check-line"></i>
                        </div>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Monitoring Slot Jadwal</h5>
                        <small class="text-muted">Pantau kapasitas dan keterisian jadwal.</small>
                    </div>
                </div>

                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-sm rounded-start-pill {{ $mode === 'tabel' ? 'btn-primary' : 'btn-light' }}"
                        wire:click="setMode('tabel')">
                        <i class="ri-table-line me-1"></i> Tabel
                    </button>
                    <button type="button" class="btn btn-sm rounded-end-pill {{ $mode === 'kalender' ? 'btn-primary' : 'btn-light' }}"
                        wire:click="setMode('kalender')">
                        <i class="ri-calendar-line me-1"></i> Kalender
                    </button>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="row g-2 mb-3">
                <div class="col-12 col-lg-3">
                    <label class="form-label fs-12 text-muted text-uppercase fw-medium mb-1">Kegiatan</label>
                    <select class="form-select form-select-sm" wire:model="kegiatan_id">
                        @foreach ($kegiatanList as $item)
                            <option value="{{ $item['id'] }}">{{ $item['nama'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label class="form-label fs-12 text-muted text-uppercase fw-medium mb-1">Jenjang</label>
                    <select class="form-select form-select-sm" wire:model="jenjang_id">
                        <option value="">Semua</option>
                        @foreach ($jenjangList as $item)
                            <option value="{{ $item['id'] }}">{{ $item['nama'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label class="form-label fs-12 text-muted text-uppercase fw-medium mb-1">Tanggal</label>
                    <select class="form-select form-select-sm" wire:model="tanggal">
                        <option value="">Semua</option>
                        @foreach ($dates as $date)
                            <option value="{{ $date }}">{{ \App\Services\Gtk\GtkDemoStore::formatTanggal($date, false) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label class="form-label fs-12 text-muted text-uppercase fw-medium mb-1">Kelas</label>
                    <select class="form-select form-select-sm" wire:model="kelas_id">
                        <option value="">Semua</option>
                        @foreach ($kelasList as $item)
                            <option value="{{ $item['id'] }}">{{ $item['nama'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label class="form-label fs-12 text-muted text-uppercase fw-medium mb-1">Status</label>
                    <select class="form-select form-select-sm" wire:model="status">
                        <option value="">Semua</option>
                        <option value="tersedia">Tersedia</option>
                        <option value="terisi">Terisi</option>
                        <option value="dinonaktifkan">Dinonaktifkan</option>
                    </select>
                </div>
                <div class="col-12 col-lg-1 d-flex align-items-end">
                    <button type="button" class="btn btn-light btn-sm w-100" wire:click="resetFilter" title="Reset filter">
                        <i class="ri-refresh-line"></i>
                    </button>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="badge bg-light text-body border">{{ $summary['total'] }} slot</span>
                <span class="badge bg-success-subtle text-success">{{ $summary['tersedia'] }} tersedia</span>
                <span class="badge bg-primary-subtle text-primary">{{ $summary['terisi'] }} terisi</span>
                <span class="badge bg-danger-subtle text-danger">{{ $summary['nonaktif'] }} dinonaktifkan</span>
                <span class="badge bg-warning-subtle text-warning">{{ $summary['persentase'] }}% keterisian</span>
                <span class="ms-auto text-muted fs-12 d-inline-flex align-items-center gap-1">
                    <span class="spinner-border spinner-border-sm" wire:loading wire:target="kegiatan_id,jenjang_id,tanggal,kelas_id,status,setMode"></span>
                    Data demo
                </span>
            </div>

            @if ($mode === 'tabel')
                <div class="table-responsive">
                    <table class="table table-hover table-nowrap align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="text-uppercase">Tanggal</th>
                                <th class="text-uppercase">Jenjang</th>
                                <th class="text-uppercase">Kelas</th>
                                <th class="text-uppercase">Sesi</th>
                                <th class="text-uppercase">Jam</th>
                                <th class="text-uppercase">Nama Siswa</th>
                                <th class="text-uppercase text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rows as $slot)
                                <tr wire:key="mon-{{ $slot['id'] }}">
                                    <td>
                                        <div class="fw-medium fs-13">{{ $slot['hari'] }}, {{ \App\Services\Gtk\GtkDemoStore::formatTanggal($slot['tanggal'], false) }}</div>
                                    </td>
                                    <td><span class="badge bg-{{ $slot['jenjang_warna'] }}-subtle text-{{ $slot['jenjang_warna'] }}">{{ $slot['jenjang_nama'] }}</span></td>
                                    <td>{{ $slot['kelas_nama'] }}</td>
                                    <td>{{ $slot['sesi_nama'] }}</td>
                                    <td>{{ $slot['jam'] }}</td>
                                    <td>{{ $slot['siswa_nama'] ?? '-' }}</td>
                                    <td class="text-center">
                                        @php
                                            $tone = $slot['status_key'] === 'tersedia' ? 'success' : ($slot['status_key'] === 'terisi' ? 'primary' : 'danger');
                                        @endphp
                                        <span class="badge bg-{{ $tone }}-subtle text-{{ $tone }}">{{ $slot['status_label'] }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-5">Tidak ada slot sesuai filter.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="min-width: 110px;">Sesi</th>
                                @foreach ($dates as $date)
                                    <th class="text-center" style="min-width: 170px;">
                                        <div>{{ \App\Services\Gtk\GtkDemoStore::hari($date) }}</div>
                                        <small class="text-muted">{{ \App\Services\Gtk\GtkDemoStore::formatTanggal($date, false) }}</small>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($sessions as $sesiId => $sesi)
                                <tr wire:key="cal-sesi-{{ $sesiId }}">
                                    <td class="fw-semibold">
                                        {{ $sesi['nama'] ?? 'Sesi ' . $sesiId }}<br>
                                        <small class="text-muted">{{ $sesi ? \App\Services\Gtk\GtkDemoStore::formatJam($sesi['jam_mulai']) . '–' . \App\Services\Gtk\GtkDemoStore::formatJam($sesi['jam_selesai']) : '' }}</small>
                                    </td>
                                    @foreach ($dates as $date)
                                        <td class="align-top">
                                            @forelse (($calendar[$date][$sesiId] ?? []) as $slot)
                                                @php
                                                    $tone = $slot['status_key'] === 'tersedia' ? 'success' : ($slot['status_key'] === 'terisi' ? 'primary' : 'danger');
                                                @endphp
                                                <div class="d-flex justify-content-between align-items-center gap-1 mb-1">
                                                    <span class="fw-medium">{{ $slot['kelas_nama'] }}</span>
                                                    <span class="badge bg-{{ $tone }}-subtle text-{{ $tone }}">{{ $slot['status_label'] }}</span>
                                                </div>
                                                @if ($slot['siswa_nama'])
                                                    <small class="text-muted d-block mb-1">{{ $slot['siswa_nama'] }}</small>
                                                @endif
                                            @empty
                                                <span class="text-muted fs-12">-</span>
                                            @endforelse
                                        </td>
                                    @endforeach
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ count($dates) + 1 }}" class="text-center text-muted py-5">
                                        Tidak ada data untuk ditampilkan pada kalender.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
