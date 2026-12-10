<div>
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="avatar-md flex-shrink-0">
                <div class="avatar-title bg-primary-subtle text-primary rounded-3 fs-4">
                    <i class="ri-mic-line"></i>
                </div>
            </div>
            <div>
                <h5 class="fw-bold mb-0">Gelar Tutur Karya</h5>
                <small class="text-muted">Portal Siswa &bull; {{ config('app.name') }}</small>
            </div>
        </div>

        <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2">
            <a href="{{ route('gtk.dashboard') }}" class="btn btn-sm btn-light rounded-pill px-3">
                <i class="ri-settings-3-line me-1"></i> Admin GTK
            </a>
        </div>
    </div>

    <hr class="my-3">

    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div class="d-flex align-items-center gap-2">
            <div class="avatar-sm flex-shrink-0">
                <div class="avatar-title bg-{{ $jenjang['warna'] ?? 'primary' }}-subtle text-{{ $jenjang['warna'] ?? 'primary' }} rounded-circle fw-bold">
                    {{ strtoupper(substr($siswa['nama'], 0, 1)) }}
                </div>
            </div>
            <div>
                <div class="fw-semibold">{{ $siswa['nama'] }}</div>
                <small class="text-muted">NISN {{ $siswa['nomor_induk'] }} &bull; {{ $jenjang['nama'] ?? $siswa['jenjang_id'] }} {{ $kelas['nama'] ?? $siswa['kelas_id'] }}</small>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-1">
            <a href="{{ route('gtk.portal.dashboard') }}"
                class="btn btn-sm rounded-pill px-3 {{ request()->routeIs('gtk.portal.dashboard') ? 'btn-primary' : 'btn-light' }}">
                <i class="ri-home-4-line me-1"></i> Dashboard
            </a>
            <a href="{{ route('gtk.portal.pilih') }}"
                class="btn btn-sm rounded-pill px-3 {{ request()->routeIs('gtk.portal.pilih') ? 'btn-primary' : 'btn-light' }}">
                <i class="ri-calendar-todo-line me-1"></i> Pilih Jadwal
            </a>
            <a href="{{ route('gtk.portal.jadwal') }}"
                class="btn btn-sm rounded-pill px-3 {{ request()->routeIs('gtk.portal.jadwal') ? 'btn-primary' : 'btn-light' }}">
                <i class="ri-calendar-check-line me-1"></i> Jadwal Saya
            </a>
            <a href="{{ route('gtk.portal.ganti') }}"
                class="btn btn-sm rounded-pill px-3 {{ request()->routeIs('gtk.portal.ganti') ? 'btn-primary' : 'btn-light' }}">
                <i class="ri-arrow-left-right-line me-1"></i> Ganti Jadwal
            </a>
        </div>
    </div>
</div>
