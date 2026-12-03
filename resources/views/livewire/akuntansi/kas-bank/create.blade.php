<div wire:ignore.self class="modal fade zoomIn" id="CreateAkuntansiKasBank" tabindex="-1" aria-labelledby="CreateAkuntansiKasBank" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-bottom">
                <div>
                    <h5 class="fw-bold mb-1">
                        Tambah Rekening Kas &amp; Bank
                    </h5>
                    <small class="text-muted">
                        Lengkapi informasi berikut untuk menambahkan rekening kas/bank baru.
                    </small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="close-modal"></button>
            </div>
            <form wire:submit.prevent="save">
                <div class="modal-body">
                    <div class="alert alert-info border-0 rounded-4 fs-13 mb-3">
                        <i class="ri-information-line align-middle me-1"></i>
                        Tipe akun otomatis diisi
                        <span class="fw-semibold">Kas &amp; Bank</span>.
                    </div>

                    <div class="row g-3">
                        <div class="col-lg-8">
                            <label for="nama_rekening" class="form-label">Nama Rekening <span class="text-danger">*</span></label>
                            <input type="text" wire:model.defer="nama_rekening" id="nama_rekening" class="form-control" placeholder="Contoh: Bank BSI Yayasan" />
                            @error('nama_rekening')
                                <footer class="text-danger mt-0">{{ $message }}</footer>
                            @enderror
                        </div>
                        <div class="col-lg-4">
                            <label for="posisi_normal" class="form-label">Posisi Normal <span class="text-danger">*</span></label>
                            <select id="posisi_normal" wire:model.defer="posisi_normal" class="form-select">
                                <option value="debit">Debit</option>
                                <option value="kredit">Kredit</option>
                            </select>
                            @error('posisi_normal')
                                <footer class="text-danger mt-0">{{ $message }}</footer>
                            @enderror
                        </div>
                        <div class="col-lg-6">
                            <label for="kode_rekening" class="form-label">Kode Rekening <span class="text-danger">*</span></label>
                            <input type="text" wire:model.defer="kode_rekening" id="kode_rekening" class="form-control" placeholder="Contoh: 1-1104" />
                            @error('kode_rekening')
                                <footer class="text-danger mt-0">{{ $message }}</footer>
                            @enderror
                        </div>
                        <div class="col-lg-6">
                            <label for="akuntansi_kelompok_rekening_id" class="form-label">Kelompok Rekening <span class="text-danger">*</span></label>
                            <select id="akuntansi_kelompok_rekening_id" wire:model.defer="akuntansi_kelompok_rekening_id" class="form-select">
                                <option value="">Pilih Kelompok</option>
                                @foreach ($select_kelompok as $item)
                                    <option value="{{ $item->akuntansi_kelompok_rekening_id }}">
                                        {{ $item->nama_kelompok_rekening }}
                                    </option>
                                @endforeach
                            </select>
                            @error('akuntansi_kelompok_rekening_id')
                                <footer class="text-danger mt-0">{{ $message }}</footer>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea wire:model.defer="deskripsi" id="deskripsi" rows="2" class="form-control" placeholder="Catatan tambahan (opsional)"></textarea>
                            @error('deskripsi')
                                <footer class="text-danger mt-0">{{ $message }}</footer>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <a href="javascript:void(0);" class="btn btn-link link-success shadow-none fw-medium" data-bs-dismiss="modal">
                        <i class="ri-close-line me-1 align-middle"></i> Tutup
                    </a>
                    <button type="submit" class="btn btn-primary" wire:target="save" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="save">
                            <i class="ri-save-line align-middle me-1"></i> Simpan
                        </span>
                        <span wire:loading wire:target="save">
                            <span class="spinner-border spinner-border-sm me-1"></span>
                            Menyimpan...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
