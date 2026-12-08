<div wire:ignore.self class="modal fade" id="ModalUpdateKegiatan" tabindex="-1"
    aria-labelledby="ModalUpdateKegiatanLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden d-flex flex-column">
            <div class="modal-header border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                            <i class="ri-calendar-event-line"></i>
                        </div>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1" id="ModalUpdateKegiatanLabel">Perbarui Data Kegiatan</h5>
                        <small class="text-muted">Periksa dan sesuaikan informasi kegiatan yang akan diperbarui.</small>
                    </div>
                </div>
                <button type="button" class="btn btn-light btn-icon rounded-circle ms-auto"
                    data-bs-dismiss="modal" aria-label="Tutup">
                    <i class="ri-close-line fs-18"></i>
                </button>
            </div>

            <form id="formUpdateKegiatan" class="d-flex flex-column overflow-hidden"
                wire:submit.prevent="updateKegiatan">
                <div class="modal-body">
                    <div class="d-flex justify-content-end mb-3">
                        <small class="text-muted"><span class="text-danger">*</span> Wajib diisi</small>
                    </div>

                    <section class="mb-4">
                        <div class="mb-3">
                            <label for="update_nama_kegiatan" class="form-label">
                                Nama Kegiatan <span class="text-danger">*</span>
                            </label>
                            <input id="update_nama_kegiatan" type="text" wire:model.defer="form.nama_kegiatan"
                                class="form-control @error('form.nama_kegiatan') is-invalid @enderror"
                                placeholder="Contoh: Gelar Tutur Karya Semester Ganjil" autocomplete="off">
                            @error('form.nama_kegiatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div>
                            <label for="update_deskripsi" class="form-label">
                                Deskripsi <span class="text-muted fw-normal">(Opsional)</span>
                            </label>
                            <textarea id="update_deskripsi" wire:model.defer="form.deskripsi"
                                class="form-control @error('form.deskripsi') is-invalid @enderror"
                                rows="3" placeholder="Deskripsi kegiatan"></textarea>
                            @error('form.deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </section>

                    <section class="mb-4">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="update_dibuka_pada" class="form-label">
                                    Dibuka Pada <span class="text-muted fw-normal">(Opsional)</span>
                                </label>
                                <input id="update_dibuka_pada" type="datetime-local"
                                    wire:model.defer="form.dibuka_pada"
                                    class="form-control @error('form.dibuka_pada') is-invalid @enderror">
                                @error('form.dibuka_pada')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label for="update_ditutup_pada" class="form-label">
                                    Ditutup Pada <span class="text-muted fw-normal">(Opsional)</span>
                                </label>
                                <input id="update_ditutup_pada" type="datetime-local"
                                    wire:model.defer="form.ditutup_pada"
                                    class="form-control @error('form.ditutup_pada') is-invalid @enderror">
                                @error('form.ditutup_pada')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </section>

                    <section>
                        <label for="update_status" class="form-label">
                            Status <span class="text-danger">*</span>
                        </label>
                        <select id="update_status" wire:model.defer="form.status"
                            class="form-select @error('form.status') is-invalid @enderror">
                            <option value="DRAFT">DRAFT</option>
                            <option value="AKTIF">AKTIF</option>
                            <option value="SELESAI">SELESAI</option>
                            <option value="NONAKTIF">NONAKTIF</option>
                        </select>
                        @error('form.status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </section>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="ri-close-line me-1"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4"
                        wire:loading.attr="disabled" wire:target="updateKegiatan">
                        <span wire:loading.remove wire:target="updateKegiatan">
                            <i class="ri-save-3-line me-1"></i> Simpan Perubahan
                        </span>
                        <span wire:loading wire:target="updateKegiatan">
                            <span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
