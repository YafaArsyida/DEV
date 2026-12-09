
<div class="row g-3 g-lg-4 mt-1">
    {{-- SISWA SUDAH MEMILIH --}}
    <div class="col-xl-6">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div class="card-header border-bottom">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                    {{-- TITLE --}}
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-success-subtle text-success rounded-circle fs-20">
                                <i class="ri-user-follow-line"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Siswa Sudah Memilih</h5>
                            <small class="text-muted">
                                Siswa dengan pemesanan aktif.
                            </small>
                        </div>
                    </div>

                    {{-- BADGE --}}
                    <div>
                        <span class="badge bg-success-subtle text-success">
                            {{ count($selected) }} siswa
                        </span>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive" style="max-height: 360px;">
                    <table class="table table-hover table-nowrap align-middle mb-0">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th class="text-uppercase">Siswa</th>
                                <th class="text-uppercase">Kelas</th>
                                <th class="text-uppercase text-center">Jenjang</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($selected as $siswa)
                                <tr>
                                    <td>
                                        <span class="fw-medium">
                                            {{ $siswa['nama'] }}
                                        </span>
                                        <p class="text-muted mb-0 fs-12">
                                            {{ $siswa['nomor_induk'] }}
                                        </p>
                                    </td>
                                    <td>
                                        {{ $siswa['kelas_nama'] }}
                                    </td>
                                    <td class="text-center">
                                        {{ $siswa['jenjang_nama'] }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3">
                                        <div class="text-center py-4">
                                            <lord-icon
                                                src="https://cdn.lordicon.com/msoeawqm.json"
                                                trigger="loop"
                                                colors="primary:#405189,secondary:#08a88a"
                                                style="width:75px;height:75px">
                                            </lord-icon>
                                            <h5 class="mt-2">Belum Ada Siswa Memilih</h5>
                                            <p class="text-muted mb-0">
                                                Siswa dengan pemesanan aktif akan ditampilkan di sini.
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
    </div>

    {{-- SISWA BELUM MEMILIH --}}
    <div class="col-xl-6">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div class="card-header border-bottom">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                    {{-- TITLE --}}
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-warning-subtle text-warning rounded-circle fs-20">
                                <i class="ri-user-unfollow-line"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Siswa Belum Memilih</h5>
                            <small class="text-muted">
                                Siswa tanpa pemesanan aktif.
                            </small>
                        </div>
                    </div>

                    {{-- BADGE --}}
                    <div>
                        <span class="badge bg-warning-subtle text-warning">
                            {{ count($unselected) }} siswa
                        </span>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive" style="max-height: 360px;">
                    <table class="table table-hover table-nowrap align-middle mb-0">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th class="text-uppercase">Siswa</th>
                                <th class="text-uppercase">Kelas</th>
                                <th class="text-uppercase text-center">Jenjang</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($unselected as $siswa)
                                <tr>
                                    <td class="fw-medium">
                                        {{ $siswa['nama'] }}
                                    </td>
                                    <td>
                                        {{ $siswa['kelas_nama'] }}
                                    </td>
                                    <td class="text-center">
                                        {{ $siswa['jenjang_nama'] }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3">
                                        <div class="text-center py-4">
                                            <lord-icon
                                                src="https://cdn.lordicon.com/msoeawqm.json"
                                                trigger="loop"
                                                colors="primary:#405189,secondary:#08a88a"
                                                style="width:75px;height:75px">
                                            </lord-icon>
                                            <h5 class="mt-2">Semua Siswa Sudah Memilih</h5>
                                            <p class="text-muted mb-0">
                                                Tidak ada siswa yang menunggu pemesanan.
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
    </div>
</div>
