<div>
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header border-bottom">
            <div class="d-flex align-items-center gap-3">
                <div class="avatar-sm flex-shrink-0">
                    <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                        <i class="ri-file-list-3-line"></i>
                    </div>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">Data Pemesanan</h5>
                    <small class="text-muted">Daftar pemesanan pada jenjang dan tahun ajar terpilih.</small>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="row g-3 mb-4 align-items-end">
                <div class="col-12 col-lg-5">
                    <label for="gtk-pemesanan-search"
                        class="form-label small text-muted text-uppercase fw-medium mb-2">
                        Pencarian Siswa
                    </label>
                    <div class="search-box">
                        <input id="gtk-pemesanan-search" type="text" class="form-control search"
                            wire:model.debounce.300ms="search"
                            placeholder="Cari nama, nomor induk, atau nomor pesanan...">
                        <i class="ri-search-line search-icon"></i>
                    </div>
                </div>

                <div class="col-12 col-lg-3">
                    <label for="gtk-pemesanan-filter-kelas"
                        class="form-label small text-muted text-uppercase fw-medium mb-2">
                        Filter Kelas
                    </label>
                    <select id="gtk-pemesanan-filter-kelas" class="form-select rounded-3"
                        wire:model="kelas_id">
                        <option value="">Semua Kelas</option>
                        @foreach ($kelasList as $item)
                            <option value="{{ $item['id'] }}">{{ $item['nama'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-lg-3">
                    <label for="gtk-pemesanan-filter-status"
                        class="form-label small text-muted text-uppercase fw-medium mb-2">
                        Filter Status
                    </label>
                    <select id="gtk-pemesanan-filter-status" class="form-select rounded-3"
                        wire:model="status">
                        <option value="">Semua Status</option>
                        <option value="aktif">Aktif</option>
                        <option value="dipindahkan">Dipindahkan</option>
                        <option value="dibatalkan">Dibatalkan</option>
                    </select>
                </div>

                <div class="col-12 col-lg-1">
                    <button type="button" class="btn btn-light w-100 rounded-3"
                        wire:click="resetFilter" title="Reset filter">
                        <i class="ri-refresh-line"></i>
                        <span class="d-lg-none ms-1">Reset Filter</span>
                    </button>
                </div>
            </div>

            <div wire:loading.delay
                wire:target="search,kelas_id,status,parameterUpdated,resetFilter,gotoPage,nextPage,previousPage"
                class="text-muted small mb-3">
                <span class="spinner-border spinner-border-sm me-1"></span>
                Memuat data pemesanan...
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-nowrap align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="text-uppercase" style="width: 60px;">No</th>
                            <th class="text-uppercase">Nama Siswa</th>
                            <th class="text-uppercase">Nomor Pesanan</th>
                            <th class="text-uppercase">Kelas</th>
                            <th class="text-uppercase">Tanggal</th>
                            <th class="text-uppercase">Sesi</th>
                            <th class="text-uppercase">Jam</th>
                            <th class="text-uppercase">Waktu Pemesanan</th>
                            <th class="text-uppercase text-center">Status</th>
                            <th class="text-uppercase text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $key => $row)
                            <tr wire:key="pm-{{ $row['id'] }}">
                                <td>
                                    {{ ($rows->firstItem() ?? 1) + $key }}.
                                </td>

                                <td>
                                    {{ $row['siswa_nama'] }}
                                </td>

                                <td>
                                    #{{ $row['id'] }}
                                </td>

                                <td>
                                    {{ $row['kelas_nama'] }}
                                </td>

                                <td>
                                    {{ $row['hari'] }}, {{ $row['tanggal_label'] }}
                                </td>

                                <td>
                                    {{ $row['sesi_nama'] }}
                                </td>

                                <td>
                                    {{ $row['jam'] }}
                                </td>

                                <td>
                                    {{ $row['waktu_pemesanan_label'] }}
                                </td>

                                <td class="text-center">
                                    @php
                                        $tone = match ($row['status_key']) {
                                            'aktif' => 'success',
                                            'dipindahkan' => 'warning',
                                            'dibatalkan' => 'danger',
                                            default => 'secondary',
                                        };
                                    @endphp

                                    <span class="badge bg-{{ $tone }}-subtle text-{{ $tone }}">
                                        {{ $row['status'] }}
                                    </span>
                                </td>

                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        {{-- Detail --}}
                                        <button type="button"
                                            class="btn btn-soft-primary btn-sm rounded-pill px-3"
                                            data-bs-toggle="modal"
                                            data-bs-target="#ModalDetailPemesanan"
                                            wire:click.prevent="$emit('loadPemesananDetail', {{ $row['id'] }})"
                                            title="Detail">
                                            <i class="ri-eye-line me-1"></i> Detail
                                        </button>

                                        @if ($row['status_key'] === 'aktif')
                                            {{-- Ganti Jadwal --}}
                                            <button type="button"
                                                class="btn btn-soft-warning btn-sm rounded-pill px-3"
                                                data-bs-toggle="modal"
                                                data-bs-target="#ModalReschedule"
                                                wire:click.prevent="$emit('loadPemesananReschedule', {{ $row['id'] }})"
                                                title="Bantu ganti jadwal">
                                                <i class="ri-arrow-left-right-line me-1"></i> Ganti Jadwal
                                            </button>

                                            {{-- Batalkan --}}
                                            <button type="button"
                                                class="btn btn-soft-danger btn-sm rounded-pill px-3"
                                                data-bs-toggle="modal"
                                                data-bs-target="#ModalCancelPemesanan"
                                                wire:click.prevent="$emit('loadPemesananCancel', {{ $row['id'] }})"
                                                title="Batalkan">
                                                <i class="ri-close-circle-line me-1"></i> Batalkan
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-5">
                                    <i class="ri-inbox-line d-block fs-24 mb-2"></i>
                                    Tidak ada pemesanan sesuai filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
