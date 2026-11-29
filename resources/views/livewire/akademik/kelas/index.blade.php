<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-header border-bottom">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4">
            {{-- TITLE --}}
            <div class="d-flex align-items-center gap-3">
                <div class="avatar-sm flex-shrink-0">
                    <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                        <i class="ri-building-4-line"></i>
                    </div>
                </div>

                <div>
                    <h5 class="fw-bold mb-1">
                        Data Kelas
                    </h5>
                    <small class="text-muted">
                        Kelola informasi kelas, termasuk penempatan akademik dan ringkasan data siswa.
                    </small>
                </div>
            </div>

            {{-- ACTION --}}
            @if ($selectedJenjang && $selectedTahunAjar)
                <div class="d-flex gap-2 flex-wrap">
                    <button type="button"
                        class="btn btn-primary rounded-pill px-4 d-inline-flex align-items-center gap-2"
                        data-bs-toggle="modal"
                        data-bs-target="#ModalAddKelas"
                        wire:click.prevent="$emit('showCreateKelas', {{ $selectedJenjang }}, {{ $selectedTahunAjar }})">
                        <i class="ri-add-line"></i>
                        <span>Kelas Baru</span>
                    </button>
                </div>
            @endif

        </div>
    </div>
    <div class="card-body">
        {{-- FILTER PENCARIAN --}}
        <div class="row g-3 mb-3">
            <div class="col-12">
                <label for="searchData"
                    class="form-label small text-muted text-uppercase fw-medium mb-2">
                    Pencarian
                </label>

                <div class="search-box">
                    <input type="text"
                        id="searchData"
                        class="form-control search"
                        wire:model.debounce.300ms="search"
                        placeholder="Cari nama kelas atau informasi lainnya...">

                    <i class="ri-search-line search-icon"></i>
                </div>
            </div>
        </div>

        {{-- LOADING --}}
        <div wire:loading.delay
            wire:target="search, selectedJenjang, selectedTahunAjar"
            class="text-muted small mb-3">
            <span class="spinner-border spinner-border-sm me-1"></span>
            Memuat data kelas...
        </div>
        {{-- DATA --}}
        <div class="live-preview">
            <!-- Jika Jenjang atau Tahun Ajar belum dipilih -->
            @if (!$selectedJenjang || !$selectedTahunAjar)
                <div class="text-center py-4">
                    <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                        colors="primary:#405189,secondary:#08a88a"
                        style="width:75px;height:75px">
                    </lord-icon>
                    <h5 class="mt-2">Silakan Pilih Jenjang dan Tahun Ajar</h5>
                    <p class="text-muted mb-0">Untuk melihat data kelas, harap pilih Jenjang dan Tahun Ajar terlebih dahulu.</p>
                </div>
            @else
                <div class="table-responsive">
                    <!-- Tabel Data Kelas -->
                    <table class="table table-hover table-nowrap align-middle" style="width:100%">
                        <thead class="table-light">
                            <tr>
                                <th class="text-uppercase" width="30px">no</th>
                                <th class="text-uppercase text-center">hapus</th>
                                <th class="text-uppercase">kelas</th>
                                <th class="text-uppercase">jenjang</th>
                                <th class="text-uppercase">tahun ajaran</th>
                                <th class="text-uppercase">wali kelas</th>
                                <th class="text-uppercase">siswa</th>
                                <th class="text-uppercase text-center">aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kelass as $item)
                                <tr>
                                    <td>
                                        {{ ($kelass->firstItem() ?? 0) + $loop->index }}.
                                    </td>
                                    <td class="text-center">
                                        <a href="#ModalDeleteKelas" data-bs-toggle="modal" class="text-danger d-inline-block remove-item-btn"
                                            wire:click.prevent="$emit('confirmDeleteKelas', {{ $item->ms_kelas_id }})"
                                            data-bs-trigger="hover" data-bs-placement="top" title="Hapus Kelas">
                                            <i class="ri-delete-bin-5-fill fs-14"></i>
                                        </a>
                                    </td>
                                    <td>
                                        <span class="fw-medium">
                                            {{ $item->nama_kelas }}
                                        </span>
                                        <p class="text-muted mb-0">{{ $item->deskripsi }}</p>
                                    </td>
                                    <td>
                                        {{ $item->ms_jenjang->nama_jenjang }}
                                    </td>
                                    <td>
                                        {{ $item->ms_tahun_ajar->nama_tahun_ajar }}
                                    </td>
                                    <td>
                                        @php($waliKelas = $item->ms_penugasan_wali_kelas)
                                        @if ($waliKelas && $waliKelas->ms_pegawai)
                                            <span class="fw-medium">
                                                {{ $waliKelas->ms_pegawai->nama_pegawai }}
                                            </span>
                                            <p class="text-muted mb-0">
                                                {{ $waliKelas->ms_pegawai->nip ?: 'NIP belum diisi' }}
                                            </p>
                                        @else
                                            <span class="text-muted fst-italic">Belum ditugaskan</span>
                                        @endif
                                    </td>
                                    <td>{{ $item->ms_penempatan_siswa_count }} siswa</td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            {{-- Detail/Transfer --}}
                                            <a href="#ModalDetailKelas" data-bs-toggle="modal" class="btn btn-soft-primary btn-sm rounded-pill px-3"
                                                title="Detail Kelas" wire:click.prevent="$emit('loadDetailKelas', {{ $item->ms_kelas_id }} )">
                                                <i class="ri-eye-line me-1"></i> Detail
                                            </a>
                                            {{-- edit --}}
                                            <a href="#ModalEditKelas" data-bs-toggle="modal" class="btn btn-primary btn-sm rounded-pill px-3" title="Edit Kelas" 
                                                wire:click="$emit('loadDataKelas', {{ $item->ms_kelas_id }})">
                                                <i class="ri-mark-pen-line me-1"></i> Edit
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <!-- Jika Tidak Ada Data Kelas -->
                                <tr>
                                    <td colspan="8">
                                        <div class="noresult text-center py-3">
                                            <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                                                colors="primary:#405189,secondary:#08a88a"
                                                style="width:75px;height:75px">
                                            </lord-icon>
                                            <h5 class="mt-2">Maaf, Tidak Ada Data yang Ditemukan</h5>
                                            <p class="text-muted mb-0">Kami telah mencari keseluruhan data, namun tidak ditemukan hasil yang sesuai.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{-- PAGINATION --}}
                    <div class="mt-3">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div class="text-muted fs-13">
                                Menampilkan
                                <span class="fw-semibold">
                                    {{ $kelass->firstItem() ?? 0 }}
                                </span>
                                -
                                <span class="fw-semibold">
                                    {{ $kelass->lastItem() ?? 0 }}
                                </span>
                                dari
                                <span class="fw-semibold">
                                    {{ $kelass->total() }}
                                </span>
                                data kelas
                            </div>
                            <div>
                                {{ $kelass->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
        {{-- DATA --}}
    </div>
</div>