<div>
    <div wire:ignore.self class="modal fade" id="ModalCancelPemesanan" tabindex="-1" aria-labelledby="cancelPemesananLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                {{-- CLOSE BUTTON --}}
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn btn-light btn-icon rounded-circle ms-auto"
                        data-bs-dismiss="modal" aria-label="Close">
                        <i class="ri-close-line fs-18"></i>
                    </button>
                </div>

                {{-- BODY --}}
                <div class="modal-body px-4 pb-5 pt-2 text-center">
                    {{-- ICON --}}
                    <div class="mb-4">
                        <div class="avatar-xl mx-auto">
                            <div class="avatar-title bg-danger-subtle text-danger rounded-circle">
                                <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json"
                                    trigger="loop" colors="primary:#dc3545,secondary:#dc3545"
                                    style="width:70px;height:70px">
                                </lord-icon>
                            </div>
                        </div>
                    </div>

                    {{-- TITLE --}}
                    <div class="mb-2">
                        <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill mb-3">
                            Konfirmasi Pembatalan
                        </span>

                        <h3 class="fw-bold mb-2" id="cancelPemesananLabel">
                            Batalkan Pemesanan
                        </h3>

                        <p class="text-muted mb-0 lh-lg px-lg-4">
                            Pemesanan akan dibatalkan dan slot jadwal akan dikosongkan. Tindakan ini tidak dapat dibatalkan.
                        </p>
                    </div>

                    @if ($booking)
                        @php
                            $sesi = $booking->gtk_jadwal?->gtk_sesi;
                        @endphp

                        {{-- DATA PEMESANAN --}}
                        <div class="border rounded-4 p-3 mt-4 text-start">
                            <div class="fw-semibold">
                                {{ $booking->ms_siswa?->nama_siswa ?? 'Siswa #'.$booking->ms_siswa_id }}
                            </div>
                            <small class="text-muted d-block">
                                {{ $booking->ms_siswa?->nisn ?: '-' }}
                                &bull; {{ $booking->gtk_jadwal?->ms_kelas?->nama_kelas ?? '-' }}
                            </small>
                            <div class="fs-13 mt-2">
                                {{ $sesi?->tanggal?->locale('id')->translatedFormat('l, d M Y') ?? '-' }}
                                &bull; {{ $sesi ? 'Sesi '.$sesi->urutan : '-' }}
                                @if ($sesi)
                                    ({{ substr($sesi->jam_mulai, 0, 5) }} - {{ substr($sesi->jam_selesai, 0, 5) }})
                                @endif
                            </div>
                        </div>

                        {{-- WARNING --}}
                        <div class="alert alert-light border rounded-4 text-start mt-4 mb-0">
                            <div class="d-flex align-items-start gap-3">
                                <div class="flex-shrink-0">
                                    <i class="ri-error-warning-line text-warning fs-20"></i>
                                </div>

                                <div>
                                    <h6 class="fw-semibold mb-1">Perhatian</h6>
                                    <p class="text-muted mb-0 fs-13">
                                        Setelah dibatalkan, siswa harus melakukan pemesanan ulang untuk mendapatkan jadwal baru.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-light border rounded-4 text-start mt-4 mb-0">
                            <div class="d-flex align-items-start gap-3">
                                <div class="flex-shrink-0">
                                    <i class="ri-information-line text-muted fs-20"></i>
                                </div>

                                <div>
                                    <h6 class="fw-semibold mb-1">Data tidak ditemukan</h6>
                                    <p class="text-muted mb-0 fs-13">
                                        Data pemesanan tidak tersedia untuk dibatalkan.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- FOOTER --}}
                <div class="modal-footer border-0 pt-0 px-4 pb-4 justify-content-center">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="ri-close-line me-1"></i>
                        Batal
                    </button>

                    <button type="button" class="btn btn-danger rounded-pill px-4"
                        wire:click="confirm" wire:loading.attr="disabled" wire:target="confirm"
                        {{ ! $booking ? 'disabled' : '' }}>
                        <span wire:loading.remove wire:target="confirm">
                            <i class="ri-delete-bin-6-line me-1"></i>
                            Ya, Batalkan
                        </span>
                        <span wire:loading wire:target="confirm">
                            <span class="spinner-border spinner-border-sm me-1"></span>
                            Membatalkan...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
