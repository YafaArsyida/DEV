<div>
    <div class="row g-2 mb-3">
        @foreach ($summary as $aktivitas => $jumlah)
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <span class="fs-13 fw-medium">{{ $aktivitas }}</span>
                        <span class="badge bg-primary-subtle text-primary">{{ $jumlah }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header border-bottom">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sm flex-shrink-0">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                            <i class="ri-history-line"></i>
                        </div>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Riwayat Aktivitas</h5>
                        <small class="text-muted">Jejak audit seluruh perubahan jadwal demo.</small>
                    </div>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <div class="search-box" style="min-width: 220px;">
                        <input type="text" class="form-control form-control-sm search" wire:model.debounce.300ms="search"
                            placeholder="Cari siswa atau pelaku...">
                        <i class="ri-search-line search-icon"></i>
                    </div>
                    <select class="form-select form-select-sm" style="min-width: 190px;" wire:model="aktivitas">
                        <option value="">Semua aktivitas</option>
                        @foreach ($aktivitasList as $item)
                            <option value="{{ $item }}">{{ $item }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div wire:loading.delay wire:target="search,aktivitas" class="text-muted small mb-3">
                <span class="spinner-border spinner-border-sm me-1"></span> Memuat riwayat...
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-nowrap align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="text-uppercase">Siswa</th>
                            <th class="text-uppercase">Aktivitas</th>
                            <th class="text-uppercase">Jadwal Sebelumnya</th>
                            <th class="text-uppercase">Jadwal Baru</th>
                            <th class="text-uppercase">Waktu Aktivitas</th>
                            <th class="text-uppercase">Pelaku</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $row)
                            <tr wire:key="rw-{{ $row['id'] }}">
                                <td class="fw-semibold">{{ $row['siswa'] ?: '-' }}</td>
                                <td>
                                    @php
                                        $tone = match ($row['aktivitas']) {
                                            'Memilih jadwal' => 'success',
                                            'Mengganti jadwal' => 'warning',
                                            'Membatalkan jadwal' => 'danger',
                                            'Menonaktifkan slot' => 'secondary',
                                            'Mengaktifkan slot' => 'info',
                                            default => 'primary',
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $tone }}-subtle text-{{ $tone }}">{{ $row['aktivitas'] }}</span>
                                </td>
                                <td><small class="text-muted">{{ $row['jadwal_lama'] }}</small></td>
                                <td><small>{{ $row['jadwal_baru'] }}</small></td>
                                <td>
                                    <div class="fs-13">{{ \Carbon\Carbon::parse($row['waktu'])->format('d M Y') }}</div>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($row['waktu'])->format('H:i') }}</small>
                                </td>
                                <td>{{ $row['pelaku'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">Tidak ada aktivitas sesuai filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
