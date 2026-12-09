<div>
    <div wire:ignore.self class="modal fade" id="ModalDetailPemesanan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header border-bottom">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm flex-shrink-0">
                            <div class="avatar-title bg-info-subtle text-info rounded-circle fs-20">
                                <i class="ri-file-info-line"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Detail Pemesanan</h5>
                            <small class="text-muted">#{{ $detail->gtk_pemesanan_id ?? '-' }}</small>
                        </div>
                    </div>
                    <button type="button" class="btn btn-light btn-icon rounded-circle ms-auto" data-bs-dismiss="modal">
                        <i class="ri-close-line fs-18"></i>
                    </button>
                </div>

                <div class="modal-body">
                    @if ($detail)
                        @php
                            $sesi = $detail->gtk_jadwal?->gtk_sesi;
                            $periode = $sesi?->gtk_periode_jenjang;
                        @endphp
                        <div class="mb-3">
                            <h6 class="fw-bold mb-1">{{ $detail->ms_siswa?->nama_siswa ?? 'Siswa #'.$detail->ms_siswa_id }}</h6>
                            <small class="text-muted">
                                {{ $detail->ms_siswa?->nisn ?: '-' }}
                                &bull; {{ $periode?->ms_jenjang?->nama_jenjang ?? '-' }}
                                &bull; {{ $detail->gtk_jadwal?->ms_kelas?->nama_kelas ?? '-' }}
                            </small>
                        </div>

                        <div class="row g-3">
                            <div class="col-6">
                                <div class="border rounded-3 p-3 h-100">
                                    <small class="text-muted d-block">Kegiatan</small>
                                    <span class="fw-semibold">{{ $detail->gtk_kegiatan?->nama_kegiatan ?? '-' }}</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="border rounded-3 p-3 h-100">
                                    <small class="text-muted d-block">Status</small>
                                    <span class="fw-semibold">{{ ucfirst(strtolower($detail->status ?? '')) ?: 'Lainnya' }}</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="border rounded-3 p-3 h-100">
                                    <small class="text-muted d-block">Tanggal</small>
                                    <span class="fw-semibold">{{ $sesi?->tanggal?->locale('id')->translatedFormat('l, d F Y') ?? '-' }}</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="border rounded-3 p-3 h-100">
                                    <small class="text-muted d-block">Sesi dan Jam</small>
                                    <span class="fw-semibold">
                                        {{ $sesi ? 'Sesi '.$sesi->urutan : '-' }}
                                        @if ($sesi)
                                            ({{ substr($sesi->jam_mulai, 0, 5) }} - {{ substr($sesi->jam_selesai, 0, 5) }})
                                        @endif
                                    </span>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="border rounded-3 p-3">
                                    <small class="text-muted d-block">Waktu Pemesanan</small>
                                    <span class="fw-semibold">{{ $detail->dipesan_pada?->locale('id')->translatedFormat('d M Y H:i') ?? '-' }}</span>
                                </div>
                            </div>
                        </div>

                        @if ($detail->gtk_riwayat_pemesanan->isNotEmpty())
                            <div class="mt-4">
                                <h6 class="fw-semibold mb-2">Riwayat Perubahan</h6>
                                <ul class="list-group list-group-flush">
                                    @foreach ($detail->gtk_riwayat_pemesanan as $riwayat)
                                        <li class="list-group-item px-0">
                                            <div class="d-flex justify-content-between gap-3">
                                                <span class="fw-medium">{{ ucfirst(strtolower($riwayat->aksi)) }}</span>
                                                <small class="text-muted">{{ $riwayat->created_at?->locale('id')->translatedFormat('d M Y H:i') ?? '-' }}</small>
                                            </div>
                                            @if ($riwayat->keterangan)
                                                <small class="text-muted">{{ $riwayat->keterangan }}</small>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    @else
                        <div class="text-center text-muted py-4">Data pemesanan tidak ditemukan.</div>
                    @endif
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>
