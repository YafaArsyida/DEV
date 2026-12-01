@php
    $kasBankActive = request()->routeIs('akuntansi.kas-bank.*');
    $transaksiActive = request()->routeIs('akuntansi.pendapatan.*') || request()->routeIs('akuntansi.pengeluaran.*');
    $jurnalActive = request()->routeIs('akuntansi.jurnal.*') || request()->routeIs('akuntansi.buku-besar.*');
    $laporanActive = request()->routeIs('akuntansi.laporan.*');
@endphp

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

                {{-- DASHBOARD --}}
                <li class="nav-item">
                    <a href="{{ route('akuntansi.dashboard') }}"
                        class="nav-link menu-link {{ request()->routeIs('akuntansi.dashboard') ? 'active' : '' }}">
                        <i class="ri-dashboard-3-line"></i>
                        <span data-key="t-dashboard-keuangan">Dashboard Keuangan</span>
                    </a>
                </li>

                {{-- KAS & BANK --}}
                <li class="menu-title">
                    <span>Kas &amp; Bank</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akuntansi.kas-bank.ringkasan') }}"
                        class="nav-link menu-link {{ request()->routeIs('akuntansi.kas-bank.ringkasan') ? 'active' : '' }}">
                        <i class="mdi mdi-chart-box-outline"></i>
                        <span data-key="t-ringkasan-saldo">Ringkasan Saldo</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akuntansi.kas-bank.index') }}"
                        class="nav-link menu-link {{ request()->routeIs('akuntansi.kas-bank.index') ? 'active' : '' }}">
                        <i class="ri-safe-2-line"></i>
                        <span data-key="t-daftar-kas-bank">Daftar Kas &amp; Bank</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akuntansi.kas-bank.mutasi') }}"
                        class="nav-link menu-link {{ request()->routeIs('akuntansi.kas-bank.mutasi') ? 'active' : '' }}">
                        <i class="ri-exchange-funds-line"></i>
                        <span data-key="t-mutasi-kas-bank">Mutasi Kas &amp; Bank</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akuntansi.kas-bank.transfer') }}"
                        class="nav-link menu-link {{ request()->routeIs('akuntansi.kas-bank.transfer') ? 'active' : '' }}">
                        <i class="ri-arrow-left-right-line"></i>
                        <span data-key="t-transfer-kas-bank">Transfer Antar Kas/Bank</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akuntansi.kas-bank.rekonsiliasi') }}"
                        class="nav-link menu-link {{ request()->routeIs('akuntansi.kas-bank.rekonsiliasi') ? 'active' : '' }}">
                        <i class="ri-scales-3-line"></i>
                        <span data-key="t-rekonsiliasi">Rekonsiliasi</span>
                    </a>
                </li>

                {{-- TRANSAKSI --}}
                <li class="menu-title">
                    <span>Transaksi</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akuntansi.pendapatan.index') }}"
                        class="nav-link menu-link {{ request()->routeIs('akuntansi.pendapatan.*') ? 'active' : '' }}">
                        <i class="ri-money-dollar-circle-line"></i>
                        <span data-key="t-transaksi-pendapatan">Transaksi Pendapatan</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akuntansi.pengeluaran.index') }}"
                        class="nav-link menu-link {{ request()->routeIs('akuntansi.pengeluaran.*') ? 'active' : '' }}">
                        <i class="ri-hand-coin-line"></i>
                        <span data-key="t-transaksi-pengeluaran">Transaksi Pengeluaran</span>
                    </a>
                </li>

                {{-- AKUNTANSI --}}
                <li class="menu-title">
                    <span>Akuntansi</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akuntansi.jurnal.index') }}"
                        class="nav-link menu-link {{ request()->routeIs('akuntansi.jurnal.*') ? 'active' : '' }}">
                        <i class="ri-book-2-line"></i>
                        <span data-key="t-jurnal-umum">Jurnal Umum</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akuntansi.buku-besar.index') }}"
                        class="nav-link menu-link {{ request()->routeIs('akuntansi.buku-besar.*') ? 'active' : '' }}">
                        <i class="ri-book-open-line"></i>
                        <span data-key="t-buku-besar">Buku Besar</span>
                    </a>
                </li>

                {{-- LAPORAN --}}
                <li class="menu-title">
                    <span>Laporan</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akuntansi.laporan.index') }}"
                        class="nav-link menu-link {{ request()->routeIs('akuntansi.laporan.*') ? 'active' : '' }}">
                        <i class="ri-file-chart-line"></i>
                        <span data-key="t-laporan-keuangan">Laporan Keuangan</span>
                    </a>
                </li>

            </ul>

        </div>
        <!-- Sidebar -->
    </div>

    <div class="sidebar-background"></div>
</div>
