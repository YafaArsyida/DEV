@extends('template_gtk.v_template')
@section('content')
    <div class="page-content">
        <div class="container-fluid" style="max-width: 100%">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-3 p-lg-4">
                            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                                @livewire('gtk.parameter.sesi', [
                                    'heading' => 'Rekapitulasi Gelar Tutur Karya',
                                ])

                                @livewire('gtk.parameter.jenjang-tahun-ajar', ['showJenjang' => true])
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xxl-12">
                    @livewire('gtk.admin.rekap.statistik')
                </div>
            </div>

            <div class="row g-3 mt-1">
                <div class="col-xl-6">
                    @livewire('gtk.admin.rekap.per-jenjang')
                </div>
                <div class="col-xl-6">
                    @livewire('gtk.admin.rekap.per-tanggal')
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-xxl-12">
                    @livewire('gtk.admin.rekap.per-kelas')
                </div>
            </div>

            @livewire('gtk.admin.rekap.daftar-siswa')
            @livewire('gtk.admin.rekap.kuota-stats')
        </div>
    </div>

@push('gtk-scripts')
    <style>
        @media print {
            .app-menu, #page-topbar, .page-title-right, .demo-print-hide,
            .vertical-overlay, #back-to-top, .footer, .gtk-no-print {
                display: none !important;
            }

            .main-content {
                margin-left: 0 !important;
            }

            .card {
                box-shadow: none !important;
                border: 1px solid #dee2e6 !important;
            }
        }
    </style>
@endpush

@endsection
