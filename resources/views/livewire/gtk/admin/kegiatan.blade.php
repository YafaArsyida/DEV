<div>
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-3">
        <div class="card-header border-bottom">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                            <i class="ri-calendar-event-line"></i>
                        </div>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Daftar Kegiatan</h5>
                        <small class="text-muted">Kelola kegiatan Gelar Tutur Karya.</small>
                    </div>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <button type="button" class="btn btn-primary rounded-pill px-4"
                        data-bs-toggle="modal" data-bs-target="#ModalKegiatan"
                        wire:click="openCreate">
                        <i class="ri-add-line me-1"></i> Kegiatan Baru
                    </button>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="row g-3 mb-3">
                <div class="col-12 col-lg-5">
                    <label class="form-label small text-muted text-uppercase fw-medium mb-2">Pencarian</label>
                    <div class="search-box">
                        <input type="text" class="form-control search" wire:model.debounce.300ms="search"
                            placeholder="Cari nama atau tahun ajaran...">
                        <i class="ri-search-line search-icon"></i>
                    </div>
                </div>
            </div>

            <div wire:loading.delay wire:target="search,openEdit,save" class="text-muted small mb-3">
                <span class="spinner-border spinner-border-sm me-1"></span> Memuat data kegiatan...
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-nowrap align-middle" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th class="text-uppercase">Kegiatan</th>
                            <th class="text-uppercase text-center">Tahun Ajaran</th>
                            <th class="text-uppercase text-center">Status</th>
                            <th class="text-uppercase">Periode Pemilihan</th>
                            <th class="text-uppercase text-center">Jenjang</th>
                            <th class="text-uppercase text-center">Siswa</th>
                            <th class="text-uppercase text-center">Keterisian</th>
                            <th class="text-uppercase text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $row)
                            <tr wire:key="kegiatan-{{ $row['id'] }}">
                                <td style="min-width: 220px;">
                                    <div class="fw-semibold">{{ $row['nama'] }}</div>
                                    <small class="text-muted">{{ \Illuminate\Support\Str::limit($row['deskripsi'], 60) ?: 'Tanpa deskripsi' }}</small>
                                </td>
                                <td class="text-center">{{ $row['tahun_ajaran'] }}</td>
                                <td class="text-center">
                                    @php
                                        $statusTone = match ($row['status']) {
                                            'Aktif' => 'success',
                                            'Ditutup' => 'dark',
                                            'Nonaktif' => 'danger',
                                            default => 'secondary',
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $statusTone }}-subtle text-{{ $statusTone }}">{{ $row['status'] }}</span>
                                </td>
                                <td>
                                    <div class="fs-13">{{ \Carbon\Carbon::parse($row['pemilihan_mulai'])->format('d M Y H:i') }}</div>
                                    <small class="text-muted">s.d. {{ \Carbon\Carbon::parse($row['pemilihan_selesai'])->format('d M Y H:i') }}</small>
                                </td>
                                <td class="text-center">{{ $row['jumlah_jenjang'] }}</td>
                                <td class="text-center">{{ $row['jumlah_siswa'] }}</td>
                                <td class="text-center" style="min-width: 120px;">
                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                        <div class="progress flex-grow-1" style="height: 6px; min-width: 60px;">
                                            <div class="progress-bar bg-primary" style="width: {{ min(100, $row['persentase']) }}%"></div>
                                        </div>
                                        <span class="fs-12 fw-semibold">{{ $row['persentase'] }}%</span>
                                    </div>
                                    <small class="text-muted">{{ $row['slot_terisi'] }}/{{ $row['jumlah_slot'] }} slot</small>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-1 flex-wrap">
                                        <button type="button" class="btn btn-light btn-sm rounded-pill px-2"
                                            wire:click="showDetail('{{ $row['id'] }}')" title="Detail">
                                            <i class="ri-eye-line"></i>
                                        </button>
                                        <button type="button" class="btn btn-primary btn-sm rounded-pill px-2"
                                            wire:click="openEdit('{{ $row['id'] }}')" title="Edit">
                                            <i class="ri-mark-pen-line"></i>
                                        </button>
                                        <button type="button" class="btn btn-soft-warning btn-sm rounded-pill px-2"
                                            wire:click="toggleStatus('{{ $row['id'] }}')" title="Aktif / Nonaktif">
                                            <i class="ri-toggle-line"></i>
                                        </button>
                                        <button type="button" class="btn btn-soft-danger btn-sm rounded-pill px-2"
                                            wire:click="tutup('{{ $row['id'] }}')"
                                            title="Tutup kegiatan">
                                            <i class="ri-lock-line"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="text-center text-muted py-5">
                                        <i class="ri-inbox-line fs-32 d-block mb-2"></i>
                                        Tidak ada kegiatan yang cocok dengan pencarian.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- MODAL CREATE / EDIT --}}
    <div wire:ignore.self class="modal fade" id="ModalKegiatan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header border-bottom">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                <i class="ri-calendar-event-line"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">{{ $editingId ? 'Edit Kegiatan' : 'Kegiatan Baru' }}</h5>
                            <small class="text-muted">Isi detail kegiatan dan periode pemilihan.</small>
                        </div>
                    </div>
                    <button type="button" class="btn btn-light btn-icon rounded-circle ms-auto" data-bs-dismiss="modal">
                        <i class="ri-close-line fs-18"></i>
                    </button>
                </div>

                <form wire:submit.prevent="save">
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Nama Kegiatan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('form.nama') is-invalid @enderror"
                                    wire:model="form.nama" placeholder="Contoh: Gelar Tutur Karya Semester Ganjil 2026/2027">
                                @error('form.nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Tahun Ajaran <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('form.tahun_ajaran') is-invalid @enderror"
                                    wire:model="form.tahun_ajaran" placeholder="2026/2027">
                                @error('form.tahun_ajaran') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select @error('form.status') is-invalid @enderror" wire:model="form.status">
                                    <option value="Draft">Draft</option>
                                    <option value="Aktif">Aktif</option>
                                    <option value="Nonaktif">Nonaktif</option>
                                    <option value="Ditutup">Ditutup</option>
                                </select>
                                @error('form.status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Deskripsi</label>
                                <textarea class="form-control @error('form.deskripsi') is-invalid @enderror"
                                    rows="2" wire:model="form.deskripsi"
                                    placeholder="Deskripsi singkat kegiatan"></textarea>
                                @error('form.deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Mulai Pemilihan <span class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control @error('form.pemilihan_mulai') is-invalid @enderror"
                                    wire:model="form.pemilihan_mulai">
                                @error('form.pemilihan_mulai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Akhir Pemilihan <span class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control @error('form.pemilihan_selesai') is-invalid @enderror"
                                    wire:model="form.pemilihan_selesai">
                                @error('form.pemilihan_selesai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Akhir Perubahan <span class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control @error('form.perubahan_selesai') is-invalid @enderror"
                                    wire:model="form.perubahan_selesai">
                                @error('form.perubahan_selesai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                            <i class="ri-close-line me-1"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4"
                            wire:loading.attr="disabled" wire:target="save">
                            <span wire:loading.remove wire:target="save"><i class="ri-save-3-line me-1"></i> Simpan</span>
                            <span wire:loading wire:target="save"><span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL DETAIL --}}
    <div wire:ignore.self class="modal fade" id="ModalDetailKegiatan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header border-bottom">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-info-subtle text-info rounded-circle fs-20">
                                <i class="ri-file-info-line"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Detail Kegiatan</h5>
                            <small class="text-muted">{{ $detail['tahun_ajaran'] ?? '-' }}</small>
                        </div>
                    </div>
                    <button type="button" class="btn btn-light btn-icon rounded-circle ms-auto" data-bs-dismiss="modal">
                        <i class="ri-close-line fs-18"></i>
                    </button>
                </div>

                <div class="modal-body">
                    @if ($detail)
                        <h6 class="fw-bold mb-1">{{ $detail['nama'] }}</h6>
                        <p class="text-muted fs-13 mb-3">{{ $detail['deskripsi'] ?: 'Tanpa deskripsi.' }}</p>

                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <div class="border rounded-3 p-3 h-100">
                                    <small class="text-muted d-block">Status</small>
                                    <span class="fw-semibold">{{ $detail['status'] }}</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="border rounded-3 p-3 h-100">
                                    <small class="text-muted d-block">Total Slot</small>
                                    <span class="fw-semibold">{{ $detailSlotCount }} slot</span>
                                </div>
                            </div>
                        </div>

                        <h6 class="fw-semibold fs-13 text-uppercase text-muted mb-2">Periode Jenjang</h6>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Jenjang</th>
                                        <th>Mulai</th>
                                        <th>Selesai</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($detailPeriodes as $periode)
                                        <tr>
                                            <td>{{ $periode['jenjang_id'] }}</td>
                                            <td>{{ \App\Services\Gtk\GtkDemoStore::formatTanggal($periode['tanggal_mulai']) }}</td>
                                            <td>{{ \App\Services\Gtk\GtkDemoStore::formatTanggal($periode['tanggal_selesai']) }}</td>
                                            <td><span class="badge bg-success-subtle text-success">{{ $periode['status'] }}</span></td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="text-center text-muted py-3">Belum ada periode jenjang.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center text-muted py-4">Data kegiatan tidak ditemukan.</div>
                    @endif
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>
