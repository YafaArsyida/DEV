
<div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
    <div class="card-header border-bottom">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            {{-- TITLE --}}
            <div class="d-flex align-items-center gap-3">
                <div class="avatar-sm flex-shrink-0">
                    <div class="avatar-title bg-info-subtle text-info rounded-circle fs-20">
                        <i class="ri-calendar-event-line"></i>
                    </div>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">Rekap per Tanggal</h5>
                    <small class="text-muted">
                        Keterisian kuota pada setiap tanggal.
                    </small>
                </div>
            </div>

            {{-- BADGE --}}
            <div>
                <span class="badge bg-primary-subtle text-primary">
                    {{ count($rows) }} hari
                </span>
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-nowrap align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-uppercase">Tanggal</th>
                        <th class="text-uppercase text-center">Total Kuota</th>
                        <th class="text-uppercase text-center">Kuota Terisi</th>
                        <th class="text-uppercase text-center">Keterisian</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $row)
                        <tr>
                            <td>
                                <span class="fw-medium">
                                    {{ $row['hari'] }}, {{ $row['label'] }}
                                </span>
                            </td>
                            <td class="text-center">
                                {{ number_format($row['total_kuota'], 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                {{ number_format($row['kuota_terisi'], 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                <span class="badge bg-{{ $row['persentase'] > 50 ? 'success' : 'warning' }}-subtle text-{{ $row['persentase'] > 50 ? 'success' : 'warning' }}">
                                    {{ $row['persentase'] }}%
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="text-center py-4">
                                    <lord-icon
                                        src="https://cdn.lordicon.com/msoeawqm.json"
                                        trigger="loop"
                                        colors="primary:#405189,secondary:#08a88a"
                                        style="width:75px;height:75px">
                                    </lord-icon>
                                    <h5 class="mt-2">Belum Ada Data Kuota</h5>
                                    <p class="text-muted mb-0">
                                        Tidak ada kuota pada tanggal di parameter ini.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
