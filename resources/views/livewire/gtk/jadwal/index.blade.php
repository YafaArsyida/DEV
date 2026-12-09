<div>
    @if (! $selectedJenjang || ! $selectedTahunAjar)
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <div class="card-body text-center text-muted py-5">
                <i class="ri-filter-3-line fs-32 d-block mb-2"></i>
                <h6 class="mb-1">Parameter belum lengkap</h6>
                <p class="mb-0">Pilih jenjang dan tahun ajar untuk membuat jadwal Gelar Tutur Karya.</p>
            </div>
        </div>
    @else
        {{-- Generator Jadwal --}}
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <div class="card-header border-bottom">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                <i class="ri-magic-line"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Generator Jadwal</h5>
                            <small class="text-muted">
                                Pilih kegiatan, kelas, dan sesi untuk membuat kuota jadwal.
                            </small>
                        </div>
                    </div>

                    @if ($kegiatanList->isNotEmpty() && $periode)
                        <button type="button" class="btn btn-primary rounded-pill px-4"
                            data-bs-toggle="modal" data-bs-target="#ModalConfirmGenerateJadwal"
                            @if ($preview['sesi_count'] === 0 || $preview['kelas_count'] === 0) disabled @endif>
                            <i class="ri-flashlight-line me-1"></i> Generate Jadwal
                        </button>
                    @endif
                </div>
            </div>

            <div class="card-body">
                @if ($kegiatanList->isEmpty())
                    <div class="text-center text-muted py-5">
                        <i class="ri-calendar-event-line fs-32 d-block mb-2"></i>
                        <h6 class="mb-1">Belum ada kegiatan pada jenjang dan tahun ajar ini</h6>
                        <p class="mb-3">Kegiatan belum memiliki periode jenjang pada jenjang terpilih sehingga jadwal belum dapat dibuat.</p>
                        <a href="{{ route('gtk.kegiatan') }}" class="btn btn-soft-primary rounded-pill px-4">
                            <i class="ri-add-line me-1"></i> Buat Kegiatan GTK
                        </a>
                    </div>
                @else
                    <div class="row g-3 align-items-end mb-4">
                        <div class="col-12 col-lg-6">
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

                        @if ($periode)
                            <div class="col-12 col-lg-6">
                                <label class="form-label small text-muted text-uppercase fw-medium mb-2">
                                    Periode
                                </label>
                                <div class="d-flex flex-wrap gap-2">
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
                            </div>
                        @endif
                    </div>

                    @if ($periodeOptions->isEmpty())
                        <div class="alert alert-light border rounded-4 d-flex align-items-start gap-3 mb-0">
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
                        @if ($errors->any())
                            <div class="alert alert-danger border-0 rounded-4 py-2 px-3 mb-4 fs-13">
                                <i class="ri-error-warning-line me-1"></i>
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <div class="row g-3 g-lg-4">
                            {{-- Konfigurasi Kuota --}}
                            <div class="col-xl-6">
                                <div class="row g-3">

                                    {{-- ===================================================== --}}
                                    {{-- CARD 1: DATA KELAS --}}
                                    {{-- ===================================================== --}}
                                    <div class="col-12">
                                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">

                                            {{-- HEADER --}}
                                            <div class="card-header border-bottom bg-white py-3">
                                                <div class="d-flex align-items-center justify-content-between gap-2">
                                                    <div class="d-flex align-items-center gap-3">
                                                        <div class="avatar-sm flex-shrink-0">
                                                            <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                                                <i class="ri-group-line"></i>
                                                            </div>
                                                        </div>

                                                        <div>
                                                            <h5 class="fw-bold mb-1">Data Kelas</h5>
                                                            <small class="text-muted">
                                                                Pilih kelas untuk mendapatkan kuota sesi.
                                                            </small>
                                                        </div>
                                                    </div>

                                                    <span class="badge bg-light text-body border rounded-pill px-3 py-2 flex-shrink-0">
                                                        {{ count($selectedKelas) }} kelas dipilih
                                                    </span>
                                                </div>
                                            </div>

                                            {{-- BODY --}}
                                            <div class="card-body">

                                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                                    <small class="text-muted">
                                                        <i class="ri-information-line me-1"></i>
                                                        Setiap kelas memperoleh satu kuota per sesi.
                                                    </small>

                                                    <div class="d-flex flex-wrap gap-2">
                                                        <button type="button"
                                                            class="btn btn-soft-primary rounded-pill px-3"
                                                            wire:click="selectAllKelas">
                                                            <i class="ri-checkbox-multiple-line me-1"></i>
                                                            Pilih Semua
                                                        </button>

                                                        <button type="button"
                                                            class="btn btn-light btn-sm rounded-pill px-3"
                                                            wire:click="clearKelas">
                                                            <i class="ri-close-circle-line me-1"></i>
                                                            Kosongkan
                                                        </button>
                                                    </div>
                                                </div>

                                                <div class="table-responsive border rounded-3"
                                                    style="max-height: 320px; overflow-y: auto;">
                                                    <table class="table table-hover table-nowrap align-middle mb-0">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th class="text-center" style="width: 50px;">Pilih</th>
                                                                <th>Kelas</th>
                                                                <th class="text-center" style="width: 100px;">Kuota</th>
                                                            </tr>
                                                        </thead>

                                                        <tbody>
                                                            @forelse ($kelasOptions as $kelas)
                                                                @php $kid = $kelas->ms_kelas_id; @endphp

                                                                <tr wire:key="gtk-jadwal-kelas-{{ $kid }}">
                                                                    <td class="text-center">
                                                                        <input type="checkbox"
                                                                            class="form-check-input"
                                                                            id="kelas-jadwal-{{ $kid }}"
                                                                            value="{{ $kid }}"
                                                                            wire:model="selectedKelas">
                                                                    </td>

                                                                    <td>
                                                                        <label class="form-check-label fw-medium mb-0"
                                                                            for="kelas-jadwal-{{ $kid }}">
                                                                            {{ $kelas->nama_kelas }}
                                                                        </label>
                                                                    </td>

                                                                    <td class="text-center">
                                                                        <span class="badge bg-primary-subtle text-primary rounded-pill">
                                                                            1 kuota
                                                                        </span>
                                                                    </td>
                                                                </tr>
                                                            @empty
                                                                <tr>
                                                                    <td colspan="3" class="text-center py-4">
                                                                        <i class="ri-inbox-line fs-24 text-muted d-block mb-2"></i>
                                                                        <span class="text-muted small">
                                                                            Belum ada kelas aktif pada jenjang dan tahun ajar ini.
                                                                        </span>
                                                                    </td>
                                                                </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>

                                                <div class="mt-3 p-3 bg-light rounded-3">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <i class="ri-information-line text-primary fs-18"></i>
                                                        <small class="text-muted">
                                                            Setiap kelas yang dipilih akan mendapatkan satu kuota pada setiap sesi terpilih.
                                                        </small>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>


                                    {{-- ===================================================== --}}
                                    {{-- CARD 2: PILIHAN SESI --}}
                                    {{-- ===================================================== --}}
                                    <div class="col-12">
                                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">

                                            {{-- HEADER --}}
                                            <div class="card-header border-bottom bg-white py-3">
                                                <div class="d-flex align-items-center justify-content-between gap-2">
                                                    <div class="d-flex align-items-center gap-3">
                                                        <div class="avatar-sm flex-shrink-0">
                                                            <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                                                <i class="ri-time-line"></i>
                                                            </div>
                                                        </div>

                                                        <div>
                                                            <h5 class="fw-bold mb-1">Pilihan Sesi</h5>
                                                            <small class="text-muted">
                                                                Tentukan sesi yang akan digunakan.
                                                            </small>
                                                        </div>
                                                    </div>

                                                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 flex-shrink-0">
                                                        {{ count($selectedSesi) }} sesi dipilih
                                                    </span>
                                                </div>
                                            </div>

                                            {{-- BODY --}}
                                            <div class="card-body">

                                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                                    <small class="text-muted">
                                                        <i class="ri-calendar-check-line me-1"></i>
                                                        Pilih jadwal waktu yang tersedia.
                                                    </small>

                                                    <div class="d-flex flex-wrap gap-2">
                                                        <button type="button"
                                                            class="btn btn-soft-primary rounded-pill px-3"
                                                            wire:click="selectAllSesi">
                                                            <i class="ri-checkbox-multiple-line me-1"></i>
                                                            Pilih Semua
                                                        </button>

                                                        <button type="button"
                                                            class="btn btn-light rounded-pill px-3"
                                                            wire:click="clearSesi">
                                                            <i class="ri-close-circle-line me-1"></i>
                                                            Kosongkan
                                                        </button>
                                                    </div>
                                                </div>

                                                <div class="border rounded-3 p-3"
                                                    style="max-height: 320px; overflow-y: auto;">

                                                    @forelse ($sesiOptions as $sesi)
                                                        @php $sid = $sesi->gtk_sesi_id; @endphp

                                                        <div class="d-flex align-items-start gap-3 py-3 border-bottom"
                                                            wire:key="gtk-jadwal-sesi-{{ $sid }}">

                                                            <div class="form-check pt-1">
                                                                <input class="form-check-input"
                                                                    type="checkbox"
                                                                    id="sesi-jadwal-{{ $sid }}"
                                                                    value="{{ $sid }}"
                                                                    wire:model="selectedSesi">
                                                            </div>

                                                            <label class="flex-grow-1 mb-0"
                                                                for="sesi-jadwal-{{ $sid }}">

                                                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                                                    <div>
                                                                        <div class="fw-semibold text-body">
                                                                            {{ $sesi->tanggal?->locale('id')->translatedFormat('l, d M Y') ?? '-' }}
                                                                        </div>

                                                                        <small class="text-muted">
                                                                            <i class="ri-time-line me-1"></i>
                                                                            {{ substr($sesi->jam_mulai, 0, 5) }}
                                                                            -
                                                                            {{ substr($sesi->jam_selesai, 0, 5) }}
                                                                        </small>
                                                                    </div>

                                                                    @if ($sesi->status === 'AKTIF')
                                                                        <span class="badge bg-success-subtle text-success rounded-pill">
                                                                            Aktif
                                                                        </span>
                                                                    @else
                                                                        <span class="badge bg-secondary-subtle text-secondary rounded-pill">
                                                                            {{ $sesi->status }}
                                                                        </span>
                                                                    @endif
                                                                </div>

                                                            </label>
                                                        </div>

                                                    @empty
                                                        <div class="text-center py-4">
                                                            <div class="avatar-md mx-auto mb-3">
                                                                <div class="avatar-title bg-light text-muted rounded-circle fs-24">
                                                                    <i class="ri-calendar-event-line"></i>
                                                                </div>
                                                            </div>

                                                            <h6 class="fw-semibold mb-1">Belum Ada Sesi</h6>

                                                            <p class="text-muted small mb-3">
                                                                Belum ada sesi yang tersedia pada periode ini.
                                                            </p>

                                                            <a href="{{ route('gtk.sesi') }}"
                                                                class="btn btn-soft-primary rounded-pill px-3">
                                                                <i class="ri-settings-3-line me-1"></i>
                                                                Atur Sesi
                                                            </a>
                                                        </div>
                                                    @endforelse

                                                </div>

                                                <div class="mt-3 p-3 bg-light rounded-3">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <i class="ri-information-line text-primary fs-18"></i>
                                                        <small class="text-muted">
                                                            Sesi yang dipilih akan digunakan sebagai dasar pembentukan jadwal setiap kelas.
                                                        </small>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                </div>

                            </div>


                            {{-- Preview --}}
                            <div class="col-xl-6">
                                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">

                                    {{-- HEADER --}}
                                    <div class="card-header border-bottom bg-white">
                                        <div class="d-flex align-items-center justify-content-between gap-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="avatar-sm flex-shrink-0">
                                                    <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                                        <i class="ri-file-list-3-line"></i>
                                                    </div>
                                                </div>

                                                <div>
                                                    <h5 class="fw-bold mb-1">Preview Generator</h5>
                                                    <small class="text-muted">
                                                        Ringkasan sebelum kuota dibuat.
                                                    </small>
                                                </div>
                                            </div>

                                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                                                {{ $preview['new'] }} kuota baru
                                            </span>
                                        </div>
                                    </div>

                                    {{-- BODY --}}
                                    <div class="card-body">

                                        {{-- INFORMASI PERIODE --}}
                                        <div class="border rounded-3 p-3 mb-3">
                                            <div class="d-flex justify-content-between align-items-start gap-3 py-2">
                                                <span class="text-muted small">Kegiatan</span>
                                                <span class="fw-semibold text-end">
                                                    {{ $periode->gtk_kegiatan->nama_kegiatan ?? '-' }}
                                                </span>
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center gap-3 py-2 border-top">
                                                <span class="text-muted small">Jenjang</span>
                                                <span class="fw-semibold">
                                                    {{ $periode->ms_jenjang->nama_jenjang ?? '-' }}
                                                </span>
                                            </div>

                                            <div class="d-flex justify-content-between align-items-start gap-3 py-2 border-top">
                                                <span class="text-muted small">Periode</span>
                                                <span class="fw-semibold text-end">
                                                    {{ $periode->tanggal_mulai?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                                    -
                                                    {{ $periode->tanggal_selesai?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                                </span>
                                            </div>
                                        </div>

                                        {{-- STATISTIK --}}
                                        <div class="row g-3 mb-3">

                                            <div class="col-6">
                                                <div class="border rounded-4 p-3 text-center h-100">
                                                    <div class="avatar-xs mx-auto mb-2">
                                                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle">
                                                            <i class="ri-time-line"></i>
                                                        </div>
                                                    </div>
                                                    <div class="text-muted fs-12 text-uppercase mb-1">
                                                        Sesi Terpilih
                                                    </div>
                                                    <div class="fs-4 fw-bold text-primary">
                                                        {{ $preview['sesi_count'] }}
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-6">
                                                <div class="border rounded-4 p-3 text-center h-100">
                                                    <div class="avatar-xs mx-auto mb-2">
                                                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle">
                                                            <i class="ri-group-line"></i>
                                                        </div>
                                                    </div>
                                                    <div class="text-muted fs-12 text-uppercase mb-1">
                                                        Kelas Terpilih
                                                    </div>
                                                    <div class="fs-4 fw-bold text-primary">
                                                        {{ $preview['kelas_count'] }}
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-6">
                                                <div class="border rounded-4 p-3 text-center h-100">
                                                    <div class="avatar-xs mx-auto mb-2">
                                                        <div class="avatar-title bg-light text-dark rounded-circle">
                                                            <i class="ri-calculator-line"></i>
                                                        </div>
                                                    </div>
                                                    <div class="text-muted fs-12 text-uppercase mb-1">
                                                        Total Diminta
                                                    </div>
                                                    <div class="fs-4 fw-bold text-dark">
                                                        {{ $preview['requested'] }}
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-6">
                                                <div class="border rounded-4 p-3 text-center h-100">
                                                    <div class="avatar-xs mx-auto mb-2">
                                                        <div class="avatar-title bg-warning-subtle text-warning rounded-circle">
                                                            <i class="ri-database-2-line"></i>
                                                        </div>
                                                    </div>
                                                    <div class="text-muted fs-12 text-uppercase mb-1">
                                                        Sudah Tersedia
                                                    </div>
                                                    <div class="fs-4 fw-bold text-warning">
                                                        {{ $preview['existing'] }}
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                        {{-- ESTIMASI --}}
                                        <div class="alert alert-success border-0 rounded-4 d-flex align-items-center justify-content-between gap-3 mb-3">
                                            <div class="fs-13">
                                                <div class="fw-semibold mb-1">
                                                    <i class="ri-checkbox-circle-line me-1"></i>
                                                    Estimasi Kuota Baru
                                                </div>
                                                <span>
                                                    {{ $preview['kelas_count'] }} kelas
                                                    &times;
                                                    {{ $preview['sesi_count'] }} sesi
                                                    dikurangi kuota yang sudah ada.
                                                </span>
                                            </div>

                                            <div class="fs-2 fw-bold flex-shrink-0">
                                                {{ $preview['new'] }}
                                            </div>
                                        </div>

                                        {{-- INFORMASI KUOTA LAMA --}}
                                        @if ($preview['existing_beyond'] > 0)
                                            <div class="alert alert-light border rounded-3 py-2 px-3 mb-3">
                                                <div class="d-flex align-items-start gap-2">
                                                    <i class="ri-information-line text-primary mt-1"></i>
                                                    <span class="text-muted fs-13">
                                                        {{ $preview['existing_beyond'] }} kuota lama di luar target tetap dipertahankan dan tidak dihapus.
                                                    </span>
                                                </div>
                                            </div>
                                        @endif

                                        {{-- HASIL GENERATE TERAKHIR --}}
                                        @if ($lastResult)
                                            <div class="alert alert-primary border-0 rounded-3 py-2 px-3 mb-3">
                                                <div class="d-flex align-items-start gap-2">
                                                    <i class="ri-checkbox-circle-line mt-1"></i>
                                                    <div class="fs-13">
                                                        <span class="fw-semibold">Generate terakhir</span>
                                                        <div class="mt-1">
                                                            <strong>{{ $lastResult['created'] }}</strong> kuota dibuat,
                                                            <strong>{{ $lastResult['skipped'] }}</strong> kuota sudah tersedia.
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        {{-- FOOTER --}}
                                        <div class="border-top pt-3 mt-3">
                                            <small class="d-flex align-items-center gap-2 text-muted">
                                                <i class="ri-shield-check-line text-success fs-16"></i>
                                                Aman dijalankan berulang kali. Kuota yang sudah ada tidak akan dihapus.
                                            </small>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>
                    @endif
                @endif
            </div>
        </div>

        @if ($periode)
            {{-- Hasil Jadwal --}}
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
                                <h5 class="fw-bold mb-1">Hasil Jadwal</h5>
                                <small class="text-muted">Daftar kuota yang sudah terbentuk pada periode ini.</small>
                            </div>
                        </div>
                        <span class="badge bg-light text-body border">
                            {{ $slots->total() ?? 0 }} kuota
                        </span>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row g-3 mb-4 align-items-end">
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
                        wire:target="search,filterSesi,filterKelas,filterStatus,selectedKegiatan,parameterUpdated,gotoPage,nextPage,previousPage,refreshJadwal"
                        class="text-muted small mb-3">
                        <span class="spinner-border spinner-border-sm me-1"></span> Memuat data jadwal...
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover table-nowrap align-middle mb-0" style="width:100%">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-uppercase">No</th>
                                    <th class="text-uppercase text-center">Hapus</th>
                                    <th class="text-uppercase">Tanggal</th>
                                    <th class="text-uppercase">Sesi / Jam</th>
                                    <th class="text-uppercase">Kelas</th>
                                    <th class="text-uppercase text-center">Kuota</th>
                                    <th class="text-uppercase text-center">Status Kuota</th>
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
                                                <span class="text-muted d-inline-block" title="Kuota sudah dipesan"
                                                    data-bs-toggle="tooltip">
                                                    <i class="ri-lock-2-line fs-14"></i>
                                                </span>
                                            @else
                                                <a href="#ModalDeleteJadwal" data-bs-toggle="modal"
                                                    class="text-danger d-inline-block remove-item-btn"
                                                    wire:click.prevent="$emit('confirmDeleteJadwal', {{ $slot->gtk_jadwal_id }})"
                                                    data-bs-trigger="hover" data-bs-placement="top" title="Hapus Kuota">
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
                                            <span class="badge bg-primary-subtle text-primary">Kuota {{ $slot->nomor_slot }}</span>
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
                                                    <p class="mb-0">Pilih kelas dan sesi, lalu jalankan generator untuk membuat kuota.</p>
                                                @elseif ($search !== '' || $filterSesi || $filterKelas || $filterStatus)
                                                    <h6 class="mb-1">Kuota tidak ditemukan</h6>
                                                    <p class="mb-0">Tidak ada kuota yang cocok dengan filter atau pencarian.</p>
                                                @else
                                                    <h6 class="mb-1">Belum ada kuota jadwal</h6>
                                                    <p class="mb-0">Jalankan generator untuk membuat kuota pada periode ini.</p>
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
                                dari {{ $slots->total() }} kuota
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
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header border-bottom">
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar-sm flex-shrink-0">
                                <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                    <i class="ri-flashlight-line"></i>
                                </div>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1" id="ModalConfirmGenerateJadwalLabel">Generate Jadwal</h5>
                                <small class="text-muted">Kuota dibuat untuk kombinasi sesi dan kelas terpilih.</small>
                            </div>
                        </div>
                        <button type="button" class="btn btn-light btn-icon rounded-circle ms-auto"
                            data-bs-dismiss="modal" aria-label="Tutup">
                            <i class="ri-close-line fs-18"></i>
                        </button>
                    </div>

                    <div class="modal-body">
                        @if ($errors->any())
                            <div class="alert alert-danger border-0 rounded-4 py-2 px-3 mb-3 fs-13">
                                <i class="ri-error-warning-line me-1"></i>
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <div class="alert alert-light border rounded-4 mb-3">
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
                                <span class="text-muted">Total kuota diminta</span>
                                <span class="fw-semibold">{{ $preview['requested'] }}</span>
                            </div>
                            <div class="d-flex justify-content-between py-1">
                                <span class="text-muted">Sudah tersedia</span>
                                <span class="fw-semibold text-warning">{{ $preview['existing'] }}</span>
                            </div>
                            <hr class="my-2">
                            <div class="d-flex justify-content-between py-1">
                                <span class="fw-semibold">Estimasi kuota baru</span>
                                <span class="fw-bold text-success fs-5">{{ $preview['new'] }}</span>
                            </div>
                        </div>

                        <div class="alert alert-info border-0 rounded-4 mb-0 fs-13">
                            <i class="ri-information-line me-1"></i>
                            Aman dijalankan berulang kali. Kuota yang sudah ada tidak akan dihapus atau diduplikasi.
                        </div>
                    </div>

                    <div class="modal-footer">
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
