<!doctype html>
<html lang="id" data-bs-theme="light">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Gelar Tutur Karya | ' . config('app.name'))</title>
    <meta name="description" content="Portal publik Gelar Tutur Karya - cari siswa, pilih jadwal, dan lihat jadwal pertemuan bersama guru." />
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
            --gtk-warning: #f7b84b;
        }

        body.gtk-public-body {
            background: #f6f8fb;
            color: var(--gtk-ink);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .gtk-public-shell {
            width: 100%;
            max-width: 1120px;
            margin: 0 auto;
            padding: 0 clamp(1rem, 3vw, 2rem);
        }

        .gtk-public-nav {
            position: sticky;
            top: 0;
            z-index: 1030;
            background: rgba(255, 255, 255, .92);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(22, 35, 59, .06);
        }

        .gtk-brand {
            display: inline-flex;
            align-items: center;
            gap: .65rem;
            text-decoration: none;
            color: var(--gtk-ink);
        }

        .gtk-brand img {
            height: 38px;
            width: auto;
            border-radius: .5rem;
        }

        .gtk-brand-title {
            font-weight: 700;
            line-height: 1.1;
            font-size: 1rem;
        }

        .gtk-brand-sub {
            font-size: .72rem;
            color: var(--gtk-muted);
        }

        .gtk-nav-link {
            color: var(--gtk-muted);
            font-weight: 500;
            font-size: .9rem;
            text-decoration: none;
            padding: .5rem .75rem;
            border-radius: .65rem;
            transition: background .15s ease, color .15s ease;
        }

        .gtk-nav-link:hover,
        .gtk-nav-link.active {
            color: var(--gtk-primary);
            background: var(--gtk-primary-soft);
        }

        .gtk-hero {
            position: relative;
            overflow: hidden;
            padding: clamp(2.25rem, 6vw, 4rem) 0 clamp(1.5rem, 4vw, 2.5rem);
        }

        .gtk-hero::before,
        .gtk-hero::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            filter: blur(2px);
            opacity: .55;
            pointer-events: none;
        }

        .gtk-hero::before {
            width: 340px;
            height: 340px;
            right: -120px;
            top: -120px;
            background: radial-gradient(circle at center, #dbe4ff 0%, rgba(219, 228, 255, 0) 70%);
        }

        .gtk-hero::after {
            width: 300px;
            height: 300px;
            left: -140px;
            bottom: -160px;
            background: radial-gradient(circle at center, #d7f5ee 0%, rgba(215, 245, 238, 0) 70%);
        }

        .gtk-hero-inner {
            position: relative;
            z-index: 1;
        }

        .gtk-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            background: var(--gtk-primary-soft);
            color: var(--gtk-primary);
            border-radius: 999px;
            padding: .45rem .9rem;
            font-size: .78rem;
            font-weight: 600;
            letter-spacing: .02em;
        }

        .gtk-hero h1 {
            font-weight: 800;
            letter-spacing: -.02em;
            font-size: clamp(1.85rem, 5vw, 3rem);
            line-height: 1.12;
            margin: 1rem 0 .85rem;
        }

        .gtk-hero p.lead {
            color: var(--gtk-muted);
            font-size: clamp(.98rem, 2.2vw, 1.1rem);
            max-width: 640px;
            margin-bottom: 0;
        }

        .gtk-hero-art {
            display: grid;
            place-items: center;
            min-height: 210px;
        }

        .gtk-hero-art-stack {
            position: relative;
            width: 230px;
            height: 210px;
        }

        .gtk-hero-blob {
            position: absolute;
            inset: 0;
            margin: auto;
            width: 200px;
            height: 200px;
            border-radius: 42% 58% 60% 40% / 45% 45% 55% 55%;
            background: linear-gradient(135deg, #e3e9ff 0%, #d7f5ee 100%);
        }

        .gtk-hero-icon {
            position: absolute;
            inset: 0;
            margin: auto;
            width: 104px;
            height: 104px;
            border-radius: 28px;
            background: #fff;
            box-shadow: 0 1rem 2.5rem rgba(64, 81, 137, .18);
            display: grid;
            place-items: center;
            color: var(--gtk-primary);
            font-size: 3rem;
        }

        .gtk-float-chip {
            position: absolute;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 1rem 2rem rgba(22, 35, 59, .12);
            padding: .55rem .75rem;
            font-size: .72rem;
            font-weight: 600;
            color: var(--gtk-ink);
            display: inline-flex;
            align-items: center;
            gap: .35rem;
        }

        .gtk-float-chip i {
            color: var(--gtk-accent);
            font-size: 1rem;
        }

        .gtk-float-chip.chip-a {
            top: 6px;
            left: -6px;
        }

        .gtk-float-chip.chip-b {
            bottom: 20px;
            right: -14px;
        }

        .gtk-search-card {
            background: #fff;
            border: 0;
            border-radius: 1.25rem;
            box-shadow: 0 1.5rem 3rem rgba(22, 35, 59, .08);
        }

        .gtk-section {
            padding: clamp(1.5rem, 4vw, 2.5rem) 0;
        }

        .gtk-section-title {
            font-weight: 800;
            letter-spacing: -.015em;
            font-size: clamp(1.25rem, 3vw, 1.6rem);
            margin-bottom: .4rem;
        }

        .gtk-section-text {
            color: var(--gtk-muted);
            font-size: .95rem;
        }

        .gtk-info-card {
            background: #fff;
            border: 0;
            border-radius: 1.1rem;
            box-shadow: 0 0.5rem 1.5rem rgba(22, 35, 59, .05);
            height: 100%;
        }

        .gtk-info-icon {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            font-size: 1.35rem;
            background: var(--gtk-primary-soft);
            color: var(--gtk-primary);
        }

        .gtk-info-icon.accent {
            background: var(--gtk-accent-soft);
            color: var(--gtk-accent);
        }

        .gtk-info-icon.warning {
            background: #fef5e5;
            color: #d99a1f;
        }

        .gtk-step-list {
            list-style: none;
            counter-reset: gtkstep;
            margin: 0;
            padding: 0;
        }

        .gtk-step-list li {
            position: relative;
            padding-left: 2.35rem;
            margin-bottom: .85rem;
            color: var(--gtk-muted);
            font-size: .9rem;
        }

        .gtk-step-list li::before {
            counter-increment: gtkstep;
            content: counter(gtkstep);
            position: absolute;
            left: 0;
            top: -1px;
            width: 1.65rem;
            height: 1.65rem;
            border-radius: 50%;
            background: var(--gtk-primary);
            color: #fff;
            font-size: .75rem;
            font-weight: 700;
            display: grid;
            place-items: center;
        }

        .gtk-footer {
            border-top: 1px solid rgba(22, 35, 59, .06);
            padding: 1.5rem 0 2rem;
            color: var(--gtk-muted);
            font-size: .82rem;
        }

        .btn {
            border-radius: .75rem;
            font-weight: 600;
        }

        .btn-pill {
            border-radius: 999px;
        }

        .form-control,
        .form-select {
            border-radius: .75rem;
            border-color: #e2e8f0;
            padding: .7rem .9rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--gtk-primary);
            box-shadow: 0 0 0 .2rem rgba(64, 81, 137, .12);
        }

        .gtk-loading {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            color: var(--gtk-muted);
            font-size: .8rem;
        }

        @media (max-width: 991.98px) {
            .gtk-hero {
                padding-top: 1.75rem;
            }

            .gtk-hero-art {
                min-height: 160px;
                margin-top: 1.5rem;
            }

            .gtk-hero-art-stack {
                width: 180px;
                height: 160px;
            }

            .gtk-hero-blob {
                width: 160px;
                height: 160px;
            }

            .gtk-hero-icon {
                width: 82px;
                height: 82px;
                font-size: 2.4rem;
                border-radius: 22px;
            }
        }

        @media (max-width: 575.98px) {
            .gtk-brand-sub {
                display: none;
            }

            .gtk-hero h1 {
                font-size: 1.75rem;
            }
        }
    </style>
    @stack('gtk-public-styles')
</head>

<body class="gtk-public-body">
    @php($hasPortalSession = (bool) session(\App\Services\Gtk\GtkDemoStore::STUDENT_SESSION_KEY))
    <nav class="gtk-public-nav">
        <div class="gtk-public-shell">
            <div class="d-flex align-items-center justify-content-between py-3 gap-2">
                <a href="{{ route('gtk.public.landing') }}" class="gtk-brand">
                    <img src="{{ asset('assets') }}/logo/atas.jpg" alt="Logo {{ config('app.name') }}">
                    <span>
                        <span class="gtk-brand-title d-block">Gelar Tutur Karya</span>
                        <span class="gtk-brand-sub d-block">{{ config('app.name') }}</span>
                    </span>
                </a>

                <div class="d-flex align-items-center gap-1">
                    <a href="{{ route('gtk.public.landing') }}#pencarian" class="gtk-nav-link d-none d-sm-inline-flex">
                        <i class="ri-search-line me-1"></i>Cari Siswa
                    </a>
                    <a href="{{ route('gtk.public.landing') }}#informasi" class="gtk-nav-link d-none d-md-inline-flex">
                        <i class="ri-information-line me-1"></i>Informasi
                    </a>
                    @if ($hasPortalSession)
                        <a href="{{ route('gtk.portal.dashboard') }}" class="btn btn-sm btn-primary btn-pill px-3">
                            <i class="ri-user-smile-line me-1"></i>Portal Saya
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    @if (session('gtk_error'))
        <div class="gtk-public-shell mt-3">
            <div class="alert alert-danger border-0 rounded-4 d-flex align-items-start gap-2 mb-0" role="alert">
                <i class="ri-error-warning-line fs-18 lh-1 mt-1"></i>
                <div class="fs-13">{{ session('gtk_error') }}</div>
            </div>
        </div>
    @endif

    @if (session('gtk_success'))
        <div class="gtk-public-shell mt-3">
            <div class="alert alert-success border-0 rounded-4 d-flex align-items-start gap-2 mb-0" role="alert">
                <i class="ri-checkbox-circle-line fs-18 lh-1 mt-1"></i>
                <div class="fs-13">{{ session('gtk_success') }}</div>
            </div>
        </div>
    @endif

    @yield('content')

    <footer class="gtk-footer">
        <div class="gtk-public-shell">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                <div>
                    <span class="fw-semibold text-dark">Gelar Tutur Karya</span> &bull; {{ config('app.name') }}
                </div>
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('gtk.public.landing') }}#informasi" class="text-muted text-decoration-none">Panduan</a>
                    <a href="{{ route('gtk.public.landing') }}#pencarian" class="text-muted text-decoration-none">Cari Siswa</a>
                    <span>&copy; {{ date('Y') }}</span>
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('assets') }}/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets') }}/libs/alertifyjs/build/alertify.min.js"></script>
    @livewireScripts
    @stack('gtk-public-scripts')

    <script>
        window.addEventListener('alertify-success', event => {
            alertify.set('notifier', 'position', 'bottom-right');
            alertify.success(event.detail.message);
        });

        window.addEventListener('alertify-error', event => {
            alertify.set('notifier', 'position', 'bottom-right');
            alertify.error(event.detail.message);
        });

        window.addEventListener('gtk-scroll-to-portal', () => {
            const target = document.getElementById('gtk-hasil-pencarian');
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    </script>
</body>

</html>
