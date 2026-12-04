<div>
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
                        <h5 class="fw-bold mb-1">Periode Kegiatan per Jenjang</h5>
                        <small class="text-muted">Tanggal antar jenjang boleh saling tumpang tindih.</small>
                    </div>
                </div>

                <button type="button" class="btn btn-primary rounded-pill px-4"
                    data-bs-toggle="modal" data-bs-target="#ModalPeriode" wire:click="openCreate">
                    <i class="ri-add-line me-1"></i> Tambah Periode
                </button>
            </div>
        </div>

        <div class="card-body">
            <div wire:loading.delay wire:target="openEdit,save" class="text-muted small mb-3">
                <span class="spinner-border spinner-border-sm me-1"></span> Memuat data periode...
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-nowrap align-middle">
                    <thead class="table-light">
                        <tr>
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
                        @forelse ($rows as $row)
                            <tr wire:key="periode-{{ $row['id'] }}">
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-{{ $row['jenjang_warna'] }}-subtle text-{{ $row['jenjang_warna'] }}">{{ $row['jenjang_nama'] }}</span>
                                        <small class="text-muted">{{ $row['jenjang_sekolah'] }}</small>
                                    </div>
                                </td>
                                <td><small>{{ $row['kegiatan_nama'] }}</small></td>
                                <td>{{ $row['mulai_label'] }}</td>
                                <td>{{ $row['selesai_label'] }}</td>
                                <td class="text-center">{{ $row['jumlah_hari'] }} hari</td>
                                <td class="text-center">{{ $row['jumlah_kelas'] }} kelas</td>
                                <td class="text-center">
                                    <span class="badge bg-{{ $row['status'] === 'Aktif' ? 'success' : 'secondary' }}-subtle text-{{ $row['status'] === 'Aktif' ? 'success' : 'secondary' }}">
                                        {{ $row['status'] }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-primary btn-sm rounded-pill px-3"
                                        wire:click="openEdit('{{ $row['id'] }}')">
                                        <i class="ri-mark-pen-line me-1"></i> Edit
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-5">
                                    <i class="ri-calendar-2-line fs-32 d-block mb-2"></i>
                                    Belum ada periode jenjang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="ModalPeriode" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header border-bottom">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                <i class="ri-calendar-2-line"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">{{ $editingId ? 'Edit Periode Jenjang' : 'Tambah Periode Jenjang' }}</h5>
                            <small class="text-muted">Atur rentang tanggal kegiatan per jenjang.</small>
                        </div>
                    </div>
                    <button type="button" class="btn btn-light btn-icon rounded-circle ms-auto" data-bs-dismiss="modal">
                        <i class="ri-close-line fs-18"></i>
                    </button>
                </div>

                <form wire:submit.prevent="save">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Kegiatan <span class="text-danger">*</span></label>
                            <select class="form-select @error('form.kegiatan_id') is-invalid @enderror" wire:model="form.kegiatan_id">
                                @foreach ($kegiatanList as $kegiatan)
                                    <option value="{{ $kegiatan['id'] }}">{{ $kegiatan['nama'] }}</option>
                                @endforeach
                            </select>
                            @error('form.kegiatan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jenjang <span class="text-danger">*</span></label>
                            <select class="form-select @error('form.jenjang_id') is-invalid @enderror" wire:model="form.jenjang_id">
                                @foreach ($jenjangList as $jenjang)
                                    <option value="{{ $jenjang['id'] }}">{{ $jenjang['nama'] }} - {{ $jenjang['sekolah'] }}</option>
                                @endforeach
                            </select>
                            @error('form.jenjang_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('form.tanggal_mulai') is-invalid @enderror"
                                    wire:model="form.tanggal_mulai">
                                @error('form.tanggal_mulai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('form.tanggal_selesai') is-invalid @enderror"
                                    wire:model="form.tanggal_selesai">
                                @error('form.tanggal_selesai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mt-3">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" wire:model="form.status">
                                <option value="Aktif">Aktif</option>
                                <option value="Nonaktif">Nonaktif</option>
                            </select>
                        </div>

                        <div class="alert alert-info border-0 rounded-4 mt-3 mb-0 fs-13">
                            <i class="ri-information-line me-1"></i>
                            Periode jenjang yang berbeda diperbolehkan tumpang tindih selama tidak mengganggu jadwal kelas.
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4" wire:loading.attr="disabled" wire:target="save">
                            <span wire:loading.remove wire:target="save"><i class="ri-save-3-line me-1"></i> Simpan</span>
                            <span wire:loading wire:target="save"><span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
