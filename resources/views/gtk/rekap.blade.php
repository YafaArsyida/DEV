@extends('template_gtk.v_template')
@section('content')

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">
        @include('gtk.partials.page-title', [
            'title' => 'Rekapitulasi',
            'section' => 'Laporan',
            'subtitle' => 'Rekap keterisian jadwal per jenjang, kelas, dan tanggal beserta daftar siswa.',
        ])

        @include('gtk.partials.demo-notice')

        @livewire('gtk.admin.rekap')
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
