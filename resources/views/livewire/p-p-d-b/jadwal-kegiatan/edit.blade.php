<div
    wire:ignore.self
    class="modal fade"
    id="ModalEditJadwalKegiatan"
    tabindex="-1"
    aria-labelledby="ModalEditJadwalKegiatanLabel"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden d-flex flex-column">
            {{-- HEADER --}}
            <div class="modal-header border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                            <i class="mdi mdi-calendar-edit"></i>
                        </div>
                    </div>

                    <div>
                        <h5 class="fw-bold mb-1" id="ModalEditJadwalKegiatanLabel">
                            Edit Jadwal Kegiatan
                        </h5>
                        <small class="text-muted">
                            Perbarui periode, jadwal, dan detail kegiatan SPMB.
                        </small>
                    </div>
                </div>

                <button
                    type="button"
                    class="btn btn-light btn-icon rounded-circle"
                    data-bs-dismiss="modal"
                    aria-label="Tutup"
                >
                    <i class="ri-close-line fs-18"></i>
                </button>
            </div>

            <form
                class="d-flex flex-column overflow-hidden"
                wire:submit.prevent="updateJadwalKegiatan"
            >
                {{-- BODY --}}
                <div class="modal-body">
                    <div class="d-flex justify-content-end mb-3">
                        <small class="text-muted">
                            <span class="text-danger">*</span>
                            Wajib diisi
                        </small>
                    </div>

                    {{-- PERIODE --}}
                    <section class="mb-4">
                        <div class="mb-3">
                            <h6 class="fw-semibold mb-1">Periode SPMB</h6>
                            <small class="text-muted">
                                Setiap kegiatan terhubung dengan satu periode SPMB.
                            </small>
                        </div>

                        <label for="edit_periode_jadwal" class="form-label">
                            Periode
                            <span class="text-danger">*</span>
                        </label>

                        <select
                            id="edit_periode_jadwal"
                            wire:model.defer="ppdb_periode_id"
                            class="form-select @error('ppdb_periode_id') is-invalid @enderror"
                        >
                            <option value="">Pilih Periode SPMB</option>

                            @foreach ($select_periode as $item)
                                <option value="{{ $item->ppdb_periode_id }}">
                                    {{ $item->nama_periode }}
                                    @if ($item->ms_jenjang)
                                        — {{ $item->ms_jenjang->nama_jenjang }}
                                    @endif
                                </option>
                            @endforeach
                        </select>

                        @error('ppdb_periode_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </section>

                    {{-- IDENTITAS KEGIATAN --}}
                    <section class="mb-4">
                        <div class="mb-3">
                            <h6 class="fw-semibold mb-1">Identitas Kegiatan</h6>
                            <small class="text-muted">
                                Perbarui nama kegiatan SPMB.
                            </small>
                        </div>

                        <div class="mb-3">
                            <label for="edit_nama_kegiatan" class="form-label">
                                Nama Kegiatan
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                id="edit_nama_kegiatan"
                                wire:model.defer="nama_kegiatan"
                                class="form-control @error('nama_kegiatan') is-invalid @enderror"
                                placeholder="Contoh: Pendaftaran Gelombang 1"
                            >

                            @error('nama_kegiatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </section>

                    {{-- JADWAL --}}
                    <section class="mb-4">
                        <div class="mb-3">
                            <h6 class="fw-semibold mb-1">Jadwal Kegiatan</h6>
                            <small class="text-muted">
                                Tanggal selesai boleh dikosongkan untuk kegiatan satu hari.
                            </small>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="edit_tanggal_mulai_kegiatan" class="form-label">
                                    Tanggal Mulai
                                    <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="date"
                                    id="edit_tanggal_mulai_kegiatan"
                                    wire:model.defer="tanggal_mulai"
                                    class="form-control @error('tanggal_mulai') is-invalid @enderror"
                                >

                                @error('tanggal_mulai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="edit_tanggal_selesai_kegiatan" class="form-label">
                                    Tanggal Selesai
                                </label>

                                <input
                                    type="date"
                                    id="edit_tanggal_selesai_kegiatan"
                                    wire:model.defer="tanggal_selesai"
                                    class="form-control @error('tanggal_selesai') is-invalid @enderror"
                                >

                                @error('tanggal_selesai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </section>

                    {{-- DETAIL --}}
                    <section class="mb-4">
                        <div class="mb-3">
                            <h6 class="fw-semibold mb-1">Detail Kegiatan</h6>
                            <small class="text-muted">
                                Perbarui deskripsi dan urutan tampil kegiatan.
                            </small>
                        </div>

                        <div class="mb-3">
                            <label for="edit_deskripsi_kegiatan" class="form-label">
                                Deskripsi
                            </label>

                            <textarea
                                id="edit_deskripsi_kegiatan"
                                wire:model.defer="deskripsi"
                                rows="3"
                                class="form-control @error('deskripsi') is-invalid @enderror"
                                placeholder="Deskripsi singkat kegiatan (opsional)"
                            ></textarea>

                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div>
                            <label for="edit_urutan_kegiatan" class="form-label">
                                Urutan
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="number"
                                id="edit_urutan_kegiatan"
                                wire:model.defer="urutan"
                                min="0"
                                step="1"
                                class="form-control @error('urutan') is-invalid @enderror"
                                placeholder="Contoh: 1"
                            >

                            <small class="text-muted">
                                Urutan kecil ditampilkan lebih dahulu.
                            </small>

                            @error('urutan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </section>

                    {{-- STATUS --}}
                    <section>
                        <div class="mb-3">
                            <h6 class="fw-semibold mb-1">Status Kegiatan</h6>
                            <small class="text-muted">
                                Hanya kegiatan aktif yang tampil pada timeline publik.
                            </small>
                        </div>

                        <label for="edit_status_kegiatan" class="form-label">
                            Status
                            <span class="text-danger">*</span>
                        </label>

                        <select
                            id="edit_status_kegiatan"
                            wire:model.defer="status"
                            class="form-select @error('status') is-invalid @enderror"
                        >
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>

                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </section>
                </div>

                {{-- FOOTER --}}
                <div class="modal-footer border-0 px-4 pb-4 pt-0">
                    <button
                        type="button"
                        class="btn btn-light rounded-pill px-4"
                        data-bs-dismiss="modal"
                    >
                        <i class="ri-close-line me-1"></i>
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="btn btn-primary rounded-pill px-4"
                        wire:loading.attr="disabled"
                        wire:target="updateJadwalKegiatan"
                    >
                        <span wire:loading.remove wire:target="updateJadwalKegiatan">
                            <i class="ri-save-3-line me-1"></i>
                            Simpan Perubahan
                        </span>
                        <span wire:loading wire:target="updateJadwalKegiatan">
                            <span class="spinner-border spinner-border-sm me-1"></span>
                            Menyimpan...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
