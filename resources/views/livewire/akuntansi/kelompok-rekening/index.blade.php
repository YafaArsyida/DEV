<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-header border-bottom">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4">

            {{-- TITLE --}}
            <div class="d-flex align-items-center gap-3 flex-grow-1">
                <div class="avatar-sm flex-shrink-0">
                    <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-20">
                        <i class="ri-list-check-2"></i>
                    </div>
                </div>

                <div>
                    <h5 class="fw-bold mb-1">
                        Akuntansi Kelompok Rekening
                    </h5>
                    <small class="text-muted">
                        Kelola kelompok rekening akuntansi.
                    </small>
                </div>
            </div>

            {{-- ACTION --}}
            {{--
            <div class="d-flex gap-2 flex-wrap">
                <button type="button"
                    data-bs-toggle="modal"
                    id="create-btn"
                    data-bs-target="#CreateKelompokRekening"
                    wire:click.prevent="$emit('CreateKelompokRekening')"
                    class="btn btn-primary rounded-pill px-4 d-inline-flex align-items-center gap-2">
                    <i class="ri-play-list-add-line"></i>
                    <span>Kelompok Rekening Baru</span>
                </button>
            </div>
            --}}

        </div>
    </div>
    <div class="card-body">
        <div class="row g-3 mb-3">
            <div class="col-xxl-12 col-sm-12">
                <div class="search-box">
                    <input type="text" class="form-control search" wire:model.debounce.300ms="search" placeholder="cari nama, deskripsi atau lainnya...">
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
                            {{-- <th class="text-center" width="50px">Hapus</th> --}}
                            <th>Kelompok Rekening</th>
                            {{-- <th class="text-center">Aksi</th> --}}
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($kelompok as $item)
                            <tr>
                                {{-- NOMOR --}}
                                <td class="text-center">
                                    {{ $loop->iteration }}
                                </td>

                                {{-- HAPUS --}}
                                {{--
                                <td class="text-center">
                                    <a href="#DeleteKelompokRekening"
                                        data-bs-toggle="modal"
                                        class="text-danger d-inline-block remove-item-btn"
                                        wire:click.prevent="$emit('confirmDelete', {{ $item->akuntansi_kelompok_rekening_id }})"
                                        data-bs-trigger="hover"
                                        data-bs-placement="top"
                                        title="Hapus Kelompok Rekening">
                                        <i class="ri-delete-bin-5-fill fs-14"></i>
                                    </a>
                                </td>
                                --}}

                                {{-- KELOMPOK REKENING --}}
                                <td>
                                    <div class="fw-semibold">
                                        {{ $item->nama_kelompok_rekening }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $item->deskripsi ?? '' }}
                                    </small>
                                </td>

                                {{-- AKSI --}}
                                {{--
                                <td class="text-center">
                                    <ul class="list-inline hstack gap-2 mb-0 justify-content-center">
                                        <li class="list-inline-item">
                                            <a href="#EditKelompokRekening"
                                                data-bs-toggle="modal"
                                                class="btn btn-soft-primary btn-sm rounded-pill px-3"
                                                wire:click.prevent="$emit('loadDataKelompokRekening', {{ $item->akuntansi_kelompok_rekening_id }})">
                                                <i class="ri-quill-pen-line me-1"></i>
                                                Edit
                                            </a>
                                        </li>
                                    </ul>
                                </td>
                                --}}
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2">
                                    <div class="noresult text-center py-4">
                                        <lord-icon
                                            src="https://cdn.lordicon.com/msoeawqm.json"
                                            trigger="loop"
                                            colors="primary:#405189,secondary:#08a88a"
                                            style="width:75px;height:75px">
                                        </lord-icon>

                                        <h5 class="mt-2">
                                            Maaf, Tidak Ada Data yang Ditemukan
                                        </h5>

                                        <p class="text-muted mb-0">
                                            Kami telah mencari keseluruhan data,
                                            namun tidak ditemukan hasil yang sesuai.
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