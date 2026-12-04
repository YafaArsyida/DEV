<div>
    <div class="row g-3 g-lg-4 mb-1">
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-3">
                    <small class="text-muted text-uppercase fw-medium">Total Pemesanan</small>
                    <h4 class="fw-semibold mb-0">{{ $summary['total'] }}</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-3">
                    <small class="text-muted text-uppercase fw-medium">Aktif</small>
                    <h4 class="fw-semibold mb-0 text-primary">{{ $summary['aktif'] }}</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-3">
                    <small class="text-muted text-uppercase fw-medium">Dipindahkan</small>
                    <h4 class="fw-semibold mb-0 text-warning">{{ $summary['dipindahkan'] }}</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-3">
                    <small class="text-muted text-uppercase fw-medium">Dibatalkan</small>
                    <h4 class="fw-semibold mb-0 text-danger">{{ $summary['dibatalkan'] }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header border-bottom">
            <div class="d-flex align-items-center gap-3">
                <div class="avatar-sm flex-shrink-0">
                    <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                        <i class="ri-file-list-3-line"></i>
                    </div>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">Data Pemesanan</h5>
                    <small class="text-muted">Seluruh pemesanan jadwal pada kegiatan aktif.</small>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="row g-2 mb-3">
                <div class="col-12 col-lg-3">
                    <label class="form-label fs-12 text-muted text-uppercase fw-medium mb-1">Cari Siswa</label>
                    <div class="search-box">
                        <input type="text" class="form-control form-control-sm search" wire:model.debounce.300ms="search"
                            placeholder="Nama atau nomor induk...">
                        <i class="ri-search-line search-icon"></i>
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <label class="form-label fs-12 text-muted text-uppercase fw-medium mb-1">Jenjang</label>
                    <select class="form-select form-select-sm" wire:model="jenjang_id">
                        <option value="">Semua</option>
                        @foreach ($jenjangList as $item)
                            <option value="{{ $item['id'] }}">{{ $item['nama'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label class="form-label fs-12 text-muted text-uppercase fw-medium mb-1">Kelas</label>
                    <select class="form-select form-select-sm" wire:model="kelas_id">
                        <option value="">Semua</option>
                        @foreach ($kelasList as $item)
                            <option value="{{ $item['id'] }}">{{ $item['nama'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label class="form-label fs-12 text-muted text-uppercase fw-medium mb-1">Tanggal</label>
                    <select class="form-select form-select-sm" wire:model="tanggal">
                        <option value="">Semua</option>
                        @foreach ($dates as $date)
                            <option value="{{ $date }}">{{ \App\Services\Gtk\GtkDemoStore::formatTanggal($date, false) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label class="form-label fs-12 text-muted text-uppercase fw-medium mb-1">Status</label>
                    <select class="form-select form-select-sm" wire:model="status">
                        <option value="">Semua</option>
                        <option value="aktif">Aktif</option>
                        <option value="dipindahkan">Dipindahkan</option>
                        <option value="dibatalkan">Dibatalkan</option>
                    </select>
                </div>
                <div class="col-12 col-lg-1 d-flex align-items-end">
                    <button type="button" class="btn btn-light btn-sm w-100" wire:click="resetFilter" title="Reset filter">
                        <i class="ri-refresh-line"></i>
                    </button>
                </div>
            </div>

            <div wire:loading.delay wire:target="search,jenjang_id,kelas_id,tanggal,status" class="text-muted small mb-3">
                <span class="spinner-border spinner-border-sm me-1"></span> Memuat data pemesanan...
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-nowrap align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="text-uppercase">Nama Siswa</th>
                            <th class="text-uppercase">Nomor Induk</th>
                            <th class="text-uppercase">Jenjang</th>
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
                        @forelse ($rows as $row)
                            <tr wire:key="pm-{{ $row['id'] }}">
                                <td class="fw-semibold">{{ $row['siswa_nama'] }}</td>
                                <td>{{ $row['nomor_induk'] }}</td>
                                <td>{{ $row['jenjang_nama'] }}</td>
                                <td>{{ $row['kelas_nama'] }}</td>
                                <td>
                                    <div class="fs-13">{{ $row['hari'] }}, {{ \App\Services\Gtk\GtkDemoStore::formatTanggal($row['tanggal'], false) }}</div>
                                </td>
                                <td>{{ $row['sesi_nama'] }}</td>
                                <td>{{ $row['jam'] }}</td>
                                <td>
                                    <div class="fs-13">{{ \Carbon\Carbon::parse($row['waktu_pemesanan'])->format('d M Y') }}</div>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($row['waktu_pemesanan'])->format('H:i') }}</small>
                                </td>
                                <td class="text-center">
                                    @php
                                        $tone = $row['status_key'] === 'aktif' ? 'success' : ($row['status_key'] === 'dipindahkan' ? 'warning' : 'danger');
                                    @endphp
                                    <span class="badge bg-{{ $tone }}-subtle text-{{ $tone }}">{{ $row['status'] }}</span>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-1 flex-wrap">
                                        <button type="button" class="btn btn-light btn-sm rounded-pill px-2"
                                            wire:click="showDetail('{{ $row['id'] }}')" title="Detail">
                                            <i class="ri-eye-line"></i>
                                        </button>
                                        @if ($row['status'] === 'Aktif')
                                            <button type="button" class="btn btn-soft-warning btn-sm rounded-pill px-2"
                                                wire:click="openReschedule('{{ $row['id'] }}')" title="Bantu ganti jadwal">
                                                <i class="ri-arrow-left-right-line"></i>
                                            </button>
                                            <button type="button" class="btn btn-soft-danger btn-sm rounded-pill px-2"
                                                wire:click="openCancel('{{ $row['id'] }}')" title="Batalkan">
                                                <i class="ri-close-circle-line"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-5">
                                    <i class="ri-inbox-line fs-32 d-block mb-2"></i>
                                    Tidak ada pemesanan sesuai filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- DETAIL --}}
    <div wire:ignore.self class="modal fade" id="ModalDetailPemesanan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header border-bottom">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-info-subtle text-info rounded-circle fs-20">
                                <i class="ri-file-info-line"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Detail Pemesanan</h5>
                            <small class="text-muted">{{ $detail['id'] ?? '-' }}</small>
                        </div>
                    </div>
                    <button type="button" class="btn btn-light btn-icon rounded-circle ms-auto" data-bs-dismiss="modal">
                        <i class="ri-close-line fs-18"></i>
                    </button>
                </div>

                <div class="modal-body">
                    @if ($detail)
                        <div class="mb-3">
                            <h6 class="fw-bold mb-1">{{ $detail['siswa_nama'] }}</h6>
                            <small class="text-muted">{{ $detail['nomor_induk'] }} &bull; {{ $detail['jenjang_nama'] }} {{ $detail['kelas_nama'] }}</small>
                        </div>

                        <div class="row g-3">
                            <div class="col-6">
                                <div class="border rounded-3 p-3 h-100">
                                    <small class="text-muted d-block">Tanggal</small>
                                    <span class="fw-semibold">{{ $detail['hari'] }}, {{ \App\Services\Gtk\GtkDemoStore::formatTanggal($detail['tanggal'], false) }}</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="border rounded-3 p-3 h-100">
                                    <small class="text-muted d-block">Sesi</small>
                                    <span class="fw-semibold">{{ $detail['sesi_nama'] }} ({{ $detail['jam'] }})</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="border rounded-3 p-3 h-100">
                                    <small class="text-muted d-block">Waktu Pemesanan</small>
                                    <span class="fw-semibold">{{ \Carbon\Carbon::parse($detail['waktu_pemesanan'])->format('d M Y H:i') }}</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="border rounded-3 p-3 h-100">
                                    <small class="text-muted d-block">Status</small>
                                    <span class="fw-semibold">{{ $detail['status'] }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3">
                            <small class="text-muted d-block">Kegiatan</small>
                            <span class="fw-medium">{{ $detail['kegiatan_nama'] }}</span>
                        </div>
                    @else
                        <div class="text-center text-muted py-4">Data pemesanan tidak ditemukan.</div>
                    @endif
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    {{-- RESCHEDULE --}}
    <div wire:ignore.self class="modal fade" id="ModalReschedule" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header border-bottom">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-warning-subtle text-warning rounded-circle fs-20">
                                <i class="ri-arrow-left-right-line"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Bantu Perubahan Jadwal</h5>
                            <small class="text-muted">{{ $reschedule['siswa_nama'] ?? '-' }}</small>
                        </div>
                    </div>
                    <button type="button" class="btn btn-light btn-icon rounded-circle ms-auto" data-bs-dismiss="modal">
                        <i class="ri-close-line fs-18"></i>
                    </button>
                </div>

                <div class="modal-body">
                    @if ($reschedule)
                        <div class="alert alert-light border rounded-4 fs-13 mb-3">
                            <div class="fw-semibold mb-1">Jadwal saat ini</div>
                            {{ $reschedule['hari'] }}, {{ \App\Services\Gtk\GtkDemoStore::formatTanggal($reschedule['tanggal'], false) }}
                            &bull; {{ $reschedule['sesi_nama'] }} ({{ $reschedule['jam'] }})
                            &bull; {{ $reschedule['kelas_nama'] }}
                        </div>

                        <label class="form-label">Slot tujuan (kelas {{ $reschedule['kelas_nama'] }})</label>
                        @if (count($rescheduleOptions) > 0)
                            <select class="form-select @error('newSlotId') is-invalid @enderror" wire:model="newSlotId">
                                <option value="">-- Pilih slot tersedia --</option>
                                @foreach ($rescheduleOptions as $option)
                                    <option value="{{ $option['id'] }}">
                                        {{ $option['hari'] }}, {{ \App\Services\Gtk\GtkDemoStore::formatTanggal($option['tanggal'], false) }}
                                        &bull; {{ $option['sesi_nama'] }} ({{ $option['jam'] }})
                                    </option>
                                @endforeach
                            </select>
                            @error('newSlotId') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <small class="text-muted d-block mt-2">Perubahan bersifat atomik. Jika slot tujuan tidak tersedia, jadwal lama tetap berlaku.</small>
                        @else
                            <div class="alert alert-warning border-0 rounded-4 mb-0 fs-13">
                                Tidak ada slot tersedia lain pada kelas ini.
                            </div>
                        @endif
                    @else
                        <div class="text-center text-muted py-4">Data tidak ditemukan.</div>
                    @endif
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary rounded-pill px-4"
                        wire:click="confirmReschedule" wire:loading.attr="disabled" wire:target="confirmReschedule"
                        {{ count($rescheduleOptions) === 0 ? 'disabled' : '' }}>
                        <span wire:loading.remove wire:target="confirmReschedule"><i class="ri-save-3-line me-1"></i> Proses Perpindahan</span>
                        <span wire:loading wire:target="confirmReschedule"><span class="spinner-border spinner-border-sm me-1"></span> Memproses...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- CANCEL --}}
    <div wire:ignore.self class="modal fade" id="ModalCancelPemesanan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header border-bottom">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-danger-subtle text-danger rounded-circle fs-20">
                                <i class="ri-error-warning-line"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Batalkan Pemesanan</h5>
                            <small class="text-muted">Tindakan ini akan mengosongkan slot.</small>
                        </div>
                    </div>
                    <button type="button" class="btn btn-light btn-icon rounded-circle ms-auto" data-bs-dismiss="modal">
                        <i class="ri-close-line fs-18"></i>
                    </button>
                </div>

                <div class="modal-body">
                    @if ($cancelRow)
                        <p class="mb-2">Batalkan pemesanan berikut?</p>
                        <div class="border rounded-4 p-3">
                            <div class="fw-semibold">{{ $cancelRow['siswa_nama'] }}</div>
                            <small class="text-muted d-block">{{ $cancelRow['nomor_induk'] }} &bull; {{ $cancelRow['kelas_nama'] }}</small>
                            <div class="fs-13 mt-2">
                                {{ $cancelRow['hari'] }}, {{ \App\Services\Gtk\GtkDemoStore::formatTanggal($cancelRow['tanggal'], false) }}
                                &bull; {{ $cancelRow['sesi_nama'] }} ({{ $cancelRow['jam'] }})
                            </div>
                        </div>
                    @else
                        <div class="text-center text-muted py-4">Data tidak ditemukan.</div>
                    @endif
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Kembali</button>
                    <button type="button" class="btn btn-danger rounded-pill px-4"
                        wire:click="confirmCancel" wire:loading.attr="disabled" wire:target="confirmCancel">
                        <span wire:loading.remove wire:target="confirmCancel"><i class="ri-delete-bin-5-line me-1"></i> Ya, Batalkan</span>
                        <span wire:loading wire:target="confirmCancel"><span class="spinner-border spinner-border-sm me-1"></span> Membatalkan...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
