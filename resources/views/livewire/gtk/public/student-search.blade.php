<div>
    <div class="row g-2 g-md-3 align-items-end">
        <div class="col-6 col-md-3">
            <label class="form-label fw-semibold fs-13 mb-1">Jenjang</label>
            <select class="form-select" wire:model="jenjangId">
                <option value="">Semua Jenjang</option>
                @foreach ($jenjangOptions as $item)
                    <option value="{{ $item['id'] }}">{{ $item['nama'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-6 col-md-3">
            <label class="form-label fw-semibold fs-13 mb-1">Kelas <span class="text-muted fw-normal">(opsional)</span></label>
            <select class="form-select" wire:model="kelasId" @if ($jenjangId === '') disabled @endif>
                <option value="">Semua Kelas</option>
                @foreach ($kelasOptions as $item)
                    <option value="{{ $item['id'] }}">{{ $item['nama'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-12 col-md-6">
            <label class="form-label fw-semibold fs-13 mb-1">Nama atau NISN Siswa</label>
            <div class="position-relative">
                <span class="position-absolute top-50 translate-middle-y ms-3 text-muted" style="left: 0;">
                    <i class="ri-search-line"></i>
                </span>
                <input type="search"
                    class="form-control ps-5"
                    placeholder="Contoh: Ahmad atau NISN siswa"
                    wire:model.debounce.400ms="search"
                    autocomplete="off">
            </div>
        </div>
    </div>

    <div class="d-flex align-items-center justify-content-between mt-2">
        <small class="text-muted">
            <i class="ri-information-line me-1"></i>
            Hasil dibatasi. Gunakan kata kunci yang lebih spesifik bila perlu.
        </small>
        <span class="gtk-loading" wire:loading.flex wire:target="search,jenjangId,kelasId">
            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
            Memuat data...
        </span>
    </div>

    @if ($searchError)
        <div class="alert alert-warning border-0 rounded-4 d-flex align-items-start gap-2 mt-3 mb-0">
            <i class="ri-alert-line fs-18 lh-1 mt-1"></i>
            <div class="fs-13">{{ $searchError }}</div>
        </div>
    @endif

    <div class="mt-3" id="gtk-hasil-pencarian">
            @if (! $hasQuery)
                <div class="text-center text-muted py-4 border rounded-4 bg-light-subtle">
                    <i class="ri-user-search-line fs-32 d-block mb-2 text-primary"></i>
                    <div class="fw-semibold text-dark">Mulai pencarian</div>
                    <small>Pilih jenjang/kelas atau ketik minimal 2 karakter nama atau NISN siswa.</small>
                </div>
            @elseif (count($results) === 0)
                <div class="text-center text-muted py-4 border rounded-4 bg-light-subtle">
                    <i class="ri-user-unfollow-line fs-32 d-block mb-2 text-warning"></i>
                    <div class="fw-semibold text-dark">Siswa tidak ditemukan</div>
                    <small>Periksa ejaan nama atau NISN, lalu coba lagi dengan kata kunci lain.</small>
                </div>
            @else
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <small class="text-muted">{{ $total }} siswa ditemukan</small>
                    <small class="text-muted">Menampilkan {{ count($results) }}</small>
                </div>

                <div class="d-flex flex-column gap-2">
                    @foreach ($results as $student)
                        <div class="gtk-card p-3" wire:key="gtk-student-{{ $student['id'] }}">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-sm flex-shrink-0">
                                    <div class="avatar-title bg-{{ $student['jenjang_warna'] }}-subtle text-{{ $student['jenjang_warna'] }} rounded-circle fw-bold">
                                        {{ $student['inisial'] }}
                                    </div>
                                </div>

                                <div class="flex-grow-1 min-w-0">
                                    <div class="fw-semibold text-truncate">{{ $student['nama'] }}</div>
                                    <div class="text-muted fs-12 text-truncate">
                                        <i class="ri-id-card-line me-1"></i>{{ $student['nomor_induk_masked'] }}
                                        &bull; {{ $student['jenjang_nama'] }} {{ $student['kelas_nama'] }}
                                    </div>
                                </div>

                                <button type="button"
                                    class="btn btn-primary btn-pill px-3 flex-shrink-0"
                                    wire:click="selectStudent('{{ $student['id'] }}')"
                                    wire:loading.attr="disabled"
                                    wire:target="selectStudent">
                                    <span wire:loading.remove wire:target="selectStudent">Pilih</span>
                                    <span wire:loading wire:target="selectStudent"><span class="spinner-border spinner-border-sm"></span></span>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($total > count($results))
                    <div class="text-center mt-3">
                        <button type="button" class="btn btn-light btn-pill px-4" wire:click="loadMore" wire:loading.attr="disabled" wire:target="loadMore">
                            <span wire:loading.remove wire:target="loadMore"><i class="ri-arrow-down-circle-line me-1"></i>Muat lebih banyak</span>
                            <span wire:loading wire:target="loadMore"><span class="spinner-border spinner-border-sm me-1"></span>Memuat...</span>
                        </button>
                    </div>
                @endif
            @endif
    </div>

</div>
