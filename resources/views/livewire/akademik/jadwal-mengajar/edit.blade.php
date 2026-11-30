<div>
    <div wire:ignore.self class="modal fade" id="ModalEditJadwal" tabindex="-1"
        aria-labelledby="ModalEditJadwalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden d-flex flex-column">
                <div class="modal-header border-bottom">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                <i class="ri-edit-line"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1" id="ModalEditJadwalLabel">Ubah Jadwal Mengajar</h5>
                            <small class="text-muted">Perbarui mata pelajaran, guru, hari, atau jam pada jadwal ini.</small>
                        </div>
                    </div>
                    <button type="button" class="btn btn-light btn-icon rounded-circle ms-auto"
                        data-bs-dismiss="modal" aria-label="Tutup">
                        <i class="ri-close-line fs-18"></i>
                    </button>
                </div>

                <form class="d-flex flex-column overflow-hidden" wire:submit.prevent="updateJadwal">
                    <div class="modal-body">
                        @error('context')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                        @error('jadwal')
                            <div class="alert alert-danger">
                                <div class="d-flex align-items-start gap-2">
                                    <i class="ri-error-warning-line fs-18 mt-1"></i>
                                    <div>{{ $message }}</div>
                                </div>
                            </div>
                        @enderror

                        @if ($contextIsValid)
                            <div class="alert alert-primary bg-primary-subtle border-0 rounded-3 mb-4">
                                <div class="d-flex align-items-start gap-3">
                                    <i class="ri-information-line fs-18 mt-1"></i>
                                    <div>
                                        <div class="fw-semibold">Konteks akademik</div>
                                        <div class="small">
                                            @if ($kelas)
                                                <span class="fw-semibold">{{ $kelas->nama_kelas }}</span>
                                                <span class="text-muted mx-1">/</span>
                                            @endif
                                            {{ $tahunAjar?->nama_tahun_ajar ?? '-' }}
                                        </div>
                                        <div class="small text-muted mt-1">
                                            Kelas mengikuti konteks terpilih. Masa berlaku jadwal tetap dipertahankan.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="edit_jadwal_mapel" class="form-label">Mata Pelajaran <span class="text-danger">*</span></label>
                                    <select id="edit_jadwal_mapel"
                                        class="form-select @error('ms_mata_pelajaran_id') is-invalid @enderror"
                                        wire:model.defer="ms_mata_pelajaran_id">
                                        <option value="">Pilih mata pelajaran</option>
                                        @foreach ($subjects as $subject)
                                            <option value="{{ $subject->ms_mata_pelajaran_id }}">
                                                {{ $subject->nama_mapel }}{{ $subject->kode_mapel ? ' (' . $subject->kode_mapel . ')' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('ms_mata_pelajaran_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="edit_jadwal_guru" class="form-label">Guru Pengampu <span class="text-danger">*</span></label>
                                    <select id="edit_jadwal_guru"
                                        class="form-select @error('ms_pegawai_id') is-invalid @enderror"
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
                            </div>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="edit_jadwal_hari" class="form-label">Hari <span class="text-danger">*</span></label>
                                    <select id="edit_jadwal_hari"
                                        class="form-select @error('hari') is-invalid @enderror"
                                        wire:model.defer="hari">
                                        @foreach ($hariOptions as $value => $label)
                                            <option value="{{ $value }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('hari') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="edit_jadwal_mulai" class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                                    <input type="time" id="edit_jadwal_mulai"
                                        class="form-control @error('jam_mulai') is-invalid @enderror"
                                        wire:model.defer="jam_mulai">
                                    @error('jam_mulai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="edit_jadwal_selesai" class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                                    <input type="time" id="edit_jadwal_selesai"
                                        class="form-control @error('jam_selesai') is-invalid @enderror"
                                        wire:model.defer="jam_selesai">
                                    @error('jam_selesai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        @else
                            <div class="alert alert-warning mb-0">
                                Parameter akademik tidak valid. Tutup dan pilih ulang jenjang serta tahun ajar.
                            </div>
                        @endif
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                            <i class="ri-close-line me-1"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4"
                            wire:loading.attr="disabled" wire:target="updateJadwal" {{ ! $contextIsValid ? 'disabled' : '' }}>
                            <span wire:loading.remove wire:target="updateJadwal"><i class="ri-save-3-line me-1"></i> Simpan Perubahan</span>
                            <span wire:loading wire:target="updateJadwal"><span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
