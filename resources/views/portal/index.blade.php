<!doctype html>
<html lang="en" data-layout="semibox" data-sidebar-visibility="show" data-topbar="light" data-sidebar="light"
    data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">

<head>

    <meta charset="utf-8" />
    <title>{{ config('app.name') }} | Portal Sekolah</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{asset('assets')}}/logo/yayasan.webp">

    <!-- Layout config Js -->
    <script src="{{asset('assets')}}/js/layout.js"></script>
    <!-- Bootstrap Css -->
    <link href="{{asset('assets')}}/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{asset('assets')}}/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{asset('assets')}}/css/app.min.css" rel="stylesheet" type="text/css" />
    <!-- custom Css-->
    <link href="{{asset('assets')}}/css/custom.min.css" rel="stylesheet" type="text/css" />

    <!-- alertifyjs Css -->
    <link href="{{asset('assets')}}/libs/alertifyjs/build/css/alertify.min.css" rel="stylesheet" type="text/css" />
    
    <!-- alertifyjs default themes  Css -->
    <link href="{{asset('assets')}}/libs/alertifyjs/build/css/themes/default.min.css" rel="stylesheet" type="text/css" />
    <style>
        .portal-shell {
            max-width: 1440px;
            margin: 0 auto;
            padding: 2rem clamp(1rem, 3vw, 3rem) 3rem;
        }

        .application-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .application-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 0.75rem 1.5rem rgba(15, 23, 42, 0.1) !important;
        }

        @media (max-width: 575.98px) {
            .portal-shell {
                padding-top: 1rem;
                padding-bottom: 1.5rem;
            }
        }
    </style>
</head>

<body>
    <div class="container-fluid portal-shell">

        {{-- HEADER --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body px-4 py-3">
                <div class="d-flex align-items-center justify-content-between">

                    {{-- LOGO / NAMA APLIKASI --}}
                    <div class="d-flex align-items-center gap-2">
                        <div class="avatar-sm">
                            <div class="avatar-title bg-primary-subtle text-primary rounded-3 fs-4">
                                <i class="ri-school-line"></i>
                            </div>
                        </div>

                        <div>
                            <h5 class="mb-0 fw-bold text-dark">
                                {{ config('app.name') }}
                            </h5>
                            <small class="text-muted">
                                Portal Administrasi Sekolah
                            </small>
                        </div>
                    </div>

                    {{-- USER --}}
                    <div class="d-flex align-items-center gap-2">
                        <div class="text-end d-none d-sm-block">
                            <div class="fw-semibold text-dark">
                                {{ auth()->user()->nama ?? 'Admin' }}
                            </div>
                            <small class="text-muted">
                                {{ auth()->user()->peran ?? 'Administrator' }}
                            </small>
                        </div>

                        <div class="avatar-sm">
                            <div class="avatar-title bg-light text-primary rounded-circle">
                                <i class="ri-user-line fs-5"></i>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>


        {{-- WELCOME --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4 p-lg-5">

                <div class="row align-items-center">

                    <div class="col-lg-8">
                        <div class="mb-3">
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                                Portal Sekolah
                            </span>
                        </div>

                        <h1 class="fw-bold text-dark mb-2">
                            Selamat Datang di
                            <span class="text-primary">{{ config('app.name') }}</span>
                        </h1>

                        <p class="text-muted fs-16 mb-0">
                            Portal Digital Terpadu Sekolah
                        </p>

                        <p class="text-muted mt-2 mb-0">
                            Satu tempat untuk mengelola seluruh administrasi
                            sekolah secara terintegrasi.
                        </p>
                    </div>

                    <div class="col-lg-4 d-none d-lg-block text-end">
                        <i class="ri-building-4-line text-primary opacity-25"
                            style="font-size: 120px;"></i>
                    </div>

                </div>

            </div>
        </div>


        {{-- APPLICATION --}}
        <div class="mb-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <h5 class="fw-bold mb-1">
                        Aplikasi Sekolah
                    </h5>

                    <p class="text-muted mb-0">
                        Pilih modul yang ingin Anda gunakan.
                    </p>
                </div>
            </div>


            <div class="row g-4">
                {{-- AKADEMIK --}}
                <div class="col-xl-4 col-md-6">
                    <a href="{{ route('akademik.dashboard') }}"
                        class="text-decoration-none">

                        <div class="card border-0 shadow-sm rounded-4 h-100 application-card">

                            <div class="card-body p-4">

                                <div class="d-flex justify-content-between align-items-start mb-4">

                                    <div class="avatar-md">
                                        <div class="avatar-title bg-primary-subtle text-primary rounded-3 fs-4">
                                            <i class="ri-graduation-cap-line"></i>
                                        </div>
                                    </div>

                                    <i class="ri-arrow-right-line text-muted fs-5"></i>

                                </div>

                                <h5 class="fw-bold text-dark mb-2">
                                    Akademik
                                </h5>

                                <p class="text-muted mb-0">
                                    Kelola data siswa, kelas, tahun ajaran,
                                    dan administrasi akademik sekolah.
                                </p>

                            </div>

                        </div>

                    </a>

                </div>

                {{-- PPDB --}}
                <div class="col-xl-4 col-md-6">
                    <a href="{{ route('ppdb.admin.dashboard') }}"
                        class="text-decoration-none">

                        <div class="card border-0 shadow-sm rounded-4 h-100 application-card">

                            <div class="card-body p-4">

                                <div class="d-flex justify-content-between align-items-start mb-4">

                                    <div class="avatar-md">
                                        <div class="avatar-title bg-info-subtle text-info rounded-3 fs-4">
                                            <i class="ri-user-add-line"></i>
                                        </div>
                                    </div>

                                    <i class="ri-arrow-right-line text-muted fs-5"></i>

                                </div>

                                <h5 class="fw-bold text-dark mb-2">
                                    SPMB
                                </h5>

                                <p class="text-muted mb-0">
                                    Kelola penerimaan peserta didik baru.
                                </p>

                            </div>

                        </div>

                    </a>

                </div>

                {{-- KEUANGAN --}}
                <div class="col-xl-4 col-md-6">
                    <a href="{{ route('keuangan.dashboard') }}"
                        class="text-decoration-none">
                        <div class="card border-0 shadow-sm rounded-4 h-100 application-card">
                            <div class="card-body p-4">

                                <div class="d-flex justify-content-between align-items-start mb-4">
                                    <div class="avatar-md">
                                        <div class="avatar-title bg-success-subtle text-success rounded-3 fs-4">
                                            <i class="ri-wallet-3-line"></i>
                                        </div>
                                    </div>

                                    <i class="ri-arrow-right-line text-muted fs-5"></i>
                                </div>

                                <h5 class="fw-bold text-dark mb-2">
                                    Keuangan
                                </h5>

                                <p class="text-muted mb-0">
                                    Kelola tagihan, transaksi, laporan,
                                    dan administrasi keuangan sekolah.
                                </p>

                            </div>
                        </div>
                    </a>
                </div>


                {{-- JURNAL --}}
                <div class="col-xl-4 col-md-6">
                    <a href="{{ route('keuangan.dashboard') }}"
                        class="text-decoration-none">
                        <div class="card border-0 shadow-sm rounded-4 h-100 application-card">
                            <div class="card-body p-4">

                                <div class="d-flex justify-content-between align-items-start mb-4">
                                    <div class="avatar-md">
                                        <div class="avatar-title bg-warning-subtle text-warning rounded-3 fs-4">
                                            <i class="ri-booklet-line"></i>
                                        </div>
                                    </div>

                                    <i class="ri-arrow-right-line text-muted fs-5"></i>
                                </div>

                                <h5 class="fw-bold text-dark mb-2">
                                    Jurnal
                                </h5>

                                <p class="text-muted mb-0">
                                    Kelola jurnal kegiatan dan pencatatan
                                    administrasi sekolah.
                                </p>

                            </div>
                        </div>
                    </a>
                </div>


                {{-- PERPUSTAKAAN --}}
                <div class="col-xl-4 col-md-6">
                    <a href="{{ route('keuangan.dashboard') }}"
                        class="text-decoration-none">
                        <div class="card border-0 shadow-sm rounded-4 h-100 application-card">
                            <div class="card-body p-4">

                                <div class="d-flex justify-content-between align-items-start mb-4">
                                    <div class="avatar-md">
                                        <div class="avatar-title bg-info-subtle text-info rounded-3 fs-4">
                                            <i class="ri-book-2-line"></i>
                                        </div>
                                    </div>

                                    <i class="ri-arrow-right-line text-muted fs-5"></i>
                                </div>

                                <h5 class="fw-bold text-dark mb-2">
                                    Perpustakaan
                                </h5>

                                <p class="text-muted mb-0">
                                    Kelola koleksi buku, anggota,
                                    peminjaman, dan pengembalian.
                                </p>

                            </div>
                        </div>
                    </a>
                </div>


                {{-- KOPERASI --}}
                <div class="col-xl-4 col-md-6">
                    <a href="{{ route('keuangan.dashboard') }}"
                        class="text-decoration-none">
                        <div class="card border-0 shadow-sm rounded-4 h-100 application-card">
                            <div class="card-body p-4">

                                <div class="d-flex justify-content-between align-items-start mb-4">
                                    <div class="avatar-md">
                                        <div class="avatar-title bg-danger-subtle text-danger rounded-3 fs-4">
                                            <i class="ri-shopping-cart-2-line"></i>
                                        </div>
                                    </div>

                                    <i class="ri-arrow-right-line text-muted fs-5"></i>
                                </div>

                                <h5 class="fw-bold text-dark mb-2">
                                    Koperasi
                                </h5>

                                <p class="text-muted mb-0">
                                    Kelola produk, pembelian,
                                    penjualan, dan aktivitas koperasi.
                                </p>

                            </div>
                        </div>
                    </a>
                </div>


                {{-- PRESENSI --}}
                <div class="col-xl-4 col-md-6">
                    <a href="{{ route('keuangan.dashboard') }}"
                        class="text-decoration-none">
                        <div class="card border-0 shadow-sm rounded-4 h-100 application-card">
                            <div class="card-body p-4">

                                <div class="d-flex justify-content-between align-items-start mb-4">
                                    <div class="avatar-md">
                                        <div class="avatar-title bg-primary-subtle text-primary rounded-3 fs-4">
                                            <i class="ri-time-line"></i>
                                        </div>
                                    </div>

                                    <i class="ri-arrow-right-line text-muted fs-5"></i>
                                </div>

                                <h5 class="fw-bold text-dark mb-2">
                                    Presensi
                                </h5>

                                <p class="text-muted mb-0">
                                    Kelola presensi siswa dan pegawai
                                    secara terintegrasi.
                                </p>

                            </div>
                        </div>
                    </a>
                </div>


                {{-- KEPEGAWAIAN --}}
                <div class="col-xl-4 col-md-6">
                    <a href="{{ route('kepegawaian.dashboard') }}"
                        class="text-decoration-none">
                        <div class="card border-0 shadow-sm rounded-4 h-100 application-card">
                            <div class="card-body p-4">

                                <div class="d-flex justify-content-between align-items-start mb-4">
                                    <div class="avatar-md">
                                        <div class="avatar-title bg-secondary-subtle text-secondary rounded-3 fs-4">
                                            <i class="ri-team-line"></i>
                                        </div>
                                    </div>

                                    <i class="ri-arrow-right-line text-muted fs-5"></i>
                                </div>

                                <h5 class="fw-bold text-dark mb-2">
                                    Kepegawaian
                                </h5>

                                <p class="text-muted mb-0">
                                    Kelola data pegawai, administrasi,
                                    dan informasi kepegawaian.
                                </p>

                            </div>
                        </div>
                    </a>
                </div>

                {{-- AKUNTANSI --}}
                <div class="col-xl-4 col-md-6">
                    <a href="{{ route('akuntansi.dashboard') }}"
                        class="text-decoration-none">
                        <div class="card border-0 shadow-sm rounded-4 h-100 application-card">
                            <div class="card-body p-4">

                                <div class="d-flex justify-content-between align-items-start mb-4">
                                    <div class="avatar-md">
                                        <div class="avatar-title bg-success-subtle text-success rounded-3 fs-4">
                                            <i class="ri-book-2-line"></i>
                                        </div>
                                    </div>

                                    <i class="ri-arrow-right-line text-muted fs-5"></i>
                                </div>

                                <h5 class="fw-bold text-dark mb-2">
                                    Akuntansi
                                </h5>

                                <p class="text-muted mb-0">
                                    Kelola jurnal umum, buku besar, neraca,
                                    dan laporan keuangan secara terintegrasi.
                                </p>

                            </div>
                        </div>
                    </a>
                </div>

                {{-- GELAR TUTUR KARYA --}}
                <div class="col-xl-4 col-md-6">
                    <a href="{{ route('gtk.dashboard') }}"
                        class="text-decoration-none">
                        <div class="card border-0 shadow-sm rounded-4 h-100 application-card">
                            <div class="card-body p-4">

                                <div class="d-flex justify-content-between align-items-start mb-4">
                                    <div class="avatar-md">
                                        <div class="avatar-title bg-warning-subtle text-warning rounded-3 fs-4">
                                            <i class="ri-mic-line"></i>
                                        </div>
                                    </div>
                                </div>

                                <h5 class="fw-bold text-dark mb-2">
                                    Gelar Tutur Karya
                                </h5>

                                <p class="text-muted mb-0">
                                    Kelola kegiatan, jadwal presentasi, pemesanan sesi,
                                    dan rekapitulasi GTK beserta portal siswa.
                                </p>

                            </div>
                        </div>
                    </a>
                </div>

            </div>
        </div>

        {{-- PUBLIC WEBSITES --}}
        <div class="mb-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <h5 class="fw-bold mb-1">Situs Publik</h5>
                    <p class="text-muted mb-0">
                        Halaman informasi yang dapat diakses calon siswa dan masyarakat.
                    </p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-xl-4 col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 application-card"
                        role="button"
                        data-bs-toggle="modal"
                        data-bs-target="#modalPilihJenjangPPDB">

                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-4">
                                <div class="avatar-md">
                                    <div class="avatar-title bg-info-subtle text-info rounded-3 fs-4">
                                        <i class="ri-user-add-line"></i>
                                    </div>
                                </div>

                                <span class="badge bg-info-subtle text-info rounded-pill">
                                    Publik
                                </span>
                            </div>

                            <h5 class="fw-bold text-dark mb-2">Landing SPMB</h5>

                            <p class="text-muted mb-0">
                                Tampilkan informasi penerimaan siswa baru, persyaratan,
                                jadwal, dan akses pendaftaran online sesuai jenjang pendidikan.
                            </p>

                            <div class="text-primary fw-medium mt-3">
                                Pilih jenjang SPMB
                                <i class="ri-arrow-right-line align-middle ms-1"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6">
                    <a href="{{ route('landing.ekstrakurikuler') }}" class="text-decoration-none">
                        <div class="card border-0 shadow-sm rounded-4 h-100 application-card">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start mb-4">
                                    <div class="avatar-md">
                                        <div class="avatar-title bg-warning-subtle text-warning rounded-3 fs-4">
                                            <i class="ri-football-line"></i>
                                        </div>
                                    </div>
                                    <span class="badge bg-warning-subtle text-warning rounded-pill">Publik</span>
                                </div>
                                <h5 class="fw-bold text-dark mb-2">Landing Ekstrakurikuler</h5>
                                <p class="text-muted mb-0">
                                    Perkenalkan pilihan kegiatan ekstrakurikuler dan informasi
                                    pendaftaran kepada siswa dan orang tua.
                                </p>
                                <div class="text-primary fw-medium mt-3">
                                    Buka halaman ekstrakurikuler <i class="ri-arrow-right-line align-middle ms-1"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-4 col-md-6">
                    <a href="{{ route('gtk.public.landing') }}" class="text-decoration-none">
                        <div class="card border-0 shadow-sm rounded-4 h-100 application-card">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start mb-4">
                                    <div class="avatar-md">
                                        <div class="avatar-title bg-success-subtle text-success rounded-3 fs-4">
                                            <i class="ri-presentation-line"></i>
                                        </div>
                                    </div>
                                    <span class="badge bg-success-subtle text-success rounded-pill">Publik</span>
                                </div>
                                <h5 class="fw-bold text-dark mb-2">Landing Gelar Tutur Karya</h5>
                                <p class="text-muted mb-0">
                                    Informasi kegiatan Gelar Tutur Karya, pencarian siswa, dan
                                    pemilihan jadwal presentasi bersama orang tua.
                                </p>
                                <div class="text-primary fw-medium mt-3">
                                    Buka halaman Gelar Tutur Karya <i class="ri-arrow-right-line align-middle ms-1"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>

         {{-- Modal Pilih Jenjang PPDB --}}
        <div class="modal fade"
            id="modalPilihJenjangPPDB"
            tabindex="-1"
            aria-labelledby="modalPilihJenjangPPDBLabel"
            aria-hidden="true">

            <div class="modal-dialog modal-dialog-scrollable">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    {{-- HEADER --}}
                    <div class="modal-header border-bottom">
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar-sm flex-shrink-0">
                                <div class="avatar-title bg-primary-subtle text-primary rounded-circle">
                                    <i class="ri-graduation-cap-line fs-18"></i>
                                </div>
                            </div>

                            <div>
                                <h5 class="fw-bold mb-1" id="modalPilihJenjangPPDBLabel">
                                    Pilih Jenjang SPMB
                                </h5>
                                <small class="text-muted">
                                    Pilih jenjang pendidikan untuk membuka halaman SPMB.
                                </small>
                            </div>
                        </div>

                        <button type="button"
                            class="btn btn-light btn-icon rounded-circle ms-auto"
                            data-bs-dismiss="modal"
                            aria-label="Tutup">
                            <i class="ri-close-line fs-18"></i>
                        </button>
                    </div>

                    {{-- BODY --}}
                    <div class="modal-body p-3 p-md-4">

                        <div class="d-flex flex-column gap-3">

                            {{-- PPDB SD --}}
                            <a href="{{ route('ppdb.sd') }}"
                                class="card border rounded-4 shadow-none mb-0 text-decoration-none">
                                <div class="card-body d-flex align-items-center gap-3 p-3">

                                    <div class="avatar-md flex-shrink-0">
                                        <div class="avatar-title bg-primary-subtle text-primary rounded-3 fs-4">
                                            <i class="ri-school-line"></i>
                                        </div>
                                    </div>

                                    <div class="flex-grow-1 min-w-0">
                                        <h6 class="fw-semibold text-dark mb-1">
                                            SPMB SD
                                        </h6>
                                        <p class="text-muted small mb-0">
                                            Penerimaan Peserta Didik Baru Sekolah Dasar
                                        </p>
                                    </div>

                                    <i class="ri-arrow-right-s-line fs-22 text-muted"></i>
                                </div>
                            </a>

                            {{-- PPDB TK --}}
                            <a href="{{ route('ppdb.tk') }}"
                                class="card border rounded-4 shadow-none mb-0 text-decoration-none">
                                <div class="card-body d-flex align-items-center gap-3 p-3">

                                    <div class="avatar-md flex-shrink-0">
                                        <div class="avatar-title bg-success-subtle text-success rounded-3 fs-4">
                                            <i class="ri-parent-line"></i>
                                        </div>
                                    </div>

                                    <div class="flex-grow-1 min-w-0">
                                        <h6 class="fw-semibold text-dark mb-1">
                                            SPMB TK
                                        </h6>
                                        <p class="text-muted small mb-0">
                                            Penerimaan Peserta Didik Baru Taman Kanak-kanak
                                        </p>
                                    </div>

                                    <i class="ri-arrow-right-s-line fs-22 text-muted"></i>
                                </div>
                            </a>

                            {{-- PPDB KB B --}}
                            <a href="{{ route('ppdb.kb-b') }}"
                                class="card border rounded-4 shadow-none mb-0 text-decoration-none">
                                <div class="card-body d-flex align-items-center gap-3 p-3">

                                    <div class="avatar-md flex-shrink-0">
                                        <div class="avatar-title bg-warning-subtle text-warning rounded-3 fs-4">
                                            <i class="ri-plant-line"></i>
                                        </div>
                                    </div>

                                    <div class="flex-grow-1 min-w-0">
                                        <h6 class="fw-semibold text-dark mb-1">
                                            SPMB KB B
                                        </h6>
                                        <p class="text-muted small mb-0">
                                            Penerimaan Peserta Didik Baru Kelompok Bermain
                                        </p>
                                    </div>

                                    <i class="ri-arrow-right-s-line fs-22 text-muted"></i>
                                </div>
                            </a>

                            {{-- PPDB KB A --}}
                            <a href="{{ route('ppdb.kb-a') }}"
                                class="card border rounded-4 shadow-none mb-0 text-decoration-none">
                                <div class="card-body d-flex align-items-center gap-3 p-3">

                                    <div class="avatar-md flex-shrink-0">
                                        <div class="avatar-title bg-warning-subtle text-warning rounded-3 fs-4">
                                            <i class="ri-seedling-line"></i>
                                        </div>
                                    </div>

                                    <div class="flex-grow-1 min-w-0">
                                        <h6 class="fw-semibold text-dark mb-1">
                                            SPMB KB A
                                        </h6>
                                        <p class="text-muted small mb-0">
                                            Penerimaan Peserta Didik Baru Kelompok Bermain
                                        </p>
                                    </div>

                                    <i class="ri-arrow-right-s-line fs-22 text-muted"></i>
                                </div>
                            </a>


                        </div>

                    </div>

                    {{-- FOOTER --}}
                    <div class="modal-footer">
                        <button type="button"
                            class="btn btn-light rounded-pill px-4"
                            data-bs-dismiss="modal">
                            <i class="ri-close-line me-1"></i>
                            Tutup
                        </button>
                    </div>

                </div>
            </div>
        </div>


    </div>
    
    <!-- JAVASCRIPT -->
    <script src="{{asset('assets')}}/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="{{asset('assets')}}/libs/simplebar/simplebar.min.js"></script>
    <script src="{{asset('assets')}}/libs/node-waves/waves.min.js"></script>
    <script src="{{asset('assets')}}/libs/feather-icons/feather.min.js"></script>
    <script src="{{asset('assets')}}/js/pages/plugins/lord-icon-2.1.0.js"></script>
    <script src="{{asset('assets')}}/js/plugins.js"></script>
    <!-- alertifyjs js -->
    <script src="{{asset('assets')}}/libs/alertifyjs/build/alertify.min.js"></script>
    <!-- validation init -->
    <script src="{{asset('assets')}}/js/pages/form-validation.init.js"></script>
    <!-- password create init -->
    <script src="{{asset('assets')}}/js/pages/passowrd-create.init.js"></script>
    @livewireScripts
    <script>
        // notif
        window.addEventListener('alertify-success', event => {
            alertify.set('notifier', 'position', 'bottom-right');
            alertify.success(event.detail.message);
        });

        window.addEventListener('alertify-error', event => {
            alertify.set('notifier', 'position', 'bottom-right');
            alertify.error(event.detail.message);
        });
        // end notif

        // modal
        window.addEventListener('hide-create-modal', (event) => {
            let modalId = event.detail.modalId;
            let modal = document.getElementById(modalId);
            if (modal) {
                let bootstrapModal = bootstrap.Modal.getInstance(modal);
                if (bootstrapModal) {
                    bootstrapModal.hide();
                }
            }
        });
        window.addEventListener('hide-edit-modal', (event) => {
            let modalId = event.detail.modalId;
            let modal = document.getElementById(modalId);
            if (modal) {
                let bootstrapModal = bootstrap.Modal.getInstance(modal);
                if (bootstrapModal) {
                    bootstrapModal.hide();
                }
            }
        });
        window.addEventListener('hide-delete-modal', (event) => {
            let modalId = event.detail.modalId;
            let modal = document.getElementById(modalId);
            if (modal) {
                let bootstrapModal = bootstrap.Modal.getInstance(modal);
                if (bootstrapModal) {
                    bootstrapModal.hide();
                }
            }
        });
        window.addEventListener('hide-modal', (event) => {
            let modalId = event.detail.modalId;
            let modal = document.getElementById(modalId);
            if (modal) {
                let bootstrapModal = bootstrap.Modal.getInstance(modal);
                if (bootstrapModal) {
                    bootstrapModal.hide();
                }
            }
        });
        // modal
        Livewire.on('openNewTab', (url) => {
            setTimeout(function() {
                window.open(url, '_blank');
            }, 1000);
        });

        function updateClock() {
            const now = new Date();

            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');

            document.getElementById('realtime-clock').textContent =
                `${hours}:${minutes}:${seconds}`;
        }

        updateClock();
        setInterval(updateClock, 1000);
    
    </script>
</body>

</html>
