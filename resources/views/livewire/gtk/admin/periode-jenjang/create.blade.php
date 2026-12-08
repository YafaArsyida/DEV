<div wire:ignore.self class="modal fade" id="ModalCreatePeriodeJenjang" tabindex="-1"
    aria-labelledby="ModalCreatePeriodeJenjangLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden d-flex flex-column">
            <div class="modal-header border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                            <i class="ri-calendar-2-line"></i>
                        </div>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1" id="ModalCreatePeriodeJenjangLabel">Periode Jenjang Baru</h5>
                        <small class="text-muted">Tambahkan rentang tanggal untuk jenjang pada kegiatan terpilih.</small>
                    </div>
                </div>
                <button type="button" class="btn btn-light btn-icon rounded-circle ms-auto"
                    data-bs-dismiss="modal" aria-label="Tutup">
                    <i class="ri-close-line fs-18"></i>
                </button>
            </div>

            <form id="formCreatePeriodeJenjang" class="d-flex flex-column overflow-hidden"
                wire:submit.prevent="save">
                <div class="modal-body">
                    <div class="d-flex justify-content-end mb-3">
                        <small class="text-muted"><span class="text-danger">*</span> Wajib diisi</small>
                    </div>

                    <section class="mb-4">
                        <div class="mb-3">
                            <label for="create_periode_kegiatan" class="form-label">
                                Kegiatan <span class="text-danger">*</span>
                            </label>
                            <select id="create_periode_kegiatan" wire:model="form.gtk_kegiatan_id"
                                class="form-select @error('form.gtk_kegiatan_id') is-invalid @enderror">
                                <option value="">Pilih Kegiatan</option>
                                @foreach ($kegiatanList as $item)
                                    <option value="{{ $item->gtk_kegiatan_id }}">{{ $item->nama_kegiatan }}</option>
                                @endforeach
                            </select>
                            @error('form.gtk_kegiatan_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @if ($kegiatan)
                            <div class="alert alert-light border rounded-4 d-flex align-items-start gap-2 mb-3 fs-13">
                                <i class="ri-calendar-event-line text-primary fs-18 lh-1 mt-1"></i>
                                <div>
                                    <span class="fw-semibold">{{ $kegiatan->nama_kegiatan }}</span>
                                    @if ($kegiatan->dibuka_pada || $kegiatan->ditutup_pada)
                                        <div class="text-muted mt-1">
                                            Periode kegiatan:
                                            {{ $kegiatan->dibuka_pada?->locale('id')->translatedFormat('d F Y') ?? '-' }}
                                            s.d.
                                            {{ $kegiatan->ditutup_pada?->locale('id')->translatedFormat('d F Y') ?? '-' }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <div>
                            <label for="create_periode_jenjang" class="form-label">
                                Jenjang <span class="text-danger">*</span>
                            </label>
                            <select id="create_periode_jenjang" wire:model.defer="form.ms_jenjang_id"
                                class="form-select @error('form.ms_jenjang_id') is-invalid @enderror"
                                @if (! $kegiatan) disabled @endif>
                                <option value="">Pilih Jenjang</option>
                                @foreach ($jenjangList as $jenjang)
                                    <option value="{{ $jenjang->ms_jenjang_id }}">{{ $jenjang->nama_jenjang }}</option>
                                @endforeach
                            </select>
                            @error('form.ms_jenjang_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if ($kegiatan && $jenjangList->isEmpty())
                                <small class="text-muted d-block mt-2">
                                    Semua jenjang aktif sudah memiliki periode pada kegiatan ini.
                                </small>
                            @endif
                        </div>
                    </section>

                    <section class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="create_tanggal_mulai" class="form-label">
                                    Tanggal Mulai <span class="text-danger">*</span>
                                </label>
                                <input id="create_tanggal_mulai" type="date"
                                    wire:model.defer="form.tanggal_mulai"
                                    class="form-control @error('form.tanggal_mulai') is-invalid @enderror"
                                    @if ($kegiatan && $kegiatan->dibuka_pada) min="{{ $kegiatan->dibuka_pada->toDateString() }}" @endif
                                    @if ($kegiatan && $kegiatan->ditutup_pada) max="{{ $kegiatan->ditutup_pada->toDateString() }}" @endif>
                                @error('form.tanggal_mulai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="create_tanggal_selesai" class="form-label">
                                    Tanggal Selesai <span class="text-danger">*</span>
                                </label>
                                <input id="create_tanggal_selesai" type="date"
                                    wire:model.defer="form.tanggal_selesai"
                                    class="form-control @error('form.tanggal_selesai') is-invalid @enderror"
                                    @if ($kegiatan && $kegiatan->dibuka_pada) min="{{ $kegiatan->dibuka_pada->toDateString() }}" @endif
                                    @if ($kegiatan && $kegiatan->ditutup_pada) max="{{ $kegiatan->ditutup_pada->toDateString() }}" @endif>
                                @error('form.tanggal_selesai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </section>

                    <section>
                        <label for="create_periode_status" class="form-label">
                            Status <span class="text-danger">*</span>
                        </label>
                        <select id="create_periode_status" wire:model.defer="form.status"
                            class="form-select @error('form.status') is-invalid @enderror">
                            <option value="AKTIF">AKTIF</option>
                            <option value="NONAKTIF">NONAKTIF</option>
                        </select>
                        @error('form.status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </section>

                    <div class="alert alert-info border-0 rounded-4 mt-3 mb-0 fs-13">
                        <i class="ri-information-line me-1"></i>
                        Satu jenjang hanya boleh memiliki satu periode pada kegiatan yang sama. Periode antar jenjang boleh saling tumpang tindih.
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="ri-close-line me-1"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4"
                        wire:loading.attr="disabled" wire:target="save"
                        @if (! $kegiatan || $jenjangList->isEmpty()) disabled @endif>
                        <span wire:loading.remove wire:target="save">
                            <i class="ri-save-3-line me-1"></i> Simpan Periode
                        </span>
                        <span wire:loading wire:target="save">
                            <span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
