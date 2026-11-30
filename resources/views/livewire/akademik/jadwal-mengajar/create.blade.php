<div>
    <div wire:ignore.self class="modal fade" id="ModalAddJadwal" tabindex="-1"
        aria-labelledby="ModalAddJadwalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden d-flex flex-column">
                <div class="modal-header border-bottom">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                <i class="ri-calendar-event-line"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1" id="ModalAddJadwalLabel">Tambah Jadwal Mengajar</h5>
                            <small class="text-muted">Pilih mata pelajaran, guru, hari, dan jam. Penugasan guru dibuat otomatis bila belum ada.</small>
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
                                            Masa berlaku otomatis mengikuti tahun ajaran
                                            ({{ \Carbon\Carbon::parse($effectiveDates['tanggal_mulai'])->format('d/m/Y') }}
                                            s.d.
                                            {{ \Carbon\Carbon::parse($effectiveDates['tanggal_selesai'])->format('d/m/Y') }}).
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if ($classes->isEmpty())
                                <div class="alert alert-warning mb-0">
                                    Belum ada kelas pada jenjang dan tahun ajaran ini. Tambahkan data kelas terlebih dahulu.
                                </div>
                            @else
                                <div class="row g-3 mb-3">
                                    <div class="col-md-4">
                                        <label for="create_jadwal_kelas" class="form-label">Kelas <span class="text-danger">*</span></label>
                                        <select id="create_jadwal_kelas"
                                            class="form-select @error('selectedKelas') is-invalid @enderror"
                                            wire:model.defer="selectedKelas">
                                            <option value="">Pilih kelas</option>
                                            @foreach ($classes as $class)
                                                <option value="{{ $class->ms_kelas_id }}">{{ $class->nama_kelas }}</option>
                                            @endforeach
                                        </select>
                                        @error('selectedKelas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-8">
                                        <label for="create_jadwal_mapel" class="form-label">Mata Pelajaran <span class="text-danger">*</span></label>
                                        <select id="create_jadwal_mapel"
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
                                        @if ($subjects->isEmpty())
                                            <div class="form-text text-warning">Belum ada mata pelajaran aktif pada jenjang ini.</div>
                                        @endif
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="create_jadwal_guru" class="form-label">Guru Pengampu <span class="text-danger">*</span></label>
                                    <select id="create_jadwal_guru"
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
                                    @if ($teachers->isEmpty())
                                        <div class="form-text text-warning">Belum ada guru aktif pada jenjang ini.</div>
                                    @endif
                                </div>

                                <div class="mb-3">
                                    <label class="form-label d-block">Hari <span class="text-danger">*</span></label>
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach ($hariOptions as $value => $label)
                                            <input type="checkbox" class="btn-check" id="create_hari_{{ $value }}"
                                                value="{{ $value }}" wire:model.defer="hari">
                                            <label class="btn btn-soft-primary rounded-pill px-3" for="create_hari_{{ $value }}">
                                                {{ $label }}
                                            </label>
                                        @endforeach
                                    </div>
                                    @error('hari') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
                                    @error('hari.*') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
                                    <div class="form-text">Pilih lebih dari satu hari untuk membuat jadwal sekaligus.</div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="create_jadwal_mulai" class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                                        <input type="time" id="create_jadwal_mulai"
                                            class="form-control @error('jam_mulai') is-invalid @enderror"
                                            wire:model.defer="jam_mulai">
                                        @error('jam_mulai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="create_jadwal_selesai" class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                                        <input type="time" id="create_jadwal_selesai"
                                            class="form-control @error('jam_selesai') is-invalid @enderror"
                                            wire:model.defer="jam_selesai">
                                        @error('jam_selesai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            @endif
                        @else
                            <div class="alert alert-warning mb-0">
                                Pilih jenjang dan tahun ajar yang valid sebelum menambahkan jadwal.
                            </div>
                        @endif
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                            <i class="ri-close-line me-1"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4"
                            wire:loading.attr="disabled" wire:target="save" {{ (! $contextIsValid || $classes->isEmpty()) ? 'disabled' : '' }}>
                            <span wire:loading.remove wire:target="save"><i class="ri-save-3-line me-1"></i> Simpan Jadwal</span>
                            <span wire:loading wire:target="save"><span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
