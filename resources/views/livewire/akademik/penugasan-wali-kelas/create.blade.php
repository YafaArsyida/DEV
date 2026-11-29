<div>
    <div wire:ignore.self class="modal fade" id="ModalAddPenugasanWaliKelas" tabindex="-1"
        aria-labelledby="ModalAddPenugasanWaliKelasLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden d-flex flex-column">
                <div class="modal-header border-bottom">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                <i class="mdi mdi-account-plus-outline"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1" id="ModalAddPenugasanWaliKelasLabel">Penugasan Wali Kelas Baru</h5>
                            <small class="text-muted">Pilih guru dan kelas untuk penugasan wali kelas.</small>
                        </div>
                    </div>
                    <button type="button" class="btn btn-light btn-icon rounded-circle ms-auto"
                        data-bs-dismiss="modal" aria-label="Tutup">
                        <i class="ri-close-line fs-18"></i>
                    </button>
                </div>

                <form class="d-flex flex-column overflow-hidden" wire:submit.prevent="save">
                    <div class="modal-body">
                        @error('context')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                        @if ($hasParameters)
                            <div class="alert alert-primary bg-primary-subtle border-0 rounded-3 mb-4">
                                <div class="d-flex align-items-start gap-2">
                                    <i class="ri-government-line fs-18 mt-1"></i>
                                    <div>
                                        <div class="fw-semibold">Penugasan sesuai parameter terpilih</div>
                                        <div class="small">Pilihan guru dan kelas mengikuti jenjang serta tahun ajaran yang dipilih. Setiap kelas hanya memiliki satu wali kelas per tahun ajaran.</div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="create_wali_kelas_guru" class="form-label">Guru Wali Kelas <span class="text-danger">*</span></label>
                                <select id="create_wali_kelas_guru" class="form-select @error('ms_pegawai_id') is-invalid @enderror"
                                    wire:model.defer="ms_pegawai_id">
                                    <option value="">Pilih guru</option>
                                    @foreach ($teachers as $teacher)
                                        <option value="{{ $teacher->ms_pegawai_id }}">
                                            {{ $teacher->nama_pegawai }}{{ $teacher->nip ? ' - ' . $teacher->nip : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('ms_pegawai_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label for="create_wali_kelas_kelas" class="form-label">Kelas <span class="text-danger">*</span></label>
                                <select id="create_wali_kelas_kelas" class="form-select @error('ms_kelas_id') is-invalid @enderror"
                                    wire:model.defer="ms_kelas_id">
                                    <option value="">Pilih kelas</option>
                                    @foreach ($select_kelas as $class)
                                        <option value="{{ $class->ms_kelas_id }}">{{ $class->nama_kelas }}</option>
                                    @endforeach
                                </select>
                                @error('ms_kelas_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label for="create_wali_kelas_status" class="form-label">Status</label>
                                <select id="create_wali_kelas_status" class="form-select @error('status') is-invalid @enderror"
                                    wire:model.defer="status">
                                    <option value="AKTIF">Aktif</option>
                                    <option value="NONAKTIF">Nonaktif</option>
                                </select>
                                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div>
                                <label for="create_wali_kelas_deskripsi" class="form-label">Keterangan <span class="text-muted fw-normal">(Opsional)</span></label>
                                <textarea id="create_wali_kelas_deskripsi" rows="3"
                                    class="form-control @error('deskripsi') is-invalid @enderror"
                                    wire:model.defer="deskripsi" placeholder="Keterangan tambahan"></textarea>
                                @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        @else
                            <div class="alert alert-warning mb-0">Pilih jenjang dan tahun ajar yang valid sebelum menambahkan penugasan.</div>
                        @endif
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                            <i class="ri-close-line me-1"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4"
                            wire:loading.attr="disabled" wire:target="save" {{ !$hasParameters ? 'disabled' : '' }}>
                            <span wire:loading.remove wire:target="save"><i class="ri-save-3-line me-1"></i> Simpan Penugasan</span>
                            <span wire:loading wire:target="save"><span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
