<div class="app-menu navbar-menu">
    <div class="navbar-brand-box">
        <a href="{{ route('gtk.dashboard') }}" class="logo logo-dark">
            <span class="logo-sm">
                <span class="fw-bold fs-5">GTK</span>
            </span>
            <span class="logo-lg">
                <span class="fw-bold fs-4">Gelar Tutur Karya</span>
            </span>
        </a>
        <a href="{{ route('gtk.dashboard') }}" class="logo logo-light">
            <span class="logo-sm">
                <span class="fw-bold fs-5">GTK</span>
            </span>
            <span class="logo-lg">
                <span class="fw-bold fs-4">Gelar Tutur Karya</span>
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid" style="max-width: 100%">
            <div id="two-column-menu"></div>

            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title">
                    <span>Ringkasan</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('gtk.dashboard') }}"
                        class="nav-link menu-link {{ request()->routeIs('gtk.dashboard') ? 'active' : '' }}">
                        <i class="ri-dashboard-3-line"></i>
                        <span>Dashboard GTK</span>
                    </a>
                </li>

                <li class="menu-title">
                    <span>Master &amp; Pengaturan</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('gtk.kegiatan') }}"
                        class="nav-link menu-link {{ request()->routeIs('gtk.kegiatan') ? 'active' : '' }}">
                        <i class="ri-calendar-event-line"></i>
                        <span>GTK Kegiatan</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('gtk.periode') }}"
                        class="nav-link menu-link {{ request()->routeIs('gtk.periode') ? 'active' : '' }}">
                        <i class="ri-calendar-2-line"></i>
                        <span>Periode Jenjang</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('gtk.sesi') }}"
                        class="nav-link menu-link {{ request()->routeIs('gtk.sesi') ? 'active' : '' }}">
                        <i class="ri-time-line"></i>
                        <span>Pengaturan Sesi</span>
                    </a>
                </li>

                <li class="menu-title">
                    <span>Penjadwalan</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('gtk.jadwal') }}"
                        class="nav-link menu-link {{ request()->routeIs('gtk.jadwal') ? 'active' : '' }}">
                        <i class="ri-magic-line"></i>
                        <span>Generator Jadwal</span>
                        <span class="badge bg-primary-subtle text-primary ms-1 fs-10">Auto</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('gtk.monitoring') }}"
                        class="nav-link menu-link {{ request()->routeIs('gtk.monitoring') ? 'active' : '' }}">
                        <i class="ri-calendar-check-line"></i>
                        <span>Monitoring Jadwal</span>
                    </a>
                </li>

                <li class="menu-title">
                    <span>Pemesanan</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('gtk.pemesanan') }}"
                        class="nav-link menu-link {{ request()->routeIs('gtk.pemesanan') ? 'active' : '' }}">
                        <i class="ri-file-list-3-line"></i>
                        <span>Data Pemesanan</span>
                    </a>
                </li>

                {{-- <li class="nav-item">
                    <a href="{{ route('gtk.riwayat') }}"
                        class="nav-link menu-link {{ request()->routeIs('gtk.riwayat') ? 'active' : '' }}">
                        <i class="ri-history-line"></i>
                        <span>Riwayat Aktivitas</span>
                    </a>
                </li> --}}

                <li class="menu-title">
                    <span>Laporan</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('gtk.rekap') }}"
                        class="nav-link menu-link {{ request()->routeIs('gtk.rekap*') ? 'active' : '' }}">
                        <i class="ri-file-chart-line"></i>
                        <span>Rekapitulasi</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('gtk.laporan.jadwal-kelas') }}"
                        class="nav-link menu-link {{ request()->routeIs('gtk.laporan.jadwal-kelas*') ? 'active' : '' }}">
                        <i class="ri-calendar-todo-line"></i>
                        <span>Jadwal per Kelas</span>
                    </a>
                </li>

                <li class="menu-title">
                    <span>Portal</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('gtk.portal.dashboard') }}"
                        class="nav-link menu-link {{ request()->routeIs('gtk.portal.*') ? 'active' : '' }}">
                        <i class="ri-user-smile-line"></i>
                        <span>Portal Siswa</span>
                        <span class="badge bg-warning-subtle text-warning ms-1 fs-10">Demo</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="sidebar-background"></div>
</div>
