<div>
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        {{-- HEADER --}}
        <div class="card-header border-bottom">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                            <i class="mdi mdi-calendar-clock-outline"></i>
                        </div>
                    </div>

                    <div>
                        <h5 class="fw-bold mb-1">
                            Jadwal Kegiatan
                        </h5>

                        <small class="text-muted">
                            Kelola informasi jadwal kegiatan yang ditampilkan pada halaman publik SPMB.
                        </small>
                    </div>
                </div>

                @if ($selectedJenjang && $periode)
                    <div class="d-flex gap-2 flex-wrap">
                        <button
                            type="button"
                            class="btn btn-primary rounded-pill px-4"
                            data-bs-toggle="modal"
                            data-bs-target="#ModalAddJadwalKegiatan"
                            wire:click="$emit(
                                'showCreateJadwalKegiatan',
                                {{ (int) $selectedPeriode }}
                            )"
                        >
                            <i class="ri-add-line me-1"></i>
                            Tambah Kegiatan
                        </button>
                    </div>
                @endif
            </div>
        </div>

        {{-- BODY --}}
        <div class="card-body">
            {{-- FILTER --}}
            <div class="row g-3 mb-3">
                {{-- PENCARIAN --}}
                <div class="col-xxl-12 col-md-12">
                    <label
                        for="searchJadwalKegiatan"
                        class="form-label small text-muted text-uppercase fw-medium mb-2"
                    >
                        Pencarian
                    </label>

                    <div class="search-box">
                        <input
                            type="text"
                            id="searchJadwalKegiatan"
                            class="form-control search"
                            wire:model.debounce.300ms="search"
                            placeholder="Cari nama kegiatan..."
                        >

                        <i class="ri-search-line search-icon"></i>
                    </div>
                </div>
            </div>

            {{-- LOADING --}}
            <div
                wire:loading.delay
                wire:target="search, toggleStatus, updateParameters, gotoPage, nextPage, previousPage"
                class="text-muted small mb-3"
            >
                <span class="spinner-border spinner-border-sm me-1"></span>
                Memuat data...
            </div>

            {{-- TABLE --}}
            <div class="live-preview">
                <div class="table-responsive">
                    <table class="table table-hover table-nowrap align-middle">
                        <thead class="table-light">
                            <tr class="text-uppercase">
                                <th class="text-center" width="30px">No</th>
                                <th>Nama Kegiatan</th>
                                <th>Periode</th>
                                <th>Tanggal Mulai</th>
                                <th>Tanggal Selesai</th>
                                <th>Deskripsi</th>
                                <th class="text-center">Urutan</th>
                                <th class="text-center">Status</th>
                                <th class="text-center" width="150">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($jadwals as $jadwal)
                                <tr wire:key="jadwal-kegiatan-{{ $jadwal->ppdb_jadwal_kegiatan_id }}">
                                    <td class="text-center">
                                        {{ $jadwals->firstItem() + $loop->index }}
                                    </td>

                                    <td>
                                        <div class="fw-semibold">
                                            {{ $jadwal->nama_kegiatan }}
                                        </div>
                                    </td>

                                    <td>
                                        <div class="fw-medium">
                                            {{ $jadwal->ppdb_periode?->nama_periode ?? '-' }}
                                        </div>

                                        <small class="text-muted">
                                            {{ $jadwal->ppdb_periode?->ms_jenjang?->nama_jenjang ?? '-' }}
                                        </small>
                                    </td>

                                    <td>
                                        {{ $jadwal->tanggal_mulai
                                            ? $jadwal->tanggal_mulai->translatedFormat('d M Y')
                                            : '-' }}
                                    </td>

                                    <td>
                                        {{ $jadwal->tanggal_selesai
                                            ? $jadwal->tanggal_selesai->translatedFormat('d M Y')
                                            : '-' }}
                                    </td>

                                    <td>
                                        @if ($jadwal->deskripsi)
                                            <span
                                                class="text-muted"
                                                title="{{ $jadwal->deskripsi }}"
                                            >
                                                {{ \Illuminate\Support\Str::limit($jadwal->deskripsi, 60) }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        {{ $jadwal->urutan ?? 0 }}
                                    </td>

                                    <td class="text-center">
                                        <div class="d-flex flex-column align-items-center gap-1">
                                            @if ($jadwal->status === 'aktif')
                                                <span class="badge bg-success-subtle text-success">
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary">
                                                    Nonaktif
                                                </span>
                                            @endif

                                            <div class="form-check form-switch form-switch-sm mb-0" dir="ltr">
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    role="switch"
                                                    aria-label="Ubah status jadwal kegiatan"
                                                    title="Ubah status jadwal kegiatan"
                                                    {{ $jadwal->status === 'aktif' ? 'checked' : '' }}
                                                    wire:loading.attr="disabled"
                                                    wire:target="toggleStatus"
                                                    wire:change="toggleStatus(
                                                        {{ $jadwal->ppdb_jadwal_kegiatan_id }},
                                                        $event.target.checked
                                                    )"
                                                >
                                            </div>
                                        </div>
                                    </td>

                                    {{-- AKSI --}}
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            {{-- EDIT --}}
                                            <a
                                                href="#ModalEditJadwalKegiatan"
                                                data-bs-toggle="modal"
                                                class="btn btn-primary btn-sm rounded-pill px-3"
                                                title="Edit Jadwal Kegiatan"
                                                wire:click="$emit(
                                                    'loadDataJadwalKegiatan',
                                                    {{ $jadwal->ppdb_jadwal_kegiatan_id }}
                                                )"
                                            >
                                                <i class="ri-mark-pen-line me-1"></i>
                                                Edit
                                            </a>

                                            {{-- HAPUS --}}
                                            <a
                                                href="#ModalDeleteJadwalKegiatan"
                                                data-bs-toggle="modal"
                                                class="btn btn-danger btn-sm rounded-pill px-3 remove-item-btn"
                                                title="Hapus Jadwal Kegiatan"
                                                wire:click.prevent="$emit(
                                                    'confirmDeleteJadwalKegiatan',
                                                    {{ $jadwal->ppdb_jadwal_kegiatan_id }}
                                                )"
                                            >
                                                <i class="ri-delete-bin-6-line me-1"></i>
                                                Hapus
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <div class="avatar-md mx-auto mb-3">
                                            <div class="avatar-title bg-light text-muted rounded-circle fs-24">
                                                <i class="mdi mdi-calendar-clock-outline"></i>
                                            </div>
                                        </div>

                                        @if (! $selectedJenjang || ! $periode)
                                            <h6 class="fw-semibold mb-1">
                                                Pilih Jenjang dan Periode
                                            </h6>

                                            <p class="text-muted mb-0">
                                                Pilih jenjang dan periode SPMB pada parameter di atas untuk melihat jadwal kegiatan.
                                            </p>
                                        @else
                                            <h6 class="fw-semibold mb-1">
                                                Belum Ada Jadwal Kegiatan
                                            </h6>

                                            <p class="text-muted mb-0">
                                                Belum ada jadwal kegiatan SPMB untuk periode ini, atau data tidak ditemukan.
                                            </p>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- PAGINATION --}}
            <div class="mt-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="text-muted fs-13">
                        Menampilkan
                        <span class="fw-semibold">
                            {{ $jadwals->firstItem() ?? 0 }}
                        </span>
                        -
                        <span class="fw-semibold">
                            {{ $jadwals->lastItem() ?? 0 }}
                        </span>
                        dari
                        <span class="fw-semibold">
                            {{ $jadwals->total() }}
                        </span>
                        data jadwal kegiatan
                    </div>

                    <div>
                        {{ $jadwals->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
