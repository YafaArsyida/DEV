<div>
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
                        <h5 class="fw-bold mb-1">Pola Sesi Presentasi</h5>
                        <small class="text-muted">Sesi yang sama dapat dipakai oleh beberapa kelas.</small>
                    </div>
                </div>

                <button type="button" class="btn btn-primary rounded-pill px-4"
                    data-bs-toggle="modal" data-bs-target="#ModalSesi" wire:click="openCreate">
                    <i class="ri-add-line me-1"></i> Tambah Sesi
                </button>
            </div>
        </div>

        <div class="card-body">
            <div wire:loading.delay wire:target="openEdit,save,toggleActive" class="text-muted small mb-3">
                <span class="spinner-border spinner-border-sm me-1"></span> Memproses data sesi...
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-nowrap align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="text-uppercase text-center">Urutan</th>
                            <th class="text-uppercase">Nama Sesi</th>
                            <th class="text-uppercase text-center">Jam</th>
                            <th class="text-uppercase text-center">Dipakai Slot</th>
                            <th class="text-uppercase text-center">Status</th>
                            <th class="text-uppercase text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $row)
                            <tr wire:key="sesi-{{ $row['id'] }}">
                                <td class="text-center fw-semibold">{{ $row['urutan'] }}</td>
                                <td class="fw-semibold">{{ $row['nama'] }}</td>
                                <td class="text-center">{{ $row['jam_label'] }}</td>
                                <td class="text-center">
                                    <span class="badge bg-light text-body border">{{ $row['jumlah_slot'] }} slot</span>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm rounded-pill px-3 {{ $row['aktif'] ? 'btn-success' : 'btn-soft-secondary' }}"
                                        wire:click="toggleActive({{ $row['id'] }})" title="Ubah status">
                                        <i class="ri-checkbox-circle-line me-1"></i>{{ $row['aktif'] ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-primary btn-sm rounded-pill px-3"
                                        wire:click="openEdit({{ $row['id'] }})">
                                        <i class="ri-mark-pen-line me-1"></i> Edit
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">Belum ada sesi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="ModalSesi" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header border-bottom">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                <i class="ri-time-line"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">{{ $editingId ? 'Edit Sesi' : 'Tambah Sesi' }}</h5>
                            <small class="text-muted">Atur nama, jam, urutan, dan status sesi.</small>
                        </div>
                    </div>
                    <button type="button" class="btn btn-light btn-icon rounded-circle ms-auto" data-bs-dismiss="modal">
                        <i class="ri-close-line fs-18"></i>
                    </button>
                </div>

                <form wire:submit.prevent="save">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Sesi <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('form.nama') is-invalid @enderror"
                                wire:model="form.nama" placeholder="Contoh: Sesi 1">
                            @error('form.nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-6">
                                <label class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                                <input type="time" class="form-control @error('form.jam_mulai') is-invalid @enderror"
                                    wire:model="form.jam_mulai">
                                @error('form.jam_mulai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-6">
                                <label class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                                <input type="time" class="form-control @error('form.jam_selesai') is-invalid @enderror"
                                    wire:model="form.jam_selesai">
                                @error('form.jam_selesai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row g-3 mt-1">
                            <div class="col-6">
                                <label class="form-label">Urutan <span class="text-danger">*</span></label>
                                <input type="number" min="1" class="form-control @error('form.urutan') is-invalid @enderror"
                                    wire:model="form.urutan">
                                @error('form.urutan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-6 d-flex align-items-end">
                                <div class="form-check form-switch form-switch-md mb-2">
                                    <input class="form-check-input" type="checkbox" id="sesiAktif" wire:model="form.aktif">
                                    <label class="form-check-label" for="sesiAktif">Sesi aktif</label>
                                </div>
                            </div>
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
