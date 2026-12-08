@if (! $selectedTahunAjar || ! $selectedJenjang)
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body text-center text-muted py-5">
            <i class="ri-filter-3-line fs-32 d-block mb-2"></i>
            <h6 class="mb-1">Parameter belum lengkap</h6>
            <p class="mb-0">Pilih tahun ajar dan jenjang untuk melihat sesi Gelar Tutur Karya.</p>
        </div>
    </div>
@else
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header border-bottom">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                            <i class="ri-time-line"></i>
                        </div>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Pengaturan Sesi</h5>
                        <small class="text-muted">
                            Sesi dikelompokkan berdasarkan periode jenjang dan kegiatan.
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="row g-3 mb-4 align-items-end">
                <div class="col-12 col-lg-6">
                    <label for="gtk-sesi-search" class="form-label small text-muted text-uppercase fw-medium mb-2">
                        Pencarian
                    </label>
                    <div class="search-box">
                        <input id="gtk-sesi-search" type="text" class="form-control search"
                            wire:model.debounce.300ms="search" placeholder="Cari kegiatan, tanggal, atau jam...">
                        <i class="ri-search-line search-icon"></i>
                    </div>
                </div>

                <div class="col-12 col-lg-6">
                    <label for="gtk-sesi-filter-kegiatan" class="form-label small text-muted text-uppercase fw-medium mb-2">
                        Filter Kegiatan <span class="text-muted">(opsional)</span>
                    </label>
                    <select id="gtk-sesi-filter-kegiatan" class="form-select rounded-3"
                        wire:model="filterKegiatan" @if ($kegiatanList->isEmpty()) disabled @endif>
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
                wire:target="search,filterKegiatan,parameterUpdated,gotoPage,nextPage,previousPage,refreshSesis"
                class="text-muted small mb-3">
                <span class="spinner-border spinner-border-sm me-1"></span> Memuat data sesi...
            </div>

            @if ($periodes->isEmpty())
                <div class="text-center text-muted py-5">
                    <i class="ri-inbox-line fs-32 d-block mb-2"></i>
                    @if ($kegiatanList->isEmpty())
                        <h6 class="mb-1">Belum ada periode jenjang</h6>
                        <p class="mb-3">Belum ada kegiatan dengan periode untuk jenjang dan tahun ajar ini.</p>
                        <a href="{{ route('gtk.periode') }}" class="btn btn-soft-primary rounded-pill px-4">
                            <i class="ri-add-line me-1"></i> Atur Periode Jenjang
                        </a>
                    @elseif ($search !== '' || $filterKegiatan)
                        <h6 class="mb-1">Sesi tidak ditemukan</h6>
                        <p class="mb-0">Tidak ada sesi atau periode yang cocok dengan pencarian dan filter.</p>
                    @else
                        <h6 class="mb-1">Belum ada periode jenjang</h6>
                        <p class="mb-0">Tambahkan periode jenjang sebelum mengatur sesi pelaksanaan.</p>
                    @endif
                </div>
            @else
                @foreach ($periodes as $periode)
                    <div class="card border rounded-4 overflow-hidden mb-4"
                        wire:key="gtk-sesi-periode-{{ $periode->gtk_periode_jenjang_id }}">
                        <div class="card-header bg-light-subtle border-bottom">
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="avatar-sm flex-shrink-0">
                                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle">
                                            <i class="ri-building-2-line"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1">
                                            {{ $periode->ms_jenjang->nama_jenjang ?? '-' }}
                                            <span class="text-muted fw-normal">&middot;</span>
                                            {{ $periode->gtk_kegiatan->nama_kegiatan ?? '-' }}
                                        </h6>
                                        <small class="text-muted">
                                            {{ $periode->tanggal_mulai?->locale('id')->translatedFormat('d F Y') ?? '-' }}
                                            s.d.
                                            {{ $periode->tanggal_selesai?->locale('id')->translatedFormat('d F Y') ?? '-' }}
                                            <span class="mx-1">&middot;</span>
                                            {{ $periode->gtk_sesi->count() }} sesi
                                        </small>
                                    </div>
                                </div>

                                <button type="button" class="btn btn-primary btn-sm rounded-pill px-3"
                                    data-bs-toggle="modal" data-bs-target="#ModalCreateSesi"
                                    wire:click="$emit('showCreateSesi', {{ $periode->gtk_periode_jenjang_id }}, {{ $periode->gtk_kegiatan_id }})">
                                    <i class="ri-add-line me-1"></i> Tambah / Generate Sesi
                                </button>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover table-nowrap align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-uppercase">No</th>
                                        <th class="text-uppercase">Tanggal</th>
                                        <th class="text-uppercase text-center">Urutan</th>
                                        <th class="text-uppercase text-center">Jam Mulai</th>
                                        <th class="text-uppercase text-center">Jam Selesai</th>
                                        <th class="text-uppercase text-center">Durasi</th>
                                        <th class="text-uppercase text-center">Jumlah Slot</th>
                                        <th class="text-uppercase text-center">Status</th>
                                        <th class="text-uppercase text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($periode->gtk_sesi as $key => $sesi)
                                        @php
                                            $statusTone = $sesi->status === 'AKTIF' ? 'success' : 'secondary';
                                            $durasi = \Carbon\Carbon::parse($sesi->jam_mulai)
                                                ->diffInMinutes(\Carbon\Carbon::parse($sesi->jam_selesai));
                                        @endphp
                                        <tr wire:key="gtk-sesi-{{ $sesi->gtk_sesi_id }}">
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $sesi->tanggal?->locale('id')->translatedFormat('d F Y') ?? '-' }}</td>
                                            <td class="text-center">{{ $sesi->urutan }}</td>
                                            <td class="text-center">{{ substr($sesi->jam_mulai, 0, 5) }}</td>
                                            <td class="text-center">{{ substr($sesi->jam_selesai, 0, 5) }}</td>
                                            <td class="text-center">{{ $durasi }} menit</td>
                                            <td class="text-center">
                                                <span class="badge bg-light text-body border">
                                                    {{ $sesi->gtk_jadwal_count ?? 0 }} slot
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-{{ $statusTone }}-subtle text-{{ $statusTone }}">
                                                    {{ $sesi->status }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center gap-2">
                                                    <a href="#ModalUpdateSesi" data-bs-toggle="modal"
                                                        class="btn btn-soft-primary btn-sm rounded-pill px-3"
                                                        title="Edit Sesi"
                                                        wire:click="$emit('loadDataSesi', {{ $sesi->gtk_sesi_id }}, {{ $periode->gtk_kegiatan_id }})">
                                                        <i class="ri-mark-pen-line me-1"></i> Edit
                                                    </a>
                                                    <a href="#ModalDeleteSesi" data-bs-toggle="modal"
                                                        class="text-danger d-inline-block remove-item-btn align-self-center"
                                                        wire:click.prevent="$emit('confirmDeleteSesi', {{ $sesi->gtk_sesi_id }}, {{ $periode->gtk_kegiatan_id }})"
                                                        title="Hapus Sesi">
                                                        <i class="ri-delete-bin-5-fill fs-14"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center text-muted py-4">
                                                Belum ada sesi pada periode ini.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach

                @if ($periodes->hasPages())
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                        <div class="text-muted fs-13">
                            Menampilkan {{ $periodes->firstItem() ?? 0 }}-{{ $periodes->lastItem() ?? 0 }}
                            dari {{ $periodes->total() }} periode jenjang
                        </div>
                        {{ $periodes->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
@endif
