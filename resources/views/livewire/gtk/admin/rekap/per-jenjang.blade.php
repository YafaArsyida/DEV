
<div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
    <div class="card-header border-bottom">
        <div class="d-flex align-items-center gap-3">
            <div class="avatar-sm flex-shrink-0">
                <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                    <i class="ri-stack-line"></i>
                </div>
            </div>
            <div>
                <h5 class="fw-bold mb-1">Rekap per Jenjang</h5>
                <small class="text-muted">
                    Ringkasan siswa dan kuota untuk jenjang terpilih.
                </small>
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-nowrap align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-uppercase">Jenjang</th>
                        <th class="text-uppercase text-center">Siswa</th>
                        <th class="text-uppercase text-center">Sudah Memilih</th>
                        <th class="text-uppercase text-center">Belum Memilih</th>
                        <th class="text-uppercase text-center">Total Kuota</th>
                        <th class="text-uppercase text-center">Kuota Terisi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $row)
                        <tr>
                            <td>
                                <span class="fw-medium">
                                    {{ $row['jenjang_nama'] }}
                                </span>
                            </td>
                            <td class="text-center">
                                {{ number_format($row['total_siswa'], 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                <span class="text-success fw-medium">
                                    {{ number_format($row['sudah_memilih'], 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="text-warning fw-medium">
                                    {{ number_format($row['belum_memilih'], 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="text-center">
                                {{ number_format($row['total_kuota'], 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                {{ number_format($row['kuota_terisi'], 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="text-center py-4">
                                    <lord-icon
                                        src="https://cdn.lordicon.com/msoeawqm.json"
                                        trigger="loop"
                                        colors="primary:#405189,secondary:#08a88a"
                                        style="width:75px;height:75px">
                                    </lord-icon>
                                    <h5 class="mt-2">Rekap Belum Tersedia</h5>
                                    <p class="text-muted mb-0">
                                        Pilih jenjang dan tahun ajar untuk melihat rekap.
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
