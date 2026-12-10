<div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
    <div class="card-header border-bottom">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="avatar-sm flex-shrink-0">
                    <div class="avatar-title bg-success-subtle text-success rounded-circle fs-20">
                        <i class="ri-file-list-3-line"></i>
                    </div>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">Pemesanan Terbaru</h5>
                    <small class="text-muted">Aktivitas pemesanan terakhir pada jenjang terpilih.</small>
                </div>
            </div>

            <span class="badge bg-primary-subtle text-primary">{{ count($rows) }} pemesanan</span>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="list-group list-group-flush">
            @forelse ($rows as $row)
                <div class="list-group-item d-flex align-items-center gap-3 py-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-light text-primary rounded-circle fw-semibold">
                            {{ strtoupper(substr($row['siswa_nama'], 0, 1)) }}
                        </div>
                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <h6 class="fw-semibold mb-0 fs-13 text-truncate">{{ $row['siswa_nama'] }}</h6>
                        <small class="text-muted">{{ $row['kelas_nama'] }} &bull; {{ $row['sesi_nama'] }}</small>
                    </div>
                    <div class="text-end flex-shrink-0">
                        <span class="badge bg-success-subtle text-success">Aktif</span>
                        <small class="text-muted d-block mt-1">
                            {{ \Carbon\Carbon::parse($row['waktu_pemesanan'])->locale('id')->translatedFormat('d M H:i') }}
                        </small>
                    </div>
                </div>
            @empty
                <div class="text-center text-muted py-5">
                    <i class="ri-file-list-3-line fs-32 d-block mb-2 text-primary"></i>
                    <div class="fw-semibold text-dark">Belum ada pemesanan</div>
                    <small>Belum ada aktivitas pemesanan pada parameter terpilih.</small>
                </div>
            @endforelse
        </div>
    </div>
</div>
