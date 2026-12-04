<!doctype html>
<html lang="id" data-layout="vertical" data-topbar="light" data-sidebar="light" data-bs-theme="light" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">

    <head>
        @include('template.v_head')
        <title>{{ config('app.name') }} | Portal Gelar Tutur Karya</title>
        @livewireStyles
        <style>
            .gtk-portal-shell {
                max-width: 1080px;
                margin: 0 auto;
                padding: 1.5rem clamp(0.75rem, 2vw, 2rem) 3rem;
            }

            .gtk-portal-hero {
                background: linear-gradient(135deg, #eef2ff 0%, #f8fafc 55%, #ecfdf5 100%);
            }

            .gtk-session-card {
                transition: border-color .15s ease, box-shadow .15s ease, transform .15s ease;
            }

            .gtk-session-card.is-selectable {
                cursor: pointer;
            }

            .gtk-session-card.is-selectable:hover {
                border-color: var(--vz-primary) !important;
                transform: translateY(-2px);
                box-shadow: 0 0.5rem 1.25rem rgba(64, 81, 137, .12) !important;
            }

            .gtk-session-card.is-selected {
                border-color: var(--vz-primary) !important;
                box-shadow: 0 0 0 3px rgba(64, 81, 137, .12) !important;
            }

            @media (max-width: 575.98px) {
                .gtk-portal-shell {
                    padding-top: 0.75rem;
                }
            }
        </style>
    </head>

    <body>
        <div class="gtk-portal-shell">
            <div class="card border-0 shadow-sm rounded-4 mb-3 gt-portal-header">
                <div class="card-body p-3 p-lg-4">
                    @livewire('gtk.portal.account-bar')
                </div>
            </div>

            @if (session('gtk_error'))
                <div class="alert alert-danger border-0 rounded-4 d-flex align-items-start gap-2" role="alert">
                    <i class="ri-error-warning-line fs-18 lh-1 mt-1"></i>
                    <div class="fs-13">{{ session('gtk_error') }}</div>
                </div>
            @endif

            @yield('content')

            <div class="text-center text-muted fs-12 mt-4">
                Gelar Tutur Karya &bull; {{ config('app.name') }} &bull; Mode demo tanpa database
            </div>
        </div>

        @include('template.v_script')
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

            window.addEventListener('show-modal', (event) => {
                let modalId = event.detail.modalId;
                let modal = document.getElementById(modalId);
                if (modal) {
                    let bootstrapModal = new bootstrap.Modal(modal);
                    bootstrapModal.show();
                }
            });
        </script>
    </body>
</html>
