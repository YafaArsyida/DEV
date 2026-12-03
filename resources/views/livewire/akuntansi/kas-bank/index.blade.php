<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-header border-bottom">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4">

            {{-- TITLE --}}
            <div class="d-flex align-items-center gap-3 flex-grow-1">
                <div class="avatar-sm flex-shrink-0">
                    <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                        <i class="ri-wallet-3-line"></i>
                    </div>
                </div>

                <div>
                    <h5 class="fw-bold mb-1">
                        Akun Kas &amp; Bank
                    </h5>
                    <small class="text-muted">
                        Daftar rekening kas dan bank yang terdaftar pada bagan akun (COA).
                    </small>
                </div>
            </div>

            {{-- ACTION --}}
            <div class="d-flex gap-2 flex-wrap">
                <button type="button"
                    data-bs-toggle="modal"
                    data-bs-target="#CreateAkuntansiKasBank"
                    wire:click.prevent="$emit('CreateAkuntansiKasBank')"
                    class="btn btn-primary rounded-pill px-4 d-inline-flex align-items-center gap-2">
                    <i class="ri-play-list-add-line"></i>
                    <span>Rekening Baru</span>
                </button>
            </div>

        </div>
    </div>
    <div class="card-body">
        <div class="row g-3 mb-3">
            <div class="col-xxl-6 col-sm-8">
                <div class="search-box">
                    <input type="text" class="form-control search" wire:model.debounce.300ms="search" placeholder="Cari kode atau nama rekening...">
                    <i class="ri-search-line search-icon"></i>
                </div>
            </div>
        </div>
        <!--end row-->
        <div wire:loading.delay wire:target="search"
            class="text-muted small mb-3">
            <span class="spinner-border spinner-border-sm me-1"></span>
            Memuat data...
        </div>

        <div class="live-preview">
            <div class="table-responsive">
                <table class="table table-hover table-nowrap align-middle">
                    <thead class="table-light">
                        <tr class="text-uppercase">
                            <th class="text-center" width="50px">No</th>
                            <th>Kode Rekening</th>
                            <th>Nama Rekening</th>
                            <th class="text-center">Kelompok Rekening</th>
                            <th class="text-center">Posisi Normal</th>
                            <th>Deskripsi</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($rekening as $item)
                            @php
                                $posisi = strtolower($item->posisi_normal ?? '');
                                $tonePosisi = $posisi === 'kredit' ? 'danger' : 'success';
                            @endphp
                            <tr>
                                {{-- NOMOR --}}
                                <td class="text-center">
                                    {{ $loop->iteration }}
                                </td>

                                {{-- KODE REKENING --}}
                                <td>
                                    <span class="badge bg-light text-body border">{{ $item->kode_rekening }}</span>
                                </td>

                                {{-- NAMA REKENING --}}
                                <td>
                                    <div class="fw-semibold">
                                        {{ $item->nama_rekening }}
                                    </div>
                                </td>

                                {{-- KELOMPOK REKENING --}}
                                <td class="text-center">
                                    <div class="fw-medium">
                                        {{ $item->akuntansi_kelompok_rekening->nama_kelompok_rekening ?? '-' }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $item->tipe_akun ?? 'Tidak Diketahui' }}
                                    </small>
                                </td>

                                {{-- POSISI NORMAL --}}
                                <td class="text-center">
                                    <span class="badge bg-{{ $tonePosisi }}-subtle text-{{ $tonePosisi }} text-uppercase">
                                        {{ $item->posisi_normal }}
                                    </span>
                                </td>

                                {{-- DESKRIPSI --}}
                                <td>
                                    <small class="text-muted">{{ $item->deskripsi ?: '-' }}</small>
                                </td>

                                {{-- AKSI --}}
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <a href="#DetailAkuntansiKasBank"
                                            data-bs-toggle="modal"
                                            wire:click.prevent="$emit('detailAkuntansiKasBank', {{ $item->akuntansi_rekening_id }})"
                                            class="btn btn-sm btn-soft-info rounded-pill px-2"
                                            data-bs-trigger="hover"
                                            data-bs-placement="top"
                                            title="Detail rekening">
                                            <i class="ri-eye-line"></i>
                                        </a>
                                        <a href="#EditAkuntansiKasBank"
                                            data-bs-toggle="modal"
                                            wire:click.prevent="$emit('loadDataAkuntansiKasBank', {{ $item->akuntansi_rekening_id }})"
                                            class="btn btn-sm btn-soft-primary rounded-pill px-2"
                                            data-bs-trigger="hover"
                                            data-bs-placement="top"
                                            title="Edit rekening">
                                            <i class="ri-quill-pen-line"></i>
                                        </a>
                                        <a href="#DeleteAkuntansiKasBank"
                                            data-bs-toggle="modal"
                                            wire:click.prevent="$emit('confirmDeleteAkuntansiKasBank', {{ $item->akuntansi_rekening_id }})"
                                            class="btn btn-sm btn-soft-danger rounded-pill px-2"
                                            data-bs-trigger="hover"
                                            data-bs-placement="top"
                                            title="Hapus rekening">
                                            <i class="ri-delete-bin-5-line"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="noresult text-center py-4">
                                        <lord-icon
                                            src="https://cdn.lordicon.com/msoeawqm.json"
                                            trigger="loop"
                                            colors="primary:#405189,secondary:#08a88a"
                                            style="width:75px;height:75px">
                                        </lord-icon>

                                        @if ($search)
                                            <h5 class="mt-2">
                                                Maaf, Tidak Ada Data yang Ditemukan
                                            </h5>

                                            <p class="text-muted mb-0">
                                                Kami telah mencari keseluruhan data,
                                                namun tidak ditemukan hasil yang sesuai.
                                            </p>
                                        @else
                                            <h5 class="mt-2">
                                                Belum Ada Rekening Kas atau Bank
                                            </h5>

                                            <p class="text-muted mb-0">
                                                Rekening dengan tipe akun
                                                <span class="fw-semibold">Kas &amp; Bank</span>
                                                belum tersedia pada bagan akun.
                                            </p>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <div class="card-footer bg-light-subtle border-top">
        <p class="fs-12 text-muted mb-0">
            <i class="ri-information-line align-middle me-1"></i>
            Setiap kas/bank memiliki akun COA sendiri sehingga mutasi dan buku besar dapat ditelusuri per rekening.
        </p>
    </div>
</div>
