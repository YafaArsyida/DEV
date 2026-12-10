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

    @if (! empty($bookingSuccess))
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-4 shadow-sm d-flex align-items-start gap-3 mb-3" role="alert">
            <div class="gtk-soft-icon success flex-shrink-0">
                <i class="ri-checkbox-circle-line"></i>
            </div>
            <div class="flex-grow-1">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <span class="badge bg-success rounded-pill px-3 py-1">
                        {{ ($bookingSuccess['type'] ?? 'created') === 'changed' ? 'Jadwal Berhasil Diperbarui' : 'Pemesanan Berhasil' }}
                    </span>
                    @if (! empty($bookingSuccess['booking_id']))
                        <small class="text-muted">No. Referensi {{ $bookingSuccess['booking_id'] }}</small>
                    @endif
                </div>
                <div class="fw-semibold">{{ $bookingSuccess['message'] ?? 'Jadwal presentasi berhasil disimpan.' }}</div>
                @if (! empty($bookingSuccess['tanggal']))
                    <div class="fs-13 text-muted mt-1">
                        <i class="ri-calendar-check-line me-1"></i>{{ $bookingSuccess['hari'] }},
                        {{ \App\Services\Gtk\GtkPublicPortalService::formatTanggal($bookingSuccess['tanggal'], false) }}
                        &bull; {{ $bookingSuccess['sesi_nama'] }} ({{ $bookingSuccess['jam'] }})
                    </div>
                @endif
                <div class="fs-12 text-muted mt-2">
                    <i class="ri-information-line me-1"></i>Silakan simpan nomor referensi ini. Jadwal dapat diubah selama periode perubahan dibuka.
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if (! $booking || ! $slot)
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                            <i class="ri-calendar-check-line"></i>
                        </div>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Status Jadwal</h5>
                        <small class="text-muted">Informasi pemilihan jadwal siswa.</small>
                    </div>
                </div>
            </div>
            <div class="card-body text-center p-3 p-lg-4">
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
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                    <div class="card-header border-bottom">
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-sm flex-shrink-0">
                                    <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                        <i class="ri-calendar-check-line"></i>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-1">Jadwal Presentasi</h5>
                                    <small class="text-muted">No. Referensi {{ $booking['id'] }}</small>
                                </div>
                            </div>
                            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                                <i class="ri-checkbox-circle-line me-1"></i>Pemesanan Berhasil
                            </span>
                        </div>
                    </div>

                    <div class="card-body p-3 p-lg-4">
                        <h5 class="fw-bold mb-3">{{ $kegiatan['nama'] ?? '-' }}</h5>
                        <div class="row g-3">
                            <div class="col-6">
                                <small class="text-muted d-block text-uppercase fw-medium mb-1">Hari</small>
                                <div class="fw-semibold">{{ $slot['hari'] }}</div>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block text-uppercase fw-medium mb-1">Tanggal</small>
                                <div class="fw-semibold">{{ \App\Services\Gtk\GtkPublicPortalService::formatTanggal($slot['tanggal'], false) }}</div>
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
                                <small class="text-muted d-block text-uppercase fw-medium mb-1">Status Pemesanan</small>
                                <div>
                                    <span class="badge bg-success-subtle text-success">
                                        <i class="ri-checkbox-circle-line me-1"></i>Berhasil
                                    </span>
                                </div>
                            </div>
                            @if (! empty($booking['waktu_pemesanan']))
                                <div class="col-12">
                                    <small class="text-muted d-block text-uppercase fw-medium mb-1">Dipesan Pada</small>
                                    <div class="fw-semibold">
                                        {{ \Carbon\Carbon::parse($booking['waktu_pemesanan'])->locale('id')->translatedFormat('d F Y, H:i') }} WIB
                                    </div>
                                </div>
                            @endif
                        </div>

                        <hr class="my-4">

                        <div class="d-flex flex-column flex-sm-row gap-2">
                            {{-- <a href="{{ route('gtk.portal.bukti') }}" target="_blank" class="btn btn-primary btn-pill px-4 py-2">
                                <i class="ri-printer-line me-1"></i>Cetak Bukti
                            </a> --}}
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
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                    <div class="card-header border-bottom">
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar-sm flex-shrink-0">
                                <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                                    <i class="ri-file-list-3-line"></i>
                                </div>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">Ketentuan Presentasi</h5>
                                <small class="text-muted">Hal yang perlu disiapkan untuk sesi.</small>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-3 p-lg-4">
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
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
