<div>
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-2 mb-3">
        <div>
            <h5 class="fw-bold mb-1">Jadwal Saya</h5>
            <small class="text-muted">{{ $siswa['nama'] }} &bull; {{ $jenjang['nama'] ?? '-' }} {{ $kelas['nama'] ?? '-' }}</small>
        </div>
        <a href="{{ route('gtk.portal.dashboard') }}" class="btn btn-sm btn-light btn-pill px-3">
            <i class="ri-arrow-left-line me-1"></i>Kembali
        </a>
    </div>

    @if (! $booking || ! $slot)
        <div class="gtk-card">
            <div class="card-body text-center py-5">
                <div class="gtk-soft-icon warning mx-auto mb-3">
                    <i class="ri-calendar-todo-line"></i>
                </div>

                @if (! $selectionOpen)
                    <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-2 mb-2">Periode Ditutup</span>
                    <h6 class="fw-bold">Pemilihan Jadwal Telah Ditutup</h6>
                    <p class="text-muted fs-13 mb-0">
                        Saat ini Anda belum memiliki jadwal dan periode pemilihan sudah berakhir.
                        Silakan hubungi panitia sekolah untuk bantuan.
                    </p>
                @elseif (! $hasAvailableSlots)
                    <span class="badge bg-warning-subtle text-warning rounded-pill px-3 py-2 mb-2">Belum Ada Jadwal</span>
                    <h6 class="fw-bold">Belum Ada Jadwal Tersedia</h6>
                    <p class="text-muted fs-13 mb-0">
                        Jadwal untuk jenjang atau periode ini belum tersedia. Silakan cek kembali nanti.
                    </p>
                @else
                    <span class="badge bg-warning-subtle text-warning rounded-pill px-3 py-2 mb-2">Belum Memilih Jadwal</span>
                    <h6 class="fw-bold">Anda Belum Memilih Jadwal</h6>
                    <p class="text-muted fs-13 mb-4">
                        Silakan pilih jadwal presentasi untuk {{ $kegiatan['nama'] ?? 'kegiatan ini' }}.
                    </p>
                    <a href="{{ route('gtk.portal.pilih') }}" class="btn btn-primary btn-pill px-4 py-2">
                        <i class="ri-calendar-todo-line me-1"></i>Pilih Jadwal
                    </a>
                @endif
            </div>
        </div>
    @else
        <div class="row g-3 g-lg-4">
            <div class="col-lg-7">
                <div class="gtk-card overflow-hidden">
                    <div class="card-body p-3 p-md-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                                    <i class="ri-checkbox-circle-line me-1"></i>Jadwal Aktif
                                </span>
                                <h5 class="fw-bold mt-3 mb-1">{{ $kegiatan['nama'] ?? '-' }}</h5>
                                <small class="text-muted">No. Referensi {{ $booking['id'] }}</small>
                            </div>
                            <div class="gtk-soft-icon">
                                <i class="ri-mic-line"></i>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-6">
                                <small class="text-muted d-block text-uppercase fw-medium mb-1">Hari</small>
                                <div class="fw-semibold">{{ $slot['hari'] }}</div>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block text-uppercase fw-medium mb-1">Tanggal</small>
                                <div class="fw-semibold">{{ \App\Services\Gtk\GtkDemoStore::formatTanggal($slot['tanggal'], false) }}</div>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block text-uppercase fw-medium mb-1">Sesi</small>
                                <div class="fw-semibold">{{ $slot['sesi_nama'] }}</div>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block text-uppercase fw-medium mb-1">Jam</small>
                                <div class="fw-semibold">{{ $slot['jam'] }}</div>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block text-uppercase fw-medium mb-1">Kelas</small>
                                <div class="fw-semibold">{{ $slot['kelas_nama'] }}</div>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block text-uppercase fw-medium mb-1">Status</small>
                                <div><span class="badge bg-success-subtle text-success">Aktif</span></div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex flex-column flex-sm-row gap-2">
                            <a href="{{ route('gtk.portal.bukti') }}" target="_blank" class="btn btn-primary btn-pill px-4 py-2">
                                <i class="ri-printer-line me-1"></i>Cetak Bukti
                            </a>
                            @if ($changeOpen)
                                <a href="{{ route('gtk.portal.ganti') }}" class="btn btn-soft-warning btn-pill px-4 py-2">
                                    <i class="ri-arrow-left-right-line me-1"></i>Ganti Jadwal
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="gtk-card h-100">
                    <div class="card-body p-3 p-md-4">
                        <h6 class="fw-bold mb-3">Ketentuan Presentasi</h6>
                        <ul class="list-unstyled mb-0 fs-13">
                            <li class="d-flex gap-2 mb-3">
                                <i class="ri-time-line text-primary fs-16"></i>
                                <span>Hadir 10 menit sebelum sesi dimulai di ruang presentasi.</span>
                            </li>
                            <li class="d-flex gap-2 mb-3">
                                <i class="ri-file-text-line text-primary fs-16"></i>
                                <span>Membawa karya tulis dan materi presentasi.</span>
                            </li>
                            <li class="d-flex gap-2 mb-3">
                                <i class="ri-shirt-line text-primary fs-16"></i>
                                <span>Mengenakan seragam sekolah sesuai ketentuan.</span>
                            </li>
                            <li class="d-flex gap-2">
                                <i class="ri-calendar-2-line text-primary fs-16"></i>
                                <span>Perubahan jadwal hanya dapat dilakukan selama periode perubahan dibuka.</span>
                            </li>
                        </ul>

                        <div class="alert alert-light border rounded-4 fs-13 mt-4 mb-0">
                            <i class="ri-information-line me-1 text-primary"></i>
                            Bukti jadwal dapat dicetak dan ditunjukkan saat registrasi ulang.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
