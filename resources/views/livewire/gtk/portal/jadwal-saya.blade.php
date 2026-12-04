<div>
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-3">
        <div>
            <h5 class="fw-bold mb-1">Jadwal Saya</h5>
            <small class="text-muted">{{ $jenjang['sekolah'] ?? '-' }} &bull; {{ $kelas['nama'] ?? '-' }} &bull; {{ $siswa['nama'] }}</small>
        </div>
        <a href="{{ route('gtk.portal.dashboard') }}" class="btn btn-sm btn-light rounded-pill px-3">
            <i class="ri-arrow-left-line me-1"></i> Dashboard
        </a>
    </div>

    @if (! $booking || ! $slot)
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body text-center py-5">
                <div class="avatar-lg mx-auto mb-3">
                    <div class="avatar-title bg-warning-subtle text-warning rounded-circle fs-1">
                        <i class="ri-calendar-todo-line"></i>
                    </div>
                </div>
                <h5 class="fw-bold">Belum Ada Jadwal</h5>
                <p class="text-muted mb-4">Anda belum memilih jadwal presentasi untuk {{ $kegiatan['nama'] ?? 'kegiatan ini' }}.</p>
                <a href="{{ route('gtk.portal.pilih') }}" class="btn btn-primary rounded-pill px-4">
                    <i class="ri-calendar-todo-line me-1"></i> Pilih Jadwal Sekarang
                </a>
            </div>
        </div>
    @else
        <div class="row g-3 g-lg-4">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden gtk-ticket">
                    <div class="card-body p-4 p-lg-5">
                        <div class="d-flex justify-content-between align-items-start mb-4">
                            <div>
                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                                    <i class="ri-checkbox-circle-line me-1"></i> Jadwal Aktif
                                </span>
                                <h4 class="fw-bold mt-3 mb-1">{{ $kegiatan['nama'] ?? '-' }}</h4>
                                <small class="text-muted">No. Referensi {{ $booking['id'] }}</small>
                            </div>
                            <div class="avatar-md">
                                <div class="avatar-title bg-primary-subtle text-primary rounded-3 fs-3">
                                    <i class="ri-mic-line"></i>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-6">
                                <small class="text-muted d-block text-uppercase fw-medium mb-1">Tanggal</small>
                                <div class="fw-semibold">{{ $slot['hari'] }}, {{ \App\Services\Gtk\GtkDemoStore::formatTanggal($slot['tanggal'], false) }}</div>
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
                                <small class="text-muted d-block text-uppercase fw-medium mb-1">Nama</small>
                                <div class="fw-semibold">{{ $booking['siswa_nama'] }}</div>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block text-uppercase fw-medium mb-1">NIS</small>
                                <div class="fw-semibold">{{ $booking['nomor_induk'] }}</div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex flex-column flex-sm-row gap-2">
                            <a href="{{ route('gtk.portal.bukti') }}" target="_blank" class="btn btn-primary rounded-pill px-4">
                                <i class="ri-printer-line me-1"></i> Cetak Bukti
                            </a>
                            @if ($changeOpen)
                                <a href="{{ route('gtk.portal.ganti') }}" class="btn btn-soft-warning rounded-pill px-4">
                                    <i class="ri-arrow-left-right-line me-1"></i> Ganti Jadwal
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header border-bottom">
                        <h6 class="fw-bold mb-0">Ketentuan Presentasi</h6>
                    </div>
                    <div class="card-body">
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

                        <div class="alert alert-info border-0 rounded-4 fs-13 mt-4 mb-0">
                            <i class="ri-information-line me-1"></i>
                            Bukti jadwal dapat dicetak dan wajib ditunjukkan saat registrasi ulang.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
