<div>
    <div class="row g-3 g-lg-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                <div class="card-header border-bottom">
                    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar-sm flex-shrink-0">
                                <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                    <i class="ri-information-line"></i>
                                </div>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">Informasi Kegiatan</h5>
                                <small class="text-muted">Ringkasan kegiatan Gelar Tutur Karya untuk siswa.</small>
                            </div>
                        </div>
                        @if ($selectionOpen)
                            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">Pemilihan Dibuka</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-2">Pemilihan Ditutup</span>
                        @endif
                    </div>
                </div>

                <div class="card-body p-3 p-lg-4">
                    <h6 class="fw-bold mb-1">{{ $kegiatan['nama'] ?? 'Belum ada kegiatan aktif' }}</h6>
                    <p class="text-muted fs-13 mb-3">{{ $kegiatan['deskripsi'] ?? '' }}</p>

                    <div class="row g-2 g-md-3">
                        <div class="col-6">
                            <div class="gtk-stat">
                                <small class="text-muted d-block mb-1">Tahun Ajaran</small>
                                <span class="fw-semibold">{{ $kegiatan['tahun_ajaran'] ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="gtk-stat">
                                <small class="text-muted d-block mb-1">Jenjang / Kelas</small>
                                <span class="fw-semibold">{{ $jenjang['nama'] ?? '-' }} / {{ $kelas['nama'] ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="gtk-stat">
                                <small class="text-muted d-block mb-1">Periode Kegiatan</small>
                                <span class="fw-semibold fs-13">
                                    @if ($periode)
                                        {{ \App\Services\Gtk\GtkPublicPortalService::formatTanggal($periode['tanggal_mulai'], false) }}
                                        &ndash;
                                        {{ \App\Services\Gtk\GtkPublicPortalService::formatTanggal($periode['tanggal_selesai'], false) }}
                                    @else
                                        -
                                    @endif
                                </span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="gtk-stat">
                                <small class="text-muted d-block mb-1">Status Kegiatan</small>
                                <span class="fw-semibold fs-13">{{ $kegiatan['status'] ?? '-' }}</span>
                            </div>
                        </div>
                    </div>

                    @if ($periode)
                        <div class="alert alert-light border rounded-4 fs-13 mt-3 mb-0">
                            <i class="ri-information-line me-1 text-primary"></i>
                            Pemilihan dan perubahan jadwal tersedia selama kegiatan berstatus aktif.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                <div class="card-header border-bottom">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                <i class="ri-calendar-check-line"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Status Jadwal</h5>
                            <small class="text-muted">Informasi pilihan jadwal siswa.</small>
                        </div>
                    </div>
                </div>

                <div class="card-body p-3 p-lg-4">

                    @if ($hasSchedule && $slot)
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="gtk-soft-icon success">
                                <i class="ri-checkbox-circle-line"></i>
                            </div>
                            <div>
                                <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1 mb-1">Sudah Memilih Jadwal</span>
                                <div class="fw-semibold">Jadwal presentasi Anda sudah tercatat.</div>
                            </div>
                        </div>

                        <div class="border rounded-4 p-3 mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted fs-13">Hari, Tanggal</span>
                                <span class="fw-semibold fs-13">{{ $slot['hari'] }}, {{ \App\Services\Gtk\GtkPublicPortalService::formatTanggal($slot['tanggal'], false) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted fs-13">Sesi</span>
                                <span class="fw-semibold fs-13">{{ $slot['sesi_nama'] }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted fs-13">Jam</span>
                                <span class="fw-semibold fs-13">{{ $slot['jam'] }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted fs-13">Status</span>
                                <span class="badge bg-success-subtle text-success">Aktif</span>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <a href="{{ route('gtk.portal.jadwal') }}" class="btn btn-primary btn-pill py-2">
                                <i class="ri-calendar-check-line me-1"></i>Lihat Jadwal Saya
                            </a>
                            @if ($changeOpen)
                                <a href="{{ route('gtk.portal.ganti') }}" class="btn btn-soft-warning btn-pill py-2">
                                    <i class="ri-arrow-left-right-line me-1"></i>Ganti Jadwal
                                </a>
                            @endif
                        </div>
                    @elseif (! $selectionOpen)
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="gtk-soft-icon warning">
                                <i class="ri-lock-line"></i>
                            </div>
                            <div>
                                <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2 py-1 mb-1">Periode Ditutup</span>
                                <div class="fw-semibold">Pemilihan jadwal telah ditutup.</div>
                            </div>
                        </div>
                        <div class="alert alert-secondary border-0 rounded-4 fs-13 mb-0">
                            <i class="ri-information-line me-1"></i>
                            Hubungi panitia sekolah jika Anda membutuhkan bantuan terkait jadwal.
                        </div>
                    @elseif (! $hasAvailableSlots)
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="gtk-soft-icon warning">
                                <i class="ri-calendar-close-line"></i>
                            </div>
                            <div>
                                <span class="badge bg-warning-subtle text-warning rounded-pill px-2 py-1 mb-1">Belum Ada Jadwal</span>
                                <div class="fw-semibold">Jadwal belum tersedia.</div>
                            </div>
                        </div>
                        <div class="alert alert-warning border-0 rounded-4 fs-13 mb-0">
                            <i class="ri-information-line me-1"></i>
                            Jadwal untuk jenjang atau periode ini belum tersedia. Silakan cek kembali nanti.
                        </div>
                    @else
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="gtk-soft-icon warning">
                                <i class="ri-calendar-todo-line"></i>
                            </div>
                            <div>
                                <span class="badge bg-warning-subtle text-warning rounded-pill px-2 py-1 mb-1">Belum Memilih Jadwal</span>
                                <div class="fw-semibold">Silakan pilih jadwal presentasi.</div>
                            </div>
                        </div>
                        <div class="alert alert-light border rounded-4 fs-13 mb-3">
                            <i class="ri-information-line me-1 text-primary"></i>
                            Tersedia {{ $availableSlotCount }} sesi untuk kelas {{ $kelas['nama'] ?? '-' }}. Satu siswa hanya memiliki satu jadwal aktif.
                        </div>
                        <div class="d-grid">
                            <a href="{{ route('gtk.portal.pilih') }}" class="btn btn-primary btn-pill py-2">
                                <i class="ri-calendar-todo-line me-1"></i>Pilih Jadwal
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
