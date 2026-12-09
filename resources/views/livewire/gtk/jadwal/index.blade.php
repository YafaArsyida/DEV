<div>
    @if (! $selectedTahunAjar)
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body text-center text-muted py-5">
                <i class="ri-calendar-2-line fs-32 d-block mb-2"></i>
                <h6 class="mb-1">Tahun ajar belum dipilih</h6>
                <p class="mb-0">Pilih tahun ajar aktif untuk membuat jadwal Gelar Tutur Karya.</p>
            </div>
        </div>
    @else
        {{-- Pemilihan kegiatan & periode --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                            <i class="ri-magic-line"></i>
                        </div>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Generator Jadwal</h5>
                        <small class="text-muted">Pilih kegiatan, periode, sesi, dan kelas untuk membuat slot jadwal.</small>
                    </div>
                </div>
            </div>

            <div class="card-body">
                @if ($kegiatanList->isEmpty())
                    <div class="text-center text-muted py-5">
                        <i class="ri-calendar-event-line fs-32 d-block mb-2"></i>
                        <h6 class="mb-1">Belum ada kegiatan pada tahun ajar ini</h6>
                        <p class="mb-3">Kegiatan belum memiliki periode jenjang sehingga jadwal belum dapat dibuat.</p>
                        <a href="{{ route('gtk.kegiatan') }}" class="btn btn-soft-primary rounded-pill px-4">
                            <i class="ri-add-line me-1"></i> Buat Kegiatan GTK
                        </a>
                    </div>
                @else
                    <div class="row g-3 align-items-end">
                        <div class="col-12 col-lg-5">
                            <label for="gtk-jadwal-kegiatan" class="form-label small text-muted text-uppercase fw-medium mb-2">
                                Kegiatan
                            </label>
                            <select id="gtk-jadwal-kegiatan" class="form-select rounded-3" wire:model="selectedKegiatan">
                                <option value="">Pilih Kegiatan</option>
                                @foreach ($kegiatanList as $kegiatan)
                                    <option value="{{ $kegiatan->gtk_kegiatan_id }}">
                                        {{ $kegiatan->nama_kegiatan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-lg-7">
                            <label for="gtk-jadwal-periode" class="form-label small text-muted text-uppercase fw-medium mb-2">
                                Periode Jenjang
                            </label>
                            <select id="gtk-jadwal-periode" class="form-select rounded-3" wire:model="selectedPeriode"
                                @if ($periodeOptions->isEmpty()) disabled @endif>
                                <option value="">Pilih Periode Jenjang</option>
                                @foreach ($periodeOptions as $option)
                                    <option value="{{ $option->gtk_periode_jenjang_id }}">
                                        {{ $option->ms_jenjang->nama_jenjang ?? '-' }}
                                        &middot;
                                        {{ $option->tanggal_mulai?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                        -
                                        {{ $option->tanggal_selesai?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    @if ($periodeOptions->isEmpty())
                        <div class="alert alert-light border rounded-4 d-flex align-items-start gap-3 mt-3 mb-0">
                            <i class="ri-error-warning-line text-warning fs-20"></i>
                            <div>
                                <h6 class="fw-semibold mb-1">Belum ada periode jenjang</h6>
                                <p class="mb-0 fs-13">
                                    Kegiatan terpilih belum memiliki periode jenjang.
                                    <a href="{{ route('gtk.periode') }}" class="fw-semibold">Atur Periode Jenjang</a>
                                    terlebih dahulu.
                                </p>
                            </div>
                        </div>
                    @elseif ($periode)
                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <span class="badge bg-primary-subtle text-primary">
                                <i class="ri-building-2-line me-1"></i>
                                {{ $periode->ms_jenjang->nama_jenjang ?? '-' }}
                            </span>
                            <span class="badge bg-info-subtle text-info">
                                <i class="ri-calendar-line me-1"></i>
                                {{ $periode->tanggal_mulai?->locale('id')->translatedFormat('d F Y') ?? '-' }}
                                s.d.
                                {{ $periode->tanggal_selesai?->locale('id')->translatedFormat('d F Y') ?? '-' }}
                            </span>
                            <span class="badge bg-success-subtle text-success">
                                <i class="ri-time-line me-1"></i>
                                {{ $sesiOptions->count() }} sesi tersedia
                            </span>
                        </div>
                    @endif
                @endif
            </div>
        </div>

        @if ($periode)
            <div class="row g-3 g-lg-4">
                {{-- Konfigurasi generator --}}
                <div class="col-xl-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-header border-bottom">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <div>
                                    <h6 class="fw-bold mb-1">Konfigurasi Slot</h6>
                                    <small class="text-muted">Tentukan kelas, jumlah slot, dan sesi yang diproses.</small>
                                </div>
                                <span class="badge bg-light text-body border">
                                    {{ count($selectedKelas) }} kelas dipilih
                                </span>
                            </div>
                        </div>

                        <div class="card-body">
                            @if ($errors->any())
                                <div class="alert alert-danger border-0 rounded-4 py-2 px-3 mb-3 fs-13">
                                    <i class="ri-error-warning-line me-1"></i>
                                    {{ $errors->first() }}
                                </div>
                            @endif

                            <div class="border rounded-4 p-3 mb-3">
                                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-2">
                                    <span class="fw-semibold"><i class="ri-group-line me-1 text-primary"></i> Kelas</span>
                                    <div class="d-flex flex-wrap gap-2">
                                        <button type="button" class="btn btn-soft-primary btn-sm rounded-pill px-3"
                                            wire:click="selectAllKelas">Pilih Semua</button>
                                        <button type="button" class="btn btn-light btn-sm rounded-pill px-3"
                                            wire:click="clearKelas">Kosongkan</button>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center gap-2 mb-3">
                                    <div class="input-group input-group-sm" style="max-width: 220px">
                                        <span class="input-group-text bg-light">Massal</span>
                                        <input type="number" min="1" max="{{ \App\Http\Livewire\Gtk\Jadwal\Index::MAX_SLOT }}"
                                            class="form-control" wire:model.defer="bulkSlotCount">
                                        <button type="button" class="btn btn-primary" wire:click="applyBulkSlotCount">
                                            Terapkan
                                        </button>
                                    </div>
                                    <small class="text-muted">Slot per kelas</small>
                                </div>

                                <div class="table-responsive" style="max-height: 260px; overflow-y: auto">
                                    <table class="table table-sm align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="width: 40px">Pilih</th>
                                                <th>Kelas</th>
                                                <th class="text-center" style="width: 120px">Jumlah Slot</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($kelasOptions as $kelas)
                                                @php $kid = $kelas->ms_kelas_id; @endphp
                                                <tr wire:key="gtk-jadwal-kelas-{{ $kid }}">
                                                    <td class="text-center">
                                                        <input type="checkbox" class="form-check-input"
                                                            id="kelas-jadwal-{{ $kid }}"
                                                            value="{{ $kid }}" wire:model="selectedKelas">
                                                    </td>
                                                    <td>
                                                        <label class="form-check-label mb-0" for="kelas-jadwal-{{ $kid }}">
                                                            {{ $kelas->nama_kelas }}
                                                        </label>
                                                    </td>
                                                    <td>
                                                        <input type="number" min="1" max="{{ \App\Http\Livewire\Gtk\Jadwal\Index::MAX_SLOT }}"
                                                            class="form-control form-control-sm text-center"
                                                            wire:model.debounce.500ms="slotCounts.{{ $kid }}"
                                                            @if (! in_array($kid, array_map('intval', $selectedKelas), true)) disabled @endif>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="3" class="text-center text-muted py-3">
                                                        Belum ada kelas aktif pada jenjang dan tahun ajar ini.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="border rounded-4 p-3">
                                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-2">
                                    <span class="fw-semibold">
                                        <i class="ri-time-line me-1 text-primary"></i> Sesi
                                        <span class="badge bg-light text-body border ms-1">{{ count($selectedSesi) }} dipilih</span>
                                    </span>
                                    <div class="d-flex flex-wrap gap-2">
                                        <button type="button" class="btn btn-soft-primary btn-sm rounded-pill px-3"
                                            wire:click="selectAllSesi">Pilih Semua</button>
                                        <button type="button" class="btn btn-light btn-sm rounded-pill px-3"
                                            wire:click="clearSesi">Kosongkan</button>
                                    </div>
                                </div>

                                <div style="max-height: 240px; overflow-y: auto">
                                    @forelse ($sesiOptions as $sesi)
                                        @php $sid = $sesi->gtk_sesi_id; @endphp
                                        <div class="form-check py-1" wire:key="gtk-jadwal-sesi-{{ $sid }}">
                                            <input class="form-check-input" type="checkbox"
                                                id="sesi-jadwal-{{ $sid }}" value="{{ $sid }}"
                                                wire:model="selectedSesi">
                                            <label class="form-check-label d-flex flex-wrap gap-2" for="sesi-jadwal-{{ $sid }}">
                                                <span>{{ $sesi->tanggal?->locale('id')->translatedFormat('d M Y') ?? '-' }}</span>
                                                <span class="text-muted">
                                                    {{ substr($sesi->jam_mulai, 0, 5) }} - {{ substr($sesi->jam_selesai, 0, 5) }}
                                                </span>
                                                @if ($sesi->status !== 'AKTIF')
                                                    <span class="badge bg-secondary-subtle text-secondary">{{ $sesi->status }}</span>
                                                @endif
                                            </label>
                                        </div>
                                    @empty
                                        <div class="text-muted fs-13 text-center py-3">
                                            Belum ada sesi pada periode ini.
                                            <a href="{{ route('gtk.sesi') }}" class="fw-semibold">Atur Sesi</a>.
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Preview --}}
                <div class="col-xl-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-header border-bottom">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <div>
                                    <h6 class="fw-bold mb-1">Preview Generator</h6>
                                    <small class="text-muted">Ringkasan sebelum slot dibuat.</small>
                                </div>
                                <span class="badge bg-primary-subtle text-primary">{{ $preview['new'] }} slot baru</span>
                            </div>
                        </div>

                        <div class="card-body d-flex flex-column">
                            <div class="border rounded-4 p-3 mb-3">
                                <div class="d-flex justify-content-between py-1">
                                    <span class="text-muted">Kegiatan</span>
                                    <span class="fw-semibold text-end">{{ $periode->gtk_kegiatan->nama_kegiatan ?? '-' }}</span>
                                </div>
                                <div class="d-flex justify-content-between py-1">
                                    <span class="text-muted">Jenjang</span>
                                    <span class="fw-semibold">{{ $periode->ms_jenjang->nama_jenjang ?? '-' }}</span>
                                </div>
                                <div class="d-flex justify-content-between py-1">
                                    <span class="text-muted">Periode</span>
                                    <span class="fw-semibold text-end">
                                        {{ $periode->tanggal_mulai?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                        -
                                        {{ $periode->tanggal_selesai?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                    </span>
                                </div>
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <div class="border rounded-4 p-3 text-center h-100">
                                        <div class="text-muted fs-12 text-uppercase">Sesi Terpilih</div>
                                        <div class="fs-4 fw-bold text-primary">{{ $preview['sesi_count'] }}</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="border rounded-4 p-3 text-center h-100">
                                        <div class="text-muted fs-12 text-uppercase">Kelas Terpilih</div>
                                        <div class="fs-4 fw-bold text-primary">{{ $preview['kelas_count'] }}</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="border rounded-4 p-3 text-center h-100">
                                        <div class="text-muted fs-12 text-uppercase">Total Diminta</div>
                                        <div class="fs-4 fw-bold text-dark">{{ $preview['requested'] }}</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="border rounded-4 p-3 text-center h-100">
                                        <div class="text-muted fs-12 text-uppercase">Sudah Tersedia</div>
                                        <div class="fs-4 fw-bold text-warning">{{ $preview['existing'] }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-success border-0 rounded-4 d-flex align-items-center justify-content-between mb-3">
                                <div class="fs-13">
                                    <span class="fw-semibold">Estimasi slot baru</span><br>
                                    {{ $preview['kelas_count'] }} kelas &times; {{ $preview['sesi_count'] }} sesi
                                    dikurangi slot yang sudah ada.
                                </div>
                                <span class="fs-3 fw-bold">{{ $preview['new'] }}</span>
                            </div>

                            @if ($preview['existing_beyond'] > 0)
                                <p class="text-muted fs-12 mb-3">
                                    <i class="ri-information-line me-1"></i>
                                    {{ $preview['existing_beyond'] }} slot lama di luar jumlah target tetap dipertahankan dan tidak dihapus.
                                </p>
                            @endif

                            @if ($lastResult)
                                <div class="alert alert-primary border-0 rounded-4 py-2 px-3 mb-3 fs-13">
                                    <i class="ri-checkbox-circle-line me-1"></i>
                                    Generate terakhir: <strong>{{ $lastResult['created'] }}</strong> slot dibuat,
                                    <strong>{{ $lastResult['skipped'] }}</strong> slot sudah tersedia.
                                </div>
                            @endif

                            <div class="mt-auto">
                                <button type="button" class="btn btn-primary w-100 rounded-pill"
                                    data-bs-toggle="modal" data-bs-target="#ModalConfirmGenerateJadwal"
                                    @if ($preview['sesi_count'] === 0 || $preview['kelas_count'] === 0) disabled @endif>
                                    <i class="ri-flashlight-line me-1"></i> Generate Jadwal
                                </button>
                                <small class="d-block text-center text-muted mt-2">
                                    Aman dijalankan berulang kali. Slot yang sudah ada tidak akan dihapus.
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tabel hasil jadwal --}}
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mt-4">
                <div class="card-header border-bottom">
                    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar-sm flex-shrink-0">
                                <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                    <i class="ri-calendar-check-line"></i>
                                </div>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">Hasil Jadwal</h5>
                                <small class="text-muted">Daftar slot yang sudah terbentuk pada periode ini.</small>
                            </div>
                        </div>
                        <span class="badge bg-light text-body border">
                            {{ $slots->total() ?? 0 }} slot
                        </span>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row g-3 mb-3 align-items-end">
                        <div class="col-12 col-lg-4">
                            <label for="gtk-jadwal-filter-sesi" class="form-label small text-muted text-uppercase fw-medium mb-2">
                                Sesi
                            </label>
                            <select id="gtk-jadwal-filter-sesi" class="form-select rounded-3" wire:model="filterSesi">
                                <option value="">Semua Sesi</option>
                                @foreach ($sesiOptions as $sesi)
                                    <option value="{{ $sesi->gtk_sesi_id }}">
                                        {{ $sesi->tanggal?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                        &middot; {{ substr($sesi->jam_mulai, 0, 5) }}-{{ substr($sesi->jam_selesai, 0, 5) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-lg-3">
                            <label for="gtk-jadwal-filter-kelas" class="form-label small text-muted text-uppercase fw-medium mb-2">
                                Kelas
                            </label>
                            <select id="gtk-jadwal-filter-kelas" class="form-select rounded-3" wire:model="filterKelas">
                                <option value="">Semua Kelas</option>
                                @foreach ($kelasOptions as $kelas)
                                    <option value="{{ $kelas->ms_kelas_id }}">{{ $kelas->nama_kelas }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-6 col-lg-2">
                            <label for="gtk-jadwal-filter-status" class="form-label small text-muted text-uppercase fw-medium mb-2">
                                Status
                            </label>
                            <select id="gtk-jadwal-filter-status" class="form-select rounded-3" wire:model="filterStatus">
                                <option value="">Semua</option>
                                <option value="tersedia">Tersedia</option>
                                <option value="dipesan">Sudah Dipesan</option>
                            </select>
                        </div>

                        <div class="col-6 col-lg-3">
                            <label for="gtk-jadwal-search" class="form-label small text-muted text-uppercase fw-medium mb-2">
                                Pencarian
                            </label>
                            <div class="search-box">
                                <input id="gtk-jadwal-search" type="text" class="form-control search"
                                    wire:model.debounce.300ms="search" placeholder="Cari kelas atau jam...">
                                <i class="ri-search-line search-icon"></i>
                            </div>
                        </div>
                    </div>

                    <div wire:loading.delay
                        wire:target="search,filterSesi,filterKelas,filterStatus,selectedKegiatan,selectedPeriode,parameterUpdated,gotoPage,nextPage,previousPage,refreshJadwal"
                        class="text-muted small mb-3">
                        <span class="spinner-border spinner-border-sm me-1"></span> Memuat data jadwal...
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover table-nowrap align-middle" style="width:100%">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-uppercase">No</th>
                                    <th class="text-uppercase text-center">Hapus</th>
                                    <th class="text-uppercase">Tanggal</th>
                                    <th class="text-uppercase">Sesi / Jam</th>
                                    <th class="text-uppercase">Kelas</th>
                                    <th class="text-uppercase text-center">Nomor Slot</th>
                                    <th class="text-uppercase text-center">Status Slot</th>
                                    <th class="text-uppercase">Informasi Pemesanan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($slots as $key => $slot)
                                    @php
                                        $booked = $slot->gtk_pemesanan;
                                        $siswaNama = $booked
                                            ? ($siswaNames[$booked->ms_siswa_id] ?? ('Siswa #'.$booked->ms_siswa_id))
                                            : null;
                                    @endphp
                                    <tr wire:key="gtk-jadwal-row-{{ $slot->gtk_jadwal_id }}">
                                        <td>{{ ($slots->firstItem() ?? 1) + $key }}</td>
                                        <td class="text-center">
                                            @if ($booked)
                                                <span class="text-muted d-inline-block" title="Slot sudah dipesan"
                                                    data-bs-toggle="tooltip">
                                                    <i class="ri-lock-2-line fs-14"></i>
                                                </span>
                                            @else
                                                <a href="#ModalDeleteJadwal" data-bs-toggle="modal"
                                                    class="text-danger d-inline-block remove-item-btn"
                                                    wire:click.prevent="$emit('confirmDeleteJadwal', {{ $slot->gtk_jadwal_id }})"
                                                    data-bs-trigger="hover" data-bs-placement="top" title="Hapus Slot">
                                                    <i class="ri-delete-bin-5-fill fs-14"></i>
                                                </a>
                                            @endif
                                        </td>
                                        <td>{{ $slot->gtk_sesi?->tanggal?->locale('id')->translatedFormat('d F Y') ?? '-' }}</td>
                                        <td>
                                            <span class="fw-medium">
                                                {{ substr($slot->gtk_sesi->jam_mulai ?? '', 0, 5) }}
                                                -
                                                {{ substr($slot->gtk_sesi->jam_selesai ?? '', 0, 5) }}
                                            </span>
                                        </td>
                                        <td class="fw-semibold">{{ $slot->ms_kelas->nama_kelas ?? '-' }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-primary-subtle text-primary">Slot {{ $slot->nomor_slot }}</span>
                                        </td>
                                        <td class="text-center">
                                            @if ($booked)
                                                <span class="badge bg-danger-subtle text-danger">
                                                    <i class="ri-user-3-line me-1"></i> Sudah Dipesan
                                                </span>
                                            @else
                                                <span class="badge bg-success-subtle text-success">
                                                    <i class="ri-checkbox-circle-line me-1"></i> Tersedia
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($booked)
                                                <div class="fw-medium text-dark">{{ $siswaNama }}</div>
                                                @if ($booked->dipesan_pada)
                                                    <small class="text-muted">
                                                        {{ $booked->dipesan_pada->locale('id')->translatedFormat('d M Y H:i') }}
                                                    </small>
                                                @endif
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8">
                                            <div class="text-center text-muted py-5">
                                                <i class="ri-inbox-line fs-32 d-block mb-2"></i>
                                                @if ($preview['sesi_count'] === 0 || $preview['kelas_count'] === 0)
                                                    <h6 class="mb-1">Belum ada konfigurasi</h6>
                                                    <p class="mb-0">Pilih kelas dan sesi, lalu jalankan generator untuk membuat slot.</p>
                                                @elseif ($search !== '' || $filterSesi || $filterKelas || $filterStatus)
                                                    <h6 class="mb-1">Slot tidak ditemukan</h6>
                                                    <p class="mb-0">Tidak ada slot yang cocok dengan filter atau pencarian.</p>
                                                @else
                                                    <h6 class="mb-1">Belum ada slot jadwal</h6>
                                                    <p class="mb-0">Jalankan generator untuk membuat slot pada periode ini.</p>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($slots && $slots->hasPages())
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                            <div class="text-muted fs-13">
                                Menampilkan {{ $slots->firstItem() ?? 0 }}-{{ $slots->lastItem() ?? 0 }}
                                dari {{ $slots->total() }} slot
                            </div>
                            {{ $slots->links() }}
                        </div>
                    @endif
                </div>
            </div>
        @endif
    @endif

    @if ($periode)
        <div wire:ignore.self class="modal fade" id="ModalConfirmGenerateJadwal" tabindex="-1"
            aria-labelledby="ModalConfirmGenerateJadwalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header border-0 pb-0">
                        <button type="button" class="btn btn-light btn-icon rounded-circle ms-auto"
                            data-bs-dismiss="modal" aria-label="Tutup">
                            <i class="ri-close-line fs-18"></i>
                        </button>
                    </div>

                    <div class="modal-body px-4 pb-4 pt-2">
                        <div class="text-center mb-4">
                            <div class="avatar-xl mx-auto mb-3">
                                <div class="avatar-title bg-primary-subtle text-primary rounded-circle">
                                    <i class="ri-flashlight-line fs-32"></i>
                                </div>
                            </div>
                            <h4 class="fw-bold mb-2" id="ModalConfirmGenerateJadwalLabel">Generate Jadwal</h4>
                            <p class="text-muted mb-0 lh-lg">
                                Slot akan dibuat untuk kombinasi sesi dan kelas terpilih. Slot yang sudah ada tidak dihapus.
                            </p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger border-0 rounded-4 py-2 px-3 mb-3 fs-13">
                                <i class="ri-error-warning-line me-1"></i>
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <div class="alert alert-light border rounded-4 mb-0">
                            <div class="d-flex justify-content-between py-1">
                                <span class="text-muted">Kegiatan</span>
                                <span class="fw-semibold text-end">{{ $periode->gtk_kegiatan->nama_kegiatan ?? '-' }}</span>
                            </div>
                            <div class="d-flex justify-content-between py-1">
                                <span class="text-muted">Jenjang</span>
                                <span class="fw-semibold">{{ $periode->ms_jenjang->nama_jenjang ?? '-' }}</span>
                            </div>
                            <div class="d-flex justify-content-between py-1">
                                <span class="text-muted">Sesi terpilih</span>
                                <span class="fw-semibold">{{ $preview['sesi_count'] }}</span>
                            </div>
                            <div class="d-flex justify-content-between py-1">
                                <span class="text-muted">Kelas terpilih</span>
                                <span class="fw-semibold">{{ $preview['kelas_count'] }}</span>
                            </div>
                            <div class="d-flex justify-content-between py-1">
                                <span class="text-muted">Total slot diminta</span>
                                <span class="fw-semibold">{{ $preview['requested'] }}</span>
                            </div>
                            <div class="d-flex justify-content-between py-1">
                                <span class="text-muted">Sudah tersedia</span>
                                <span class="fw-semibold text-warning">{{ $preview['existing'] }}</span>
                            </div>
                            <hr class="my-2">
                            <div class="d-flex justify-content-between py-1">
                                <span class="fw-semibold">Estimasi slot baru</span>
                                <span class="fw-bold text-success fs-5">{{ $preview['new'] }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-0 px-4 pb-4 justify-content-center">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                            <i class="ri-close-line me-1"></i> Batal
                        </button>
                        <button type="button" class="btn btn-primary rounded-pill px-4"
                            wire:click="generate" wire:loading.attr="disabled" wire:target="generate"
                            @if ($preview['sesi_count'] === 0 || $preview['kelas_count'] === 0) disabled @endif>
                            <span wire:loading.remove wire:target="generate">
                                <i class="ri-flashlight-line me-1"></i> Ya, Generate
                            </span>
                            <span wire:loading wire:target="generate">
                                <span class="spinner-border spinner-border-sm me-1"></span> Memproses...
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
