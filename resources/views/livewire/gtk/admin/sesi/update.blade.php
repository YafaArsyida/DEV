<div wire:ignore.self class="modal fade" id="ModalUpdateSesi" tabindex="-1"
    aria-labelledby="ModalUpdateSesiLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden d-flex flex-column">
            <div class="modal-header border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                            <i class="ri-time-line"></i>
                        </div>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1" id="ModalUpdateSesiLabel">Perbarui Sesi</h5>
                        <small class="text-muted">Sesuaikan tanggal, jam, atau status sesi.</small>
                    </div>
                </div>
                <button type="button" class="btn btn-light btn-icon rounded-circle ms-auto"
                    data-bs-dismiss="modal" aria-label="Tutup">
                    <i class="ri-close-line fs-18"></i>
                </button>
            </div>

            <form id="formUpdateSesi" class="d-flex flex-column overflow-hidden"
                wire:submit.prevent="updateSesi">
                <div class="modal-body">
                    <div class="d-flex justify-content-end mb-3">
                        <small class="text-muted"><span class="text-danger">*</span> Wajib diisi</small>
                    </div>

                    @if ($jenjangNama || $kegiatanNama)
                        <div class="alert alert-light border rounded-4 d-flex align-items-start gap-2 mb-3 fs-13">
                            <i class="ri-calendar-event-line text-primary fs-18 lh-1 mt-1"></i>
                            <div>
                                <div class="fw-semibold">
                                    {{ $jenjangNama ?? '-' }}
                                    @if ($kegiatanNama)
                                        &middot; {{ $kegiatanNama }}
                                    @endif
                                </div>
                                @if ($tanggalMulai && $tanggalSelesai)
                                    <div class="text-muted mt-1">
                                        {{ \Carbon\Carbon::parse($tanggalMulai)->locale('id')->translatedFormat('d F Y') }}
                                        s.d.
                                        {{ \Carbon\Carbon::parse($tanggalSelesai)->locale('id')->translatedFormat('d F Y') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($hasJadwal)
                        <div class="alert alert-warning border-0 rounded-4 fs-13">
                            <i class="ri-lock-2-line me-1"></i>
                            Sesi sudah memiliki {{ $jadwalCount }} jadwal. Tanggal dan jam dikunci, hanya status yang dapat diubah.
                        </div>
                    @endif

                    <section class="mb-4">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="update_sesi_tanggal" class="form-label">
                                    Tanggal <span class="text-danger">*</span>
                                </label>
                                <input id="update_sesi_tanggal" type="date"
                                    wire:model="form.tanggal"
                                    class="form-control @error('form.tanggal') is-invalid @enderror"
                                    @if ($tanggalMulai) min="{{ $tanggalMulai }}" @endif
                                    @if ($tanggalSelesai) max="{{ $tanggalSelesai }}" @endif
                                    @if ($hasJadwal) disabled @endif>
                                @error('form.tanggal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="update_sesi_jam_mulai" class="form-label">
                                    Jam Mulai <span class="text-danger">*</span>
                                </label>
                                <input id="update_sesi_jam_mulai" type="time"
                                    wire:model="form.jam_mulai"
                                    class="form-control @error('form.jam_mulai') is-invalid @enderror"
                                    @if ($hasJadwal) disabled @endif>
                                @error('form.jam_mulai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="update_sesi_jam_selesai" class="form-label">
                                    Jam Selesai <span class="text-danger">*</span>
                                </label>
                                <input id="update_sesi_jam_selesai" type="time"
                                    wire:model="form.jam_selesai"
                                    class="form-control @error('form.jam_selesai') is-invalid @enderror"
                                    @if ($hasJadwal) disabled @endif>
                                @error('form.jam_selesai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="update_sesi_status" class="form-label">
                                    Status <span class="text-danger">*</span>
                                </label>
                                <select id="update_sesi_status" wire:model="form.status"
                                    class="form-select @error('form.status') is-invalid @enderror">
                                    <option value="AKTIF">AKTIF</option>
                                    <option value="NONAKTIF">NONAKTIF</option>
                                </select>
                                @error('form.status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </section>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="ri-close-line me-1"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4"
                        wire:loading.attr="disabled" wire:target="updateSesi">
                        <span wire:loading.remove wire:target="updateSesi">
                            <i class="ri-save-3-line me-1"></i> Simpan Perubahan
                        </span>
                        <span wire:loading wire:target="updateSesi">
                            <span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
