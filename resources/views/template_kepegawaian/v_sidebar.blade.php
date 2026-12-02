<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <a href="{{ route('kepegawaian.dashboard') }}" class="logo logo-dark">
            <span class="logo-sm">
                <span class="fw-bold fs-5">HR</span>
            </span>
            <span class="logo-lg">
                <span class="fw-bold fs-4">Kepegawaian</span>
            </span>
        </a>
        <a href="{{ route('kepegawaian.dashboard') }}" class="logo logo-light">
            <span class="logo-sm">
                <span class="fw-bold fs-5">HR</span>
            </span>
            <span class="logo-lg">
                <span class="fw-bold fs-4">Kepegawaian</span>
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

                {{-- RINGKASAN --}}
                <li class="menu-title">
                    <span>Ringkasan</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('kepegawaian.dashboard') }}"
                        class="nav-link menu-link {{ request()->routeIs('kepegawaian.dashboard') ? 'active' : '' }}">
                        <i class="ri-dashboard-3-line"></i>
                        <span data-key="t-dashboard-kepegawaian">Dashboard</span>
                    </a>
                </li>

                {{-- DATA MASTER --}}
                <li class="menu-title">
                    <span>Data Master</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('kepegawaian.pegawai.index') }}"
                        class="nav-link menu-link {{ request()->routeIs('kepegawaian.pegawai.*') ? 'active' : '' }}">
                        <i class="ri-team-line"></i>
                        <span data-key="t-data-pegawai">Data Pegawai</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('kepegawaian.jabatan.index') }}"
                        class="nav-link menu-link {{ request()->routeIs('kepegawaian.jabatan.*') ? 'active' : '' }}">
                        <i class="ri-briefcase-4-line"></i>
                        <span data-key="t-jabatan">Jabatan</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('kepegawaian.unit-kerja.index') }}"
                        class="nav-link menu-link {{ request()->routeIs('kepegawaian.unit-kerja.*') ? 'active' : '' }}">
                        <i class="ri-building-4-line"></i>
                        <span data-key="t-unit-kerja">Unit Kerja</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('kepegawaian.status.index') }}"
                        class="nav-link menu-link {{ request()->routeIs('kepegawaian.status.*') ? 'active' : '' }}">
                        <i class="ri-shield-user-line"></i>
                        <span data-key="t-status-kepegawaian">Status Kepegawaian</span>
                    </a>
                </li>

                {{-- ADMINISTRASI --}}
                <li class="menu-title">
                    <span>Administrasi</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('kepegawaian.dokumen.index') }}"
                        class="nav-link menu-link {{ request()->routeIs('kepegawaian.dokumen.*') ? 'active' : '' }}">
                        <i class="ri-folder-2-line"></i>
                        <span data-key="t-dokumen-pegawai">Dokumen Pegawai</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('kepegawaian.riwayat.index') }}"
                        class="nav-link menu-link {{ request()->routeIs('kepegawaian.riwayat.*') ? 'active' : '' }}">
                        <i class="ri-history-line"></i>
                        <span data-key="t-riwayat-kepegawaian">Riwayat Kepegawaian</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('kepegawaian.kontrak.index') }}"
                        class="nav-link menu-link {{ request()->routeIs('kepegawaian.kontrak.*') ? 'active' : '' }}">
                        <i class="ri-file-paper-2-line"></i>
                        <span data-key="t-kontrak-kerja">Kontrak Kerja</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('kepegawaian.cuti.index') }}"
                        class="nav-link menu-link {{ request()->routeIs('kepegawaian.cuti.*') ? 'active' : '' }}">
                        <i class="ri-calendar-event-line"></i>
                        <span data-key="t-cuti-izin">Cuti &amp; Izin</span>
                    </a>
                </li>

                {{-- KEHADIRAN --}}
                <li class="menu-title">
                    <span>Kehadiran</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('kepegawaian.presensi.index') }}"
                        class="nav-link menu-link {{ request()->routeIs('kepegawaian.presensi.index') ? 'active' : '' }}">
                        <i class="ri-fingerprint-line"></i>
                        <span data-key="t-presensi-pegawai">Presensi Pegawai</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('kepegawaian.presensi.rekap') }}"
                        class="nav-link menu-link {{ request()->routeIs('kepegawaian.presensi.rekap') ? 'active' : '' }}">
                        <i class="ri-file-chart-2-line"></i>
                        <span data-key="t-rekap-kehadiran">Rekapitulasi Kehadiran</span>
                    </a>
                </li>

                {{-- PENGGAJIAN --}}
                <li class="menu-title">
                    <span>Penggajian</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('kepegawaian.penggajian.dashboard') }}"
                        class="nav-link menu-link {{ request()->routeIs('kepegawaian.penggajian.dashboard') ? 'active' : '' }}">
                        <i class="ri-wallet-3-line"></i>
                        <span data-key="t-dashboard-penggajian">Dashboard Penggajian</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('kepegawaian.penggajian.komponen') }}"
                        class="nav-link menu-link {{ request()->routeIs('kepegawaian.penggajian.komponen') ? 'active' : '' }}">
                        <i class="ri-list-settings-line"></i>
                        <span data-key="t-komponen-gaji">Komponen Gaji</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('kepegawaian.penggajian.pengaturan') }}"
                        class="nav-link menu-link {{ request()->routeIs('kepegawaian.penggajian.pengaturan') ? 'active' : '' }}">
                        <i class="ri-user-settings-line"></i>
                        <span data-key="t-pengaturan-gaji">Pengaturan Gaji Pegawai</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('kepegawaian.penggajian.proses') }}"
                        class="nav-link menu-link {{ request()->routeIs('kepegawaian.penggajian.proses') ? 'active' : '' }}">
                        <i class="ri-play-circle-line"></i>
                        <span data-key="t-proses-penggajian">Proses Penggajian</span>
                        <span class="badge bg-warning-subtle text-warning ms-1 fs-10">Demo</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('kepegawaian.penggajian.riwayat') }}"
                        class="nav-link menu-link {{ request()->routeIs('kepegawaian.penggajian.riwayat') ? 'active' : '' }}">
                        <i class="ri-history-line"></i>
                        <span data-key="t-riwayat-penggajian">Riwayat Penggajian</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('kepegawaian.penggajian.slip') }}"
                        class="nav-link menu-link {{ request()->routeIs('kepegawaian.penggajian.slip') ? 'active' : '' }}">
                        <i class="ri-file-text-line"></i>
                        <span data-key="t-slip-gaji">Slip Gaji</span>
                    </a>
                </li>

                {{-- LAPORAN --}}
                <li class="menu-title">
                    <span>Laporan</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('kepegawaian.laporan.pegawai') }}"
                        class="nav-link menu-link {{ request()->routeIs('kepegawaian.laporan.pegawai') ? 'active' : '' }}">
                        <i class="ri-file-user-line"></i>
                        <span data-key="t-laporan-data-pegawai">Laporan Data Pegawai</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('kepegawaian.laporan.presensi') }}"
                        class="nav-link menu-link {{ request()->routeIs('kepegawaian.laporan.presensi') ? 'active' : '' }}">
                        <i class="ri-file-list-3-line"></i>
                        <span data-key="t-laporan-kehadiran">Laporan Kehadiran</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('kepegawaian.laporan.penggajian') }}"
                        class="nav-link menu-link {{ request()->routeIs('kepegawaian.laporan.penggajian') ? 'active' : '' }}">
                        <i class="ri-file-chart-line"></i>
                        <span data-key="t-laporan-penggajian">Laporan Penggajian</span>
                    </a>
                </li>

            </ul>
        </div>
    </div>

    <div class="sidebar-background"></div>
</div>
