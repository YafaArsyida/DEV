<div wire:ignore.self class="modal fade" id="ModalCreateSesi" tabindex="-1"
    aria-labelledby="ModalCreateSesiLabel" aria-hidden="true">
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
                        <h5 class="fw-bold mb-1" id="ModalCreateSesiLabel">Tambah Sesi</h5>
                        <small class="text-muted">Generate otomatis atau tambahkan satu sesi secara manual.</small>
                    </div>
                </div>
                <button type="button" class="btn btn-light btn-icon rounded-circle ms-auto"
                    data-bs-dismiss="modal" aria-label="Tutup">
                    <i class="ri-close-line fs-18"></i>
                </button>
            </div>

            <form id="formCreateSesi" class="d-flex flex-column overflow-hidden" wire:submit.prevent="submit">
                <div class="modal-body">
                    @if ($periode)
                        <div class="alert alert-light border rounded-4 d-flex align-items-start gap-2 mb-3 fs-13">
                            <i class="ri-calendar-event-line text-primary fs-18 lh-1 mt-1"></i>
                            <div>
                                <div class="fw-semibold">
                                    {{ $periode->ms_jenjang->nama_jenjang ?? '-' }}
                                    &middot;
                                    {{ $periode->gtk_kegiatan->nama_kegiatan ?? '-' }}
                                </div>
                                <div class="text-muted mt-1">
                                    {{ $periode->tanggal_mulai?->locale('id')->translatedFormat('d F Y') ?? '-' }}
                                    s.d.
                                    {{ $periode->tanggal_selesai?->locale('id')->translatedFormat('d F Y') ?? '-' }}
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-danger border-0 rounded-4 fs-13">
                            <i class="ri-error-warning-line me-1"></i>
                            Periode jenjang tidak ditemukan. Tutup modal dan pilih periode kembali.
                        </div>
                    @endif

                    <div class="btn-group w-100 mb-4" role="group">
                        <button type="button"
                            class="btn rounded-start-pill {{ $mode === 'generate' ? 'btn-primary' : 'btn-soft-primary' }}"
                            wire:click="switchMode('generate')">
                            <i class="ri-magic-line me-1"></i> Generate Otomatis
                        </button>
                        <button type="button"
                            class="btn rounded-end-pill {{ $mode === 'manual' ? 'btn-primary' : 'btn-soft-primary' }}"
                            wire:click="switchMode('manual')">
                            <i class="ri-add-line me-1"></i> Satu Sesi Manual
                        </button>
                    </div>

                    @if ($mode === 'generate')
                        <section class="mb-4">
                            <h6 class="fw-semibold mb-3">Pola Sesi</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="create_sesi_jam_mulai" class="form-label">
                                        Jam Mulai Pertama <span class="text-danger">*</span>
                                    </label>
                                    <input id="create_sesi_jam_mulai" type="time"
                                        wire:model="generate.jam_mulai"
                                        class="form-control @error('generate.jam_mulai') is-invalid @enderror">
                                    @error('generate.jam_mulai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="create_sesi_jam_terakhir" class="form-label">
                                        Jam Selesai Terakhir
                                    </label>
                                    <input id="create_sesi_jam_terakhir" type="time"
                                        wire:model="generate.jam_terakhir"
                                        class="form-control @error('generate.jam_terakhir') is-invalid @enderror">
                                    @error('generate.jam_terakhir')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted d-block mt-1">Kosongkan untuk memakai batas akhir hari.</small>
                                </div>

                                <div class="col-md-6">
                                    <label for="create_sesi_durasi" class="form-label">
                                        Durasi Sesi (menit) <span class="text-danger">*</span>
                                    </label>
                                    <input id="create_sesi_durasi" type="number" min="1" max="720"
                                        wire:model="generate.durasi"
                                        class="form-control @error('generate.durasi') is-invalid @enderror">
                                    @error('generate.durasi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="create_sesi_jeda" class="form-label">
                                        Jeda Antar Sesi (menit) <span class="text-danger">*</span>
                                    </label>
                                    <input id="create_sesi_jeda" type="number" min="0" max="720"
                                        wire:model="generate.jeda"
                                        class="form-control @error('generate.jeda') is-invalid @enderror">
                                    @error('generate.jeda')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="alert alert-info border-0 rounded-4 mt-3 mb-0 fs-13">
                                <i class="ri-information-line me-1"></i>
                                Sesi dibuat untuk setiap tanggal dalam rentang periode jenjang. Sesi yang sudah ada tidak akan dihapus atau diduplikasi.
                            </div>
                        </section>

                        @if ($previewSummary)
                            <section class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="fw-semibold mb-0">Preview Generate</h6>
                                    <span class="badge bg-light text-body border">
                                        {{ count($previewDates) }} tanggal
                                    </span>
                                </div>

                                <div class="row g-2 mb-3">
                                    <div class="col-6 col-md-4">
                                        <div class="border rounded-3 text-center p-2">
                                            <div class="fs-18 fw-bold">{{ $previewSummary['hari'] }}</div>
                                            <small class="text-muted">Hari</small>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-4">
                                        <div class="border rounded-3 text-center p-2">
                                            <div class="fs-18 fw-bold">{{ $previewSummary['per_hari'] }}</div>
                                            <small class="text-muted">Sesi / Hari</small>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-4">
                                        <div class="border rounded-3 text-center p-2">
                                            <div class="fs-18 fw-bold">{{ $previewSummary['total'] }}</div>
                                            <small class="text-muted">Total Rencana</small>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-4">
                                        <div class="border rounded-3 text-center p-2">
                                            <div class="fs-18 fw-bold text-warning">{{ $previewSummary['sudah'] }}</div>
                                            <small class="text-muted">Sudah Ada</small>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-4">
                                        <div class="border rounded-3 text-center p-2">
                                            <div class="fs-18 fw-bold text-success">{{ $previewSummary['baru'] }}</div>
                                            <small class="text-muted">Sesi Baru</small>
                                        </div>
                                    </div>
                                </div>

                                @if ($previewSummary['baru'] === 0)
                                    <div class="alert alert-warning border-0 rounded-4 fs-13 mb-3">
                                        <i class="ri-check-double-line me-1"></i>
                                        Semua sesi pada pola ini sudah tersedia. Tidak ada sesi baru yang akan ditambahkan.
                                    </div>
                                @endif

                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="text-uppercase">Tanggal</th>
                                                <th class="text-uppercase text-center">Sesi</th>
                                                <th class="text-uppercase text-center">Mulai</th>
                                                <th class="text-uppercase text-center">Selesai</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($previewPattern as $slot)
                                                <tr>
                                                    <td>{{ \Carbon\Carbon::parse($slot['tanggal'])->locale('id')->translatedFormat('d F Y') }}</td>
                                                    <td class="text-center">{{ $slot['urutan'] }}</td>
                                                    <td class="text-center">{{ $slot['jam_mulai'] }}</td>
                                                    <td class="text-center">{{ $slot['jam_selesai'] }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <small class="text-muted d-block mt-2">
                                    Pola di atas ditampilkan untuk hari pertama dan berlaku untuk seluruh tanggal periode.
                                </small>
                            </section>
                        @endif
                    @else
                        <section class="mb-4">
                            <h6 class="fw-semibold mb-3">Detail Sesi</h6>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="create_sesi_tanggal" class="form-label">
                                        Tanggal <span class="text-danger">*</span>
                                    </label>
                                    <input id="create_sesi_tanggal" type="date"
                                        wire:model="manual.tanggal"
                                        class="form-control @error('manual.tanggal') is-invalid @enderror"
                                        @if ($periode && $periode->tanggal_mulai) min="{{ $periode->tanggal_mulai->toDateString() }}" @endif
                                        @if ($periode && $periode->tanggal_selesai) max="{{ $periode->tanggal_selesai->toDateString() }}" @endif>
                                    @error('manual.tanggal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="create_sesi_manual_mulai" class="form-label">
                                        Jam Mulai <span class="text-danger">*</span>
                                    </label>
                                    <input id="create_sesi_manual_mulai" type="time"
                                        wire:model="manual.jam_mulai"
                                        class="form-control @error('manual.jam_mulai') is-invalid @enderror">
                                    @error('manual.jam_mulai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="create_sesi_manual_selesai" class="form-label">
                                        Jam Selesai <span class="text-danger">*</span>
                                    </label>
                                    <input id="create_sesi_manual_selesai" type="time"
                                        wire:model="manual.jam_selesai"
                                        class="form-control @error('manual.jam_selesai') is-invalid @enderror">
                                    @error('manual.jam_selesai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="create_sesi_manual_status" class="form-label">
                                        Status <span class="text-danger">*</span>
                                    </label>
                                    <select id="create_sesi_manual_status" wire:model="manual.status"
                                        class="form-select @error('manual.status') is-invalid @enderror">
                                        <option value="AKTIF">AKTIF</option>
                                        <option value="NONAKTIF">NONAKTIF</option>
                                    </select>
                                    @error('manual.status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="alert alert-info border-0 rounded-4 mt-3 mb-0 fs-13">
                                <i class="ri-information-line me-1"></i>
                                Urutan sesi ditentukan otomatis berdasarkan sesi lain pada tanggal yang sama.
                            </div>
                        </section>
                    @endif
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="ri-close-line me-1"></i> Batal
                    </button>

                    @if ($mode === 'generate')
                        <button type="button" class="btn btn-soft-primary rounded-pill px-4"
                            wire:click="previewGenerate" wire:loading.attr="disabled"
                            wire:target="previewGenerate" @if (! $periode) disabled @endif>
                            <span wire:loading.remove wire:target="previewGenerate">
                                <i class="ri-eye-line me-1"></i> Preview
                            </span>
                            <span wire:loading wire:target="previewGenerate">
                                <span class="spinner-border spinner-border-sm me-1"></span> Menghitung...
                            </span>
                        </button>

                        <button type="submit" class="btn btn-primary rounded-pill px-4"
                            wire:loading.attr="disabled" wire:target="submit"
                            @if (! $periode || ! $previewSummary || $previewSummary['baru'] === 0) disabled @endif>
                            <span wire:loading.remove wire:target="submit">
                                <i class="ri-magic-line me-1"></i> Simpan Generate
                            </span>
                            <span wire:loading wire:target="submit">
                                <span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...
                            </span>
                        </button>
                    @else
                        <button type="submit" class="btn btn-primary rounded-pill px-4"
                            wire:loading.attr="disabled" wire:target="submit" @if (! $periode) disabled @endif>
                            <span wire:loading.remove wire:target="submit">
                                <i class="ri-save-3-line me-1"></i> Simpan Sesi
                            </span>
                            <span wire:loading wire:target="submit">
                                <span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...
                            </span>
                        </button>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
