@extends('template_gtk.v_template')
@section('content')
    <div class="page-content">
        <div class="container-fluid" style="max-width: 100%">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-3 p-lg-4">
                            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                                @livewire('keuangan.parameter.informasi-tahun-ajar', [
                                    'heading' => 'Sesi Gelar Tutur Karya',
                                    'showJenjang' => false,
                                ])

                                @livewire('gtk.parameter.tahun-ajar', ['showJenjang' => true])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-xxl-12">
                    @livewire('gtk.admin.sesi.index')
                    @livewire('gtk.admin.sesi.create')
                    @livewire('gtk.admin.sesi.update')
                    @livewire('gtk.admin.sesi.delete')
                </div>
            </div>
        </div>
    </div>
@endsection
