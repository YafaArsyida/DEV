<!doctype html>
<html lang="id" data-bs-theme="light">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Portal Gelar Tutur Karya | ' . config('app.name'))</title>
    <meta name="description" content="Portal orang tua Gelar Tutur Karya - pilih dan kelola jadwal pertemuan siswa." />
    <link rel="shortcut icon" href="{{ asset('assets') }}/logo/yayasan.webp">

    <link href="{{ asset('assets') }}/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets') }}/css/icons.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets') }}/css/app.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets') }}/css/custom.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets') }}/libs/alertifyjs/build/css/alertify.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets') }}/libs/alertifyjs/build/css/themes/default.min.css" rel="stylesheet" type="text/css" />

    @livewireStyles

    <style>
        :root {
            --gtk-ink: #16233b;
            --gtk-muted: #64748b;
            --gtk-primary: #405189;
            --gtk-primary-soft: #eef1fb;
            --gtk-accent: #0ab39c;
            --gtk-accent-soft: #e7f7f4;
        }

        body.gtk-portal-body {
            background: #f6f8fb;
            color: var(--gtk-ink);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .gtk-portal-shell {
            width: 100%;
            max-width: 1080px;
            margin: 0 auto;
            padding: 0 clamp(1rem, 3vw, 2rem) 3rem;
        }

        .gtk-portal-top {
            background: #fff;
            border-bottom: 1px solid rgba(22, 35, 59, .06);
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .gtk-brand {
            display: inline-flex;
            align-items: center;
            gap: .6rem;
            text-decoration: none;
            color: var(--gtk-ink);
        }

        .gtk-brand img {
            height: 36px;
            width: auto;
            border-radius: .5rem;
        }

        .gtk-brand-title {
            font-weight: 700;
            line-height: 1.1;
            font-size: .98rem;
        }

        .gtk-brand-sub {
            font-size: .72rem;
            color: var(--gtk-muted);
        }

        .gtk-profile-card {
            background: linear-gradient(135deg, #eef2ff 0%, #ffffff 55%, #ecfdf5 100%);
            border: 0;
            border-radius: 1.25rem;
            box-shadow: 0 1rem 2.5rem rgba(22, 35, 59, .07);
        }

        .gtk-avatar {
            width: 68px;
            height: 68px;
            border-radius: 20px;
            display: grid;
            place-items: center;
            font-size: 1.6rem;
            font-weight: 700;
            background: #fff;
            color: var(--gtk-primary);
            box-shadow: 0 0.5rem 1.25rem rgba(64, 81, 137, .15);
        }

        .gtk-tabs {
            display: flex;
            gap: .4rem;
            overflow-x: auto;
            padding-bottom: .15rem;
            scrollbar-width: none;
        }

        .gtk-tabs::-webkit-scrollbar {
            display: none;
        }

        .gtk-tab {
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            padding: .55rem .9rem;
            border-radius: 999px;
            font-size: .85rem;
            font-weight: 600;
            color: var(--gtk-muted);
            background: #fff;
            border: 1px solid rgba(22, 35, 59, .08);
            text-decoration: none;
            transition: all .15s ease;
        }

        .gtk-tab:hover {
            color: var(--gtk-primary);
            border-color: var(--gtk-primary);
        }

        .gtk-tab.active {
            color: #fff;
            background: var(--gtk-primary);
            border-color: var(--gtk-primary);
            box-shadow: 0 0.4rem 1rem rgba(64, 81, 137, .25);
        }

        .gtk-card {
            background: #fff;
            border: 0;
            border-radius: 1.1rem;
            box-shadow: 0 0.5rem 1.5rem rgba(22, 35, 59, .05);
        }

        .gtk-session-card {
            background: #fff;
            border: 1px solid #e6ebf2 !important;
            border-radius: 1rem !important;
            transition: border-color .15s ease, box-shadow .15s ease, transform .15s ease;
        }

        .gtk-session-card.is-selectable {
            cursor: pointer;
        }

        .gtk-session-card.is-selectable:hover {
            border-color: var(--gtk-primary) !important;
            transform: translateY(-2px);
            box-shadow: 0 0.5rem 1.25rem rgba(64, 81, 137, .12) !important;
        }

        .gtk-session-card.is-selected {
            border-color: var(--gtk-primary) !important;
            box-shadow: 0 0 0 3px rgba(64, 81, 137, .12) !important;
        }

        .gtk-date-chip {
            flex-shrink: 0;
            border-radius: 1rem;
            border: 1px solid #e6ebf2;
            background: #fff;
            padding: .6rem .9rem;
            text-align: left;
            min-width: 118px;
        }

        .gtk-date-chip.active {
            background: var(--gtk-primary);
            border-color: var(--gtk-primary);
            color: #fff;
        }

        .gtk-date-chip:disabled {
            opacity: .6;
        }

        .gtk-stat {
            background: #fff;
            border-radius: 1rem;
            border: 1px solid #eef2f7;
            padding: .85rem 1rem;
            height: 100%;
        }

        .gtk-soft-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            font-size: 1.35rem;
            background: var(--gtk-primary-soft);
            color: var(--gtk-primary);
        }

        .gtk-soft-icon.success {
            background: var(--gtk-accent-soft);
            color: var(--gtk-accent);
        }

        .gtk-soft-icon.warning {
            background: #fef5e5;
            color: #d99a1f;
        }

        .btn {
            border-radius: .75rem;
            font-weight: 600;
        }

        .btn-pill {
            border-radius: 999px;
        }

        .gtk-footer {
            border-top: 1px solid rgba(22, 35, 59, .06);
            padding: 1.25rem 0;
            color: var(--gtk-muted);
            font-size: .8rem;
        }

        @media (max-width: 575.98px) {
            .gtk-avatar {
                width: 56px;
                height: 56px;
                border-radius: 16px;
                font-size: 1.3rem;
            }
        }
    </style>
    @stack('gtk-portal-styles')
</head>

<body class="gtk-portal-body">
    <div class="gtk-portal-top">
        <div class="gtk-portal-shell">
            <div class="d-flex align-items-center justify-content-between gap-2 py-2">
                <a href="{{ route('gtk.public.landing') }}" class="gtk-brand">
                    <img src="{{ asset('assets') }}/logo/atas.jpg" alt="Logo {{ config('app.name') }}">
                    <span>
                        <span class="gtk-brand-title d-block">Gelar Tutur Karya</span>
                        <span class="gtk-brand-sub d-block">{{ $kegiatan['tahun_ajaran'] ?? '-' }}</span>
                    </span>
                </a>

                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('gtk.public.landing') }}" class="btn btn-sm btn-light btn-pill px-3 d-none d-sm-inline-flex">
                        <i class="ri-home-4-line me-1"></i>Beranda
                    </a>
                    <form method="POST" action="{{ route('gtk.portal.leave') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-soft-danger btn-pill px-3"
                            onclick="return confirm('Keluar dari portal siswa ini?')">
                            <i class="ri-logout-box-r-line me-1"></i>Ganti Siswa
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="gtk-portal-shell pt-3">
        <div class="gtk-profile-card p-3 p-md-4 mb-3">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="gtk-avatar">
                        {{ mb_strtoupper(mb_substr($siswa['nama'], 0, 1)) }}
                    </div>
                    <div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <h5 class="fw-bold mb-0">{{ $siswa['nama'] }}</h5>
                            <span class="badge bg-success-subtle text-success rounded-pill">Siswa</span>
                        </div>
                        <div class="text-muted fs-13">
                            <span class="me-2"><i class="ri-id-card-line me-1"></i>NIS {{ $siswa['nomor_induk'] }}</span>
                            <span class="me-2"><i class="ri-school-line me-1"></i>{{ $jenjang['nama'] ?? '-' }}</span>
                            <span><i class="ri-group-line me-1"></i>{{ $kelas['nama'] ?? '-' }}</span>
                        </div>
                        <div class="text-muted fs-12 mt-1">{{ $jenjang['sekolah'] ?? '' }}</div>
                    </div>
                </div>

                <div class="text-md-end">
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                        <i class="ri-calendar-event-line me-1"></i>{{ $kegiatan['nama'] ?? 'Belum ada kegiatan' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="gtk-tabs mb-3">
            <a href="{{ route('gtk.portal.dashboard') }}" class="gtk-tab {{ request()->routeIs('gtk.portal.dashboard') ? 'active' : '' }}">
                <i class="ri-home-4-line"></i>Ringkasan
            </a>
            <a href="{{ route('gtk.portal.pilih') }}" class="gtk-tab {{ request()->routeIs('gtk.portal.pilih') ? 'active' : '' }}">
                <i class="ri-calendar-todo-line"></i>Pilih Jadwal
            </a>
            <a href="{{ route('gtk.portal.jadwal') }}" class="gtk-tab {{ request()->routeIs('gtk.portal.jadwal') ? 'active' : '' }}">
                <i class="ri-calendar-check-line"></i>Jadwal Saya
            </a>
            @if (! empty($booking))
                <a href="{{ route('gtk.portal.ganti') }}" class="gtk-tab {{ request()->routeIs('gtk.portal.ganti') ? 'active' : '' }}">
                    <i class="ri-arrow-left-right-line"></i>Ganti Jadwal
                </a>
            @endif
        </div>

        @if (session('gtk_error'))
            <div class="alert alert-danger border-0 rounded-4 d-flex align-items-start gap-2" role="alert">
                <i class="ri-error-warning-line fs-18 lh-1 mt-1"></i>
                <div class="fs-13">{{ session('gtk_error') }}</div>
            </div>
        @endif

        @yield('content')

        <div class="gtk-footer mt-4">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                <div>Gelar Tutur Karya &bull; {{ config('app.name') }}</div>
                <div class="text-muted">Portal orang tua &bull; {{ $kegiatan['tahun_ajaran'] ?? '-' }}</div>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets') }}/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets') }}/libs/alertifyjs/build/alertify.min.js"></script>
    @livewireScripts
    @stack('gtk-scripts')

    <script>
        window.addEventListener('alertify-success', event => {
            alertify.set('notifier', 'position', 'bottom-right');
            alertify.success(event.detail.message);
        });

        window.addEventListener('alertify-error', event => {
            alertify.set('notifier', 'position', 'bottom-right');
            alertify.error(event.detail.message);
        });

        window.addEventListener('hide-modal', (event) => {
            let modal = document.getElementById(event.detail.modalId);
            if (modal) {
                let instance = bootstrap.Modal.getInstance(modal);
                if (instance) {
                    instance.hide();
                }
            }
        });

        window.addEventListener('show-modal', (event) => {
            let modal = document.getElementById(event.detail.modalId);
            if (modal) {
                let instance = new bootstrap.Modal(modal);
                instance.show();
            }
        });
    </script>
</body>

</html>
