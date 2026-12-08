<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-header border-bottom">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="avatar-sm flex-shrink-0">
                    <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                        <i class="ri-calendar-event-line"></i>
                    </div>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">Daftar Kegiatan</h5>
                    <small class="text-muted">Kelola kegiatan Gelar Tutur Karya untuk tahun ajar terpilih.</small>
                </div>
            </div>

            @if ($selectedTahunAjar)
                <button type="button" class="btn btn-primary rounded-pill px-4"
                    data-bs-toggle="modal" data-bs-target="#ModalCreateKegiatan"
                    wire:click="$emit('showCreateKegiatan')">
                    <i class="ri-add-line me-1"></i> Kegiatan Baru
                </button>
            @endif
        </div>
    </div>

    <div class="card-body">
        <div class="row g-3 mb-3">
            <div class="col-12 col-lg-12">
                <label for="gtk-search" class="form-label small text-muted text-uppercase fw-medium mb-2">
                    Pencarian
                </label>
                <div class="search-box">
                    <input id="gtk-search" type="text" class="form-control search"
                        wire:model.debounce.300ms="search" placeholder="Cari nama kegiatan...">
                    <i class="ri-search-line search-icon"></i>
                </div>
            </div>
        </div>

        <div wire:loading.delay wire:target="search,parameterUpdated,gotoPage,nextPage,previousPage"
            class="text-muted small mb-3">
            <span class="spinner-border spinner-border-sm me-1"></span> Memuat data kegiatan...
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-nowrap align-middle" style="width:100%">
                <thead class="table-light">
                    <tr>
                        <th class="text-uppercase">No</th>
                        <th class="text-uppercase text-center">Hapus</th>
                        <th class="text-uppercase">Nama Kegiatan</th>
                        <th class="text-uppercase text-center">Tahun Ajar</th>
                        <th class="text-uppercase">Periode Portal</th>
                        <th class="text-uppercase text-center">Status</th>
                        <th class="text-uppercase text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kegiatans as $key => $kegiatan)
                        @php
                            $statusTone = match ($kegiatan->status) {
                                'AKTIF' => 'success',
                                'SELESAI' => 'dark',
                                'NONAKTIF' => 'danger',
                                default => 'secondary',
                            };
                        @endphp
                        <tr wire:key="gtk-kegiatan-{{ $kegiatan->gtk_kegiatan_id }}">
                            <td>{{ $kegiatans->firstItem() + $key }}</td>
                            <td class="text-center">
                                <a href="#ModalDeleteKegiatan" data-bs-toggle="modal"
                                    class="text-danger d-inline-block remove-item-btn"
                                    wire:click.prevent="$emit('confirmDeleteKegiatan', {{ $kegiatan->gtk_kegiatan_id }})"
                                    data-bs-trigger="hover" data-bs-placement="top" title="Hapus Kegiatan">
                                    <i class="ri-delete-bin-5-fill fs-14"></i>
                                </a>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $kegiatan->nama_kegiatan }}</div>
                                <small class="text-muted">
                                    {{ \Illuminate\Support\Str::limit($kegiatan->deskripsi, 90) ?: 'Tanpa deskripsi' }}
                                </small>
                            </td>
                            <td class="text-center">{{ $kegiatan->ms_tahun_ajar->nama_tahun_ajar ?? '-' }}</td>
                            <td>
                                <div>{{ optional($kegiatan->dibuka_pada)->format('d M Y H:i') ?? 'Belum dibuka' }}</div>
                                <small class="text-muted">
                                    s.d. {{ optional($kegiatan->ditutup_pada)->format('d M Y H:i') ?? 'Tidak ditentukan' }}
                                </small>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-{{ $statusTone }}-subtle text-{{ $statusTone }}">
                                    {{ $kegiatan->status }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="#ModalDetailKegiatan" data-bs-toggle="modal"
                                        class="btn btn-soft-primary btn-sm rounded-pill px-3"
                                        title="Detail Kegiatan"
                                        wire:click.prevent="$emit('loadDetailKegiatan', {{ $kegiatan->gtk_kegiatan_id }})">
                                        <i class="ri-eye-line me-1"></i> Detail
                                    </a>
                                    <a href="#ModalUpdateKegiatan" data-bs-toggle="modal"
                                        class="btn btn-primary btn-sm rounded-pill px-3"
                                        title="Edit Kegiatan"
                                        wire:click="$emit('loadDataKegiatan', {{ $kegiatan->gtk_kegiatan_id }})">
                                        <i class="ri-mark-pen-line me-1"></i> Edit
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="text-center text-muted py-5">
                                    <i class="ri-inbox-line fs-32 d-block mb-2"></i>
                                    @if (! $selectedTahunAjar)
                                        <h6 class="mb-1">Tahun ajar belum tersedia</h6>
                                        <p class="mb-0">Pilih tahun ajar aktif untuk melihat atau menambahkan kegiatan.</p>
                                    @elseif ($search !== '')
                                        <h6 class="mb-1">Kegiatan tidak ditemukan</h6>
                                        <p class="mb-0">Tidak ada nama kegiatan yang cocok dengan pencarian.</p>
                                    @else
                                        <h6 class="mb-1">Belum ada kegiatan</h6>
                                        <p class="mb-0">Tambahkan kegiatan GTK pertama untuk tahun ajar ini.</p>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($kegiatans->hasPages())
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                <div class="text-muted fs-13">
                    Menampilkan {{ $kegiatans->firstItem() ?? 0 }}-{{ $kegiatans->lastItem() ?? 0 }}
                    dari {{ $kegiatans->total() }} kegiatan
                </div>
                {{ $kegiatans->links() }}
            </div>
        @endif
    </div>
</div>
