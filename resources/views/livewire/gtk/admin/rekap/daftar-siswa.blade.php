
<div class="row g-3 g-lg-4">
    {{-- SISWA SUDAH MEMILIH --}}
    <div class="col-xl-6">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div class="card-header border-bottom">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4">

                    {{-- TITLE --}}
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-success-subtle text-success rounded-circle fs-20">
                                <i class="ri-user-follow-line"></i>
                            </div>
                        </div>

                        <div>
                            <h5 class="fw-bold mb-1">
                                Siswa Sudah Memilih
                            </h5>
                            <small class="text-muted">
                                Siswa dengan pemesanan jadwal pertemuan yang aktif.
                            </small>
                        </div>
                    </div>

                    {{-- BADGE & ACTION --}}
                    <div class="d-flex flex-wrap align-items-center gap-2 gtk-no-print">
                        <span class="badge bg-success-subtle text-success px-3 py-2">
                            {{ count($selected) }} siswa
                        </span>

                        <button type="button"
                            class="btn btn-primary rounded-pill px-4 d-inline-flex align-items-center gap-2"
                            wire:click="unduhLaporan('selected')"
                            wire:loading.attr="disabled"
                            wire:target="unduhLaporan"
                            {{ $selectedJenjang && $selectedTahunAjar ? '' : 'disabled' }}>

                            <span wire:loading.remove wire:target="unduhLaporan">
                                <i class="ri-printer-line"></i>
                                <span>Cetak PDF</span>
                            </span>

                            <span wire:loading wire:target="unduhLaporan">
                                <span class="spinner-border spinner-border-sm me-1"
                                    role="status" aria-hidden="true"></span>
                                Menyiapkan...
                            </span>
                        </button>
                    </div>

                </div>
            </div>

            <div class="card-body">
                {{-- FILTER PENCARIAN --}}
                <div class="row g-3 mb-3 gtk-no-print">

                    <div class="col-12 col-lg-7">
                        <label for="gtk-rekap-selected-search"
                            class="form-label small text-muted text-uppercase fw-medium mb-2">
                            Pencarian
                        </label>

                        <div class="search-box">
                            <input type="search"
                                id="gtk-rekap-selected-search"
                                class="form-control search"
                                placeholder="Cari nama siswa atau NISN..."
                                wire:model.debounce.400ms="selectedSearch">

                            <i class="ri-search-line search-icon"></i>
                        </div>
                    </div>

                    <div class="col-12 col-lg-5">
                        <label for="gtk-rekap-selected-kelas"
                            class="form-label small text-muted text-uppercase fw-medium mb-2">
                            Filter Kelas
                        </label>

                        <select id="gtk-rekap-selected-kelas"
                            class="form-select"
                            wire:model="selectedKelas">
                            <option value="">Semua Kelas</option>
                            @foreach ($classes as $kelas)
                                <option value="{{ $kelas->ms_kelas_id }}">
                                    {{ $kelas->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>


                <div wire:loading.delay
                    wire:target="selectedSearch,selectedKelas,parameterUpdated"
                    class="text-muted small mb-2">
                    <span class="spinner-border spinner-border-sm me-1"></span> Memuat data siswa...
                </div>

                <div class="table-responsive" style="max-height: 360px;">
                    <table class="table table-hover table-nowrap align-middle mb-0">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th class="text-uppercase">Siswa</th>
                                <th class="text-uppercase">Kelas</th>
                                <th class="text-uppercase text-center">Jenjang</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($selected as $siswa)
                                <tr wire:key="rekap-selected-{{ $siswa['ms_siswa_id'] }}">
                                    <td>
                                        <span class="fw-medium">
                                            {{ $siswa['nama'] }}
                                        </span>
                                        <p class="text-muted mb-0 fs-12">
                                            {{ $siswa['nomor_induk'] }}
                                        </p>
                                    </td>
                                    <td>
                                        {{ $siswa['kelas_nama'] }}
                                    </td>
                                    <td class="text-center">
                                        {{ $siswa['jenjang_nama'] }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3">
                                        <div class="text-center py-4">
                                            <lord-icon
                                                src="https://cdn.lordicon.com/msoeawqm.json"
                                                trigger="loop"
                                                colors="primary:#405189,secondary:#08a88a"
                                                style="width:75px;height:75px">
                                            </lord-icon>
                                            <h5 class="mt-2">Belum Ada Siswa Memilih</h5>
                                            <p class="text-muted mb-0">
                                                Siswa dengan pemesanan aktif akan ditampilkan di sini.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- SISWA BELUM MEMILIH --}}
    <div class="col-xl-6">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div class="card-header border-bottom">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4">

                    {{-- TITLE --}}
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-warning-subtle text-warning rounded-circle fs-20">
                                <i class="ri-user-unfollow-line"></i>
                            </div>
                        </div>

                        <div>
                            <h5 class="fw-bold mb-1">
                                Siswa Belum Memilih
                            </h5>
                            <small class="text-muted">
                                Siswa yang belum memiliki pemesanan jadwal pertemuan aktif.
                            </small>
                        </div>
                    </div>

                    {{-- BADGE & ACTION --}}
                    <div class="d-flex flex-wrap align-items-center gap-2 gtk-no-print">
                        <span class="badge bg-warning-subtle text-warning px-3 py-2">
                            {{ count($unselected) }} siswa
                        </span>

                        <button type="button"
                            class="btn btn-primary rounded-pill px-4 d-inline-flex align-items-center gap-2"
                            wire:click="unduhLaporan('unselected')"
                            wire:loading.attr="disabled"
                            wire:target="unduhLaporan"
                            {{ $selectedJenjang && $selectedTahunAjar ? '' : 'disabled' }}>

                            <span wire:loading.remove wire:target="unduhLaporan">
                                <i class="ri-printer-line"></i>
                                <span>Cetak PDF</span>
                            </span>

                            <span wire:loading wire:target="unduhLaporan">
                                <span class="spinner-border spinner-border-sm me-1"
                                    role="status" aria-hidden="true"></span>
                                Menyiapkan...
                            </span>
                        </button>
                    </div>

                </div>
            </div>

            <div class="card-body">

                {{-- FILTER PENCARIAN --}}
                <div class="row g-3 mb-3 gtk-no-print">

                    <div class="col-12 col-lg-7">
                        <label for="gtk-rekap-unselected-search"
                            class="form-label small text-muted text-uppercase fw-medium mb-2">
                            Pencarian
                        </label>

                        <div class="search-box">
                            <input type="search"
                                id="gtk-rekap-unselected-search"
                                class="form-control search"
                                placeholder="Cari nama siswa atau NISN..."
                                wire:model.debounce.400ms="unselectedSearch">

                            <i class="ri-search-line search-icon"></i>
                        </div>
                    </div>

                    <div class="col-12 col-lg-5">
                        <label for="gtk-rekap-unselected-kelas"
                            class="form-label small text-muted text-uppercase fw-medium mb-2">
                            Filter Kelas
                        </label>

                        <select id="gtk-rekap-unselected-kelas"
                            class="form-select"
                            wire:model="unselectedKelas">
                            <option value="">Semua Kelas</option>
                            @foreach ($classes as $kelas)
                                <option value="{{ $kelas->ms_kelas_id }}">
                                    {{ $kelas->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>
                <div wire:loading.delay
                    wire:target="unselectedSearch,unselectedKelas,parameterUpdated"
                    class="text-muted small mb-2">
                    <span class="spinner-border spinner-border-sm me-1"></span> Memuat data siswa...
                </div>

                <div class="table-responsive" style="max-height: 360px;">
                    <table class="table table-hover table-nowrap align-middle mb-0">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th class="text-uppercase">Siswa</th>
                                <th class="text-uppercase">Kelas</th>
                                <th class="text-uppercase text-center">Jenjang</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($unselected as $siswa)
                                <tr wire:key="rekap-unselected-{{ $siswa['ms_siswa_id'] }}">
                                    <td>
                                        <span class="fw-medium">
                                            {{ $siswa['nama'] }}
                                        </span>
                                        <p class="text-muted mb-0 fs-12">
                                            {{ $siswa['nomor_induk'] }}
                                        </p>
                                    </td>
                                    <td>
                                        {{ $siswa['kelas_nama'] }}
                                    </td>
                                    <td class="text-center">
                                        {{ $siswa['jenjang_nama'] }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3">
                                        <div class="text-center py-4">
                                            <lord-icon
                                                src="https://cdn.lordicon.com/msoeawqm.json"
                                                trigger="loop"
                                                colors="primary:#405189,secondary:#08a88a"
                                                style="width:75px;height:75px">
                                            </lord-icon>
                                            <h5 class="mt-2">Semua Siswa Sudah Memilih</h5>
                                            <p class="text-muted mb-0">
                                                Tidak ada siswa yang menunggu pemesanan.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
