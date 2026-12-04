<div>
    <div class="row g-3 g-lg-4">
        <div class="col-xl-5">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header border-bottom">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                <i class="ri-magic-line"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Konfigurasi Generator</h6>
                            <small class="text-muted">Tanggal × Kelas × Sesi</small>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">1. Kegiatan</label>
                        <select class="form-select" wire:model="kegiatan_id">
                            @foreach ($kegiatanList as $kegiatan)
                                <option value="{{ $kegiatan['id'] }}">{{ $kegiatan['nama'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">2. Jenjang</label>
                        <select class="form-select" wire:model="jenjang_id">
                            @foreach ($jenjangList as $jenjang)
                                <option value="{{ $jenjang['id'] }}">{{ $jenjang['nama'] }} - {{ $jenjang['sekolah'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">3. Tanggal</label>
                        <select class="form-select" wire:model="tanggal">
                            @forelse ($dates as $date)
                                <option value="{{ $date }}">{{ \App\Services\Gtk\GtkDemoStore::formatTanggal($date) }}</option>
                            @empty
                                <option value="{{ $tanggal }}">{{ \App\Services\Gtk\GtkDemoStore::formatTanggal($tanggal) }}</option>
                            @endforelse
                        </select>
                        <small class="text-muted">Tanggal mengikuti periode jenjang terpilih.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label d-flex justify-content-between align-items-center">
                            <span>4. Kelas</span>
                            <span class="badge bg-light text-body border">{{ count($selectedKelas) }} dipilih</span>
                        </label>
                        <div class="border rounded-3 p-2">
                            @forelse ($classes as $kelas)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="kelas-{{ $kelas['id'] }}"
                                        value="{{ $kelas['id'] }}" wire:model="selectedKelas">
                                    <label class="form-check-label" for="kelas-{{ $kelas['id'] }}">
                                        {{ $kelas['nama'] }}
                                    </label>
                                </div>
                            @empty
                                <div class="text-muted fs-13 text-center py-2">Belum ada kelas.</div>
                            @endforelse
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label d-flex justify-content-between align-items-center">
                            <span>5. Sesi</span>
                            <span class="badge bg-light text-body border">{{ count($selectedSesi) }} dipilih</span>
                        </label>
                        <div class="border rounded-3 p-2">
                            @forelse ($sessions as $sesi)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="sesi-{{ $sesi['id'] }}"
                                        value="{{ $sesi['id'] }}" wire:model="selectedSesi">
                                    <label class="form-check-label" for="sesi-{{ $sesi['id'] }}">
                                        {{ $sesi['nama'] }}
                                        <span class="text-muted">({{ \App\Services\Gtk\GtkDemoStore::formatJam($sesi['jam_mulai']) }}–{{ \App\Services\Gtk\GtkDemoStore::formatJam($sesi['jam_selesai']) }})</span>
                                    </label>
                                </div>
                            @empty
                                <div class="text-muted fs-13 text-center py-2">Belum ada sesi aktif.</div>
                            @endforelse
                        </div>
                    </div>

                    <div class="alert alert-primary border-0 rounded-4 d-flex align-items-center justify-content-between mb-3">
                        <div class="fs-13">
                            <span class="fw-semibold">6. Preview</span><br>
                            {{ count($selectedKelas) }} kelas × {{ count($selectedSesi) }} sesi
                        </div>
                        <span class="fs-3 fw-bold">{{ $previewCount }}</span>
                    </div>

                    <button type="button" class="btn btn-primary w-100 rounded-pill"
                        wire:click="generate" wire:loading.attr="disabled" wire:target="generate">
                        <span wire:loading.remove wire:target="generate">
                            <i class="ri-flashlight-line me-1"></i> Generate Jadwal
                        </span>
                        <span wire:loading wire:target="generate">
                            <span class="spinner-border spinner-border-sm me-1"></span> Membuat slot...
                        </span>
                    </button>
                </div>
            </div>
        </div>

        <div class="col-xl-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="fw-bold mb-1">Preview Hasil Generate</h6>
                        <small class="text-muted">Kombinasi slot yang akan dibuat.</small>
                    </div>
                    <span class="badge bg-primary-subtle text-primary">{{ $previewCount }} slot</span>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive" style="max-height: 420px;">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>Kelas</th>
                                    <th>Sesi</th>
                                    <th>Jam</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($preview as $item)
                                    <tr wire:key="preview-{{ $item['kelas_id'] }}-{{ $item['sesi_id'] }}">
                                        <td>{{ $item['kelas_nama'] }}</td>
                                        <td>{{ $item['sesi_nama'] }}</td>
                                        <td>{{ $item['jam'] }}</td>
                                        <td class="text-center">
                                            @if ($item['exists'])
                                                <span class="badge bg-secondary-subtle text-secondary">Sudah ada</span>
                                            @else
                                                <span class="badge bg-success-subtle text-success">Baru</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            Pilih minimal satu kelas dan satu sesi.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($lastResult)
                    <div class="card-footer border-top bg-transparent">
                        <div class="d-flex flex-wrap gap-3 fs-13">
                            <span><i class="ri-add-circle-line text-success me-1"></i>{{ $lastResult['created'] }} slot dibuat</span>
                            <span><i class="ri-checkbox-circle-line text-secondary me-1"></i>{{ $lastResult['skipped'] }} slot dipertahankan</span>
                            <span><i class="ri-database-2-line text-primary me-1"></i>{{ $lastResult['total'] }} kombinasi diproses</span>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mt-3">
        <div class="card-header border-bottom">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                <div>
                    <h6 class="fw-bold mb-1">Daftar Slot Jadwal</h6>
                    <small class="text-muted">{{ $resultCount }} slot sesuai filter. Slot terisi tidak dapat dinonaktifkan.</small>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <span class="badge bg-success-subtle text-success">{{ $slotStats['tersedia'] }} tersedia</span>
                    <span class="badge bg-primary-subtle text-primary">{{ $slotStats['terisi'] }} terisi</span>
                    <span class="badge bg-danger-subtle text-danger">{{ $slotStats['dinonaktifkan'] }} nonaktif</span>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="row g-2 mb-3">
                <div class="col-6 col-lg-3">
                    <select class="form-select form-select-sm" wire:model="filter_jenjang">
                        <option value="">Semua jenjang</option>
                        @foreach ($jenjangList as $jenjang)
                            <option value="{{ $jenjang['id'] }}">{{ $jenjang['nama'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-3">
                    <select class="form-select form-select-sm" wire:model="filter_tanggal">
                        <option value="">Semua tanggal</option>
                        @foreach ($dates as $date)
                            <option value="{{ $date }}">{{ \App\Services\Gtk\GtkDemoStore::formatTanggal($date, false) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-3">
                    <select class="form-select form-select-sm" wire:model="filter_kelas">
                        <option value="">Semua kelas</option>
                        @foreach ($kelasList as $kelas)
                            <option value="{{ $kelas['id'] }}">{{ $kelas['nama'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="text-muted fs-13 pt-2">
                        <span class="spinner-border spinner-border-sm me-1" wire:loading wire:target="filter_jenjang,filter_tanggal,filter_kelas,toggleSlot"></span>
                        Menampilkan {{ count($resultSlots) }} slot
                    </div>
                </div>
            </div>

            <div class="table-responsive" style="max-height: 460px;">
                <table class="table table-hover table-nowrap align-middle">
                    <thead class="table-light sticky-top">
                        <tr>
                            <th>Tanggal</th>
                            <th>Jenjang</th>
                            <th>Kelas</th>
                            <th>Sesi</th>
                            <th>Jam</th>
                            <th>Siswa</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($resultSlots as $slot)
                            <tr wire:key="slot-{{ $slot['id'] }}">
                                <td>{{ $slot['tanggal_label'] }}</td>
                                <td>{{ $slot['jenjang_nama'] }}</td>
                                <td>{{ $slot['kelas_nama'] }}</td>
                                <td>{{ $slot['sesi_nama'] }}</td>
                                <td>{{ $slot['jam'] }}</td>
                                <td>{{ $slot['siswa_nama'] ?? '-' }}</td>
                                <td class="text-center">
                                    <span class="badge bg-{{ $slot['status_key'] === 'tersedia' ? 'success' : ($slot['status_key'] === 'terisi' ? 'primary' : 'danger') }}-subtle text-{{ $slot['status_key'] === 'tersedia' ? 'success' : ($slot['status_key'] === 'terisi' ? 'primary' : 'danger') }}">
                                        {{ $slot['status_label'] }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if ($slot['status_key'] !== 'terisi')
                                        <button type="button" class="btn btn-sm rounded-pill px-3 {{ $slot['status_key'] === 'tersedia' ? 'btn-soft-danger' : 'btn-soft-success' }}"
                                            wire:click="toggleSlot('{{ $slot['id'] }}')">
                                            {{ $slot['status_key'] === 'tersedia' ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    @else
                                        <span class="text-muted fs-12">Terkunci</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-5">Tidak ada slot sesuai filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
