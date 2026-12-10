<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-header border-bottom">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="avatar-sm flex-shrink-0">
                    <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                        <i class="ri-calendar-check-line"></i>
                    </div>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">Jadwal Terdekat</h5>
                    <small class="text-muted">Sesi yang sudah dipesan pada jenjang dan tahun ajar terpilih.</small>
                </div>
            </div>

            <span class="badge bg-primary-subtle text-primary">{{ count($rows) }} jadwal</span>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-nowrap align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-uppercase">Hari / Tanggal</th>
                        <th class="text-uppercase">Sesi</th>
                        <th class="text-uppercase">Jam</th>
                        <th class="text-uppercase">Kelas</th>
                        <th class="text-uppercase">Siswa</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $row)
                        <tr>
                            <td>
                                <span class="fw-medium">{{ $row['hari'] }}, {{ $row['tanggal_label'] }}</span>
                            </td>
                            <td>{{ $row['sesi_nama'] }}</td>
                            <td>{{ $row['jam'] }}</td>
                            <td>
                                <span class="badge bg-light text-dark">{{ $row['kelas_nama'] }}</span>
                            </td>
                            <td>
                                <span class="fw-medium">{{ $row['siswa_nama'] }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="text-center text-muted py-4">
                                    <i class="ri-calendar-close-line fs-32 d-block mb-2 text-primary"></i>
                                    <div class="fw-semibold text-dark">Belum ada jadwal terisi</div>
                                    <small>Belum ada sesi yang dipesan pada parameter terpilih.</small>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
