<div wire:ignore.self class="modal fade zoomIn" id="DeleteAkuntansiKasBank" tabindex="-1" aria-labelledby="DeleteAkuntansiKasBank" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-bottom">
                <div>
                    <h5 class="fw-bold mb-1">
                        Hapus Rekening Kas &amp; Bank
                    </h5>
                    <small class="text-muted">
                        Konfirmasi penghapusan rekening.
                    </small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center py-2">
                    <div class="avatar-md mx-auto mb-3">
                        <div class="avatar-title bg-danger-subtle text-danger rounded-circle fs-24">
                            <i class="ri-delete-bin-5-line"></i>
                        </div>
                    </div>
                    <p class="mb-1">
                        Apakah Anda yakin ingin menghapus rekening berikut?
                    </p>
                    <p class="fw-semibold mb-1">
                        {{ $kode_rekening }} - {{ $nama_rekening }}
                    </p>
                    <small class="text-muted">
                        Rekening akan dihapus sementara (soft delete). Rekening yang sudah
                        digunakan pada jurnal tidak dapat dihapus.
                    </small>
                </div>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    Batal
                </button>
                <button type="button" class="btn btn-danger" wire:click.prevent="deleteAkuntansiKasBank" wire:target="deleteAkuntansiKasBank" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="deleteAkuntansiKasBank">
                        <i class="ri-delete-bin-5-line align-middle me-1"></i> Hapus
                    </span>
                    <span wire:loading wire:target="deleteAkuntansiKasBank">
                        <span class="spinner-border spinner-border-sm me-1"></span>
                        Menghapus...
                    </span>
                </button>
            </div>
        </div>
    </div>
</div>
