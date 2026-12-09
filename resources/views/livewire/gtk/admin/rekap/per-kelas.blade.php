
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-header border-bottom">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            {{-- TITLE --}}
            <div class="d-flex align-items-center gap-3">
                <div class="avatar-sm flex-shrink-0">
                    <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                        <i class="ri-list-check-2"></i>
                    </div>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">Rekap per Kelas</h5>
                    <small class="text-muted">
                        Rincian siswa dan kuota berdasarkan kelas.
                    </small>
                </div>
            </div>

            {{-- ACTION --}}
            <div class="d-flex gap-2 flex-wrap gtk-no-print">
                @if ($selectedJenjang && $selectedTahunAjar)
                    <a href="{{ route('gtk.rekap.export', ['jenjang' => $selectedJenjang, 'tahun_ajar' => $selectedTahunAjar]) }}"
                        class="btn btn-success rounded-pill px-3 d-inline-flex align-items-center gap-2">
                        <i class="ri-file-excel-2-line"></i>
                        <span>Export CSV</span>
                    </a>
                @endif

                <button type="button"
                    class="btn btn-primary rounded-pill px-3 d-inline-flex align-items-center gap-2"
                    onclick="window.print()">
                    <i class="ri-printer-line"></i>
                    <span>Cetak Rekap</span>
                </button>
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-nowrap align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-uppercase">Jenjang</th>
                        <th class="text-uppercase">Kelas</th>
                        <th class="text-uppercase text-center">Siswa</th>
                        <th class="text-uppercase text-center">Sudah Memilih</th>
                        <th class="text-uppercase text-center">Belum Memilih</th>
                        <th class="text-uppercase text-center">Total Kuota</th>
                        <th class="text-uppercase text-center">Kuota Terisi</th>
                        <th class="text-uppercase text-center">Kuota Tersedia</th>
                        <th class="text-uppercase" style="min-width: 150px;">Keterisian</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $row)
                        <tr>
                            <td>
                                {{ $row['jenjang_nama'] }}
                            </td>
                            <td>
                                <span class="fw-medium">
                                    {{ $row['kelas_nama'] }}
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
                            <td class="text-center">
                                {{ number_format($row['kuota_tersedia'], 0, ',', '.') }}
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height: 6px;">
                                        <div class="progress-bar bg-primary"
                                            style="width: {{ min(100, $row['persentase']) }}%">
                                        </div>
                                    </div>
                                    <span class="fs-12 fw-semibold">
                                        {{ $row['persentase'] }}%
                                    </span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="text-center py-4">
                                    <lord-icon
                                        src="https://cdn.lordicon.com/msoeawqm.json"
                                        trigger="loop"
                                        colors="primary:#405189,secondary:#08a88a"
                                        style="width:75px;height:75px">
                                    </lord-icon>
                                    <h5 class="mt-2">Belum Ada Data Kelas</h5>
                                    <p class="text-muted mb-0">
                                        Tidak ada kelas aktif pada parameter ini.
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
