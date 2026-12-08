
<div class="flex-grow-1">
    <div class="d-flex align-items-center gap-3">
        <div class="avatar-md flex-shrink-0">
            <div class="avatar-title bg-primary-subtle text-primary rounded-3 fs-3">
                <i class="ri-time-line"></i>
            </div>
        </div>

        <div>
            <h5 class="fw-bold mb-1">{{ $heading }}</h5>

            @if (! $selectedTahunAjar || ! $selectedJenjang)
                <p class="text-muted mb-0">
                    Pilih tahun ajar dan jenjang untuk melihat informasi periode jenjang.
                </p>
            @elseif ($periodes->isEmpty())
                <p class="text-muted mb-0">
                    Belum ada periode jenjang pada kegiatan tahun ajar ini.
                </p>
            @else
                @foreach ($periodes as $periode)
                    <div class="{{ $loop->first ? '' : 'mt-2' }}">
                        <p class="text-muted mb-0">
                            {{ $periode->ms_jenjang->nama_jenjang ?? '-' }}
                            <span class="text-muted fw-normal">&middot;</span>
                            {{ $periode->gtk_kegiatan->nama_kegiatan ?? '-' }}
                        </p>

                        <div class="small text-muted">
                            {{ $periode->tanggal_mulai?->locale('id')->translatedFormat('d F Y') ?? '-' }}
                            s.d.
                            {{ $periode->tanggal_selesai?->locale('id')->translatedFormat('d F Y') ?? '-' }}
                            <span class="mx-1">&middot;</span>
                            {{ $periode->gtk_sesi_count }} sesi
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</div>
