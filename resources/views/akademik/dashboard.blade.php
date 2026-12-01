@extends('template_akademik.v_template')
@section('content')

@php
    $title = "Dashboard Akademik";
@endphp

@push('info-page')
    <div class="page-title-right">
        <ol class="breadcrumb m-0">
            <li class="breadcrumb-item"><a href="javascript: void(0);">Akademik</a></li>
            <li class="breadcrumb-item active">{{ $title }}</li>
        </ol>
    </div>
@endpush

<link href="{{ asset('assets/libs/apexcharts/apexcharts.css') }}" rel="stylesheet" type="text/css" />
<script src="{{ asset('assets/libs/apexcharts/apexcharts.min.js') }}"></script>

<div class="page-content">
    <div class="container-fluid" style="max-width: 100%">
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-3 p-lg-4">
                        <div class="d-flex flex-column flex-xl-row align-items-xl-center justify-content-between gap-4">
                            @livewire('keuangan.parameter.informasi-tahun-ajar', ['heading' => 'Dashboard Akademik'])

                            <div class="flex-shrink-0">
                                @livewire('keuangan.parameter.jenjang-tahun-ajar')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        @livewire('akademik.dashboard.statistik-akademik')

        @livewire('akademik.dashboard.overview-akademik')

        @livewire('akademik.dashboard.informasi-pembelajaran')

        @include('akademik.partials.akses-cepat')

        <div class="mt-4">
            @livewire('akademik.dashboard.ringkasan-akademik')
        </div>
    </div>
</div>
@endsection
