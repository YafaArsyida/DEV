<div wire:ignore.self class="modal fade zoomIn" id="DetailAkuntansiKasBank" tabindex="-1" aria-labelledby="DetailAkuntansiKasBank" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-bottom">
                <div>
                    <h5 class="fw-bold mb-1">
                        Detail Rekening Kas &amp; Bank
                    </h5>
                    <small class="text-muted">
                        Informasi lengkap rekening kas/bank.
                    </small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @php
                    $posisi = strtolower($posisi_normal ?? '');
                    $tonePosisi = $posisi === 'kredit' ? 'danger' : 'success';
                @endphp

                <div class="text-center mb-4">
                    <div class="avatar-md mx-auto mb-3">
                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-24">
                            <i class="ri-wallet-3-line"></i>
                        </div>
                    </div>
                    <h6 class="fw-bold mb-1">{{ $nama_rekening }}</h6>
                    <span class="badge bg-light text-body border">{{ $kode_rekening }}</span>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-borderless align-middle mb-0">
                        <tbody>
                            <tr>
                                <th class="text-muted fw-normal" style="width: 45%">Kode Rekening</th>
                                <td class="fw-medium">{{ $kode_rekening }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted fw-normal">Nama Rekening</th>
                                <td class="fw-medium">{{ $nama_rekening }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted fw-normal">Kelompok Rekening</th>
                                <td class="fw-medium">{{ $nama_kelompok_rekening }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted fw-normal">Tipe Akun</th>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary">{{ $tipe_akun }}</span>
                                </td>
                            </tr>
                            <tr>
                                <th class="text-muted fw-normal">Posisi Normal</th>
                                <td>
                                    <span class="badge bg-{{ $tonePosisi }}-subtle text-{{ $tonePosisi }} text-uppercase">
                                        {{ $posisi_normal }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th class="text-muted fw-normal">Deskripsi</th>
                                <td class="fw-medium">{{ $deskripsi ?: '-' }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted fw-normal">Dibuat</th>
                                <td class="fw-medium">{{ $dibuat_pada ?: '-' }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted fw-normal">Diperbarui</th>
                                <td class="fw-medium">{{ $diperbarui_pada ?: '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    <i class="ri-close-line align-middle me-1"></i> Tutup
                </button>
            </div>
        </div>
    </div>
</div>
