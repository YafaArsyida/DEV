 <div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <!-- Dark Logo-->
        {{-- <a href="index.html" class="logo logo-dark">
            <span class="logo-sm">
                <img src="{{asset('assets')}}/logo/atas.jpg" alt="" height="30">
            </span>
            <span class="logo-lg">
                <img src="{{asset('assets')}}/logo/atas.jpg" alt="" height="40">
            </span>
        </a>
        <!-- Light Logo-->
        <a href="index.html" class="logo logo-light">
            <span class="logo-sm">
                <img src="{{asset('assets')}}/logo/atas.jpg" alt="" height="30">
            </span>
            <span class="logo-lg">
                <img src="{{asset('assets')}}/logo/atas.jpg" alt="" height="40">
            </span>
        </a> --}}
        <!-- Dark Logo-->
        <a href="index.html" class="logo logo-dark">
            <span class="logo-sm">
                <span class="fw-bold fs-5">Teman</span>
            </span>
            <span class="logo-lg">
                <span class="fw-bold fs-4">TemanSekolah</span>
            </span>
        </a>
        <!-- Light Logo-->
        <a href="index.html" class="logo logo-light">
            <span class="logo-sm">
                <span class="fw-bold fs-5">Teman</span>
            </span>
            <span class="logo-lg">
                <span class="fw-bold fs-4">TemanSekolah</span>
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
                    <a href="{{ route('akademik.dashboard') }}"
                        class="nav-link menu-link {{ request()->routeIs('akademik.dashboard') ? 'active' : '' }}">
                        <i class="mdi mdi-speedometer"></i>
                        <span data-key="t-dashboard">Dashboard</span>
                    </a>
                </li>

                {{-- MASTER AKADEMIK --}}
                <li class="menu-title">
                    <span>Master Akademik</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akademik.jenjang') }}"
                        class="nav-link menu-link {{ request()->routeIs('akademik.jenjang') ? 'active' : '' }}">
                        <i class="mdi mdi-school-outline"></i>
                        <span>Jenjang</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akademik.tahun-ajaran') }}"
                        class="nav-link menu-link {{ request()->routeIs('akademik.tahun-ajaran') ? 'active' : '' }}">
                        <i class="mdi mdi-calendar-outline"></i>
                        <span>Tahun Ajaran</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akademik.semester') }}"
                        class="nav-link menu-link {{ request()->routeIs('akademik.semester') ? 'active' : '' }}">
                        <i class="mdi mdi-calendar-range-outline"></i>
                        <span>Semester / Periode</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akademik.kelas') }}"
                        class="nav-link menu-link {{ request()->routeIs('akademik.kelas') ? 'active' : '' }}">
                        <i class="mdi mdi-home-outline"></i>
                        <span>Kelas</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akademik.mata-pelajaran') }}"
                        class="nav-link menu-link {{ request()->routeIs('akademik.mata-pelajaran') ? 'active' : '' }}">
                        <i class="mdi mdi-book-open-outline"></i>
                        <span>Mata Pelajaran</span>
                    </a>
                </li>


                {{-- DATA POKOK --}}
                <li class="menu-title">
                    <span>Data Pokok</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akademik.siswa') }}"
                        class="nav-link menu-link {{ request()->routeIs('akademik.siswa') ? 'active' : '' }}">
                        <i class="mdi mdi-account-school-outline"></i>
                        <span>Siswa</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akademik.data-guru') }}"
                        class="nav-link menu-link {{ request()->routeIs('akademik.data-guru') ? 'active' : '' }}">
                        <i class="mdi mdi-account-tie-outline"></i>
                        <span>Data Guru</span>
                    </a>
                </li>


                {{-- PENGELOLAAN KELAS --}}
                <li class="menu-title">
                    <span>Pengelolaan Kelas</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akademik.penempatan-siswa') }}"
                        class="nav-link menu-link {{ request()->routeIs('akademik.penempatan-siswa') ? 'active' : '' }}">
                        <i class="mdi mdi-google-classroom"></i>
                        <span>Penempatan Siswa</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akademik.penugasan-wali-kelas') }}"
                        class="nav-link menu-link {{ request()->routeIs('akademik.penugasan-wali-kelas') ? 'active' : '' }}">
                        <i class="mdi mdi-account-star-outline"></i>
                        <span>Penugasan Wali Kelas</span>
                    </a>
                </li>


                {{-- PEMBELAJARAN --}}
                <li class="menu-title">
                    <span>Pembelajaran</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akademik.penugasan-guru') }}"
                        class="nav-link menu-link {{ request()->routeIs('akademik.penugasan-guru') ? 'active' : '' }}">
                        <i class="mdi mdi-book-account-outline"></i>
                        <span>Penugasan Guru</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akademik.jadwal-mengajar') }}"
                        class="nav-link menu-link {{ request()->routeIs('akademik.jadwal-mengajar') ? 'active' : '' }}">
                        <i class="mdi mdi-calendar-clock-outline"></i>
                        <span>Jadwal Mengajar</span>
                    </a>
                </li>


                {{-- EKSTRAKURIKULER --}}
                <li class="menu-title">
                    <span>Ekstrakurikuler</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akademik.ekstrakurikuler') }}"
                        class="nav-link menu-link {{ request()->routeIs('akademik.ekstrakurikuler') ? 'active' : '' }}">
                        <i class="mdi mdi-run"></i>
                        <span>Data Ekstrakurikuler</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akademik.penempatan-ekstrakurikuler') }}"
                        class="nav-link menu-link {{ request()->routeIs('akademik.penempatan-ekstrakurikuler') ? 'active' : '' }}">
                        <i class="mdi mdi-account-multiple-plus-outline"></i>
                        <span>Penempatan Ekstrakurikuler</span>
                    </a>
                </li>


                {{-- PENILAIAN DAN RAPOR --}}
                <li class="menu-title">
                    <span>Penilaian & Rapor</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akademik.penilaian-akademik') }}"
                        class="nav-link menu-link {{ request()->routeIs('akademik.penilaian-akademik') ? 'active' : '' }}">
                        <i class="mdi mdi-clipboard-text-outline"></i>
                        <span>Penilaian</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="javascript:void(0);" class="nav-link menu-link">
                        <i class="mdi mdi-file-document-edit-outline"></i>
                        <span>Rapor</span>
                    </a>
                </li>


                {{-- LAPORAN --}}
                <li class="menu-title">
                    <span>Laporan</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('akademik.laporan') }}"
                        class="nav-link menu-link {{ request()->routeIs('akademik.laporan') ? 'active' : '' }}">
                        <i class="mdi mdi-file-chart-outline"></i>
                        <span>Laporan Akademik</span>
                    </a>
                </li>

            </ul>

        </div>
        <!-- Sidebar -->
    </div>

    <div class="sidebar-background"></div>
</div>