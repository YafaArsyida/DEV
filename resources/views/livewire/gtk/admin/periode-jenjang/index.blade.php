@if (! $selectedTahunAjar)
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body text-center text-muted py-5">
            <i class="ri-calendar-2-line fs-32 d-block mb-2"></i>
            <h6 class="mb-1">Tahun ajar belum dipilih</h6>
            <p class="mb-0">Pilih tahun ajar aktif untuk melihat daftar periode jenjang.</p>
        </div>
    </div>
@else
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header border-bottom">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                            <i class="ri-calendar-2-line"></i>
                        </div>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Daftar Periode Jenjang</h5>
                        <small class="text-muted">Atur rentang tanggal pelaksanaan untuk setiap jenjang.</small>
                    </div>
                </div>

                @if ($kegiatanList->isNotEmpty())
                    <button type="button" class="btn btn-primary rounded-pill px-4"
                        data-bs-toggle="modal" data-bs-target="#ModalCreatePeriodeJenjang"
                        wire:click="$emit('showCreatePeriodeJenjang', {{ $filterKegiatan ?: 'null' }})">
                        <i class="ri-add-line me-1"></i> Periode Baru
                    </button>
                @endif
            </div>
        </div>

        <div class="card-body">
            <div class="row g-3 mb-3 align-items-end">
                <div class="col-12 col-lg-8">
                    <label for="gtk-periode-search" class="form-label small text-muted text-uppercase fw-medium mb-2">
                        Pencarian
                    </label>
                    <div class="search-box">
                        <input id="gtk-periode-search" type="text" class="form-control search"
                            wire:model.debounce.300ms="search" placeholder="Cari jenjang atau kegiatan...">
                        <i class="ri-search-line search-icon"></i>
                    </div>
                </div>

                <div class="col-12 col-lg-4">
                    <label for="gtk-periode-filter-kegiatan" class="form-label small text-muted text-uppercase fw-medium mb-2">
                        Filter Kegiatan
                    </label>
                    <select id="gtk-periode-filter-kegiatan" class="form-select rounded-3"
                        wire:model="filterKegiatan">
                        <option value="">Semua Kegiatan</option>
                        @foreach ($kegiatanList as $kegiatan)
                            <option value="{{ $kegiatan->gtk_kegiatan_id }}">
                                {{ $kegiatan->nama_kegiatan }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div wire:loading.delay
                wire:target="search,filterKegiatan,parameterUpdated,gotoPage,nextPage,previousPage,refreshPeriodeJenjangs"
                class="text-muted small mb-3">
                <span class="spinner-border spinner-border-sm me-1"></span> Memuat data periode jenjang...
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-nowrap align-middle" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th class="text-uppercase">No</th>
                            <th class="text-uppercase text-center">Hapus</th>
                            <th class="text-uppercase">Jenjang</th>
                            <th class="text-uppercase">Kegiatan</th>
                            <th class="text-uppercase">Tanggal Mulai</th>
                            <th class="text-uppercase">Tanggal Selesai</th>
                            <th class="text-uppercase text-center">Jumlah Hari</th>
                            <th class="text-uppercase text-center">Jumlah Kelas</th>
                            <th class="text-uppercase text-center">Status</th>
                            <th class="text-uppercase text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($periodes as $key => $periode)
                            @php
                                $statusTone = $periode->status === 'AKTIF' ? 'success' : 'secondary';
                                $durasi = $periode->tanggal_mulai && $periode->tanggal_selesai
                                    ? $periode->tanggal_mulai->diffInDays($periode->tanggal_selesai) + 1
                                    : 0;
                            @endphp
                            <tr wire:key="gtk-periode-{{ $periode->gtk_periode_jenjang_id }}">
                                <td>{{ $periodes->firstItem() + $key }}</td>
                                <td class="text-center">
                                    <a href="#ModalDeletePeriodeJenjang" data-bs-toggle="modal"
                                        class="text-danger d-inline-block remove-item-btn"
                                        wire:click.prevent="$emit('confirmDeletePeriodeJenjang', {{ $periode->gtk_periode_jenjang_id }})"
                                        data-bs-trigger="hover" data-bs-placement="top" title="Hapus Periode">
                                        <i class="ri-delete-bin-5-fill fs-14"></i>
                                    </a>
                                </td>
                                <td class="fw-semibold">
                                    {{ $periode->ms_jenjang->nama_jenjang ?? '-' }}
                                </td>
                                <td>{{ $periode->gtk_kegiatan->nama_kegiatan ?? '-' }}</td>
                                <td>
                                    {{ $periode->tanggal_mulai?->locale('id')->translatedFormat('d F Y') ?? '-' }}
                                </td>
                                <td>
                                    {{ $periode->tanggal_selesai?->locale('id')->translatedFormat('d F Y') ?? '-' }}
                                </td>
                                <td class="text-center">{{ $durasi }} hari</td>
                                <td class="text-center">{{ $kelasCounts[$periode->ms_jenjang_id] ?? 0 }} kelas</td>
                                <td class="text-center">
                                    <span class="badge bg-{{ $statusTone }}-subtle text-{{ $statusTone }}">
                                        {{ $periode->status }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="#ModalDetailPeriodeJenjang" data-bs-toggle="modal"
                                            class="btn btn-soft-primary btn-sm rounded-pill px-3"
                                            title="Detail Periode"
                                            wire:click.prevent="$emit('loadDetailPeriodeJenjang', {{ $periode->gtk_periode_jenjang_id }})">
                                            <i class="ri-eye-line me-1"></i> Detail
                                        </a>
                                        <a href="#ModalUpdatePeriodeJenjang" data-bs-toggle="modal"
                                            class="btn btn-primary btn-sm rounded-pill px-3"
                                            title="Edit Periode"
                                            wire:click="$emit('loadDataPeriodeJenjang', {{ $periode->gtk_periode_jenjang_id }})">
                                            <i class="ri-mark-pen-line me-1"></i> Edit
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10">
                                    <div class="text-center text-muted py-5">
                                        <i class="ri-inbox-line fs-32 d-block mb-2"></i>
                                        @if ($kegiatanList->isEmpty())
                                            <h6 class="mb-1">Belum ada kegiatan pada tahun ajar ini</h6>
                                            <p class="mb-3">Buat kegiatan GTK terlebih dahulu sebelum mengatur periode jenjang.</p>
                                            <a href="{{ route('gtk.kegiatan') }}" class="btn btn-soft-primary rounded-pill px-4">
                                                <i class="ri-add-line me-1"></i> Buat Kegiatan GTK
                                            </a>
                                        @elseif ($search !== '' || $filterKegiatan)
                                            <h6 class="mb-1">Periode jenjang tidak ditemukan</h6>
                                            <p class="mb-0">Tidak ada periode yang cocok dengan pencarian atau filter kegiatan.</p>
                                        @else
                                            <h6 class="mb-1">Belum ada periode jenjang</h6>
                                            <p class="mb-0">Tambahkan periode untuk jenjang yang akan melaksanakan kegiatan.</p>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($periodes->hasPages())
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                    <div class="text-muted fs-13">
                        Menampilkan {{ $periodes->firstItem() ?? 0 }}-{{ $periodes->lastItem() ?? 0 }}
                        dari {{ $periodes->total() }} periode
                    </div>
                    {{ $periodes->links() }}
                </div>
            @endif
        </div>
    </div>
@endif
