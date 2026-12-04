<div>
    <div class="card border-0 shadow-sm rounded-4 mb-3 gtk-portal-hero">
        <div class="card-body p-4 p-lg-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-3">
                        <i class="ri-mic-line me-1"></i> Gelar Tutur Karya
                    </span>
                    <h3 class="fw-bold text-dark mb-2">Halo, {{ $siswa['nama'] }}!</h3>
                    <p class="text-muted mb-2">
                        {{ $jenjang['sekolah'] ?? $jenjang['nama'] }} &bull; {{ $kelas['nama'] ?? $siswa['kelas_id'] }}
                    </p>
                    <div class="d-flex flex-wrap gap-3 fs-13 text-muted">
                        <span><i class="ri-id-card-line me-1"></i> NIS {{ $siswa['nomor_induk'] }}</span>
                        <span><i class="ri-user-3-line me-1"></i> {{ '@' . $siswa['username'] }}</span>
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="avatar-lg d-inline-flex">
                        <div class="avatar-title bg-{{ $jenjang['warna'] ?? 'primary' }}-subtle text-{{ $jenjang['warna'] ?? 'primary' }} rounded-4 fs-1">
                            <i class="{{ $jenjang['icon'] ?? 'ri-school-line' }}"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 g-lg-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                    <h6 class="fw-bold mb-0">Informasi Kegiatan</h6>
                    @if ($selectionOpen)
                        <span class="badge bg-success-subtle text-success">Pemilihan Dibuka</span>
                    @else
                        <span class="badge bg-secondary-subtle text-secondary">Pemilihan Ditutup</span>
                    @endif
                </div>
                <div class="card-body">
                    <h6 class="fw-semibold mb-1">{{ $kegiatan['nama'] ?? 'Belum ada kegiatan aktif' }}</h6>
                    <p class="text-muted fs-13 mb-3">{{ $kegiatan['deskripsi'] ?? '' }}</p>

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="border rounded-4 p-3 h-100">
                                <small class="text-muted d-block mb-1">Tahun Ajaran</small>
                                <span class="fw-semibold">{{ $kegiatan['tahun_ajaran'] ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="border rounded-4 p-3 h-100">
                                <small class="text-muted d-block mb-1">Periode Pemilihan</small>
                                <span class="fw-semibold fs-13">
                                    {{ $kegiatan ? \Carbon\Carbon::parse($kegiatan['pemilihan_mulai'])->format('d M Y') : '-' }}
                                    s.d.
                                    {{ $kegiatan ? \Carbon\Carbon::parse($kegiatan['pemilihan_selesai'])->format('d M Y') : '-' }}
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="border rounded-4 p-3 h-100">
                                <small class="text-muted d-block mb-1">Akhir Perubahan</small>
                                <span class="fw-semibold fs-13">{{ $kegiatan ? \Carbon\Carbon::parse($kegiatan['perubahan_selesai'])->format('d M Y H:i') : '-' }}</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="border rounded-4 p-3 h-100">
                                <small class="text-muted d-block mb-1">Jenjang / Kelas</small>
                                <span class="fw-semibold">{{ $jenjang['nama'] ?? '-' }} / {{ $kelas['nama'] ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header border-bottom">
                    <h6 class="fw-bold mb-0">Status Pemilihan Jadwal</h6>
                </div>
                <div class="card-body">
                    @if ($booking && $slot)
                        <div class="text-center mb-3">
                            <div class="avatar-md mx-auto mb-2">
                                <div class="avatar-title bg-success-subtle text-success rounded-circle fs-3">
                                    <i class="ri-checkbox-circle-line"></i>
                                </div>
                            </div>
                            <h6 class="fw-bold mb-1">Jadwal Sudah Ditetapkan</h6>
                            <small class="text-muted">Anda sudah memiliki jadwal presentasi.</small>
                        </div>

                        <div class="border rounded-4 p-3 mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted fs-13">Tanggal</span>
                                <span class="fw-semibold fs-13">{{ $slot['hari'] }}, {{ \App\Services\Gtk\GtkDemoStore::formatTanggal($slot['tanggal'], false) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted fs-13">Sesi</span>
                                <span class="fw-semibold fs-13">{{ $slot['sesi_nama'] }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted fs-13">Jam</span>
                                <span class="fw-semibold fs-13">{{ $slot['jam'] }}</span>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <a href="{{ route('gtk.portal.jadwal') }}" class="btn btn-primary rounded-pill">
                                <i class="ri-calendar-check-line me-1"></i> Lihat Jadwal Saya
                            </a>
                            @if ($changeOpen)
                                <a href="{{ route('gtk.portal.ganti') }}" class="btn btn-soft-warning rounded-pill">
                                    <i class="ri-arrow-left-right-line me-1"></i> Ganti Jadwal
                                </a>
                            @endif
                        </div>
                    @else
                        <div class="text-center mb-3">
                            <div class="avatar-md mx-auto mb-2">
                                <div class="avatar-title bg-warning-subtle text-warning rounded-circle fs-3">
                                    <i class="ri-calendar-todo-line"></i>
                                </div>
                            </div>
                            <h6 class="fw-bold mb-1">Belum Memilih Jadwal</h6>
                            <small class="text-muted">Silakan pilih jadwal presentasi sesuai kelas Anda.</small>
                        </div>

                        <div class="alert alert-warning border-0 rounded-4 fs-13 mb-3">
                            Satu siswa hanya memiliki satu jadwal aktif. Slot yang sudah terisi tidak dapat dipilih.
                        </div>

                        <div class="d-grid">
                            <a href="{{ route('gtk.portal.pilih') }}" class="btn btn-primary rounded-pill">
                                <i class="ri-calendar-todo-line me-1"></i> Pilih Jadwal Presentasi
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
