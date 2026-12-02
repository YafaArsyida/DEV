<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <!-- Dark Logo-->
        <a href="{{ route('akuntansi.dashboard') }}" class="logo logo-dark">
            <span class="logo-sm">
                <span class="fw-bold fs-5">Akun</span>
            </span>
            <span class="logo-lg">
                <span class="fw-bold fs-4">Akuntansi</span>
            </span>
        </a>
        <!-- Light Logo-->
        <a href="{{ route('akuntansi.dashboard') }}" class="logo logo-light">
            <span class="logo-sm">
                <span class="fw-bold fs-5">Akun</span>
            </span>
            <span class="logo-lg">
                <span class="fw-bold fs-4">Akuntansi</span>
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
                    <a href="{{ route('akuntansi.dashboard') }}"
                        class="nav-link menu-link {{ request()->routeIs('akuntansi.dashboard') ? 'active' : '' }}">
                        <i class="ri-dashboard-3-line"></i>
                        <span data-key="t-dashboard-akuntansi">Dashboard Akuntansi</span>
                    </a>
                </li>

                {{-- KAS & BANK (DEMO) --}}
                <li class="menu-title">
                    <span>Kas &amp; Bank</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akuntansi.kas-bank.ringkasan') }}"
                        class="nav-link menu-link {{ request()->routeIs('akuntansi.kas-bank.ringkasan') ? 'active' : '' }}">
                        <i class="mdi mdi-chart-box-outline"></i>
                        <span data-key="t-ringkasan-saldo">Ringkasan Saldo</span>
                        <span class="badge bg-warning-subtle text-warning ms-1 fs-10">Demo</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akuntansi.kas-bank.index') }}"
                        class="nav-link menu-link {{ request()->routeIs('akuntansi.kas-bank.index') ? 'active' : '' }}">
                        <i class="ri-safe-2-line"></i>
                        <span data-key="t-daftar-kas-bank">Daftar Kas &amp; Bank</span>
                        <span class="badge bg-warning-subtle text-warning ms-1 fs-10">Demo</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akuntansi.kas-bank.mutasi') }}"
                        class="nav-link menu-link {{ request()->routeIs('akuntansi.kas-bank.mutasi') ? 'active' : '' }}">
                        <i class="ri-exchange-funds-line"></i>
                        <span data-key="t-mutasi-kas-bank">Mutasi Kas &amp; Bank</span>
                        <span class="badge bg-warning-subtle text-warning ms-1 fs-10">Demo</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akuntansi.kas-bank.transfer') }}"
                        class="nav-link menu-link {{ request()->routeIs('akuntansi.kas-bank.transfer') ? 'active' : '' }}">
                        <i class="ri-arrow-left-right-line"></i>
                        <span data-key="t-transfer-kas-bank">Transfer Antar Kas/Bank</span>
                        <span class="badge bg-warning-subtle text-warning ms-1 fs-10">Demo</span>
                    </a>
                </li>

                {{-- <li class="nav-item">
                    <a href="{{ route('akuntansi.kas-bank.rekonsiliasi') }}"
                        class="nav-link menu-link {{ request()->routeIs('akuntansi.kas-bank.rekonsiliasi') ? 'active' : '' }}">
                        <i class="ri-scales-3-line"></i>
                        <span data-key="t-rekonsiliasi">Rekonsiliasi</span>
                        <span class="badge bg-warning-subtle text-warning ms-1 fs-10">Demo</span>
                    </a>
                </li> --}}

                {{-- TRANSAKSI --}}
                <li class="menu-title">
                    <span>Transaksi</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akuntansi.transaksi.pendapatan-lainnya') }}"
                        class="nav-link menu-link {{ request()->routeIs('akuntansi.transaksi.pendapatan-lainnya*') ? 'active' : '' }}">
                        <i class="mdi mdi-trending-up"></i>
                        <span data-key="t-transaksi-pendapatan">Transaksi Pendapatan</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akuntansi.transaksi.pengeluaran') }}"
                        class="nav-link menu-link {{ request()->routeIs('akuntansi.transaksi.pengeluaran*') ? 'active' : '' }}">
                        <i class="mdi mdi-trending-down"></i>
                        <span data-key="t-transaksi-pengeluaran">Transaksi Pengeluaran</span>
                    </a>
                </li>

                {{-- PENCATATAN --}}
                <li class="menu-title">
                    <span>Pencatatan</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akuntansi.jurnal.index') }}"
                        class="nav-link menu-link {{ request()->routeIs('akuntansi.jurnal.*') ? 'active' : '' }}">
                        <i class="ri-book-2-line"></i>
                        <span data-key="t-jurnal-umum">Jurnal Umum</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akuntansi.laporan.buku-besar') }}"
                        class="nav-link menu-link {{ request()->routeIs('akuntansi.laporan.buku-besar*') ? 'active' : '' }}">
                        <i class="ri-book-open-line"></i>
                        <span data-key="t-buku-besar">Buku Besar</span>
                    </a>
                </li>

                {{-- LAPORAN KEUANGAN --}}
                <li class="menu-title">
                    <span>Laporan Keuangan</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akuntansi.laporan.pendapatan') }}"
                        class="nav-link menu-link {{ request()->routeIs('akuntansi.laporan.pendapatan*') ? 'active' : '' }}">
                        <i class="ri-arrow-up-circle-line"></i>
                        <span data-key="t-laporan-pendapatan">Pendapatan</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akuntansi.laporan.pengeluaran') }}"
                        class="nav-link menu-link {{ request()->routeIs('akuntansi.laporan.pengeluaran*') ? 'active' : '' }}">
                        <i class="ri-arrow-down-circle-line"></i>
                        <span data-key="t-laporan-pengeluaran">Pengeluaran</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akuntansi.laporan.neraca') }}"
                        class="nav-link menu-link {{ request()->routeIs('akuntansi.laporan.neraca*') ? 'active' : '' }}">
                        <i class="ri-layout-masonry-line"></i>
                        <span data-key="t-neraca">Neraca</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akuntansi.laporan.laba-rugi') }}"
                        class="nav-link menu-link {{ request()->routeIs('akuntansi.laporan.laba-rugi*') ? 'active' : '' }}">
                        <i class="ri-file-chart-line"></i>
                        <span data-key="t-laporan-laba-rugi">Laba Rugi</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akuntansi.laporan.arus-kas') }}"
                        class="nav-link menu-link {{ request()->routeIs('akuntansi.laporan.arus-kas*') ? 'active' : '' }}">
                        <i class="ri-water-flash-line"></i>
                        <span data-key="t-laporan-arus-kas">Arus Kas</span>
                    </a>
                </li>

                {{-- PENGATURAN --}}
                <li class="menu-title">
                    <span>Pengaturan</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akuntansi.konfigurasi.jurnal') }}"
                        class="nav-link menu-link {{ request()->routeIs('akuntansi.konfigurasi.*') ? 'active' : '' }}">
                        <i class="ri-settings-4-line"></i>
                        <span data-key="t-konfigurasi-jurnal">Konfigurasi Jurnal</span>
                    </a>
                </li>

            </ul>

        </div>
        <!-- Sidebar -->
    </div>

    <div class="sidebar-background"></div>
</div>
